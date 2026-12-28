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

from PIL import Image
from rembg import new_session, remove

SITE = 'https://espindola.biz/'
# nome do ícone: endereço da fotografia original
FOTOS = {
    'carro': SITE + 'wp-content/uploads/2024/07/20190824_173625000_iOS.png',           # o Tesla Model Y branco do site
    'carro-botao': SITE + 'wp-content/uploads/2024/07/20190824_173625000_iOS.png',
    'impressora-botao': SITE + 'al3sd/wp-content/uploads/al3sd-galeria/destaque-porta-chaves.jpg',  # peça da AL3SD
}


def recorte(dados, sessao):
    im = Image.open(io.BytesIO(dados)).convert('RGBA')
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
        url = FOTOS[nome]
        if url not in feitas:
            pedido = urllib.request.Request(url, headers={'User-Agent': 'fotos-icones/1.0'})
            with urllib.request.urlopen(pedido, timeout=90) as resposta:
                feitas[url] = recorte(resposta.read(), sessao)
        feitas[url].save(os.path.join(saida, nome + '.webp'), quality=90, alpha_quality=95, method=6)
        print('pronto', nome, feitas[url].size, flush=True)
