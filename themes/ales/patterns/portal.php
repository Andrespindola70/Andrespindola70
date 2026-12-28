<?php
/**
 * Title: Página principal (ALES, AL3SD e Seguros)
 * Slug: ales/portal
 * Categories: ales
 * Inserter: no
 *
 * @package ales
 */

$logo   = get_theme_file_uri( 'assets/images/logo-ales-3d.svg' );
$imagem = get_theme_file_uri( 'assets/images/3d/' );
$portas = array(
	array( 'impressora', home_url( '/al3sd/' ), 'AL3SD', 'Impressão 3D' ),
	array( 'carro', home_url( '/transfer/' ), 'Transfers', 'Aeroportos, city tour e motorista' ),
	array( 'escudo', home_url( '/seguros/' ), 'Seguros', 'Para si e para o seu negócio' ),
);
?>
<!-- wp:html -->
<div class="al-portal">
	<img class="al-marca" src="<?php echo esc_url( $logo ); ?>" alt="">
	<a class="al-btn al-webmail" href="<?php echo esc_url( home_url( '/webmail/' ) ); ?>">
		<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm1 3.4V17h16V8.4l-8 5.4-8-5.4zm1.3-1.4 6.7 4.5L18.7 7H5.3z"/></svg>
		Webmail
	</a>
	<main class="al-portal__meio">
		<h1 class="screen-reader-text">ALES — transfers, impressão 3D e seguros</h1>
		<div class="al-logo">
			<canvas data-al-logo aria-hidden="true"></canvas>
			<img src="<?php echo esc_url( $logo ); ?>" alt="ALES" width="815" height="678">
		</div>
		<p class="al-lema">Facilitando sua vida.</p>
		<nav class="al-portas" aria-label="Escolha o que procura">
			<?php foreach ( $portas as $porta ) : ?>
			<a class="al-porta" href="<?php echo esc_url( $porta[1] ); ?>">
				<picture class="al-porta__cena">
					<source media="(prefers-reduced-motion: reduce)" srcset="<?php echo esc_url( $imagem . $porta[0] . '-botao.webp' ); ?>">
					<img src="<?php echo esc_url( $imagem . $porta[0] . '-anim.webp' ); ?>" alt="" width="520" height="360" decoding="async">
				</picture>
				<span class="al-porta__nome"><?php echo esc_html( $porta[2] ); ?></span>
				<span class="al-porta__sub"><?php echo esc_html( $porta[3] ); ?></span>
			</a>
			<?php endforeach; ?>
		</nav>
	</main>
	<footer class="al-portal__rodape">
		© <?php echo esc_html( wp_date( 'Y' ) ); ?> ALES ·
		<a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Privacidade</a> ·
		<a href="https://www.livroreclamacoes.pt/" target="_blank" rel="noreferrer noopener">Livro de Reclamações</a>
	</footer>
</div>
<!-- /wp:html -->
