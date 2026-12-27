/**
 * AL3SD — página inicial: a impressora do topo e o porta-chaves personalizável.
 */
( function () {
	var impressora = document.querySelector( '.al3sd-impressora' );
	if ( impressora ) {
		var estado = function ( nome ) {
			return impressora.querySelector( '[data-estado="' + nome + '"]' );
		};
		try {
			window.Cenas3D.impressora( impressora.querySelector( 'canvas' ), {
				pecas: JSON.parse( impressora.getAttribute( 'data-pecas' ) || '[]' ),
				aoEstado: function ( s ) {
					estado( 'fase' ).textContent = s.pronta ? 'Peça pronta' : 'A imprimir';
					estado( 'nome' ).textContent = s.nome;
					estado( 'material' ).textContent = s.material;
					estado( 'camada' ).textContent = 'Camada ' + s.camada + ' de ' + s.total;
					estado( 'barra' ).style.width = ( 100 * s.camada ) / s.total + '%';
				}
			} );
			impressora.classList.add( 'tem-3d' );
		} catch ( erro ) {
			// sem WebGL (ou o 3D não carregou) fica a ilustração.
		}
	}

	var atelier = document.querySelector( '.al3sd-atelier' );
	if ( ! atelier ) {
		return;
	}
	var texto = atelier.querySelector( 'input' );
	var escolha = { formato: 'moeda', cor: 'preto', letras: 'branco' };
	var peca = null;

	function botao( grupo ) {
		return atelier.querySelector( '[data-' + grupo + '="' + escolha[ grupo ] + '"]' );
	}

	function aplicar() {
		var formato = botao( 'formato' );
		var cor = botao( 'cor' );
		var letras = botao( 'letras' );
		atelier.querySelectorAll( 'button' ).forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', b === formato || b === cor || b === letras );
		} );
		atelier.querySelector( '[data-nome="cor"]' ).textContent = cor.getAttribute( 'aria-label' );
		atelier.querySelector( '[data-nome="letras"]' ).textContent = letras.getAttribute( 'aria-label' );
		var pedido = [
			'Olá! Gostaria de um orçamento para um porta-chaves personalizado.',
			'Texto: ' + texto.value,
			'Formato: ' + formato.textContent,
			'Cor da peça: ' + cor.getAttribute( 'aria-label' ),
			'Cor das letras: ' + letras.getAttribute( 'aria-label' )
		].join( '\n' );
		atelier.querySelector( '.al3sd-atelier__pedir' ).href = 'https://wa.me/' + atelier.getAttribute( 'data-whatsapp' ) +
			'?text=' + encodeURIComponent( pedido );
		if ( peca ) {
			peca.atualizar( {
				texto: texto.value,
				formato: escolha.formato,
				cor: cor.getAttribute( 'data-hex' ),
				corTexto: letras.getAttribute( 'data-hex' )
			} );
		}
	}

	atelier.addEventListener( 'click', function ( evento ) {
		var b = evento.target.closest( 'button' );
		if ( ! b ) {
			return;
		}
		var grupo = [ 'formato', 'cor', 'letras' ].filter( function ( g ) {
			return b.hasAttribute( 'data-' + g );
		} )[ 0 ];
		escolha[ grupo ] = b.getAttribute( 'data-' + grupo );
		// letras da mesma cor da peça não se leem: troca a outra.
		if ( escolha.cor === escolha.letras ) {
			var contraste = escolha.cor === 'branco' || escolha.cor === 'amarelo' ? 'preto' : 'branco';
			escolha[ grupo === 'letras' ? 'cor' : 'letras' ] = contraste;
		}
		aplicar();
	} );
	texto.addEventListener( 'input', aplicar );

	try {
		peca = window.Cenas3D.chaveiro( atelier.querySelector( 'canvas' ) );
	} catch ( erro ) {
		atelier.classList.add( 'sem-3d' ); // fica o formulário e o pedido.
	}
	aplicar();
}() );
