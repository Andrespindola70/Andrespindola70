<?php
/**
 * ALES Personal Service — funções do tema.
 *
 * Os contatos usados no site inteiro ficam aqui, num lugar só.
 * Para trocar o WhatsApp, o e-mail ou as redes sociais, altere as constantes abaixo.
 *
 * @package ales
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Número do WhatsApp só com dígitos, com o código do país. */
if ( ! defined( 'ALES_WHATSAPP' ) ) {
	define( 'ALES_WHATSAPP', '351924786464' );
}

/** Número de telefone como aparece no site. */
if ( ! defined( 'ALES_PHONE_DISPLAY' ) ) {
	define( 'ALES_PHONE_DISPLAY', '+351 924 786 464' );
}

/** E-mail de contato. */
if ( ! defined( 'ALES_EMAIL' ) ) {
	define( 'ALES_EMAIL', 'contato@espindola.biz' );
}

/** Instagram. */
if ( ! defined( 'ALES_INSTAGRAM' ) ) {
	define( 'ALES_INSTAGRAM', 'https://www.instagram.com/alespersonalservice/' );
}

/** Facebook. */
if ( ! defined( 'ALES_FACEBOOK' ) ) {
	define( 'ALES_FACEBOOK', 'https://www.facebook.com/andreluiz.espindola' );
}

/** Foto original do Tesla na biblioteca de mídia (caminho dentro de wp-content/uploads). */
if ( ! defined( 'ALES_FOTO_CARRO' ) ) {
	define( 'ALES_FOTO_CARRO', '2024/07/20190824_173625000_iOS.png' );
}

/** Página do agente de seguros (simular e pedir contacto). */
if ( ! defined( 'ALES_SEGUROS_AGENTE' ) ) {
	define( 'ALES_SEGUROS_AGENTE', 'https://agentes.tranquilidade.pt/viseu/generali-tranquilidade-agente-andre-espindola' );
}

/** Nome do mediador de seguros, como está registado. */
if ( ! defined( 'ALES_MEDIADOR' ) ) {
	define( 'ALES_MEDIADOR', 'André Espíndola' );
}

/** Número do mediador na ASF (obrigatório antes de publicar a página de seguros). */
if ( ! defined( 'ALES_ASF' ) ) {
	define( 'ALES_ASF', '' );
}

/**
 * Link do WhatsApp com mensagem pronta.
 *
 * @param string $message Mensagem inicial.
 * @return string
 */
function ales_whatsapp_url( $message = '' ) {
	if ( '' === $message ) {
		$message = 'Olá! Gostaria de fazer uma reserva com a ALES.';
	}
	return 'https://wa.me/' . ALES_WHATSAPP . '?text=' . rawurlencode( $message );
}

/**
 * Link de e-mail com assunto pronto.
 *
 * @param string $subject Assunto.
 * @return string
 */
function ales_mailto_url( $subject = 'Pedido de orçamento' ) {
	return 'mailto:' . ALES_EMAIL . '?subject=' . rawurlencode( $subject );
}

/**
 * Link de telefone (com o "+" para funcionar em qualquer celular).
 *
 * @return string
 */
function ales_tel_url() {
	return 'tel:+' . ALES_WHATSAPP;
}

/**
 * Endereço de um ficheiro da biblioteca de mídia (wp-content/uploads).
 *
 * @param string $relativo Caminho dentro de uploads, ex.: 2024/03/foto.jpg.
 * @return string
 */
function ales_upload_url( $relativo ) {
	$up = wp_get_upload_dir();
	// o WordPress dá este endereço com o "http" guardado nas definições; segue o da página.
	return set_url_scheme( trailingslashit( $up['baseurl'] ) . ltrim( $relativo, '/' ) );
}

/**
 * Foto do Tesla preparada para fundo escuro.
 * Na primeira visita cria a versão sem o brilho branco da sombra (inc/foto-carro.php);
 * se o servidor não conseguir, usa a foto original.
 *
 * @return array{url:string,width:int,height:int}
 */
function ales_foto_carro() {
	static $foto = null;
	if ( null !== $foto ) {
		return $foto;
	}
	$up      = wp_get_upload_dir();
	$base    = trailingslashit( $up['basedir'] ) . 'ales/tesla-branco-escuro-2'; // -2: versão com a sombra do chão corrigida.
	$feito   = '';
	foreach ( array( 'webp', 'png' ) as $ext ) {
		if ( file_exists( $base . '.' . $ext ) ) {
			$feito = $base . '.' . $ext;
			break;
		}
	}
	$origem = trailingslashit( $up['basedir'] ) . ALES_FOTO_CARRO;
	if ( ! $feito && file_exists( $origem ) && ! get_transient( 'ales_foto_carro_tentativa' ) ) {
		set_transient( 'ales_foto_carro_tentativa', 1, HOUR_IN_SECONDS );
		require_once get_theme_file_path( 'inc/foto-carro.php' );
		$feito = (string) ales_processar_foto_carro( $origem, $base );
	}
	$ficheiro = $feito ? $feito : $origem;
	$medidas  = file_exists( $ficheiro ) ? @getimagesize( $ficheiro ) : false; // phpcs:ignore WordPress.PHP.NoSilencedErrors
	$foto     = array(
		'url'    => $feito ? ales_upload_url( 'ales/' . basename( $feito ) ) : ales_upload_url( ALES_FOTO_CARRO ),
		'width'  => $medidas ? (int) $medidas[0] : 747,
		'height' => $medidas ? (int) $medidas[1] : 423,
	);
	return $foto;
}

/**
 * Imagem de um ícone em 3D: a fotografia que estiver em wp-content/uploads/ales-icones/ (as
 * fotografias não se guardam no Git), senão, para o carro, a do Tesla que o site já tem e,
 * para o resto, a imagem do tema.
 */
function ales_icone( $nome ) {
	$up   = wp_get_upload_dir();
	$foto = '/ales-icones/' . $nome . '.webp';
	if ( file_exists( $up['basedir'] . $foto ) ) {
		return ales_upload_url( $foto );
	}
	if ( 'carro' === $nome || 'carro-botao' === $nome ) {
		if ( file_exists( trailingslashit( $up['basedir'] ) . ALES_FOTO_CARRO ) ) {
			$carro = ales_foto_carro();
			return $carro['url'];
		}
	}
	return get_theme_file_uri( 'assets/images/3d/' . $nome . '.webp' );
}

/**
 * Descrição curta de cada página (Google e prévias do WhatsApp).
 *
 * @return string
 */
function ales_meta_description() {
	$textos = array(
		'servicos'  => 'Transfers nos aeroportos de Portugal, city tours personalizados e motorista particular por hora. Conheça os serviços da ALES Personal Service.',
		'sobre-nos' => 'Desde 2021, a ALES Personal Service torna as viagens em Portugal mais simples, confortáveis e seguras. Conheça a nossa história e os nossos valores.',
		'contatos'  => 'Fale com a ALES Personal Service pelo WhatsApp, telefone ou e-mail e peça o orçamento do seu transfer, city tour ou motorista particular.',
	);
	$texto = 'Transfers nos aeroportos, city tours e motorista particular em Portugal, com conforto, segurança e atendimento personalizado. Reserve pelo WhatsApp.';
	if ( is_front_page() ) {
		$texto = 'ALES: transfers em Portugal, impressão 3D (AL3SD) e seguros para particulares e empresas.';
	} elseif ( is_page( 'seguros' ) ) {
		$texto = 'Seguros para particulares e empresas. Fale pelo WhatsApp ou faça a sua simulação.';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $textos[ $slug ] ) ) {
			$texto = $textos[ $slug ];
		}
	}
	return apply_filters( 'ales_meta_description', $texto );
}

add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'style.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$versao = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'ales-style', get_stylesheet_uri(), array(), $versao );
		$adiar = array( 'in_footer' => true, 'strategy' => 'defer' );
		if ( is_front_page() || is_page( 'seguros' ) ) {
			wp_enqueue_style( 'ales-portal', get_theme_file_uri( 'assets/css/portal.css' ), array( 'ales-style' ), $versao );
			wp_enqueue_script( 'ales-three', get_theme_file_uri( 'assets/js/three.min.js' ), array(), '147', $adiar );
			wp_enqueue_script( 'ales-portal', get_theme_file_uri( 'assets/js/portal.js' ), array( 'ales-three' ), $versao, $adiar );
			wp_enqueue_script( 'ales-icones3d', get_theme_file_uri( 'assets/js/icones3d.js' ), array( 'ales-three' ), $versao, $adiar );
		}
		if ( is_page( 'transfer' ) ) {
			wp_enqueue_script( 'ales-three', get_theme_file_uri( 'assets/js/three.min.js' ), array(), '147', $adiar );
			wp_enqueue_script( 'ales-cenas3d', get_theme_file_uri( 'assets/js/cenas3d.js' ), array( 'ales-three' ), $versao, $adiar );
			wp_enqueue_script( 'ales-trajetos', get_theme_file_uri( 'assets/js/trajetos.js' ), array( 'ales-cenas3d' ), $versao, $adiar );
		}
		if ( is_page( 'contatos' ) ) {
			wp_enqueue_script( 'ales-reserva', get_theme_file_uri( 'assets/js/reserva.js' ), array(), $versao, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category( 'ales', array( 'label' => 'ALES' ) );

		// Ano do copyright sempre atualizado (o rodapé usa esta fonte de dados).
		if ( function_exists( 'register_block_bindings_source' ) ) {
			register_block_bindings_source(
				'ales/copyright',
				array(
					'label'              => 'Copyright com o ano atual',
					'get_value_callback' => function () {
						return sprintf( '© %s ALES Personal Service. Todos os direitos reservados.', wp_date( 'Y' ) );
					},
				)
			);
		}
	}
);

/**
 * Carrega a fonte antes de tudo (evita o texto "saltar" ao abrir a página).
 */
add_action(
	'wp_head',
	function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/manrope-latin-wght-normal.woff2' ) )
		);
	},
	2
);

/**
 * Descrição e prévia para Google, redes sociais e WhatsApp.
 * Fica de fora se um plugin de SEO (Yoast, Rank Math, SEOPress, AIOSEO) estiver ativo.
 */
add_action(
	'wp_head',
	function () {
		$seo_plugin = defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
		if ( $seo_plugin || is_404() || is_search() ) {
			return;
		}
		$description = ales_meta_description();
		$title       = is_front_page() ? 'ALES — Transfers, impressão 3D e seguros' : wp_get_document_title();
		$url         = is_singular() ? get_permalink() : home_url( '/' );
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:type" content="website">' . "\n" );
		printf( '<meta property="og:locale" content="pt_BR">' . "\n" );
		printf( '<meta property="og:site_name" content="ALES Personal Service">' . "\n" );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/images/og-image.png' ) ) );
		printf( '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n" );
		printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
		printf( '<meta name="theme-color" content="#0A0A0B">' . "\n" );
	},
	1
);

/**
 * Cria as páginas /transfer e /seguros quando o tema é atualizado (sem entrar no wp-admin).
 */
add_action(
	'init',
	function () {
		if ( '1' === get_option( 'ales_paginas_novas' ) ) {
			return;
		}
		foreach ( array( 'transfer' => 'Transfers', 'seguros' => 'Seguros' ) as $slug => $titulo ) {
			if ( ! get_page_by_path( $slug ) ) {
				wp_insert_post(
					array(
						'post_type'   => 'page',
						'post_status' => 'publish',
						'post_name'   => $slug,
						'post_title'  => $titulo,
					)
				);
			}
		}
		update_option( 'ales_paginas_novas', '1' );
	},
	20
);

/** Fundo escuro na página principal e na de seguros. */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_front_page() || is_page( 'seguros' ) ) {
			$classes[] = 'al-escuro';
		}
		return $classes;
	}
);

/**
 * Botão flutuante do WhatsApp dos transfers (fica de fora da página principal e da de seguros).
 * Para remover: add_filter( 'ales_show_whatsapp_button', '__return_false' );
 */
add_action(
	'wp_footer',
	function () {
		if ( ! apply_filters( 'ales_show_whatsapp_button', ! is_front_page() && ! is_page( 'seguros' ) ) ) {
			return;
		}
		printf(
			'<a class="ales-wa-float" href="%s" target="_blank" rel="noreferrer noopener" aria-label="%s"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="%s"/></svg></a>' . "\n",
			esc_url( ales_whatsapp_url() ),
			esc_attr__( 'Falar com a ALES pelo WhatsApp', 'ales' ),
			'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z'
		);
	}
);
