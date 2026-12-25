# Backup dos sites

Cópia completa dos sites de `public_html` (ficheiros e bases de dados) e do código que está no GitHub.
Corre no Mac, uma vez por mês.

```
python3 ~/.espindola-site/backup_sites.py             # faz a cópia agora
python3 ~/.espindola-site/backup_sites.py --se-falta  # só se ainda não houver cópia este mês
```

- **Onde fica:** `~/Documents/Sites-espindola/backup-sites-AAAA-MM-DD.zip`, mais as pastas listadas em
  `~/.espindola-site/destinos.txt` (uma por linha).
- **O que precisa:** o ficheiro `~/.espindola-site/acesso.json` (acesso FTP, só no Mac) e que o Mac
  chegue ao servidor. O Homehost bloqueia a rede de casa: usar o hotspot do iPhone.
- **Como funciona:** envia `backup-servidor.php` por FTP com nome e código aleatórios, traz a cópia por
  HTTPS, confere as somas de verificação e apaga o ficheiro do servidor.
- **Repor:** as instruções vão no `LEIA-ME.txt` dentro de cada cópia. Os e-mails não estão incluídos
  (para isso existe o backup completo do cPanel).

A cópia tem senhas e utilizadores do site: **nunca vai para o GitHub**. Para o GitHub vai só o código.
