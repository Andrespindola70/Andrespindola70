<?php
/**
 * Title: Página de seguros
 * Slug: ales/seguros
 * Categories: ales
 * Inserter: no
 *
 * Resumos escritos por nós (não copiados da seguradora) e sem o logótipo dela.
 *
 * @package ales
 */

$logo   = get_theme_file_uri( 'assets/images/logo-ales-3d.svg' );
$agente = ALES_SEGUROS_AGENTE;
$grupos = array(
	'particulares' => array(
		'Para si',
		array(
			array( 'carro', 'Automóvel', 'A responsabilidade civil obrigatória e, se quiser, danos próprios, roubo, vidros e assistência em viagem.' ),
			array( 'moto', 'Moto', 'Para motos e scooters: a cobertura obrigatória e proteções extra para o condutor e o veículo.' ),
			array( 'classico', 'Clássicos', 'Para automóveis e motos de coleção, com proteção a terceiros ou ao próprio veículo e assistência.' ),
			array( 'bicicleta', 'Bicicleta e Trotinete', 'Danos a terceiros, roubo e assistência, também para bicicletas e trotinetes elétricas.' ),
			array( 'casa', 'Casa', 'Protege a habitação e o recheio de incêndio, água, furto e outros imprevistos, com a responsabilidade civil da família.' ),
			array( 'condominio', 'Condomínio', 'Seguro do prédio e das partes comuns, com o incêndio obrigatório e a responsabilidade civil do edifício.' ),
			array( 'saude', 'Saúde', 'Consultas, exames e internamento numa rede de prestadores privados, com planos à medida.' ),
			array( 'vida', 'Vida', 'Apoio financeiro à família em caso de morte ou invalidez, muito usado no crédito à habitação.' ),
			array( 'acidentes', 'Acidentes Pessoais', 'Indemnização e despesas de tratamento após um acidente, no dia a dia ou no desporto.' ),
			array( 'trabalho', 'Acidentes de Trabalho', 'Obrigatório para trabalhadores independentes e para quem tem serviço doméstico.' ),
			array( 'animais', 'Cães e Gatos', 'Planos para cuidar do seu animal, com despesas veterinárias e responsabilidade civil.' ),
			array( 'viagem', 'Viagem', 'Despesas médicas, bagagem e assistência em férias ou em trabalho.' ),
			array( 'barco', 'Embarcações de Recreio', 'Responsabilidade civil, danos na embarcação e assistência para quem navega por lazer.' ),
			array( 'caca', 'Caça', 'A responsabilidade civil obrigatória do caçador, com opções para armas, cães e assistência.' ),
			array( 'poupanca', 'Poupança e PPR', 'Soluções de poupança e reforma para preparar o futuro, com possíveis benefícios fiscais.' ),
		),
	),
	'empresas'     => array(
		'Para empresas',
		array(
			array( 'trabalho', 'Acidentes de Trabalho', 'Obrigatório para quem tem colaboradores: tratamentos e indemnizações por acidentes no trabalho.' ),
			array( 'empresa', 'Multirriscos', 'Protege instalações, mercadorias, máquinas e mobiliário, incluindo riscos cibernéticos.' ),
			array( 'rc', 'Responsabilidade Civil', 'Danos causados a clientes ou a terceiros no exercício da atividade.' ),
			array( 'frota', 'Automóvel e Frotas', 'As viaturas da empresa protegidas, com os condutores e os ocupantes.' ),
			array( 'saude', 'Saúde', 'Um plano de saúde para a equipa: um benefício que os colaboradores valorizam.' ),
			array( 'grupo', 'Vida', 'Proteção financeira para os colaboradores e as suas famílias.' ),
			array( 'caixa', 'Transporte de Mercadorias', 'Os bens transportados por estrada protegidos contra perdas, danos ou roubo.' ),
			array( 'engrenagem', 'Avaria de Máquinas', 'Avarias internas das máquinas, por erro de operação, picos de corrente ou defeito.' ),
			array( 'portatil', 'Equipamento Eletrónico', 'Computadores e outros equipamentos contra incêndio, inundação, furto e avarias.' ),
			array( 'pasta', 'Pacotes por Setor', 'Soluções já combinadas para atividades como cafés, restauração ou comércio.' ),
		),
	),
);
?>
<!-- wp:html -->
<div class="al-seg">
	<header class="al-seg__topo">
		<a class="al-seg__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( $logo ); ?>" alt="ALES — página principal" width="815" height="678"></a>
		<span class="al-seg__nome">Seguros</span>
		<a class="al-btn al-btn--claro" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular</a>
	</header>
	<main>
		<section class="al-heroi">
			<img class="al-marca" src="<?php echo esc_url( $logo ); ?>" alt="">
			<div class="al-heroi__texto">
				<p class="al-sobre">Generali Tranquilidade</p>
				<h1>Seguros para o que mais importa</h1>
				<p class="al-intro">Para si, para a sua família e para o seu negócio, com o acompanhamento de <?php echo esc_html( ALES_MEDIADOR ); ?>, agente de seguros.</p>
				<p class="al-acoes">
					<a class="al-btn al-btn--claro" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular seguro</a>
					<a class="al-btn" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Falar com o agente</a>
				</p>
			</div>
			<div class="al-heroi__cena"><canvas data-al-seguros aria-hidden="true"></canvas></div>
		</section>

		<section class="al-lista" aria-labelledby="al-lista-titulo">
			<h2 id="al-lista-titulo">Todos os seguros</h2>
			<div class="al-filtro" role="group" aria-label="Mostrar seguros">
				<button type="button" data-al-filtro="particulares" aria-pressed="true">Para si</button>
				<button type="button" data-al-filtro="empresas" aria-pressed="false">Para empresas</button>
			</div>
			<?php foreach ( $grupos as $id => $grupo ) : ?>
			<div data-al-grupo="<?php echo esc_attr( $id ); ?>">
				<h3 class="al-grupo__titulo"><?php echo esc_html( $grupo[0] ); ?></h3>
				<ul class="al-grelha">
					<?php foreach ( $grupo[1] as $seguro ) : ?>
					<li class="al-cartao">
						<canvas class="al-cartao__icone" data-icone="<?php echo esc_attr( $seguro[0] ); ?>" aria-hidden="true"></canvas>
						<h4><?php echo esc_html( $seguro[1] ); ?></h4>
						<p><?php echo esc_html( $seguro[2] ); ?></p>
						<a href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular<span class="screen-reader-text">: <?php echo esc_html( $seguro[1] ); ?></span></a>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endforeach; ?>
			<p class="al-nota">Resumos informativos. Coberturas, exclusões e preços dependem do plano escolhido e das condições da apólice.</p>
		</section>

		<section class="al-cta">
			<h2>Quer algo mais detalhado?</h2>
			<p>Conte o que precisa e receba uma proposta explicada, sem compromisso.</p>
			<p class="al-acoes">
				<a class="al-btn al-btn--claro" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Entrar em contacto</a>
				<a class="al-btn" href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular seguro</a>
			</p>
		</section>
	</main>
	<footer class="al-seg__rodape">
		<p>Informação resumida e de natureza publicitária. Não dispensa a consulta da informação pré-contratual e contratual legalmente exigida.</p>
		<p>Seguros da Generali Seguros, S.A. (Generali Tranquilidade). Mediador: <?php echo esc_html( ALES_MEDIADOR ); ?>, agente de seguros inscrito na ASF com o n.º
			<?php echo '' !== ALES_ASF ? esc_html( ALES_ASF ) : '<mark class="al-falta">falta preencher</mark>'; ?>.</p>
		<p>
			<a href="https://www.asf.com.pt/" target="_blank" rel="noreferrer noopener">ASF</a> ·
			<a href="https://www.livroreclamacoes.pt/" target="_blank" rel="noreferrer noopener">Livro de Reclamações</a> ·
			<a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Privacidade</a> ·
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">ALES</a>
		</p>
	</footer>
</div>
<!-- /wp:html -->
