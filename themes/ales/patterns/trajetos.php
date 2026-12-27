<?php
/**
 * Title: Trajetos com mapa em 3D
 * Slug: ales/trajetos
 * Categories: ales
 *
 * Aeroportos e destinos: para tirar um destino, apague a linha. Para juntar um novo,
 * ponha também as coordenadas em LUGARES (assets/js/cenas3d.js).
 *
 * @package ales
 */

$ales_rotas  = array(
	'LIS' => array(
		'nome'     => 'Lisboa',
		'partida'  => 'Aeroporto de Lisboa',
		'destinos' => array(
			'sintra'   => 'Sintra',
			'cascais'  => 'Cascais',
			'obidos'   => 'Óbidos',
			'nazare'   => 'Nazaré',
			'fatima'   => 'Fátima',
			'evora'    => 'Évora',
			'comporta' => 'Comporta',
			'coimbra'  => 'Coimbra',
		),
	),
	'OPO' => array(
		'nome'     => 'Porto',
		'partida'  => 'Aeroporto do Porto',
		'destinos' => array(
			'porto'     => 'Centro do Porto',
			'braga'     => 'Braga',
			'guimaraes' => 'Guimarães',
			'aveiro'    => 'Aveiro',
			'coimbra'   => 'Coimbra',
			'douro'     => 'Douro (Pinhão)',
		),
	),
	'FAO' => array(
		'nome'     => 'Faro',
		'partida'  => 'Aeroporto de Faro',
		'destinos' => array(
			'albufeira' => 'Albufeira',
			'vilamoura' => 'Vilamoura',
			'lagos'     => 'Lagos',
		),
	),
);
$ales_pedido = 'Olá! Gostaria de um orçamento para o trajeto: ';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ales-section ales-dark ales-trajetos","textColor":"white","layout":{"type":"constrained"}} -->
<section id="trajetos" class="wp-block-group alignfull ales-section ales-dark ales-trajetos has-white-color has-text-color">
	<!-- wp:group {"align":"wide","className":"ales-section__head","layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide ales-section__head">
		<!-- wp:paragraph {"className":"ales-eyebrow"} -->
		<p class="ales-eyebrow">Trajetos</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading">Para onde vamos?</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ales-lead"} -->
		<p class="ales-lead">Escolha o aeroporto e o destino. O mapa mostra o trajeto e o pedido segue pronto para o WhatsApp.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<div class="alignwide ales-rotas" data-whatsapp="<?php echo esc_attr( ALES_WHATSAPP ); ?>" data-pedido="<?php echo esc_attr( $ales_pedido ); ?>">
		<div class="ales-rotas__painel">
			<div role="group" aria-labelledby="ales-rotas-aeroporto">
				<span class="ales-rotas__rotulo" id="ales-rotas-aeroporto">Aeroporto</span>
				<div class="ales-rotas__aeros">
					<?php foreach ( $ales_rotas as $ales_id => $ales_rota ) : ?>
					<button type="button" data-origem="<?php echo esc_attr( $ales_id ); ?>" data-partida="<?php echo esc_attr( $ales_rota['partida'] ); ?>" aria-pressed="<?php echo 'LIS' === $ales_id ? 'true' : 'false'; ?>"><?php echo esc_html( $ales_rota['nome'] ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
			<div role="group" aria-labelledby="ales-rotas-destino">
				<span class="ales-rotas__rotulo" id="ales-rotas-destino">Destino</span>
				<?php foreach ( $ales_rotas as $ales_id => $ales_rota ) : ?>
				<div class="ales-rotas__destinos" data-destinos="<?php echo esc_attr( $ales_id ); ?>"<?php echo 'LIS' === $ales_id ? '' : ' hidden'; ?>>
					<?php foreach ( $ales_rota['destinos'] as $ales_slug => $ales_nome ) : ?>
					<button type="button" data-destino="<?php echo esc_attr( $ales_slug ); ?>" aria-pressed="<?php echo 'obidos' === $ales_slug ? 'true' : 'false'; ?>"><?php echo esc_html( $ales_nome ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php endforeach; ?>
			</div>
			<div class="ales-rotas__resumo">
				<span class="ales-rotas__sobre">O seu trajeto</span>
				<p class="ales-rotas__titulo" aria-live="polite">Aeroporto de Lisboa → Óbidos</p>
				<p>Respondemos com o valor e todos os detalhes da viagem, sem compromisso.</p>
				<a class="ales-rotas__pedir" href="<?php echo esc_url( ales_whatsapp_url( $ales_pedido . 'Aeroporto de Lisboa → Óbidos.' ) ); ?>" target="_blank" rel="noreferrer noopener">Pedir orçamento pelo WhatsApp</a>
				<small>Outro destino? Conte-nos na mensagem.</small>
			</div>
		</div>
		<div class="ales-mapa">
			<canvas role="img" aria-label="Mapa de Portugal em 3D com o trajeto escolhido"></canvas>
			<?php foreach ( $ales_rotas as $ales_id => $ales_rota ) : ?>
			<span data-rotulo="<?php echo esc_attr( $ales_id ); ?>" aria-hidden="true"><?php echo esc_html( $ales_rota['nome'] ); ?></span>
			<?php endforeach; ?>
			<span data-rotulo="destino" aria-hidden="true">Óbidos</span>
			<span class="ales-mapa__dica" aria-hidden="true">Arraste para rodar o mapa</span>
		</div>
	</div>
	<!-- /wp:html -->
</section>
<!-- /wp:group -->
