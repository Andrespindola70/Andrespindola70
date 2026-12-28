<?php
/**
 * Title: Página de seguros
 * Slug: ales/seguros
 * Categories: ales
 * Inserter: no
 *
 * Só a lista dos seguros com um resumo curto e o contacto; sem publicidade nem logótipo da seguradora.
 *
 * @package ales
 */

$logo     = get_theme_file_uri( 'assets/images/logo-ales-3d.svg' );
$imagem   = get_theme_file_uri( 'assets/images/3d/' );
$agente   = ALES_SEGUROS_AGENTE;
$whatsapp = ales_whatsapp_url( 'Olá! Gostaria de mais informações sobre seguros.' );
// Categorias, seguros e resumos tirados do site oficial da seguradora (lido em 28/12/2026).
$grupos   = array(
	'particulares' => array(
		'Para si',
		array(
			array(
				'Automóvel',
				array( 'carro', 'moto', 'classico' ),
				array(
					array( 'Automóvel', 'Da responsabilidade civil e assistência em viagem ao furto, choque e quebra de vidros.' ),
					array( 'Moto', 'Assistência em viagem e rede de oficinas por todo o país.' ),
					array( 'Clássicos', 'Proteção contra furto, roubo ou acidente, com assistência em viagem.' ),
				),
			),
			array(
				'Habitação',
				array( 'casa' ),
				array(
					array( 'Casa', 'Proteção do lar e dos bens, com assistência e médico ao domicílio.' ),
					array( 'Empregados Domésticos', 'Obrigatório: cobre as despesas de um acidente de trabalho.' ),
					array( 'Arrendamento Acessível', 'Para senhorios e inquilinos do Programa de Arrendamento Acessível.' ),
					array( 'Proteção de Rendas', 'Garante o pagamento das rendas entre 4 e 6 meses em caso de necessidade.' ),
				),
			),
			array(
				'Saúde',
				array( 'saude' ),
				array(
					array( 'Saúde Individual', 'Acesso a uma vasta rede de profissionais de saúde.' ),
					array( 'Saúde +55', 'Médico em casa, rede de especialistas e poupança nas principais despesas.' ),
					array( 'Saúde Dentária', 'Consultas, exames e extrações sem pagar, numa rede de especialistas.' ),
				),
			),
			array(
				'Vida',
				array( 'vida' ),
				array(
					array( 'Crédito Casa', 'Paga a dívida da casa em caso de morte ou invalidez.' ),
					array( 'Proteção da Família', 'Protege a família em caso de morte ou invalidez.' ),
					array( 'Oncologia', 'Capital disponível desde o diagnóstico de doença oncológica.' ),
					array( 'Vida Ativa', 'Para quem pratica desporto.' ),
					array( 'Profissionais de Saúde', 'Para casos de doença, desemprego ou incapacidade.' ),
					array( 'Sem Fronteiras', 'Proteção de vida quando viaja para qualquer parte do mundo.' ),
				),
			),
			array(
				'Acidentes Pessoais',
				array( 'acidentes' ),
				array(
					array( 'Proteção Dia a Dia', 'Em Portugal e no estrangeiro, com despesas médicas.' ),
					array( 'Hospitalização', 'Subsídio diário durante o internamento por acidente.' ),
					array( 'Incapacidades', 'Subsídio diário em caso de incapacidade temporária por acidente.' ),
					array( 'Atividades Desportivas', 'Proteção extra além dos seguros das federações.' ),
					array( 'Estudar no Estrangeiro', 'Despesas médicas, assistência e proteção do computador ou tablet.' ),
				),
			),
			array(
				'Responsabilidade Civil',
				array( 'rc', 'caca' ),
				array(
					array( 'Familiar', 'Paga prejuízos causados a terceiros.' ),
					array( 'Caça', 'Responsabilidade civil obrigatória do caçador, com proteção extra.' ),
				),
			),
			array(
				'Animais Domésticos',
				array( 'animais' ),
				array(
					array( 'Cães e Gatos', 'Acidente ou doença, com serviços ao domicílio e vacinação.' ),
					array( 'Responsabilidade Civil Cães', 'Para os imprevistos causados pelo seu cão.' ),
				),
			),
			array(
				'Lazer e Tempos Livres',
				array( 'viagem', 'barco', 'bicicleta' ),
				array(
					array( 'Viagem', 'Despesas médicas, bagagem e assistência em caso de imprevisto.' ),
					array( 'Bicicleta e Trotinete', 'Proteção em acidentes com outras pessoas ou veículos.' ),
					array( 'Embarcações de Recreio', 'Barcos e motas de água, em Portugal ou Espanha.' ),
					array( 'Golfe', 'Acidentes, responsabilidade civil e danos no equipamento.' ),
					array( 'Instrumentos Musicais', 'Protegidos no trabalho, em casa ou em viagem.' ),
				),
			),
			array(
				'Poupança e Investimento',
				array( 'poupanca' ),
				array(
					array( 'PPR', 'Complemento para a reforma, a médio e longo prazo.' ),
					array( 'Poupança Garantida', 'Capital garantido, com prazo fixo.' ),
					array( 'Investimento Verde', 'Ligado a fundos com práticas ambientais, sociais e de governação.' ),
				),
			),
		),
	),
	'empresas' => array(
		'Para empresas',
		array(
			array(
				'Acidentes de Trabalho',
				array( 'trabalho' ),
				array(
					array( '', 'Obrigatório: cobre os colaboradores durante o horário de trabalho.' ),
				),
			),
			array(
				'Automóvel',
				array( 'frota' ),
				array(
					array( '', 'Viatura de substituição, proteção dos ocupantes, assistência em viagem e proteção jurídica.' ),
				),
			),
			array(
				'Multirrisco',
				array( 'empresa', 'condominio' ),
				array(
					array( 'Empresas', 'Imóveis, mercadorias, máquinas e mobiliário, incluindo riscos cibernéticos.' ),
					array( 'Alojamento Local', 'Proteção para os hóspedes e para o negócio.' ),
					array( 'Condomínio', 'Para habitação, comércio ou escritórios, com o incêndio obrigatório.' ),
				),
			),
			array(
				'Saúde',
				array( 'saude' ),
				array(
					array( '', 'Seguro de saúde para os seus colaboradores.' ),
				),
			),
			array(
				'Vida',
				array( 'grupo' ),
				array(
					array( 'Vida Empresas', 'Protege as famílias dos colaboradores em caso de morte ou invalidez.' ),
					array( 'Sem Fronteiras', 'Assistência em viagem e seguro de vida, em qualquer parte do mundo.' ),
				),
			),
			array(
				'Responsabilidade Civil',
				array( 'rc' ),
				array(
					array( '', 'Danos causados a terceiros na atividade da empresa.' ),
				),
			),
			array(
				'Acidentes Pessoais',
				array( 'acidentes' ),
				array(
					array( 'Colaboradores', 'Proteção 24 horas, que completa os Acidentes de Trabalho.' ),
					array( 'Animação Turística', 'Tuk-tuk, passeios turísticos e TVDE.' ),
					array( 'Desporto e Eventos', 'Ginásios, desporto, cultura, recreio e festas populares.' ),
					array( 'Escolar e Tempos Livres', 'Alunos e escolas, incluindo visitas de estudo.' ),
					array( 'Programas Ocupacionais', 'Obrigatório nos Contratos Emprego-Inserção.' ),
				),
			),
			array(
				'Outros Seguros',
				array( 'engrenagem', 'caixa', 'portatil' ),
				array(
					array( 'Proteção Jurídica', 'Advogados, custos judiciais e fianças.' ),
					array( 'Perdas de Exploração', 'Prejuízos por paragem da atividade após um sinistro.' ),
					array( 'Avaria de Máquinas', 'Avarias internas, erros de manobra e efeitos da corrente elétrica.' ),
					array( 'Equipamento Eletrónico', 'Incêndio, inundação, furto e avarias internas.' ),
					array( 'Transporte de Mercadorias', 'Perdas ou danos dos bens durante o transporte.' ),
				),
			),
			array(
				'Benefícios e Soluções',
				array( 'pasta' ),
				array(
					array( 'Benefícios Colaboradores', 'Saúde mental, nutrição, casa e família e trabalho remoto.' ),
					array( 'Pacotes para Empresas', 'Os seguros do seu setor de atividade juntos num pacote.' ),
					array( 'Corporate e Multinacionais', 'Prevenção de risco e benefícios para negócios internacionais.' ),
				),
			),
		),
	),
);
?>
<!-- wp:html -->
<div class="al-seg">
	<header class="al-seg__topo">
		<a class="al-seg__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( $logo ); ?>" alt="ALES — página principal" width="815" height="678"></a>
		<span class="al-seg__nome">Seguros</span>
		<a class="al-btn" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener">WhatsApp</a>
		<a class="al-btn al-btn--claro" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular</a>
	</header>
	<main>
		<section class="al-heroi">
			<img class="al-marca" src="<?php echo esc_url( $logo ); ?>" alt="">
			<div class="al-heroi__texto">
				<h1>Seguros</h1>
				<p class="al-intro">Para saber mais sobre qualquer um deles, fale comigo pelo WhatsApp ou faça a simulação.</p>
				<p class="al-acoes">
					<a class="al-btn al-btn--claro" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular seguro</a>
					<a class="al-btn" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener">Falar pelo WhatsApp</a>
				</p>
			</div>
			<div class="al-heroi__cena al-orbita" aria-hidden="true">
				<img class="al-orbita__centro" src="<?php echo esc_url( $imagem . 'escudo.webp' ); ?>" alt="" width="720" height="720">
				<?php foreach ( array( 'carro', 'casa', 'saude', 'vida', 'animais', 'viagem', 'moto', 'poupanca' ) as $nome ) : ?>
				<img class="al-orbita__item" src="<?php echo esc_url( $imagem . $nome . '.webp' ); ?>" alt="" width="400" height="400">
				<?php endforeach; ?>
			</div>
		</section>

		<section class="al-lista" aria-labelledby="al-lista-titulo">
			<h2 id="al-lista-titulo">Que seguro procura?</h2>
			<div class="al-filtro" role="group" aria-label="Mostrar seguros">
				<button type="button" data-al-filtro="particulares" aria-pressed="true">Para si</button>
				<button type="button" data-al-filtro="empresas" aria-pressed="false">Para empresas</button>
			</div>
			<?php foreach ( $grupos as $id => $grupo ) : ?>
			<div data-al-grupo="<?php echo esc_attr( $id ); ?>">
				<h3 class="al-grupo__titulo"><?php echo esc_html( $grupo[0] ); ?></h3>
				<ul class="al-grelha">
					<?php
					foreach ( $grupo[1] as $cartao ) :
						list( $categoria, $icones, $seguros ) = $cartao;
						?>
					<li class="al-cartao">
						<div class="al-cartao__arte" aria-hidden="true">
							<?php foreach ( $icones as $n => $icone ) : ?>
							<img class="<?php echo 0 === $n ? 'al-cartao__icone' : 'al-cartao__extra'; ?>" src="<?php echo esc_url( $imagem . $icone . '.webp' ); ?>" alt="" width="400" height="400" loading="lazy" decoding="async">
							<?php endforeach; ?>
						</div>
						<h4><?php echo esc_html( $categoria ); ?></h4>
						<ul class="al-cartao__lista">
							<?php foreach ( $seguros as $seguro ) : ?>
							<li>
								<?php if ( '' !== $seguro[0] ) : ?>
								<strong><?php echo esc_html( $seguro[0] ); ?></strong>
								<?php endif; ?>
								<?php echo esc_html( $seguro[1] ); ?>
							</li>
							<?php endforeach; ?>
						</ul>
						<div class="al-cartao__acoes">
							<a href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular<span class="screen-reader-text">: <?php echo esc_html( $categoria ); ?></span></a>
							<a href="<?php echo esc_url( ales_whatsapp_url( 'Olá! Gostaria de mais informações sobre seguros: ' . $categoria . ' (' . $grupo[0] . ').' ) ); ?>" target="_blank" rel="noopener">WhatsApp<span class="screen-reader-text">: <?php echo esc_html( $categoria ); ?></span></a>
						</div>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endforeach; ?>
			<p class="al-nota">Informação resumida. Não dispensa a consulta da informação pré-contratual e contratual legalmente exigida.</p>
		</section>

		<section class="al-cta">
			<h2>Quer mais informações?</h2>
			<p class="al-acoes">
				<a class="al-btn al-btn--claro" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener">Falar pelo WhatsApp</a>
				<a class="al-btn" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular seguro</a>
			</p>
		</section>
	</main>
	<footer class="al-seg__rodape">
		<p><?php echo esc_html( ALES_MEDIADOR ); ?>, mediador de seguros · Registo ASF n.º
			<?php echo '' !== ALES_ASF ? esc_html( ALES_ASF ) : '<mark class="al-falta">falta preencher</mark>'; ?></p>
		<p>
			<a href="https://www.asf.com.pt/" target="_blank" rel="noreferrer noopener">ASF</a> ·
			<a href="https://www.livroreclamacoes.pt/" target="_blank" rel="noreferrer noopener">Livro de Reclamações</a> ·
			<a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Privacidade</a> ·
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">ALES</a>
		</p>
	</footer>
</div>
<!-- /wp:html -->
