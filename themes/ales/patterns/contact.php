<?php
/**
 * Title: Contato e pedido de orçamento
 * Slug: ales/contact
 * Categories: ales
 *
 * @package ales
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"ales-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull ales-section">
	<!-- wp:columns {"align":"wide","className":"ales-contact"} -->
	<div class="wp-block-columns alignwide ales-contact">
		<!-- wp:column {"width":"60%"} -->
		<div class="wp-block-column" style="flex-basis:60%">
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Pedido de orçamento</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"ales-muted"} -->
			<p class="ales-muted">Quanto mais detalhes, mais rápida a resposta. Os campos com * são obrigatórios.</p>
			<!-- /wp:paragraph -->

			<!-- wp:html -->
			<form class="ales-reserva" data-whatsapp="<?php echo esc_attr( ALES_WHATSAPP ); ?>" data-email="<?php echo esc_attr( ALES_EMAIL ); ?>">
				<p class="ales-campo"><label for="ales-nome">Nome *</label><input id="ales-nome" name="nome" type="text" autocomplete="name" required></p>
				<p class="ales-campo"><label for="ales-servico">Serviço *</label><select id="ales-servico" name="servico" required><option value="">Escolha…</option><option>Transfer de/para o aeroporto</option><option>City Tour</option><option>Private Driver (motorista por hora)</option><option>Outro</option></select></p>
				<p class="ales-campo"><label for="ales-data">Data</label><input id="ales-data" name="data" type="date"></p>
				<p class="ales-campo"><label for="ales-hora">Horário</label><input id="ales-hora" name="hora" type="time"></p>
				<p class="ales-campo"><label for="ales-partida">Local de partida</label><input id="ales-partida" name="partida" type="text" placeholder="Ex.: Aeroporto de Lisboa"></p>
				<p class="ales-campo"><label for="ales-destino">Destino</label><input id="ales-destino" name="destino" type="text" placeholder="Ex.: hotel, endereço ou cidade"></p>
				<p class="ales-campo"><label for="ales-passageiros">Passageiros</label><input id="ales-passageiros" name="passageiros" type="number" min="1" max="50" inputmode="numeric"></p>
				<p class="ales-campo"><label for="ales-malas">Malas</label><input id="ales-malas" name="malas" type="number" min="0" max="50" inputmode="numeric"></p>
				<p class="ales-campo ales-campo--largo"><label for="ales-mensagem">Observações</label><textarea id="ales-mensagem" name="mensagem" rows="4" placeholder="Número do voo, cadeirinha para criança, paradas…"></textarea></p>
				<p class="ales-reserva__acoes"><button type="submit" name="via" value="whatsapp">Enviar pelo WhatsApp</button><button type="submit" name="via" value="email" class="ales-btn-secundario">Enviar por e-mail</button></p>
				<p class="ales-reserva__nota">Os dados não ficam guardados no site: a mensagem abre no seu WhatsApp ou no seu e-mail, pronta para você enviar.</p>
			</form>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:group {"className":"ales-contact-card ales-dark","backgroundColor":"black","textColor":"white","layout":{"type":"default"}} -->
			<div class="wp-block-group ales-contact-card ales-dark has-white-color has-black-background-color has-text-color has-background">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Fale conosco</h3>
				<!-- /wp:heading -->

				<!-- wp:list {"className":"ales-contact-list"} -->
				<ul class="wp-block-list ales-contact-list">
					<!-- wp:list-item {"className":"ales-ci ales-ci--whatsapp"} -->
					<li class="ales-ci ales-ci--whatsapp"><strong>WhatsApp</strong><a href="<?php echo esc_url( ales_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( ALES_PHONE_DISPLAY ); ?></a></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item {"className":"ales-ci ales-ci--telefone"} -->
					<li class="ales-ci ales-ci--telefone"><strong>Telefone</strong><a href="<?php echo esc_url( ales_tel_url() ); ?>"><?php echo esc_html( ALES_PHONE_DISPLAY ); ?></a></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item {"className":"ales-ci ales-ci--email"} -->
					<li class="ales-ci ales-ci--email"><strong>E-mail</strong><a href="<?php echo esc_url( ales_mailto_url() ); ?>"><?php echo esc_html( ALES_EMAIL ); ?></a></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item {"className":"ales-ci ales-ci--instagram"} -->
					<li class="ales-ci ales-ci--instagram"><strong>Instagram</strong><a href="<?php echo esc_url( ALES_INSTAGRAM ); ?>" target="_blank" rel="noreferrer noopener">@alespersonalservice</a></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item {"className":"ales-ci ales-ci--facebook"} -->
					<li class="ales-ci ales-ci--facebook"><strong>Facebook</strong><a href="<?php echo esc_url( ALES_FACEBOOK ); ?>" target="_blank" rel="noreferrer noopener">Siga no Facebook</a></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
