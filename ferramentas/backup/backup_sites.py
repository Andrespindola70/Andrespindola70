#!/usr/bin/env python3
"""Cópia de segurança completa dos sites de espindola.biz: ficheiros, bases de dados e código.

  python3 backup_sites.py             faz a cópia agora
  python3 backup_sites.py --se-falta  só faz se ainda não houver cópia este mês

A cópia principal fica em ~/Documents/Sites-espindola. As cópias extra vão para as pastas
listadas em ~/.espindola-site/destinos.txt (uma por linha). O acesso FTP é lido de
~/.espindola-site/acesso.json. Nunca mostra senhas nem códigos.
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
PRINCIPAL = os.path.expanduser(os.environ.get("BACKUP_PASTA", "~/Documents/Sites-espindola"))
DESTINOS = os.path.expanduser(os.environ.get("BACKUP_DESTINOS", "~/.espindola-site/destinos.txt"))
CODIGO = os.environ.get(
    "BACKUP_GITHUB",
    "https://codeload.github.com/Andrespindola70/Andrespindola70/zip/refs/heads/"
    "claude/server-access-site-improvements-cbq7p7",
)
MODELO = os.path.join(os.path.dirname(os.path.abspath(__file__)), "backup-servidor.php")
WEB = "public_html"
UA = ("Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 "
      "(KHTML, like Gecko) Version/18.0 Safari/605.1.15")

LEIA_ME = """Cópia de segurança dos sites de espindola.biz, feita em {quando}.

O que está aqui dentro
  site.zip          todos os ficheiros de public_html, menos as imagens enviadas e a cache
  uploads.zip       as imagens e anexos (wp-content/uploads)
  bd-*.sql.gz       as bases de dados ({bases})
  codigo-github.zip o código dos temas, como está no GitHub

Para repor
  1. cPanel > Gestor de ficheiros: enviar site.zip e uploads.zip para public_html e extrair.
  2. cPanel > phpMyAdmin: importar cada bd-*.sql.gz na base de dados indicada no
     wp-config.php da respetiva pasta.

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


def do_servidor(pasta):
    with open(MODELO, encoding="utf-8") as fh:
        php = fh.read()
    codigo = secrets.token_urlsafe(32)
    if "'__TOKEN__'" not in php:
        raise SystemExit("ERRO: " + MODELO + " não é o ficheiro esperado.")
    php = php.replace("'__TOKEN__'", "'%s'" % codigo, 1)
    nome = "backup-%s.php" % secrets.token_hex(12)
    base = SITE + nome

    f = ligar()
    f.storbinary("STOR %s/%s" % (WEB, nome), io.BytesIO(php.encode("utf-8")))
    f.quit()
    try:
        info = chamar(base + "?a=info", codigo)
        if not info.get("ok"):
            raise SystemExit("ERRO: o servidor não tem tudo o que a cópia precisa.")
        tamanho = sum(p["bytes"] for p in info["partes"].values())
        dizer("Servidor: %d instalações do WordPress, %d ficheiros, %.0f MB."
              % (len(info["instalacoes"]), sum(p["ficheiros"] for p in info["partes"].values()), tamanho / 1e6))

        bases = []
        for inst in info["instalacoes"]:
            rotulo = inst or "principal"
            arq = os.path.join(pasta, "bd-%s.sql.gz" % rotulo)
            chamar(base + "?a=bd&d=" + urllib.parse.quote(inst), codigo, arq)
            dizer("  base de dados %-10s %s" % (rotulo, conferir_sql(arq)))
            bases.append(rotulo)

        for parte in ("site", "uploads"):
            r = chamar(base + "?a=zip&p=" + parte, codigo)
            arq = os.path.join(pasta, parte + ".zip")
            if chamar(base + "?a=baixar&p=" + parte, codigo, arq) != r["sha256"]:
                raise SystemExit("ERRO: %s.zip chegou diferente do original." % parte)
            conferir_zip(arq)
            dizer("  %-24s %d ficheiros, %.0f MB, conferido" % (parte + ".zip", r["ficheiros"], r["bytes"] / 1e6))
            for x in r.get("falhas", []):
                dizer("  AVISO: ficou de fora da cópia: " + x)
        return bases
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


def soma_de(caminho):
    soma = hashlib.sha256()
    with open(caminho, "rb") as fh:
        for bloco in iter(lambda: fh.read(1 << 20), b""):
            soma.update(bloco)
    return soma.hexdigest()


def copiar_para_destinos(origem):
    if not os.path.exists(DESTINOS):
        return
    original = soma_de(origem)
    with open(DESTINOS, encoding="utf-8") as fh:
        pastas = [x.strip() for x in fh if x.strip() and not x.startswith("#")]
    for pasta in pastas:
        pasta = os.path.expanduser(pasta)
        try:
            if not os.path.isdir(os.path.dirname(pasta.rstrip("/"))):
                raise OSError("a pasta de cima não existe")
            os.makedirs(pasta, exist_ok=True)
            alvo = os.path.join(pasta, os.path.basename(origem))
            shutil.copyfile(origem, alvo + ".parcial")
            if soma_de(alvo + ".parcial") != original:
                raise OSError("a cópia ficou diferente do original")
            os.replace(alvo + ".parcial", alvo)
            dizer("Copiado para " + pasta)
        except OSError as e:
            dizer("AVISO: não copiei para %s (%s)" % (pasta, e))


def main():
    agora = datetime.datetime.now()
    if "--se-falta" in sys.argv[1:]:
        feitas = glob.glob(os.path.join(glob.escape(PRINCIPAL), "backup-sites-%s-*.zip" % agora.strftime("%Y-%m")))
        if feitas:
            dizer("A cópia deste mês já existe: " + sorted(feitas)[-1])
            return
    try:
        ligar(20).quit()
    except (OSError, ftplib.Error, EOFError):
        dizer("Não consigo chegar ao servidor. Ligue o Mac ao hotspot do iPhone "
              "(o Homehost bloqueia a rede de casa) e tente outra vez.")
        sys.exit(2)

    os.makedirs(PRINCIPAL, mode=0o700, exist_ok=True)
    final = os.path.join(PRINCIPAL, "backup-sites-%s.zip" % agora.strftime("%Y-%m-%d"))
    with tempfile.TemporaryDirectory(prefix="backup-sites-") as pasta:
        bases = do_servidor(pasta)

        try:
            arq = os.path.join(pasta, "codigo-github.zip")
            with urllib.request.urlopen(urllib.request.Request(CODIGO, headers={"User-Agent": UA}), timeout=120) as r:
                with open(arq, "wb") as saida:
                    shutil.copyfileobj(r, saida)
            conferir_zip(arq)
            dizer("  codigo-github.zip        código do GitHub, conferido")
        except (OSError, zipfile.BadZipFile) as e:
            dizer("AVISO: não consegui trazer o código do GitHub (%s)" % e)
            if os.path.exists(os.path.join(pasta, "codigo-github.zip")):
                os.remove(os.path.join(pasta, "codigo-github.zip"))

        with open(os.path.join(pasta, "LEIA-ME.txt"), "w", encoding="utf-8") as fh:
            fh.write(LEIA_ME.format(quando=agora.strftime("%d/%m/%Y %H:%M"), bases=", ".join(bases)))

        # Os ficheiros já vêm comprimidos: o pacote final só os junta.
        with zipfile.ZipFile(final + ".parcial", "w", zipfile.ZIP_STORED) as z:
            for nome in sorted(os.listdir(pasta)):
                z.write(os.path.join(pasta, nome), nome)
        os.chmod(final + ".parcial", 0o600)
        conferir_zip(final + ".parcial")
        os.replace(final + ".parcial", final)

    dizer("Cópia completa: %s (%.0f MB)" % (final, os.path.getsize(final) / 1e6))
    copiar_para_destinos(final)


if __name__ == "__main__":
    main()
