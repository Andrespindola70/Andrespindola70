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
$grupos   = array(
	'particulares' => array(
		'Para si',
		array(
			array( 'carro', 'Automóvel', 'Responsabilidade civil obrigatória e, se quiser, danos próprios, roubo, vidros e assistência em viagem.' ),
			array( 'moto', 'Moto', 'Cobertura obrigatória para motos e scooters, com proteções extra para o condutor e o veículo.' ),
			array( 'classico', 'Clássicos', 'Para veículos de coleção: proteção a terceiros ou ao próprio veículo e assistência.' ),
			array( 'bicicleta', 'Bicicleta e Trotinete', 'Danos a terceiros, roubo e assistência, também para as elétricas.' ),
			array( 'casa', 'Casa', 'Habitação e recheio: incêndio, água, furto e responsabilidade civil da família.' ),
			array( 'condominio', 'Condomínio', 'Prédio e partes comuns, com o seguro de incêndio obrigatório.' ),
			array( 'saude', 'Saúde', 'Consultas, exames e internamento numa rede de prestadores privados.' ),
			array( 'vida', 'Vida', 'Apoio à família em caso de morte ou invalidez.' ),
			array( 'acidentes', 'Acidentes Pessoais', 'Indemnização e despesas de tratamento após um acidente.' ),
			array( 'trabalho', 'Acidentes de Trabalho', 'Para trabalhadores independentes e serviço doméstico.' ),
			array( 'animais', 'Cães e Gatos', 'Despesas veterinárias e responsabilidade civil.' ),
			array( 'viagem', 'Viagem', 'Despesas médicas, bagagem e assistência fora de casa.' ),
			array( 'barco', 'Embarcações de Recreio', 'Responsabilidade civil, danos na embarcação e assistência.' ),
			array( 'caca', 'Caça', 'Responsabilidade civil obrigatória do caçador, com opções para armas e cães.' ),
			array( 'poupanca', 'Poupança e PPR', 'Soluções de poupança e reforma.' ),
		),
	),
	'empresas'     => array(
		'Para empresas',
		array(
			array( 'trabalho', 'Acidentes de Trabalho', 'Obrigatório para quem tem colaboradores.' ),
			array( 'empresa', 'Multirriscos', 'Instalações, mercadorias, máquinas e mobiliário.' ),
			array( 'rc', 'Responsabilidade Civil', 'Danos causados a terceiros no exercício da atividade.' ),
			array( 'frota', 'Automóvel e Frotas', 'As viaturas da empresa, os condutores e os ocupantes.' ),
			array( 'saude', 'Saúde', 'Plano de saúde para os colaboradores.' ),
			array( 'grupo', 'Vida', 'Proteção para os colaboradores e as suas famílias.' ),
			array( 'caixa', 'Transporte de Mercadorias', 'Perdas, danos ou roubo dos bens transportados.' ),
			array( 'engrenagem', 'Avaria de Máquinas', 'Avarias internas, erros de operação e picos de corrente.' ),
			array( 'portatil', 'Equipamento Eletrónico', 'Computadores e outros equipamentos: incêndio, água, furto e avarias.' ),
			array( 'pasta', 'Pacotes por Setor', 'Soluções combinadas para atividades como restauração ou comércio.' ),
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
					<?php foreach ( $grupo[1] as $seguro ) : ?>
					<li class="al-cartao">
						<img class="al-cartao__icone" src="<?php echo esc_url( $imagem . $seguro[0] . '.webp' ); ?>" alt="" width="400" height="400" loading="lazy" decoding="async">
						<h4><?php echo esc_html( $seguro[1] ); ?></h4>
						<p><?php echo esc_html( $seguro[2] ); ?></p>
						<div class="al-cartao__acoes">
							<a href="<?php echo esc_url( $agente ); ?>" target="_blank" rel="noopener">Simular<span class="screen-reader-text">: <?php echo esc_html( $seguro[1] ); ?></span></a>
							<a href="<?php echo esc_url( ales_whatsapp_url( 'Olá! Gostaria de mais informações sobre o seguro: ' . $seguro[1] . ' (' . $grupo[0] . ').' ) ); ?>" target="_blank" rel="noopener">WhatsApp<span class="screen-reader-text">: <?php echo esc_html( $seguro[1] ); ?></span></a>
						</div>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endforeach; ?>
			<p class="al-nota">Informação resumida. Não dispensa a consulta da informação pré-contratual e contratual.</p>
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
