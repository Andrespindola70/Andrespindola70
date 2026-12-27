/**
 * ALES — página inicial: profundidade no Tesla e trajetos.
 * Os botões montam o pedido para o WhatsApp e movem o mapa em 3D.
 */
( function () {
	var palco = document.querySelector( '.ales-palco' );
	if ( palco && window.Cenas3D ) {
		window.Cenas3D.inclinar( palco, palco.querySelector( '.ales-palco__camadas' ), palco.querySelector( '.ales-palco__chao' ) );
	}

	var caixa = document.querySelector( '.ales-rotas' );
	if ( ! caixa ) {
		return;
	}
	var mapa = null;
	var rotulos = {};
	caixa.querySelectorAll( '[data-rotulo]' ).forEach( function ( el ) {
		rotulos[ el.getAttribute( 'data-rotulo' ) ] = el;
	} );

	function escolher( botao ) {
		var grupo = botao.parentElement;
		var origem = grupo.getAttribute( 'data-destinos' );
		var partida = '';
		caixa.querySelectorAll( '[data-origem]' ).forEach( function ( b ) {
			var ativo = b.getAttribute( 'data-origem' ) === origem;
			b.setAttribute( 'aria-pressed', ativo );
			if ( ativo ) {
				partida = b.getAttribute( 'data-partida' );
			}
		} );
		caixa.querySelectorAll( '[data-destinos]' ).forEach( function ( g ) {
			g.hidden = g !== grupo;
		} );
		caixa.querySelectorAll( '[data-destino]' ).forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', b === botao );
		} );

		var trajeto = partida + ' → ' + botao.textContent;
		caixa.querySelector( '.ales-rotas__titulo' ).textContent = trajeto;
		caixa.querySelector( '.ales-rotas__pedir' ).href = 'https://wa.me/' + caixa.getAttribute( 'data-whatsapp' ) +
			'?text=' + encodeURIComponent( caixa.getAttribute( 'data-pedido' ) + trajeto + '.' );
		rotulos.destino.textContent = botao.textContent;
		if ( mapa ) {
			mapa.tracar( origem, botao.getAttribute( 'data-destino' ) );
		}
	}

	caixa.addEventListener( 'click', function ( evento ) {
		var botao = evento.target.closest( 'button' );
		if ( ! botao ) {
			return;
		}
		var aeroporto = botao.getAttribute( 'data-origem' );
		escolher( aeroporto ? caixa.querySelector( '[data-destinos="' + aeroporto + '"] button' ) : botao );
	} );

	try {
		mapa = window.Cenas3D.mapa( caixa.querySelector( 'canvas' ), {
			origem: 'LIS',
			destino: 'obidos',
			rotulos: function () {
				return rotulos;
			}
		} );
	} catch ( erro ) {
		caixa.classList.add( 'sem-3d' ); // sem WebGL (ou o 3D não carregou): ficam os botões e o pedido.
	}
}() );
