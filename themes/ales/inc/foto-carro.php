<?php
/**
 * ALES — prepara a foto do Tesla para fundo escuro.
 *
 * A foto original é um recorte com fundo transparente e uma sombra feita para fundo branco:
 * clara e semitransparente nas pontas, cinzenta e opaca junto ao carro. Sobre fundo preto,
 * a parte clara vira um brilho e a parte cinzenta uma mancha com borda serrilhada.
 * Aqui as duas passam a ser sombra preta suave (desfocada); o carro fica igual.
 * Corre uma única vez no servidor e grava o resultado em wp-content/uploads/ales/.
 *
 * @package ales
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cria a versão da foto para fundo escuro.
 *
 * @param string $origem  Caminho do PNG original (com transparência).
 * @param string $destino Caminho de destino, sem extensão.
 * @return string|false Caminho do ficheiro criado, ou false se não deu.
 */
function ales_processar_foto_carro( $origem, $destino ) {
	if ( ! function_exists( 'imagecreatefrompng' ) || ! is_readable( $origem ) ) {
		return false;
	}
	$src = @imagecreatefrompng( $origem ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( ! $src ) {
		return false;
	}
	if ( ! imageistruecolor( $src ) ) {
		imagepalettetotruecolor( $src );
	}
	$w = imagesx( $src );
	$h = imagesy( $src );
	$n = $w * $h;

	// 1) Transparência (0–255) e luminosidade de cada ponto.
	$alfa = str_repeat( "\0", $n );
	$luz  = str_repeat( "\0", $n );
	for ( $y = 0; $y < $h; $y++ ) {
		for ( $x = 0; $x < $w; $x++ ) {
			$c          = imagecolorat( $src, $x, $y );
			$i          = $y * $w + $x;
			$alfa[ $i ] = chr( 255 - (int) round( ( ( $c >> 24 ) & 0x7F ) * 255 / 127 ) );
			$luz[ $i ]  = chr( (int) ( 0.2126 * ( ( $c >> 16 ) & 0xFF ) + 0.7152 * ( ( $c >> 8 ) & 0xFF ) + 0.0722 * ( $c & 0xFF ) ) );
		}
	}

	$dst = imagecreatetruecolor( $w, $h );
	imagealphablending( $dst, false );
	imagesavealpha( $dst, true );
	imagefill( $dst, 0, 0, imagecolorallocatealpha( $dst, 0, 0, 0, 127 ) );

	$opaco = 250; // daqui para cima é carro.
	$tipo  = str_repeat( "\0", $n ); // 0 = vazio, 1 = carro, 2 = sombra.
	$min_x = $w;
	$min_y = $h;
	$max_x = -1;
	$max_y = -1;

	// 2) Copia o carro; troca a sombra clara por sombra preta.
	for ( $y = 0; $y < $h; $y++ ) {
		for ( $x = 0; $x < $w; $x++ ) {
			$i = $y * $w + $x;
			$a = ord( $alfa[ $i ] );
			if ( 0 === $a ) {
				continue;
			}
			$c       = imagecolorat( $src, $x, $y );
			$visivel = $a;
			$e_sombra = false;

			if ( $a < $opaco ) {
				// Ponto semitransparente: borda do carro (fica) ou sombra (vira preta)?
				$l    = ord( $luz[ $i ] );
				$soma = 0;
				$qtd  = 0;
				for ( $dy = -1; $dy <= 1; $dy++ ) {
					for ( $dx = -1; $dx <= 1; $dx++ ) {
						$xx = $x + $dx;
						$yy = $y + $dy;
						if ( ( 0 === $dx && 0 === $dy ) || $xx < 0 || $yy < 0 || $xx >= $w || $yy >= $h ) {
							continue;
						}
						$j = $yy * $w + $xx;
						if ( ord( $alfa[ $j ] ) >= $opaco ) {
							$soma += ord( $luz[ $j ] );
							++$qtd;
						}
					}
				}
				// Borda do carro só se não for bem mais clara que o carro ao lado (senão é resto de fundo branco).
				$borda = $qtd > 0 && $l <= $soma / $qtd + 35;
				if ( ! $borda ) {
					$sobre_branco = ( $l * $a + 255 * ( 255 - $a ) ) / 255;
					$sombra       = min( 1, ( 1 - $sobre_branco / 255 ) * 3.2 );
					if ( $sombra < 0.03 ) {
						continue;
					}
					$c       = imagecolorallocatealpha( $dst, 0, 0, 0, 127 - (int) round( $sombra * 127 ) );
					$visivel  = (int) round( $sombra * 255 );
					$e_sombra = true;
				}
			}

			$tipo[ $i ] = $e_sombra ? "\2" : "\1";
			imagesetpixel( $dst, $x, $y, $c );
			if ( $visivel > 12 ) {
				$min_x = min( $min_x, $x );
				$max_x = max( $max_x, $x );
				$min_y = min( $min_y, $y );
				$max_y = max( $max_y, $y );
			}
		}
	}
	imagedestroy( $src );
	if ( $max_x < 0 ) {
		imagedestroy( $dst );
		return false;
	}

	ales_sombra_do_chao( $dst, $tipo, $w, $h, $min_y, $max_y );

	// 3) Corta as margens vazias (com folga para a sombra desfocada).
	$folga = 10;
	$corte = imagecrop(
		$dst,
		array(
			'x'      => max( 0, $min_x - $folga ),
			'y'      => max( 0, $min_y - $folga ),
			'width'  => min( $w, $max_x + $folga + 1 ) - max( 0, $min_x - $folga ),
			'height' => min( $h, $max_y + $folga + 1 ) - max( 0, $min_y - $folga ),
		)
	);
	imagedestroy( $dst );
	if ( ! $corte ) {
		return false;
	}
	imagealphablending( $corte, false );
	imagesavealpha( $corte, true );

	if ( ! is_dir( dirname( $destino ) ) && ! wp_mkdir_p( dirname( $destino ) ) ) {
		imagedestroy( $corte );
		return false;
	}

	// 4) Grava em WebP (leve) se o servidor souber manter a transparência; senão em PNG.
	$feito = false;
	if ( function_exists( 'imagewebp' ) && function_exists( 'imagecreatefromwebp' ) && imagewebp( $corte, $destino . '.webp', 90 ) ) {
		$teste = @imagecreatefromwebp( $destino . '.webp' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		if ( $teste && 127 === ( ( imagecolorat( $teste, 0, 0 ) >> 24 ) & 0x7F ) ) {
			$feito = $destino . '.webp';
		} else {
			wp_delete_file( $destino . '.webp' );
		}
		if ( $teste ) {
			imagedestroy( $teste );
		}
	}
	if ( ! $feito && imagepng( $corte, $destino . '.png', 9 ) ) {
		$feito = $destino . '.png';
	}
	imagedestroy( $corte );
	return $feito;
}

/**
 * Troca a sombra cinzenta e opaca junto ao carro por sombra preta e desfoca a borda.
 *
 * Em cada coluna, de baixo para cima, os primeiros pontos opacos cinzentos são sombra no chão,
 * até chegar ao carro (pneu muito escuro ou carroceria clara).
 *
 * @param resource|GdImage $dst   Imagem já tratada (o carro e a sombra clara convertida).
 * @param string           $tipo  Por ponto: "\0" vazio, "\1" carro, "\2" sombra. É atualizado.
 * @param int              $w     Largura.
 * @param int              $h     Altura.
 * @param int              $min_y Topo do que é visível.
 * @param int              $max_y Base do que é visível.
 */
function ales_sombra_do_chao( $dst, &$tipo, $w, $h, $min_y, $max_y ) {
	$lo     = 30;  // mais escuro que isto é pneu.
	$hi     = 125; // mais claro que isto é carroceria.
	$opaco  = 10;  // alfa do GD (0 = opaco, 127 = transparente).
	$chao   = array();
	$cinza  = function ( $c ) {
		$r = ( $c >> 16 ) & 0xFF;
		$g = ( $c >> 8 ) & 0xFF;
		$b = $c & 0xFF;
		return max( $r, $g, $b ) <= 4 ? -1 : (int) ( ( $r * 299 + $g * 587 + $b * 114 ) / 1000 );
	};

	for ( $x = 0; $x < $w; $x++ ) {
		$fila = array();
		$fora = 0;
		for ( $y = $h - 1; $y >= 0; $y-- ) {
			$i = $y * $w + $x;
			if ( "\1" !== $tipo[ $i ] ) {
				continue;
			}
			$c = imagecolorat( $dst, $x, $y );
			$l = $cinza( $c );
			if ( ( ( $c >> 24 ) & 0x7F ) > $opaco || $l < 0 ) {
				continue;
			}
			if ( $l >= $lo && $l <= $hi ) {
				$fila[ $i ] = $l;
				$fora       = 0;
				continue;
			}
			// Tolera a borda clara da sombra e algum ponto solto no meio dela.
			if ( $fora < ( $fila ? 1 : 2 ) && $l >= $lo - 12 && $l <= $hi + 35 ) {
				++$fora;
				continue;
			}
			break;
		}
		$chao += $fila;
	}

	// Preenche riscos finos (colunas onde a busca parou cedo) entre pontos de sombra.
	$y0 = (int) ( $min_y + ( $max_y - $min_y ) * 0.4 );
	for ( $volta = 0; $volta < 4; $volta++ ) {
		$novos = array();
		for ( $y = $y0; $y < $h; $y++ ) {
			for ( $x = 1; $x < $w - 1; $x++ ) {
				$i = $y * $w + $x;
				if ( isset( $chao[ $i ] ) || "\1" !== $tipo[ $i ] ) {
					continue;
				}
				$esq = isset( $chao[ $i - 1 ] ) || ( $x > 1 && isset( $chao[ $i - 2 ] ) ) || ( $x > 2 && isset( $chao[ $i - 3 ] ) );
				$dir = isset( $chao[ $i + 1 ] ) || ( $x < $w - 2 && isset( $chao[ $i + 2 ] ) ) || ( $x < $w - 3 && isset( $chao[ $i + 3 ] ) );
				if ( ! $esq || ! $dir ) {
					continue;
				}
				$c = imagecolorat( $dst, $x, $y );
				$l = $cinza( $c );
				if ( ( ( $c >> 24 ) & 0x7F ) <= $opaco && $l >= $lo - 12 && $l <= $hi + 35 ) {
					$novos[ $i ] = $l;
				}
			}
		}
		if ( ! $novos ) {
			break;
		}
		$chao += $novos;
	}
	if ( ! $chao ) {
		return;
	}

	// Pontinhos claros soltos no meio da sombra (restos do fundo branco) também viram sombra.
	// Repete: um grupinho perde as pontas a cada volta. Da segunda volta em diante só se
	// olha à volta do que acabou de virar sombra.
	$olhar = null; // null = toda a parte de baixo.
	for ( $volta = 0; $volta < 12; $volta++ ) {
		$soltos = array();
		$lista  = null === $olhar ? range( $y0 * $w, $w * $h - 1 ) : array_keys( $olhar );
		foreach ( $lista as $i ) {
			if ( "\1" !== $tipo[ $i ] || isset( $chao[ $i ] ) ) {
				continue;
			}
			$x   = $i % $w;
			$y   = intdiv( $i, $w );
			$viz = 0;
			for ( $dy = -2; $dy <= 2 && $viz < 6; $dy++ ) {
				$yy = $y + $dy;
				if ( $yy < 0 || $yy >= $h ) {
					continue;
				}
				for ( $dx = -2; $dx <= 2; $dx++ ) {
					$xx = $x + $dx;
					$j  = $yy * $w + $xx;
					if ( ( $dx || $dy ) && $xx >= 0 && $xx < $w && "\1" === $tipo[ $j ] && ! isset( $chao[ $j ] ) ) {
						++$viz;
					}
				}
			}
			if ( $viz < 6 || ales_ponto_claro_na_borda( $dst, $tipo, $chao, $x, $y, $w, $h, $cinza ) ) {
				$soltos[ $i ] = 100;
			}
		}
		if ( ! $soltos ) {
			break;
		}
		$chao += $soltos;
		$olhar = array();
		foreach ( $soltos as $i => $l ) {
			$x = $i % $w;
			$y = intdiv( $i, $w );
			for ( $dy = -2; $dy <= 2; $dy++ ) {
				for ( $dx = -2; $dx <= 2; $dx++ ) {
					$xx = $x + $dx;
					$yy = $y + $dy;
					if ( $xx >= 0 && $yy >= $y0 && $xx < $w && $yy < $h ) {
						$olhar[ $yy * $w + $xx ] = true;
					}
				}
			}
		}
	}

	// Camada da sombra (0–255) numa imagem cinzenta, para desfocar com o GD.
	$y_carro = (int) ( $min_y + ( $max_y - $min_y ) * 0.55 );
	$camada  = imagecreatetruecolor( $w, $h );
	$cores   = array();
	for ( $v = 0; $v < 256; $v++ ) {
		$cores[ $v ] = imagecolorallocate( $camada, $v, $v, $v );
	}
	for ( $y = 0; $y < $h; $y++ ) {
		for ( $x = 0; $x < $w; $x++ ) {
			$i = $y * $w + $x;
			if ( isset( $chao[ $i ] ) ) {
				$v          = 255 - $chao[ $i ];
				$tipo[ $i ] = "\2";
			} elseif ( "\1" === $tipo[ $i ] ) {
				$v = $y > $y_carro ? 200 : 0; // junto ao chão, o próprio carro escurece à volta.
			} elseif ( "\2" === $tipo[ $i ] ) {
				$v = 255 - (int) round( ( ( imagecolorat( $dst, $x, $y ) >> 24 ) & 0x7F ) * 255 / 127 );
			} else {
				continue;
			}
			imagesetpixel( $camada, $x, $y, $cores[ $v ] );
		}
	}
	if ( function_exists( 'imagefilter' ) ) {
		for ( $k = 0; $k < 10; $k++ ) {
			imagefilter( $camada, IMG_FILTER_GAUSSIAN_BLUR );
		}
	}

	// Tudo o que não é carro passa a ser preto com a transparência da camada desfocada.
	$pretos = array();
	for ( $y = 0; $y < $h; $y++ ) {
		for ( $x = 0; $x < $w; $x++ ) {
			if ( "\1" === $tipo[ $y * $w + $x ] ) {
				continue;
			}
			$v  = imagecolorat( $camada, $x, $y ) & 0xFF;
			$ga = $v < 3 ? 127 : 127 - (int) round( $v * 127 / 255 );
			if ( ! isset( $pretos[ $ga ] ) ) {
				$pretos[ $ga ] = imagecolorallocatealpha( $dst, 0, 0, 0, $ga );
			}
			imagesetpixel( $dst, $x, $y, $pretos[ $ga ] );
		}
	}
	imagedestroy( $camada );
}

/**
 * Ponto claro encostado na sombra e quase sem outros pontos claros à volta (um resto do fundo branco).
 * Os brilhos das jantes não contam: ficam no meio da roda, longe da sombra.
 *
 * @param resource|GdImage $dst   Imagem.
 * @param string           $tipo  Tipo de cada ponto.
 * @param array            $chao  Pontos já marcados como sombra.
 * @param int              $x     Coluna.
 * @param int              $y     Linha.
 * @param int              $w     Largura.
 * @param int              $h     Altura.
 * @param callable         $cinza Devolve a luminosidade de uma cor (-1 se for preto puro).
 * @return bool
 */
function ales_ponto_claro_na_borda( $dst, $tipo, $chao, $x, $y, $w, $h, $cinza ) {
	if ( $cinza( imagecolorat( $dst, $x, $y ) ) < 110 ) {
		return false;
	}
	$encosta = false;
	$claros  = 0;
	for ( $dy = -2; $dy <= 2; $dy++ ) {
		for ( $dx = -2; $dx <= 2; $dx++ ) {
			$xx = $x + $dx;
			$yy = $y + $dy;
			if ( ( ! $dx && ! $dy ) || $xx < 0 || $yy < 0 || $xx >= $w || $yy >= $h ) {
				continue;
			}
			$j     = $yy * $w + $xx;
			$carro = "\1" === $tipo[ $j ] && ! isset( $chao[ $j ] );
			if ( ! $carro && abs( $dx ) <= 1 && abs( $dy ) <= 1 ) {
				$encosta = true;
			}
			if ( $carro && $cinza( imagecolorat( $dst, $xx, $yy ) ) >= 90 ) {
				++$claros;
			}
		}
	}
	return $encosta && $claros < 4;
}
