#!/usr/bin/env python3
"""Converte os ficheiros 3D das peças (STL ou 3MF) em versões leves para a impressora do site da AL3SD.

    python3 converter_3d.py PASTA-DE-SAIDA "id|Nome da peça|/caminho/ficheiro.3mf|#cor" ...

A cor é opcional (os 3MF do Bambu Studio já trazem a cor de cada parte). As saídas vão, no servidor,
para wp-content/uploads/al3sd-3d/. Só lê os ficheiros originais. Não precisa de instalar nada.
"""
import base64
import json
import os
import re
import struct
import sys
import tempfile
import zipfile
import xml.etree.ElementTree as ET
from array import array

MAX_TRIANGULOS = 25000
COR = '#2f5bff'


def ler_stl(caminho):
    """Lista de triângulos, cada um com três pontos (x, y, z)."""
    with open(caminho, 'rb') as f:
        dados = f.read()
    n = struct.unpack_from('<I', dados, 80)[0] if len(dados) >= 84 else -1
    if len(dados) == 84 + 50 * n:
        return [(v[3:6], v[6:9], v[9:12]) for v in struct.iter_unpack('<12fH', dados[84:])]
    pontos = [tuple(map(float, m)) for m in re.findall(rb'vertex\s+(\S+)\s+(\S+)\s+(\S+)', dados)]
    return list(zip(pontos[0::3], pontos[1::3], pontos[2::3]))


def local(etiqueta):
    return etiqueta.rsplit('}', 1)[-1]


def atributo(el, nome):
    """Atributo pelo nome, com ou sem prefixo (o 3MF usa p:path)."""
    for k, v in el.attrib.items():
        if local(k) == nome:
            return v
    return None


def matriz(texto):
    return [float(x) for x in texto.split()] if texto else [1, 0, 0, 0, 1, 0, 0, 0, 1, 0, 0, 0]


def aplicar(m, p):
    x, y, z = p
    return (x * m[0] + y * m[3] + z * m[6] + m[9],
            x * m[1] + y * m[4] + z * m[7] + m[10],
            x * m[2] + y * m[5] + z * m[8] + m[11])


def ler_modelo(z, nome):
    """Um ficheiro .model: {id: objeto} e as peças da mesa (build)."""
    objetos, mesa = {}, []
    atual = None
    with z.open(nome) as f:
        for evento, el in ET.iterparse(f, events=('start', 'end')):
            tag = local(el.tag)
            if evento == 'start':
                if tag == 'object':
                    atual = {'v': [], 't': [], 'p': [], 'c': []}
                    objetos[el.get('id')] = atual
                continue
            if tag == 'vertex':
                atual['v'].append((float(el.get('x')), float(el.get('y')), float(el.get('z'))))
            elif tag == 'triangle':
                atual['t'].append((int(el.get('v1')), int(el.get('v2')), int(el.get('v3'))))
                atual['p'].append(el.get('paint_color'))
            elif tag == 'component':
                atual['c'].append((atributo(el, 'path'), el.get('objectid'), matriz(el.get('transform'))))
            elif tag == 'item':
                mesa.append((atributo(el, 'path'), el.get('objectid'), matriz(el.get('transform'))))
            if tag in ('vertex', 'triangle', 'vertices', 'triangles', 'mesh'):
                el.clear()
    return objetos, mesa


def filamento_pintado(codigo):
    """Triângulo inteiro pintado no Bambu/Orca: '4' = filamento 1, '8' = 2, '0C' = 3, '1C' = 4…"""
    # shortcut: um triângulo pintado só em parte (código mais longo) fica na cor base.
    if codigo in ('4', '8'):
        return int(codigo) // 4
    if codigo and len(codigo) == 2 and codigo[1] == 'C':
        return 3 + int(codigo[0], 16)
    return None


def cores_bambu(z):
    """Os filamentos e {(objeto, parte): cor}, das definições que o Bambu Studio e o OrcaSlicer guardam."""
    nomes = z.namelist()
    if 'Metadata/model_settings.config' not in nomes or 'Metadata/project_settings.config' not in nomes:
        return [], {}
    filamentos = [f[:7] for f in json.loads(z.read('Metadata/project_settings.config')).get('filament_colour', [])]
    cores = {}

    def cor_de(el):
        for m in el.findall('metadata'):
            if m.get('key') == 'extruder':
                i = int(m.get('value')) - 1
                if 0 <= i < len(filamentos):
                    return filamentos[i]
        return None

    for obj in ET.fromstring(z.read('Metadata/model_settings.config')).findall('object'):
        cores[(obj.get('id'), None)] = cor_de(obj)
        for parte in obj.findall('part'):
            cores[(obj.get('id'), parte.get('id'))] = cor_de(parte) or cores[(obj.get('id'), None)]
    return filamentos, cores


def ler_3mf(caminho, cor_pedida):
    """{cor: triângulos}, só com o que está na mesa de impressão."""
    partes = {}
    with zipfile.ZipFile(caminho) as z:
        filamentos, cores = cores_bambu(z)
        lidos = {}

        def modelo(nome):
            nome = nome.lstrip('/')
            if nome not in lidos:
                lidos[nome] = ler_modelo(z, nome)
            return lidos[nome]

        def juntar(ficheiro, ident, transformacoes, cor):
            obj = modelo(ficheiro)[0][ident]
            if obj['t']:
                pontos = obj['v']
                for m in transformacoes:
                    pontos = [aplicar(m, p) for p in pontos]
                for (a, b, c), pintura in zip(obj['t'], obj['p']):
                    n = filamento_pintado(pintura)
                    pintada = filamentos[n - 1] if n and n <= len(filamentos) else cor
                    partes.setdefault(cor_pedida or pintada or COR, []).append((pontos[a], pontos[b], pontos[c]))
            for path, filho, m in obj['c']:
                juntar(path or ficheiro, filho, [m] + transformacoes, cores.get((topo[0], filho)) or cor)

        raiz = '3D/3dmodel.model'
        topo = [None]
        for path, ident, m in modelo(raiz)[1]:
            topo[0] = ident
            juntar(path or raiz, ident, [m], cores.get((ident, None)))
    return partes


def simplificar(partes):
    """Junta os vértices que caem na mesma célula de uma grelha, até caber em MAX_TRIANGULOS.
    A grelha é a mesma para todas as cores, para não abrir fendas onde elas se tocam."""
    todos = [p for tris in partes.values() for t in tris for p in t]
    minimo = [min(p[i] for p in todos) for i in range(3)]
    tamanho = max(max(p[i] for p in todos) - minimo[i] for i in range(3))
    celulas = 220
    while True:
        lado = tamanho / celulas
        indice, somas, escolhidos, vistos = {}, [], {}, set()
        for cor, tris in partes.items():
            lista = escolhidos[cor] = []
            for t in tris:
                ids = []
                for p in t:
                    chave = (int((p[0] - minimo[0]) / lado), int((p[1] - minimo[1]) / lado), int((p[2] - minimo[2]) / lado))
                    i = indice.get(chave)
                    if i is None:
                        i = indice[chave] = len(somas)
                        somas.append([0.0, 0.0, 0.0, 0])
                    s = somas[i]
                    s[0] += p[0]
                    s[1] += p[1]
                    s[2] += p[2]
                    s[3] += 1
                    ids.append(i)
                a, b, c = ids
                marca = tuple(sorted(ids))
                if a != b and b != c and a != c and marca not in vistos:
                    vistos.add(marca)
                    lista.append(ids)
        if sum(map(len, escolhidos.values())) <= MAX_TRIANGULOS and len(somas) <= 65535:
            break
        celulas = int(celulas * 0.85)

    saida = []
    for cor, lista in escolhidos.items():
        novo, pontos, indices = {}, [], array('H')
        for ids in lista:
            for i in ids:
                if i not in novo:
                    novo[i] = len(pontos)
                    x, y, z, n = somas[i]
                    pontos.append((x / n, y / n, z / n))
                indices.append(novo[i])
        if lista:
            saida.append((cor, pontos, indices))
    return saida, minimo, tamanho


def converter(caminho, nome, cor=''):
    if caminho.lower().endswith('.3mf'):
        partes = ler_3mf(caminho, cor)
    else:
        partes = {cor or COR: ler_stl(caminho)}
    partes = {c: t for c, t in partes.items() if t}
    assert partes, 'sem triângulos: ' + caminho
    simples, minimo, tamanho = simplificar(partes)
    passo = tamanho / 65535
    b64 = lambda a: base64.b64encode(a.tobytes()).decode()
    return {
        'nome': nome,
        'passo': passo,
        'partes': [{
            'cor': c,
            'v': b64(array('H', (min(65535, int(round((p[i] - minimo[i]) / passo))) for p in pontos for i in range(3)))),
            'i': b64(indices),
        } for c, pontos, indices in simples],
    }


def autoteste():
    """Um 3MF como os do Bambu (duas partes com cores, uma pintura, uma deslocação) e um STL: python3 converter_3d.py --teste"""
    def malha(dz):
        v = [(0, 0, 0), (10, 0, 0), (0, 10, 0), (0, 0, 10)]
        t = [(0, 2, 1), (0, 1, 3), (0, 3, 2), (1, 2, 3)]
        return ''.join('<vertex x="%d" y="%d" z="%d"/>' % (x, y, z + dz) for x, y, z in v), ''.join('<triangle v1="%d" v2="%d" v3="%d"/>' % i for i in t)

    ns = 'xmlns="http://schemas.microsoft.com/3dmanufacturing/core/2015/02" xmlns:p="http://schemas.microsoft.com/3dmanufacturing/production/2015/06"'
    v, t = malha(0)
    pintado = t.replace('<triangle ', '<triangle paint_color="0C" ', 1)
    objetos = ''.join('<object id="%d"><mesh><vertices>%s</vertices><triangles>%s</triangles></mesh></object>' % (i, v, tri) for i, tri in ((1, pintado), (2, t)))
    with tempfile.TemporaryDirectory() as pasta:
        f3 = os.path.join(pasta, 'a.3mf')
        with zipfile.ZipFile(f3, 'w') as z:
            z.writestr('3D/Objects/o.model', '<model %s><resources>%s</resources></model>' % (ns, objetos))
            z.writestr('3D/3dmodel.model', '<model %s><resources><object id="3"><components>'
                       '<component p:path="/3D/Objects/o.model" objectid="1"/>'
                       '<component p:path="/3D/Objects/o.model" objectid="2" transform="1 0 0 0 1 0 0 0 1 0 0 20"/>'
                       '</components></object></resources><build><item objectid="3"/></build></model>' % ns)
            z.writestr('Metadata/model_settings.config', '<config><object id="3"><part id="1"><metadata key="extruder" value="1"/></part>'
                       '<part id="2"><metadata key="extruder" value="2"/></part></object></config>')
            z.writestr('Metadata/project_settings.config', json.dumps({'filament_colour': ['#FFFFFF', '#D30F20', '#00AA00']}))
        r = converter(f3, 'três cores')
        assert sorted(p['cor'] for p in r['partes']) == ['#00AA00', '#D30F20', '#FFFFFF'], r['partes']
        assert abs(r['passo'] * 65535 - 30) < 0.01, 'a segunda parte tem de ficar 20 acima: altura total 30'
        stl = os.path.join(pasta, 'b.stl')
        with open(stl, 'w') as f:
            f.write('solid b\n' + ''.join('vertex %d %d %d\n' % p for p in [(0, 0, 0), (1, 0, 0), (0, 1, 0)]) + 'endsolid b\n')
        assert len(base64.b64decode(converter(stl, 'um triângulo', '#000000')['partes'][0]['i'])) == 6
    print('autoteste OK')


if __name__ == '__main__':
    if sys.argv[1:] == ['--teste']:
        autoteste()
        sys.exit()
    if len(sys.argv) < 3:
        sys.exit(__doc__)
    pasta = sys.argv[1]
    os.makedirs(pasta, exist_ok=True)
    for pedido in sys.argv[2:]:
        ident, nome, caminho, *cor = pedido.split('|')
        dados = converter(caminho, nome, *cor)
        saida = os.path.join(pasta, ident + '.json')
        with open(saida, 'w', encoding='utf-8') as f:
            json.dump(dados, f, ensure_ascii=False, separators=(',', ':'))
        triangulos = sum(len(base64.b64decode(p['i'])) // 6 for p in dados['partes'])
        print('%s: %d triângulos, %d cores, %d KB' % (saida, triangulos, len(dados['partes']), os.path.getsize(saida) // 1024))
