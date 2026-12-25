<?php
/**
 * Cópia de segurança de uso único dos sites que estão em public_html.
 *
 * O backup_sites.py envia este ficheiro por FTP com um nome e um código aleatórios,
 * chama-o por HTTPS e apaga-o no fim. Sem o código responde 404, e apaga-se
 * sozinho se alguém lhe tocar mais de 2 horas depois de enviado.
 *
 * Pedidos (?a=): info, bd (&d=pasta da instalação), zip (&p=site|uploads),
 * baixar (&p=site|uploads), limpar.
 */

ini_set( 'display_errors', '0' );

$codigo = '__TOKEN__';
$raiz   = __DIR__;
$marca  = 'bkp-' . substr( hash( 'sha256', $codigo ), 0, 16 );

header( 'Cache-Control: no-store' );
header( 'X-LiteSpeed-Cache-Control: no-cache' );
header( 'X-Robots-Tag: noindex' );

function pasta_temporaria( $raiz ) {
	$t = rtrim( sys_get_temp_dir(), '/' );
	if ( $t && is_writable( $t ) && strpos( realpath( $t ) . '/', realpath( $raiz ) . '/' ) !== 0 ) {
		return $t;
	}
	$t = dirname( $raiz ) . '/.backup-temp';
	if ( ! is_dir( $t ) ) {
		@mkdir( $t, 0700 );
	}
	return $t;
}

function limpar( $raiz, $marca ) {
	foreach ( glob( pasta_temporaria( $raiz ) . '/' . $marca . '-*' ) ?: array() as $f ) {
		@unlink( $f );
	}
	@rmdir( dirname( $raiz ) . '/.backup-temp' );
}

function responder( $dados, $estado = 200 ) {
	http_response_code( $estado );
	header( 'Content-Type: application/json; charset=utf-8' );
	echo json_encode( $dados );
	exit;
}

if ( time() - (int) @filemtime( __FILE__ ) > 7200 ) {
	limpar( $raiz, $marca );
	@unlink( __FILE__ );
	http_response_code( 404 );
	exit;
}
if ( $codigo === '__TOK' . 'EN__' || ! isset( $_SERVER['HTTP_X_CODIGO'] ) || ! hash_equals( $codigo, (string) $_SERVER['HTTP_X_CODIGO'] ) ) {
	http_response_code( 404 );
	exit;
}

@set_time_limit( 0 );
@ignore_user_abort( true );

/** Pastas com WordPress: '' é a principal. */
function instalacoes( $raiz ) {
	$r = array();
	if ( is_file( $raiz . '/wp-load.php' ) ) {
		$r[] = '';
	}
	foreach ( glob( $raiz . '/*', GLOB_ONLYDIR ) ?: array() as $d ) {
		if ( is_file( $d . '/wp-load.php' ) && is_file( $d . '/wp-config.php' ) ) {
			$r[] = basename( $d );
		}
	}
	return $r;
}

/** Ficheiros e pastas de uma parte: 'uploads' (imagens e anexos) ou 'site' (todo o resto). */
function percorrer( $raiz, $parte ) {
	$filtro = function ( $item ) use ( $raiz, $parte ) {
		$rel = substr( $item->getPathname(), strlen( $raiz ) + 1 );
		if ( $item->isLink() ) {
			// Os atalhos não se seguem, mas ficam anotados para aparecerem no aviso.
			if ( (bool) preg_match( '~(^|/)wp-content/uploads(/|$)~', $rel ) === ( 'uploads' === $parte ) ) {
				$GLOBALS['atalhos'][ $rel ] = true;
			}
			return false;
		}
		if ( preg_match( '~(^|/)wp-content/(cache|litespeed|upgrade|upgrade-temp-backup)$~', $rel ) ) {
			return false; // cache e temporários
		}
		if ( preg_match( '~^(backup|extrair)-[^/]*\.php$|^[^/]*-pacote-[^/]*\.zip$~', $rel ) ) {
			return false; // ficheiros de uso único
		}
		return true;
	};
	$it = new RecursiveIteratorIterator(
		new RecursiveCallbackFilterIterator( new RecursiveDirectoryIterator( $raiz, FilesystemIterator::SKIP_DOTS ), $filtro ),
		RecursiveIteratorIterator::SELF_FIRST,
		RecursiveIteratorIterator::CATCH_GET_CHILD
	);
	foreach ( $it as $caminho => $item ) {
		$rel    = substr( $caminho, strlen( $raiz ) + 1 );
		$upload = (bool) preg_match( '~(^|/)wp-content/uploads(/|$)~', $rel );
		if ( $upload === ( 'uploads' === $parte ) ) {
			yield $rel => $item;
		}
	}
}

$acao = isset( $_GET['a'] ) ? (string) $_GET['a'] : '';
$tmp  = pasta_temporaria( $raiz );

if ( 'info' === $acao ) {
	$partes = array();
	foreach ( array( 'site', 'uploads' ) as $parte ) {
		$n = 0;
		$b = 0;
		foreach ( percorrer( $raiz, $parte ) as $item ) {
			if ( $item->isFile() ) {
				++$n;
				$b += $item->getSize();
			}
		}
		$partes[ $parte ] = array( 'ficheiros' => $n, 'bytes' => $b );
	}
	responder(
		array(
			'ok'          => class_exists( 'ZipArchive' ) && function_exists( 'deflate_init' ) && function_exists( 'mysqli_connect' ),
			'php'         => PHP_VERSION,
			'instalacoes' => instalacoes( $raiz ),
			'partes'      => $partes,
			'livre'       => (float) @disk_free_space( $tmp ),
		)
	);
}

if ( 'limpar' === $acao ) {
	limpar( $raiz, $marca );
	@unlink( __FILE__ );
	responder( array( 'ok' => ! is_file( __FILE__ ) ) );
}

if ( 'zip' === $acao || 'baixar' === $acao ) {
	$parte = isset( $_GET['p'] ) && 'uploads' === $_GET['p'] ? 'uploads' : 'site';
	$alvo  = $tmp . '/' . $marca . '-' . $parte . '.zip';

	if ( 'baixar' === $acao ) {
		if ( ! is_file( $alvo ) ) {
			responder( array( 'ok' => false, 'erro' => 'o pacote nao existe' ), 500 );
		}
		while ( ob_get_level() ) {
			ob_end_clean();
		}
		header( 'Content-Type: application/zip' );
		header( 'Content-Length: ' . filesize( $alvo ) );
		readfile( $alvo );
		@unlink( $alvo );
		exit;
	}

	$z = new ZipArchive();
	if ( true !== $z->open( $alvo, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		responder( array( 'ok' => false, 'erro' => 'nao consegui criar o pacote' ), 500 );
	}
	$n                  = 0;
	$falhas             = array();
	$GLOBALS['atalhos'] = array();
	foreach ( percorrer( $raiz, $parte ) as $rel => $item ) {
		if ( $item->isDir() ) {
			$z->addEmptyDir( $rel );
		} elseif ( $item->isReadable() ) {
			$z->addFile( $item->getPathname(), $rel );
			if ( preg_match( '/\.(jpe?g|png|gif|webp|avif|mp4|zip|gz|woff2?|pdf)$/i', $rel ) ) {
				$z->setCompressionName( $rel, ZipArchive::CM_STORE );
			}
			++$n;
		} else {
			$falhas[] = $rel;
		}
	}
	foreach ( array_keys( $GLOBALS['atalhos'] ) as $rel ) {
		$falhas[] = $rel . ' (é um atalho)';
	}
	if ( 0 === $z->numFiles ) {
		$z->addFromString( 'vazio.txt', '' );
	}
	if ( ! $z->close() ) {
		responder( array( 'ok' => false, 'erro' => 'o pacote nao fechou' ), 500 );
	}
	responder( array( 'ok' => true, 'ficheiros' => $n, 'falhas' => $falhas, 'bytes' => filesize( $alvo ), 'sha256' => hash_file( 'sha256', $alvo ) ) );
}

if ( 'bd' === $acao ) {
	$dir = isset( $_GET['d'] ) ? (string) $_GET['d'] : '';
	if ( ! in_array( $dir, instalacoes( $raiz ), true ) ) {
		responder( array( 'ok' => false, 'erro' => 'instalacao desconhecida' ), 404 );
	}

	// SHORTINIT: liga à base de dados sem carregar temas nem plugins.
	define( 'SHORTINIT', true );
	ob_start();
	require $raiz . ( '' === $dir ? '' : '/' . $dir ) . '/wp-load.php';
	ob_end_clean();
	ini_set( 'display_errors', '0' );

	global $wpdb;
	$db = isset( $wpdb->dbh ) ? $wpdb->dbh : null;
	if ( ! $db instanceof mysqli ) {
		responder( array( 'ok' => false, 'erro' => 'sem ligacao a base de dados' ), 500 );
	}
	mysqli_report( MYSQLI_REPORT_OFF );

	ini_set( 'zlib.output_compression', '0' );
	while ( ob_get_level() ) {
		ob_end_clean();
	}
	header( 'Content-Type: application/gzip' );
	$gz      = deflate_init( ZLIB_ENCODING_GZIP, array( 'level' => 6 ) );
	$escreve = function ( $s ) use ( $gz ) {
		echo deflate_add( $gz, $s, ZLIB_NO_FLUSH );
	};
	$parar = function ( $motivo ) use ( $gz, $escreve ) {
		$escreve( "\n-- ERRO: " . str_replace( "\n", ' ', $motivo ) . "\n" );
		echo deflate_add( $gz, '', ZLIB_FINISH );
		exit;
	};

	$numericos = array( MYSQLI_TYPE_TINY, MYSQLI_TYPE_SHORT, MYSQLI_TYPE_LONG, MYSQLI_TYPE_FLOAT, MYSQLI_TYPE_DOUBLE, MYSQLI_TYPE_LONGLONG, MYSQLI_TYPE_INT24, MYSQLI_TYPE_DECIMAL, MYSQLI_TYPE_NEWDECIMAL, MYSQLI_TYPE_YEAR, MYSQLI_TYPE_BIT );

	$lista = $db->query( 'SHOW FULL TABLES' );
	if ( ! $lista ) {
		$parar( $db->error );
	}
	$tabelas = array();
	$vistas  = array();
	while ( $l = $lista->fetch_row() ) {
		if ( 'VIEW' === $l[1] ) {
			$vistas[] = $l[0];
		} else {
			$tabelas[] = $l[0];
		}
	}

	$escreve( '-- Cópia de ' . ( '' === $dir ? 'principal' : $dir ) . ' em ' . gmdate( 'c' ) . "\n" );
	$escreve( "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n" );
	$linhas = 0;
	foreach ( $tabelas as $t ) {
		$nome = '`' . str_replace( '`', '``', $t ) . '`';
		$def  = $db->query( "SHOW CREATE TABLE $nome" );
		if ( ! $def ) {
			$parar( $db->error );
		}
		$escreve( "\nDROP TABLE IF EXISTS $nome;\n" . $def->fetch_row()[1] . ";\n" );

		$res = $db->query( "SELECT * FROM $nome", MYSQLI_USE_RESULT );
		if ( ! $res ) {
			$parar( $db->error );
		}
		$campos = $res->fetch_fields();
		$bloco  = '';
		while ( $l = $res->fetch_row() ) {
			$v = array();
			foreach ( $l as $i => $x ) {
				if ( null === $x ) {
					$v[] = 'NULL';
				} elseif ( in_array( $campos[ $i ]->type, $numericos, true ) && is_numeric( $x ) ) {
					$v[] = $x;
				} elseif ( '' !== $x && ! preg_match( '//u', $x ) ) {
					$v[] = '0x' . bin2hex( $x );
				} else {
					$v[] = "'" . $db->real_escape_string( $x ) . "'";
				}
			}
			$bloco .= ( '' === $bloco ? "INSERT INTO $nome VALUES\n" : ",\n" ) . '(' . implode( ',', $v ) . ')';
			++$linhas;
			if ( strlen( $bloco ) > 500000 ) {
				$escreve( $bloco . ";\n" );
				$bloco = '';
			}
		}
		if ( $db->errno ) {
			$parar( $db->error );
		}
		$res->free();
		if ( '' !== $bloco ) {
			$escreve( $bloco . ";\n" );
		}
	}
	foreach ( $vistas as $t ) {
		$nome = '`' . str_replace( '`', '``', $t ) . '`';
		$def  = $db->query( "SHOW CREATE VIEW $nome" );
		if ( $def ) {
			$escreve( "\nDROP VIEW IF EXISTS $nome;\n" . $def->fetch_row()[1] . ";\n" );
		}
	}
	$escreve( "\nSET FOREIGN_KEY_CHECKS=1;\n-- FIM DA COPIA: " . count( $tabelas ) . " tabelas, $linhas linhas\n" );
	echo deflate_add( $gz, '', ZLIB_FINISH );
	exit;
}

responder( array( 'ok' => false, 'erro' => 'pedido desconhecido' ), 400 );
