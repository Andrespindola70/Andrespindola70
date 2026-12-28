# Temas WordPress — espindola.biz

## ALES Personal Service (site principal) — `ales/`

Tema novo para https://espindola.biz/, no lugar do Hello Elementor. Preto e branco, nas cores do logo, com o Tesla branco em destaque.
**No ar em https://espindola.biz/ (publicado em 25/12/2026, depois de aprovado).**

### Versão 1.2.0 (pronta, à espera de aprovação para publicar)

- `/` passa a ser a página principal: logo ALES em 3D a montar-se, marca de água, três botões em 3D (AL3SD, Transfers, Seguros) e botão do webmail (`patterns/portal.php`).
- O site dos transfers passa para `/transfer/`, sem mudanças no conteúdo.
- `/seguros/` é nova: só os seguros que estão no site da seguradora, por categoria (9 para particulares, 9 para empresas), com um resumo curto de cada um, botões de simulação (página do agente) e de WhatsApp, sem nome nem logótipo da seguradora (`patterns/seguros.php`).
- Os ícones dos botões e dos seguros são imagens recortadas a que o navegador dá relevo e movimento 3D (`assets/js/icones3d.js`, com o three.js); arrastar roda-as.
- As **fotografias não se guardam no Git** (o repositório é público): `python ferramentas/fotos_icones.py PASTA` descarrega e recorta-as; no servidor ficam em `wp-content/uploads/ales-icones/`. Onde não houver fotografia aparece o desenho de `assets/images/3d/` (o carro usa a foto do Tesla que o site já tem).
- O tema cria as páginas `/transfer` e `/seguros` sozinho; não é preciso entrar no wp-admin.
- Lista e resumos tirados do site oficial em 28/12/2026 (ficaram de fora campanhas, parcerias e produtos vendidos pelos bancos). O n.º da ASF fica só no servidor, em `wp-content/mu-plugins/ales-dados.php` (define `ALES_ASF`), porque este repositório é público.

- Páginas: Início, Serviços, Sobre nós, Contato e Reservas (`templates/page-reservas.html`: Tesla branco e o mesmo formulário do Contato). Termos de Uso e Política de Privacidade mantêm o texto atual.
- 3D na página inicial: o Tesla em profundidade e o escolhedor de trajetos com mapa (destinos em `patterns/trajetos.php`). Sem 3D no navegador, o resto funciona igual.
- Contato: formulário de orçamento que abre o WhatsApp (ou o e-mail) com a mensagem já montada. Nada fica guardado no site.
- Contatos num só lugar, no início do `functions.php`: WhatsApp, telefone, e-mail, Instagram e Facebook.
- Fotos: usa as que já estão no servidor (o Tesla e as três fotos dos serviços); não ficam neste repositório.
  Na primeira visita, o tema prepara a foto do Tesla para fundo escuro (`inc/foto-carro.php`) e grava
  `wp-content/uploads/ales/tesla-branco-escuro-2.webp`. Se não conseguir, mostra a foto original.
- Corrige o que estava errado no site antigo: telefone sem "+351" no link, textos em inglês no formulário,
  erros de digitação, ano fixo no rodapé, falta de descrição para o Google e para as prévias do WhatsApp.

### Como publicar

1. Enviar a pasta `ales` para `public_html/wp-content/themes/` (ou instalar o `dist/ales.zip` em Aparência → Temas).
2. Ativar o tema. Nas páginas feitas com o Elementor, o modelo da página passa a "Padrão", senão o Elementor continua a desenhá-las.
3. Para voltar atrás: ativar de novo o Hello Elementor e repor o modelo das páginas. O estado anterior ficou guardado na opção `ales_backup_antes_tema` do WordPress, e o conteúdo antigo não foi apagado.

Os plugins antigos (Elementor e complementos) continuam ativos, para ser possível voltar atrás. Quando o site novo estiver confirmado, podem ser desativados: hoje ainda carregam ficheiros que o tema não usa.

## AL3SD (impressão 3D) — `al3sd/`

Site de uma página só, com serviços, como funciona, materiais, trabalhos, perguntas frequentes e contato pelo WhatsApp.
Usa a identidade da marca: logotipo oficial, preto e branco com o azul AL3SD (#2F5BFF), e textos em português de Portugal (os clientes estão em Portugal).
**No ar desde 24/12/2026: https://espindola.biz/al3sd/**

### Situação atual

- WordPress 7.2 em português de Portugal (com o Acordo Ortográfico), instalado em `public_html/al3sd` na Homehost.
- Usa a mesma base de dados do site da ALES, mas com tabelas próprias (prefixo `al3sd_`). Nada da ALES foi alterado.
- Painel: **https://espindola.biz/al3sd/wp-admin** (o utilizador e a senha não ficam neste repositório). A Homehost pode mostrar antes uma verificação "não sou um robô"; é normal.
- Já configurado: slogan "Impressão 3D por medida", fuso de Lisboa, endereços no formato `/nome-da-pagina/`, comentários fechados, conteúdo de exemplo apagado, https obrigatório e sem www.
- Edição de ficheiros pelo painel desligada por segurança (`DISALLOW_FILE_EDIT`).

O arquivo do tema é o **`dist/al3sd.zip`**. Os passos abaixo só servem se um dia for preciso instalar de novo.

### Como colocar no ar (cerca de 10 minutos)

1. **Instale um WordPress novo na pasta `al3sd`.** Isso não mexe no site principal.
   - Entre no painel da Homehost (cPanel) e abra o instalador de aplicativos (Softaculous ou "WordPress").
   - Clique em **Instalar** e escolha o domínio `espindola.biz`.
   - No campo **Diretório**, escreva `al3sd`. Atenção: alguns instaladores já vêm preenchidos com `wp`.
   - Nome do site: `AL3SD`. Descrição: `Impressão 3D por medida`.
   - Crie um usuário e uma senha fortes para o painel. Anote os dois.
2. **Envie o tema.**
   - Acesse `https://espindola.biz/al3sd/wp-admin` e entre com o usuário criado.
   - Vá em **Aparência → Temas → Adicionar novo tema → Enviar tema**.
   - Escolha o arquivo `al3sd.zip`, clique em **Instalar agora** e depois em **Ativar**.
3. **Ajuste final (recomendado):** em **Configurações → Links permanentes**, escolha **Nome do post** e salve.

Pronto: `https://espindola.biz/al3sd/` já mostra o site novo.

### Como editar depois

- **Textos e imagens:** **Aparência → Editor → Modelos → Página inicial**. Clique no texto que quer mudar e digite.
- **Fotografias (destaque e galeria "Modelos que fazemos"):** ficam no servidor, em `public_html/al3sd/wp-content/uploads/al3sd-galeria/`, e não dentro do tema (nem neste repositório, que é público). São ficheiros `.webp` ou `.jpg` de 640×640 (a `destaque-porta-chaves` tem 720×900); se houver os dois com o mesmo nome, vale o `.webp`. Para trocar uma foto, envie outra com o mesmo nome para essa pasta. A lista de fotos, os títulos e as descrições estão em `patterns/gallery.php` e `patterns/hero.php`.
- Uma foto que não esteja no servidor simplesmente não aparece; sem nenhuma, o tema volta a mostrar as ilustrações (nunca fica uma imagem partida).
- **Peças verdadeiras na impressora 3D:** `python3 ferramentas/converter_3d.py SAÍDA "id|Nome|/caminho/peça.3mf"` cria uma versão leve de cada STL ou 3MF; envie os `.json` para `wp-content/uploads/al3sd-3d/`. Sem nenhum, a impressora faz desenhos de exemplo. **Só publique modelos seus ou com autorização para partilhar:** quem visita o site consegue descarregar essa versão leve.
- **WhatsApp e e-mail:** estão no começo do arquivo `functions.php`, nas constantes `AL3SD_WHATSAPP`, `AL3SD_PHONE_DISPLAY` e `AL3SD_EMAIL`. Se preferir, peça a alteração e o tema é gerado de novo.

### O que conferir antes de divulgar

- Contatos: e-mail **geral@espindola.biz** e WhatsApp **+351 924 786 464** (o mesmo da ALES; troque se o AL3SD tiver um número próprio).
- Materiais listados: PLA, PETG, ABS e TPU. Remova os que você não usa.
- Promessas a confirmar: orçamento rápido, peças pequenas prontas "em poucos dias" e envio pelos CTT para todo o país.
- Rodapé: NIF 516592998 (o do sistema AL3SD), link para o Livro de Reclamações (obrigatório em Portugal para quem vende ao consumidor) e as redes @al3sd_of (Instagram), @a.l.3.s.d (TikTok) e a página do Facebook.
- A galeria tem muitos modelos de Natal: depois das festas, vale a pena trocar alguns por outros trabalhos.

### Detalhes técnicos

- Tema de blocos (Editor do site), sem nenhum plugin obrigatório. Requer WordPress 6.6 ou superior.
- Fontes Space Grotesk e Inter incluídas no tema (licença OFL), sem chamadas ao Google Fonts.
- Inclui descrição para o Google e imagem de prévia para links compartilhados no WhatsApp e nas redes sociais. Se um plugin de SEO estiver ativo, o tema deixa essa parte com o plugin.
- O ano do rodapé se atualiza sozinho.
