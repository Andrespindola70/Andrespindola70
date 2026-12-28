"""Prepara as fotografias dos ícones: descarrega, recorta o fundo, apara e guarda em .webp.

    pip install "rembg[cpu]" pillow
    python ferramentas/fotos_icones.py PASTA_SAIDA [nome ...]

A PASTA_SAIDA fica fora do repositório (que é público): as fotografias não se guardam no Git.
No servidor vão para wp-content/uploads/ales-icones/.
"""
import io
import os
import sys
import urllib.request

from PIL import Image, ImageEnhance
from rembg import new_session, remove

SITE = 'https://espindola.biz/'


def pexels(numero):
    # Licença Pexels: uso comercial livre, sem atribuição. Página: https://www.pexels.com/photo/<numero>/
    return 'https://images.pexels.com/photos/%d/pexels-photo-%d.jpeg?auto=compress&cs=tinysrgb&w=1600' % (numero, numero)


TESLA = SITE + 'wp-content/uploads/2024/07/20190824_173625000_iOS.png'  # o Model Y branco que já está no site

# nome do ícone: endereço da fotografia, ou (endereço, corte em frações: esquerda, cima, direita, baixo)
FOTOS = {
    'carro': TESLA,
    'carro-botao': TESLA,
    'impressora-botao': SITE + 'al3sd/wp-content/uploads/al3sd-galeria/destaque-porta-chaves.jpg',  # peça da AL3SD
    'moto': pexels(2393831),
    'classico': pexels(627681),
    'casa': pexels(14597692),
    'saude': (pexels(48604), (0.36, 0.0, 1.0, 1.0)),  # sem o portátil ao lado
    'vida': pexels(4964485),
    'acidentes': pexels(5149757),
    'rc': pexels(534204),
    'caca': pexels(803939),
    'animais': pexels(16395150),
    'viagem': pexels(7128341),
    'barco': pexels(9287742),
    'bicicleta': pexels(18676188),
    'poupanca': pexels(12969361),
    'trabalho': pexels(4161604),
    'frota': pexels(11139386),
    'empresa': pexels(209218),
    'condominio': pexels(1917604),
    'grupo': pexels(38515212),
    'engrenagem': pexels(221028),
    'caixa': pexels(6169014),
    'portatil': pexels(5793947),
    'pasta': pexels(11623262),
}
CLAREAR = {'caixa': 1.35}  # fotografias escuras demais para o fundo do site


def recorte(dados, sessao, corte=None):
    im = Image.open(io.BytesIO(dados)).convert('RGBA')
    if corte:
        im = im.crop(tuple(round(v * (im.width if n % 2 == 0 else im.height)) for n, v in enumerate(corte)))
    fundo = Image.new('RGBA', im.size, (255, 255, 255, 255))
    fundo.alpha_composite(im)
    r = remove(fundo.convert('RGB'), session=sessao)
    r = r.crop(r.getchannel('A').point(lambda a: 255 if a > 12 else 0).getbbox())
    r.thumbnail((900, 900), Image.LANCZOS)
    margem = max(r.size) // 40
    saida = Image.new('RGBA', (r.width + 2 * margem, r.height + 2 * margem), (0, 0, 0, 0))
    saida.paste(r, (margem, margem))
    return saida


if __name__ == '__main__':
    if len(sys.argv) < 2:
        sys.exit(__doc__)
    saida, nomes = sys.argv[1], sys.argv[2:] or list(FOTOS)
    os.makedirs(saida, exist_ok=True)
    sessao = new_session('birefnet-general-lite')
    feitas = {}
    for nome in nomes:
        origem = FOTOS[nome]
        url, corte = origem if isinstance(origem, tuple) else (origem, None)
        if origem not in feitas:
            pedido = urllib.request.Request(url, headers={'User-Agent': 'fotos-icones/1.0'})
            with urllib.request.urlopen(pedido, timeout=90) as resposta:
                feitas[origem] = recorte(resposta.read(), sessao, corte)
        im = feitas[origem]
        if nome in CLAREAR:
            alfa = im.getchannel('A')
            im = ImageEnhance.Brightness(im.convert('RGB')).enhance(CLAREAR[nome]).convert('RGBA')
            im.putalpha(alfa)
        im.save(os.path.join(saida, nome + '.webp'), quality=88, alpha_quality=92, method=6)
        print('pronto', nome, feitas[origem].size, flush=True)
