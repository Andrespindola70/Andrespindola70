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
// imagem principal e, nos seguros, as que giram à volta do escudo.
$portas = array(
	array( array( 'impressora-botao' ), home_url( '/al3sd/' ), 'AL3SD', 'Impressão 3D' ),
	array( array( 'carro-botao' ), home_url( '/transfer/' ), 'Transfers', 'Aeroportos, city tour e motorista' ),
	array( array( 'escudo', 'carro', 'casa', 'vida' ), home_url( '/seguros/' ), 'Seguros', 'Para si e para o seu negócio' ),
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
				<span class="al-porta__cena" data-al-3d<?php echo count( $porta[0] ) > 1 ? ' data-al-orbita' : ''; ?>>
					<?php foreach ( $porta[0] as $nome ) : ?>
					<img src="<?php echo esc_url( ales_icone( $nome ) ); ?>" alt="" decoding="async">
					<?php endforeach; ?>
				</span>
				<span class="al-porta__nome"><?php echo esc_html( $porta[2] ); ?></span>
				<span class="al-porta__sub"><?php echo esc_html( $porta[3] ); ?></span>
			</a>
			<?php endforeach; ?>
		</nav>
	</main>
	<footer class="al-portal__rodape">
		<p class="al-livro"><a href="https://www.livroreclamacoes.pt/" target="_blank" rel="noreferrer noopener">Livro de Reclamações</a></p>
		© <?php echo esc_html( wp_date( 'Y' ) ); ?> ALES ·
		<a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Privacidade</a>
	</footer>
</div>
<!-- /wp:html -->
