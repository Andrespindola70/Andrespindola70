# PROMPT — sites espindola.biz (ALES e AL3SD)

Atualizado em 28/12/2026. Para retomar o trabalho, entregue este texto a uma nova conversa do Claude Code.

## O que existe
- **ALES** — https://espindola.biz/ — transfers, city tour e motorista particular. Tom de texto brasileiro ("conosco", "Planejar"). Tema `ales` 1.1.0. E-mail do site: contato@espindola.biz.
- **AL3SD** — https://espindola.biz/al3sd/ — impressão 3D. Texto em português de Portugal. Tema `al3sd` 1.2.0. E-mail do site: geral@espindola.biz.
- **Versão 1.2.0 da ALES (pronta, não publicada):** `/` vira página principal (logo 3D, botões AL3SD / Transfers / Seguros e webmail), transfers em `/transfer/`, seguros em `/seguros/`. O dono pediu: nada a divulgar a seguradora, só os seguros que estão no site dela com resumo curto, e contacto por WhatsApp ou pela simulação. Modelo enviado ao dono; publicar só depois de aprovar.

## Onde está cada coisa
- Código: GitHub `Andrespindola70/Andrespindola70` (**público**), ramo `claude/server-access-site-improvements-cbq7p7`: `themes/`, `dist/` (o que se publica), `ferramentas/` (os modelos 3D dos ícones e as imagens de reserva saem de `renderizar_icones.py`, com o Blender; o navegador desenha-os com `assets/js/icones3d.js`). Detalhes em `themes/README.md`.
- Alojamento: Homehost (cPanel, LiteSpeed), WordPress. AL3SD em `public_html/al3sd`, mesma base de dados com prefixo `al3sd_`.
- No Mac, em `~/.espindola-site/`: `acesso.json` (senha do FTP: nunca mostrar nem copiar), `publicar_ales.py` (`verificar | enviar | ver | voltar`), `atualizar_al3sd.py` (`tema <sha256> | verificar`), `backup_sites.py`, `backup-servidor.php`, `ales-plugins.php`.

## Publicar uma mudança
1. Alterar em `themes/`, testar, refazer `dist/` (`zip -r -0 -X`), commit e push.
2. Mostrar ao dono e esperar a aprovação.
3. Nos programas do Mac, apontar `ZIP_URL` para o commit novo (na ALES, também `ZIP_SHA256`).
4. Mac no compartilhamento do celular (a Homehost bloqueou a rede de casa) e enviar. Se o modo automático bloquear, o dono muda o modo para "Accept edits" e aprova.
5. Conferir: `node ferramentas/testar-3d.js https://espindola.biz/ https://espindola.biz/al3sd/` (já testa as páginas da 1.2.0).

No ar desde 27/12/2026: commit `3a7b5f2`. SHA-256: ALES `06ce093b95ff1adace3ee3b9ee3c011ee07161b344fb6ad07778d1337f8a1a21`, AL3SD `de9e2af2995ad636621999ff19af1def08c21ac59df70d65dcbce8a1aca8be9d`.
Versão anterior (para voltar atrás): ALES commit `12eadb5`, AL3SD commit `b871d63`.

## 3D
- ALES: Tesla em profundidade e "Para onde vamos?" (destinos em `themes/ales/patterns/trajetos.php`).
- AL3SD: impressora 3D e porta-chaves à medida (`themes/al3sd/patterns/personalizar.php`).
- Peças verdadeiras na impressora: `ferramentas/converter_3d.py`; os `.json` vão para `al3sd/wp-content/uploads/al3sd-3d/`. Só modelos próprios ou autorizados. O coração com rosa é de outro autor e a licença não permite publicá-lo.

## Cópias de segurança
- Tarefa agendada "Backup mensal dos sites": dia 2 de cada mês, 09:39 (Lisboa). Mac ligado, Claude aberto, compartilhamento do celular. Próxima: 02/01/2027.
- `backup_sites.py` faz um pacote por site nas pastas `Site ALES` e `Site AL3SD` do iCloud, do OneDrive e das pastas CLAUDE CODE (Documentos, iCloud e OneDrive). O dono não quer cópias soltas em Documentos. As da pasta CLAUDE CODE ficam, para poderem ser usadas. Depois de enviadas, as do iCloud e do OneDrive ficam só na nuvem (`backup_sites.py --libertar`), para não ocupar o Mac.
- Primeira cópia completa em 27/12/2026: ALES 151 MB, AL3SD 53 MB.
- Os pacotes têm senhas da base de dados: nunca partilhar nem enviar ao GitHub. No GitHub ficam só o código e este prompt.

## Plugins antigos da ALES
Desativados (não apagados) em 27/12/2026: Elementor, ElementsKit Lite, MetForm, Sticky Header Effects e Ultimate Addons for Elementor. As páginas ficaram iguais. Para os reativar, no Mac:
`python3 -c "import sys; sys.path.insert(0, '<pasta .espindola-site>'); import publicar_ales as p; p.uso_unico('ales-plugins.php', 'modo=repor&ales_plugins')"`

## Regras
- Responder curto, em português do Brasil e linguagem simples (o dono não é programador).
- Publicar ou mudar o site no ar só com aprovação. Nunca automatizar o login do wp-admin. Nunca pedir senhas no chat.
- GitHub é público: nada de senhas, cópias dos sites, bases de dados, fotos nem ficheiros 3D de produtos ou de outras pessoas (os modelos dos ícones em `themes/ales/assets/models` são gerados pelo script e podem estar).
- Não alterar a pasta da app AL3SD: ela tem o próprio `CLAUDE.md` e o próprio prompt.

## Pendente
- Ficheiros 3D próprios (porta-chaves e outros) para a impressora mostrar peças verdadeiras.
- Seguros: n.º da ASF (`ALES_ASF`). A lista e os resumos vieram do site oficial em 28/12/2026; rever de vez em quando, porque os produtos mudam.
- Decidir se o logo novo também vai para o cabeçalho do site dos transfers.
- A confirmar: NIF no rodapé, página /crm vazia, Facebook da ALES, foto interior do Tesla, foto das moedas amarelas.
