# Backup dos sites

Cópia completa de cada site de `public_html` (ficheiros e tabelas da base de dados) e do código que está
no GitHub. Corre no Mac, uma vez por mês.

```
python3 ~/.espindola-site/backup_sites.py             # faz a cópia agora
python3 ~/.espindola-site/backup_sites.py --se-falta  # só se ainda não houver cópia este mês
python3 ~/.espindola-site/backup_sites.py --libertar  # deixa só na nuvem as cópias já enviadas
```

- **Onde fica:** uma pasta por site (`Site ALES`, `Site AL3SD`, e `Site Seguros` quando existir), com um
  pacote por cópia, nos sítios onde a app AL3SD guarda as suas: iCloud Drive, `OneDrive/Documentos` e as
  pastas `CLAUDE CODE` (Documentos, iCloud e OneDrive), só onde já existirem. Em `~/Documents/Site …` só
  fica se nenhuma dessas cópias resultar. Para mudar, `~/.espindola-site/destinos.txt`, um destino por linha, com `{nome}`.
- **O que precisa:** o ficheiro `~/.espindola-site/acesso.json` (acesso FTP, só no Mac) e que o Mac
  chegue ao servidor. O Homehost bloqueia a rede de casa: usar o hotspot do iPhone.
- **Como funciona:** envia `backup-servidor.php` por FTP com nome e código aleatórios, traz a cópia por
  HTTPS, confere as somas de verificação e apaga o ficheiro do servidor. Quando os sites partilham a base
  de dados, cada pacote leva só as tabelas do seu prefixo, para se poder repor um sem mexer no outro.
- **Repor:** as instruções vão no `LEIA-ME.txt` dentro de cada cópia. Os e-mails não estão incluídos
  (para isso existe o backup completo do cPanel).

A cópia tem senhas e utilizadores do site: **nunca vai para o GitHub**. Para o GitHub vai só o código.
