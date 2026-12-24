/**
 * ALES — pedido de orçamento.
 * Junta os campos do formulário numa mensagem e abre o WhatsApp (ou o e-mail) já com o texto.
 * Nada é enviado para o site.
 */
( function () {
	var form = document.querySelector( '.ales-reserva' );
	if ( ! form ) {
		return;
	}

	function valor( nome ) {
		var campo = form.elements[ nome ];
		return campo ? String( campo.value || '' ).trim() : '';
	}

	function mensagem() {
		var linhas = [ 'Olá! Gostaria de um orçamento.' ];
		var data = valor( 'data' );
		var hora = valor( 'hora' );
		var juntar = function ( rotulo, texto ) {
			if ( texto ) {
				linhas.push( rotulo + ': ' + texto );
			}
		};

		if ( /^\d{4}-\d{2}-\d{2}$/.test( data ) ) {
			data = data.split( '-' ).reverse().join( '/' );
		}

		juntar( 'Nome', valor( 'nome' ) );
		juntar( 'Serviço', valor( 'servico' ) );
		juntar( 'Data', [ data, hora ? 'às ' + hora : '' ].filter( Boolean ).join( ' ' ) );
		juntar( 'Partida', valor( 'partida' ) );
		juntar( 'Destino', valor( 'destino' ) );
		juntar( 'Passageiros', valor( 'passageiros' ) );
		juntar( 'Malas', valor( 'malas' ) );
		juntar( 'Observações', valor( 'mensagem' ) );
		return linhas.join( '\n' );
	}

	form.addEventListener( 'submit', function ( evento ) {
		evento.preventDefault();
		var via = evento.submitter && evento.submitter.value === 'email' ? 'email' : 'whatsapp';
		var texto = mensagem();

		if ( via === 'email' ) {
			window.location.href = 'mailto:' + form.dataset.email +
				'?subject=' + encodeURIComponent( 'Pedido de orçamento' ) +
				'&body=' + encodeURIComponent( texto );
			return;
		}

		var url = 'https://wa.me/' + form.dataset.whatsapp + '?text=' + encodeURIComponent( texto );
		var janela = window.open( url, '_blank' );
		if ( janela ) {
			janela.opener = null;
		} else {
			window.location.href = url; // o navegador bloqueou a nova aba: abre nesta.
		}
	} );
}() );
