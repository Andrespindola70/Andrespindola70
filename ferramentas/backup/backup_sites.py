#!/usr/bin/env python3
"""Cópia de segurança completa dos sites de espindola.biz: ficheiros, bases de dados e código.

  python3 backup_sites.py             faz a cópia agora
  python3 backup_sites.py --se-falta  só faz se ainda não houver cópia este mês
  python3 backup_sites.py --libertar  deixa só na nuvem as cópias já enviadas (não ocupam o Mac)

Cada site tem a sua pasta ("Site ALES", "Site AL3SD", ...), com um pacote por cópia, nos mesmos
sítios onde a app AL3SD guarda as suas cópias: iCloud Drive, OneDrive e as pastas CLAUDE CODE (só
onde essas pastas já existam). Em ~/Documents/Site ... só fica se nenhuma cópia resultar. Para mudar
os destinos, escrevê-los em ~/.espindola-site/destinos.txt, um por linha, com {nome} no lugar
do nome da pasta. O acesso FTP é lido de ~/.espindola-site/acesso.json. Nunca mostra senhas.
"""
import datetime
import ftplib
import glob
import gzip
import hashlib
import io
import json
import os
import secrets
import shutil
import subprocess
import sys
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request
import zipfile
import zlib

ACESSO = os.path.expanduser(os.environ.get("BACKUP_ACESSO", "~/.espindola-site/acesso.json"))
SITE = os.environ.get("BACKUP_SITE", "https://espindola.biz/")
PRINCIPAL = os.path.expanduser(os.environ.get("BACKUP_PASTA", "~/Documents"))
DESTINOS = os.path.expanduser(os.environ.get("BACKUP_DESTINOS", "~/.espindola-site/destinos.txt"))
MARCA = os.path.expanduser(os.environ.get("BACKUP_MARCA", "~/.espindola-site/ultimo-backup.txt"))
CODIGO = os.environ.get(
    "BACKUP_GITHUB",
    "https://codeload.github.com/Andrespindola70/Andrespindola70/zip/refs/heads/"
    "claude/server-access-site-improvements-cbq7p7",
)
MODELO = os.path.join(os.path.dirname(os.path.abspath(__file__)), "backup-servidor.php")
WEB = "public_html"
UA = ("Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 "
      "(KHTML, like Gecko) Version/18.0 Safari/605.1.15")

# Nome de cada site pela pasta em public_html ('' é o principal).
NOMES = {"": "ALES", "al3sd": "AL3SD", "seguros": "Seguros"}

# Os mesmos sítios das cópias da app AL3SD (servidor.py, destinos_nuvem).
ICLOUD = "~/Library/Mobile Documents/com~apple~CloudDocs"
ONEDRIVE = "~/Library/CloudStorage/OneDrive-*"
DESTINOS_DO_MAC = [
    ICLOUD + "/{nome}",
    ONEDRIVE + "/Documentos/{nome}",
    "~/Documents/CLAUDE CODE/{nome}",
    ICLOUD + "/CLAUDE CODE/{nome}",
    ONEDRIVE + "/CLAUDE CODE/{nome}",
]

LEIA_ME = """Cópia de segurança do site {nome} ({endereco}), feita em {quando}.

O que está aqui dentro
  site.zip          os ficheiros do site, menos as imagens enviadas e a cache
  uploads.zip       as imagens e anexos (wp-content/uploads)
  base-de-dados.sql.gz   as tabelas deste site
  codigo-github.zip o código dos temas, como está no GitHub

Para repor
  1. cPanel > Gestor de ficheiros: enviar site.zip e uploads.zip para public_html e extrair.
  2. cPanel > phpMyAdmin: importar base-de-dados.sql.gz na base de dados indicada no
     wp-config.php do site.

Atenção: esta cópia tem as senhas da base de dados e os utilizadores do site.
Não partilhar e nunca enviar para o GitHub.
"""


def dizer(texto):
    print(texto, flush=True)


def ligar(espera=90):
    with open(ACESSO) as fh:
        d = json.load(fh)["ftp"]
    f = ftplib.FTP_TLS(timeout=espera)
    f.connect(d["host"], int(d.get("port", 21)), timeout=espera)
    f.login(d["user"], d["password"])
    f.prot_p()
    return f


def chamar(url, codigo, destino=None):
    """Pede url com o código. Sem destino devolve o JSON; com destino grava e devolve o sha256."""
    req = urllib.request.Request(url, headers={"User-Agent": UA, "X-Codigo": codigo})
    try:
        with urllib.request.urlopen(req, timeout=600) as r:
            if destino is None:
                return json.loads(r.read().decode("utf-8"))
            soma = hashlib.sha256()
            with open(destino, "wb") as saida:
                while True:
                    bloco = r.read(1 << 20)
                    if not bloco:
                        break
                    saida.write(bloco)
                    soma.update(bloco)
            return soma.hexdigest()
    except urllib.error.HTTPError as e:
        raise SystemExit("ERRO: o servidor respondeu HTTP %s: %s" % (e.code, e.read()[:200].decode("utf-8", "replace")))


def conferir_sql(caminho):
    """Lê o ficheiro inteiro e exige a linha final; devolve essa linha."""
    ultima = b""
    try:
        with gzip.open(caminho, "rb") as fh:
            for linha in fh:
                if linha.strip():
                    ultima = linha.strip()
    except (OSError, EOFError, zlib.error) as e:
        with open(caminho, "rb") as fh:
            inicio = fh.read(200).decode("utf-8", "replace")
        raise SystemExit("ERRO: o servidor não devolveu uma base de dados válida (%s): %s" % (e, inicio))
    texto = ultima.decode("utf-8", "replace")
    if not texto.startswith("-- FIM DA COPIA:"):
        raise SystemExit("ERRO: a cópia da base de dados ficou incompleta: " + texto[:200])
    return texto[len("-- FIM DA COPIA: "):]


def conferir_zip(caminho):
    with zipfile.ZipFile(caminho) as z:
        mau = z.testzip()
    if mau:
        raise SystemExit("ERRO: ficheiro danificado dentro do pacote: " + mau)


def soma_de(caminho):
    soma = hashlib.sha256()
    with open(caminho, "rb") as fh:
        for bloco in iter(lambda: fh.read(1 << 20), b""):
            soma.update(bloco)
    return soma.hexdigest()


def destinos():
    if os.path.exists(DESTINOS):
        with open(DESTINOS, encoding="utf-8") as fh:
            return [x.strip() for x in fh if x.strip() and not x.startswith("#")]
    return DESTINOS_DO_MAC


def resolver(modelo, nome):
    """Troca {nome} e o * (a primeira pasta que sirva, como na app AL3SD); None se não houver."""
    caminho = os.path.expanduser(modelo.replace("{nome}", nome))
    if "*" not in caminho:
        return caminho
    fim = caminho.find("/", caminho.index("*"))
    achados = sorted(glob.glob(caminho[:fim]))
    return achados[0] + caminho[fim:] if achados else None


def copiar_para_destinos(origem, nome):
    original = soma_de(origem)
    feitas = 0
    for modelo in destinos():
        pasta = resolver(modelo, nome)
        # Como na app AL3SD, nunca se inventa um iCloud, um OneDrive ou uma pasta CLAUDE CODE.
        if pasta is None or not os.path.isdir(os.path.dirname(pasta.rstrip("/"))):
            dizer("  saltado (não existe neste Mac): " + modelo.replace("{nome}", nome))
            continue
        try:
            os.makedirs(pasta, exist_ok=True)
            alvo = os.path.join(pasta, os.path.basename(origem))
            shutil.copyfile(origem, alvo + ".parcial")
            os.chmod(alvo + ".parcial", 0o600)
            if soma_de(alvo + ".parcial") != original:
                raise OSError("a cópia ficou diferente do original")
            os.replace(alvo + ".parcial", alvo)
            dizer("  copiado para " + pasta)
            feitas += 1
        except OSError as e:
            dizer("  AVISO: não copiei para %s (%s)" % (pasta, e))
    return feitas


# Só liberta o que já foi enviado; o ficheiro continua na nuvem e volta a descer quando for aberto.
LIBERTAR = r"""ObjC.import('Foundation');
function run(ficheiros) {
  return ficheiros.map(function (f) {
    var url = $.NSURL.fileURLWithPath(f), v = Ref(), e = Ref();
    url.getResourceValueForKeyError(v, $.NSURLUbiquitousItemIsUploadedKey, $());
    if (!v[0] || !ObjC.unwrap(v[0])) return 'ainda a enviar: ' + f;
    var ok = $.NSFileManager.defaultManager.evictUbiquitousItemAtURLError(url, e);
    return (ok ? 'só na nuvem: ' : 'não consegui libertar: ') + f;
  }).join('\n');
}"""


def copias_a_libertar():
    """Pacotes no iCloud e no OneDrive que ainda ocupam espaço. As cópias em Documentos ficam."""
    achados = set()
    for modelo in destinos():
        if "/Mobile Documents/" in modelo or "/CloudStorage/" in modelo:
            pasta = os.path.expanduser(modelo.replace("{nome}", "Site *"))
            achados.update(glob.glob(pasta + "/backup-site-*.zip"))
    return sorted(f for f in achados if os.stat(f).st_blocks)


def libertar_espaco():
    ficheiros = copias_a_libertar()
    if not ficheiros:
        return dizer("Nada a libertar nas nuvens.")
    r = subprocess.run(["osascript", "-l", "JavaScript", "-e", LIBERTAR] + ficheiros,
                       capture_output=True, text=True)
    dizer(r.stdout.strip() or "AVISO: não consegui libertar espaço (%s)" % r.stderr.strip())


def guardar_pacote(pasta, nome, agora):
    """Junta o que está em pasta num só ficheiro e copia-o para os destinos; no Mac só fica se todos falharem."""
    nome_pasta = "Site " + nome
    ficheiro_final = "backup-site-%s-%s.zip" % (nome, agora.strftime("%Y-%m-%d"))
    with tempfile.TemporaryDirectory(prefix="pacote-site-") as obra:
        final = os.path.join(obra, ficheiro_final)
        # Os ficheiros já vêm comprimidos: o pacote final só os junta.
        with zipfile.ZipFile(final, "w", zipfile.ZIP_STORED) as z:
            for ficheiro in sorted(os.listdir(pasta)):
                z.write(os.path.join(pasta, ficheiro), ficheiro)
        os.chmod(final, 0o600)
        conferir_zip(final)
        dizer("Cópia do %s: %s (%.0f MB)" % (nome_pasta, ficheiro_final, os.path.getsize(final) / 1e6))
        if not copiar_para_destinos(final, nome_pasta):
            principal = os.path.join(PRINCIPAL, nome_pasta)
            os.makedirs(principal, mode=0o700, exist_ok=True)
            shutil.move(final, os.path.join(principal, ficheiro_final))
            dizer("  AVISO: nenhum destino recebeu a cópia; ficou no Mac em " + principal)


def codigo_do_github(pasta):
    arq = os.path.join(pasta, "codigo-github.zip")
    try:
        with urllib.request.urlopen(urllib.request.Request(CODIGO, headers={"User-Agent": UA}), timeout=120) as r:
            with open(arq, "wb") as saida:
                shutil.copyfileobj(r, saida)
        conferir_zip(arq)
        dizer("Código do GitHub: descarregado e conferido.")
        return arq
    except (OSError, zipfile.BadZipFile) as e:
        dizer("AVISO: não consegui trazer o código do GitHub (%s)" % e)
        return None


def um_site(base, codigo, site, temporaria, codigo_github, agora):
    dir_site = site["dir"]
    nome = NOMES.get(dir_site, dir_site.capitalize())
    dizer("%s: %d ficheiros, %.0f MB." % (nome, site["ficheiros"], site["bytes"] / 1e6))
    pasta = os.path.join(temporaria, "site-" + (dir_site or "principal"))
    os.makedirs(pasta)
    d = "&d=" + urllib.parse.quote(dir_site)

    arq = os.path.join(pasta, "base-de-dados.sql.gz")
    chamar(base + "?a=bd" + d, codigo, arq)
    dizer("  base de dados: " + conferir_sql(arq))

    for parte in ("site", "uploads"):
        r = chamar(base + "?a=zip&p=" + parte + d, codigo)
        arq = os.path.join(pasta, parte + ".zip")
        if chamar(base + "?a=baixar&p=" + parte + d, codigo, arq) != r["sha256"]:
            raise SystemExit("ERRO: %s.zip chegou diferente do original." % parte)
        conferir_zip(arq)
        dizer("  %s.zip: %d ficheiros, %.0f MB, conferido" % (parte, r["ficheiros"], r["bytes"] / 1e6))
        for x in r.get("falhas", []):
            dizer("  AVISO: ficou de fora da cópia: " + x)

    if codigo_github:
        shutil.copyfile(codigo_github, os.path.join(pasta, "codigo-github.zip"))
    with open(os.path.join(pasta, "LEIA-ME.txt"), "w", encoding="utf-8") as fh:
        fh.write(LEIA_ME.format(nome=nome, endereco=SITE + (dir_site + "/" if dir_site else ""),
                                quando=agora.strftime("%d/%m/%Y %H:%M")))
    guardar_pacote(pasta, nome, agora)
    shutil.rmtree(pasta)


def fazer_copia(temporaria, agora):
    with open(MODELO, encoding="utf-8") as fh:
        php = fh.read()
    codigo = secrets.token_urlsafe(32)
    if "'__TOKEN__'" not in php:
        raise SystemExit("ERRO: " + MODELO + " não é o ficheiro esperado.")
    php = php.replace("'__TOKEN__'", "'%s'" % codigo, 1)
    nome = "backup-%s.php" % secrets.token_hex(12)
    base = SITE + nome
    codigo_github = codigo_do_github(temporaria)

    f = ligar()
    f.storbinary("STOR %s/%s" % (WEB, nome), io.BytesIO(php.encode("utf-8")))
    f.quit()
    try:
        info = chamar(base + "?a=info", codigo)
        if not info.get("ok"):
            raise SystemExit("ERRO: o servidor não tem tudo o que a cópia precisa.")
        for site in info["sites"]:
            um_site(base, codigo, site, temporaria, codigo_github, agora)
    finally:
        # Apaga o ficheiro do servidor, corra a cópia bem ou mal.
        try:
            chamar(base + "?a=limpar", codigo)
        except (SystemExit, OSError, ValueError):
            pass
        time.sleep(2)
        f = ligar()
        if nome in [n for n, _ in f.mlsd(WEB)]:
            f.delete("%s/%s" % (WEB, nome))
        f.quit()
        dizer("Ficheiro de cópia retirado do servidor.")


def autoteste():
    """python3 backup_sites.py --teste: a cópia vai para os destinos; nos Documentos só se nenhum servir."""
    global PRINCIPAL, DESTINOS
    zip_t = "backup-site-T-2000-01-02.zip"
    with tempfile.TemporaryDirectory() as t:
        pasta = os.path.join(t, "pasta")
        os.makedirs(pasta)
        os.makedirs(os.path.join(t, "nuvem"))
        open(os.path.join(pasta, "a.txt"), "w").close()
        PRINCIPAL, DESTINOS = os.path.join(t, "documentos"), os.path.join(t, "destinos.txt")
        for destino, fica_no_mac in (("nuvem", False), ("nao-existe/x", True)):
            with open(DESTINOS, "w") as fh:
                fh.write(os.path.join(t, destino, "{nome}") + "\n")
            guardar_pacote(pasta, "T", datetime.datetime(2000, 1, 2))
            assert os.path.exists(os.path.join(PRINCIPAL, "Site T", zip_t)) == fica_no_mac
        assert os.path.exists(os.path.join(t, "nuvem", "Site T", zip_t))
        # Só se libertam pacotes das pastas das nuvens; os de Documentos ficam no Mac.
        modelos = [os.path.join(t, raiz, "{nome}") for raiz in ("Mobile Documents", "Documents")]
        for modelo in modelos:
            os.makedirs(modelo.replace("{nome}", "Site T"))
            with open(os.path.join(modelo.replace("{nome}", "Site T"), zip_t), "wb") as fh:
                fh.write(b"x" * 8192)
        with open(DESTINOS, "w") as fh:
            fh.write("\n".join(modelos) + "\n")
        assert copias_a_libertar() == [os.path.join(t, "Mobile Documents", "Site T", zip_t)]
    print("autoteste OK")


def main():
    if "--teste" in sys.argv[1:]:
        return autoteste()
    libertar_espaco()  # as cópias dos meses anteriores já foram enviadas
    if "--libertar" in sys.argv[1:]:
        return
    agora = datetime.datetime.now()
    mes = agora.strftime("%Y-%m")
    if "--se-falta" in sys.argv[1:] and os.path.exists(MARCA):
        with open(MARCA) as fh:
            if fh.read().strip() == mes:
                dizer("A cópia deste mês já foi feita.")
                return
    try:
        ligar(20).quit()
    except (OSError, ftplib.Error, EOFError):
        dizer("Não consigo chegar ao servidor. Ligue o Mac ao hotspot do iPhone "
              "(o Homehost bloqueia a rede de casa) e tente outra vez.")
        sys.exit(2)

    with tempfile.TemporaryDirectory(prefix="backup-sites-") as temporaria:
        fazer_copia(temporaria, agora)
    with open(MARCA, "w") as fh:
        fh.write(mes + "\n")
    dizer("Cópia completa de todos os sites.")


if __name__ == "__main__":
    main()
