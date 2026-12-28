/* ALES — as imagens dos ícones em 3D (three.js r147, MIT).
   Cada imagem recortada ganha relevo (o meio avança, as bordas recuam) e mexe-se; arrastar roda-a.
   Um só contexto WebGL desenha todas as áreas. Sem 3D ficam as imagens paradas. */
(function () {
	'use strict';
	var areas = Array.prototype.slice.call(document.querySelectorAll('[data-al-3d]'));
	if (!areas.length || !window.THREE || !window.IntersectionObserver || !window.ResizeObserver) { return; }
	var calmo = window.matchMedia('(prefers-reduced-motion: reduce)');
	var tela = document.createElement('canvas'), renderer;
	try { renderer = new THREE.WebGLRenderer({ canvas: tela, antialias: true, alpha: true }); } catch (e) { return; }
	renderer.outputEncoding = THREE.sRGBEncoding; // sem correções de cor: a fotografia sai como é
	renderer.setScissorTest(true);
	var nitidez = renderer.capabilities.getMaxAnisotropy();

	function manchaDeSombra() {
		var c = document.createElement('canvas');
		c.width = c.height = 128;
		var x = c.getContext('2d'), g = x.createRadialGradient(64, 64, 0, 64, 64, 64);
		g.addColorStop(0, 'rgba(0,0,0,.85)');
		g.addColorStop(0.55, 'rgba(0,0,0,.45)');
		g.addColorStop(1, 'rgba(0,0,0,0)');
		x.fillStyle = g;
		x.fillRect(0, 0, 128, 128);
		return new THREE.CanvasTexture(c);
	}
	var sombra = new THREE.MeshBasicMaterial({ map: manchaDeSombra(), transparent: true, depthWrite: false });
	var quadrado = new THREE.PlaneGeometry(1, 1);

	/* ---------- uma imagem recortada passa a ter volume ---------- */
	function relevo(img) {
		var L = img.naturalWidth, A = img.naturalHeight, n = 144 / Math.max(L, A);
		var nx = Math.max(8, Math.round(L * n)), ny = Math.max(8, Math.round(A * n)), l = nx + 1, a = ny + 1;
		var c = document.createElement('canvas');
		c.width = l;
		c.height = a;
		var x = c.getContext('2d');
		x.drawImage(img, 0, 0, l, a);
		var cor = x.getImageData(0, 0, l, a).data, dist = new Float32Array(l * a);
		var caixa = { x0: l, x1: 0, y0: a, y1: 0 }, i, j, k;
		for (j = 0; j < a; j++) {
			for (i = 0; i < l; i++) {
				if (cor[(j * l + i) * 4 + 3] > 100) {
					dist[j * l + i] = 1e4;
					caixa.x0 = Math.min(caixa.x0, i); caixa.x1 = Math.max(caixa.x1, i);
					caixa.y0 = Math.min(caixa.y0, j); caixa.y1 = Math.max(caixa.y1, j);
				}
			}
		}
		// distância de cada ponto à borda do recorte, em duas passagens
		function perto(i2, j2, mais) { return i2 < 0 || j2 < 0 || i2 >= l || j2 >= a ? mais : dist[j2 * l + i2] + mais; }
		for (j = 0; j < a; j++) {
			for (i = 0; i < l; i++) {
				k = j * l + i;
				if (dist[k]) { dist[k] = Math.min(dist[k], perto(i - 1, j, 1), perto(i, j - 1, 1), perto(i - 1, j - 1, 1.41), perto(i + 1, j - 1, 1.41)); }
			}
		}
		for (j = a - 1; j >= 0; j--) {
			for (i = l - 1; i >= 0; i--) {
				k = j * l + i;
				if (dist[k]) { dist[k] = Math.min(dist[k], perto(i + 1, j, 1), perto(i, j + 1, 1), perto(i + 1, j + 1, 1.41), perto(i - 1, j + 1, 1.41)); }
			}
		}
		// perfil redondo (a borda curva para trás) e um pouco de alisamento
		var alto = new Float32Array(l * a), u, passo;
		for (k = 0; k < alto.length; k++) { u = Math.min(1, dist[k] / 26); alto[k] = Math.sqrt(u * (2 - u)); }
		for (passo = 0; passo < 4; passo++) {
			var liso = new Float32Array(l * a);
			for (j = 0; j < a; j++) {
				for (i = 0; i < l; i++) {
					var soma = 0, q = 0, di, dj;
					for (dj = -1; dj <= 1; dj++) {
						for (di = -1; di <= 1; di++) {
							if (i + di >= 0 && i + di < l && j + dj >= 0 && j + dj < a) { soma += alto[(j + dj) * l + i + di]; q++; }
						}
					}
					liso[j * l + i] = soma / q;
				}
			}
			alto = liso;
		}
		var geo = new THREE.PlaneGeometry(L, A, nx, ny), p = geo.attributes.position;
		var cl = (caixa.x1 - caixa.x0) / n, ca = (caixa.y1 - caixa.y0) / n, fundo = 0.2 * Math.min(cl, ca);
		for (k = 0; k < p.count; k++) { p.setZ(k, (alto[k] - 1) * fundo); }
		// o centro da parte visível passa a ser o centro da peça
		geo.translate(L / 2 - (caixa.x0 + caixa.x1) / 2 / n, (caixa.y0 + caixa.y1) / 2 / n - A / 2, fundo / 2);
		return { geo: geo, largo: cl, alto: ca };
	}

	/* Uma peça: a imagem com relevo, do tamanho pedido, com sombra por baixo. */
	function peca(img, largoMax, altoMax) {
		var r = relevo(img), esc = Math.min(largoMax / r.largo, altoMax / r.alto);
		// uma cópia em tamanho real: o three.js usaria o tamanho que a <img> tem na página
		var copia = document.createElement('canvas');
		copia.width = img.naturalWidth;
		copia.height = img.naturalHeight;
		copia.getContext('2d').drawImage(img, 0, 0);
		var textura = new THREE.Texture(copia);
		textura.encoding = THREE.sRGBEncoding;
		textura.anisotropy = nitidez;
		textura.needsUpdate = true;
		var foto = new THREE.Mesh(r.geo, new THREE.MeshBasicMaterial({ map: textura, transparent: true, alphaTest: 0.04 }));
		foto.scale.setScalar(esc);
		var roda = new THREE.Group(), no = new THREE.Group(), chao = new THREE.Mesh(quadrado, sombra);
		roda.add(foto);
		chao.scale.set(r.largo * esc * 1.05, r.largo * esc * 0.13, 1);
		chao.position.set(0, -r.alto * esc / 2, -0.05);
		no.add(chao);
		no.add(roda);
		return { no: no, roda: roda, chao: chao, largo: r.largo * esc, alto: r.alto * esc };
	}

	/* ---------- arrumação de cada área ---------- */
	function sozinha(cena, imagens) {
		var m = peca(imagens[0], 2.9, 2);
		cena.add(m.no);
		return {
			el: 0, meio: m.largo / 2 * 1.08, alto: m.alto / 2 * 1.12, fundo: 0.5,
			mexer: function (t, gira) {
				m.roda.rotation.y = gira + (calmo.matches ? 0 : Math.sin(t * 0.7) * 0.32);
				m.roda.rotation.x = calmo.matches ? 0 : Math.sin(t * 0.45) * 0.05;
				m.roda.position.y = calmo.matches ? 0 : Math.sin(t * 1.3) * 0.025;
			}
		};
	}

	/* Cartão: a principal ao meio, à frente; as outras encostadas, mais atrás (dão a profundidade). */
	function cartao(cena, imagens) {
		var lista = imagens.map(function (img, i) { return i ? peca(img, 1.6, 1.35) : peca(img, 2.5, 1.75); });
		var principal = lista[0], esquerda = 0, direita = 0;
		lista.forEach(function (m, i) {
			var lado = i === 1 ? -1 : i ? 1 : 0, x = lado * (principal.largo + m.largo) * 0.43;
			m.no.position.set(x, i ? (m.alto - principal.alto) / 2 + 0.1 : 0, i ? -0.6 : 0.15);
			esquerda = Math.min(esquerda, x - m.largo / 2);
			direita = Math.max(direita, x + m.largo / 2);
		});
		lista.forEach(function (m) {
			m.no.position.x -= (esquerda + direita) / 2;
			cena.add(m.no);
		});
		return {
			el: 0.06, meio: (direita - esquerda) / 2 * 1.08, alto: 0.98, fundo: 0.6,
			mexer: function (t, gira) {
				cena.rotation.y = gira * 0.5 + (calmo.matches ? 0 : Math.sin(t * 0.5) * 0.13);
				lista.forEach(function (m, i) {
					m.roda.rotation.y = gira * 0.7 + (calmo.matches ? 0 : Math.sin(t * 0.8 + i * 2.1) * 0.22);
				});
			}
		};
	}

	/* A primeira imagem fica ao centro e as outras giram à volta, por trás e pela frente. */
	function orbita(cena, imagens) {
		var centro = peca(imagens[0], 1.95, 2.2), rx = 2.05, ry = 0.85, rz = 1.5;
		centro.chao.visible = false;
		cena.add(centro.no);
		var aro = new THREE.Mesh(new THREE.TorusGeometry(1, 0.004, 6, 120), new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.28 }));
		aro.scale.set(rx, Math.hypot(ry, rz), 1);
		aro.rotation.x = Math.atan2(rz, -ry);
		cena.add(aro);
		var itens = imagens.slice(1).map(function (img) {
			var m = peca(img, imagens.length > 5 ? 1.35 : 1.45, imagens.length > 5 ? 1.1 : 1.15);
			m.chao.visible = false;
			cena.add(m.no);
			return m;
		});
		return {
			el: 0.08, meio: rx + 0.6, alto: 1.55, fundo: 1.2,
			mexer: function (t, gira) {
				centro.roda.rotation.y = gira * 0.4 + (calmo.matches ? 0 : Math.sin(t * 0.55) * 0.3);
				itens.forEach(function (m, k) {
					var a = (calmo.matches ? 0.5 : t * 0.27) + gira + k * Math.PI * 2 / itens.length;
					m.no.position.set(Math.cos(a) * rx, -Math.sin(a) * ry, Math.sin(a) * rz);
					m.roda.rotation.y = calmo.matches ? 0 : Math.sin(t * 0.8 + k * 1.7) * 0.3;
				});
			}
		};
	}

	/* ---------- vistas ---------- */
	var vistas = areas.map(function (area) {
		var canvas = document.createElement('canvas');
		canvas.className = 'al-3d__tela';
		canvas.setAttribute('aria-hidden', 'true');
		return { area: area, canvas: canvas, ctx: canvas.getContext('2d'), visivel: false, suja: true, gira: 0, alvo: 0, rato: 0, mexido: 0 };
	});

	function montar(v) {
		var imagens = Array.prototype.slice.call(v.area.querySelectorAll('img'));
		v.pedida = true;
		imagens.forEach(function (i) { i.loading = 'eager'; });
		Promise.all(imagens.map(function (i) { return i.decode(); })).then(function () {
			var cena = new THREE.Scene();
			v.coisa = v.area.hasAttribute('data-al-orbita') ? orbita(cena, imagens) : imagens.length > 1 ? cartao(cena, imagens) : sozinha(cena, imagens);
			v.cena = cena;
			v.camara = new THREE.PerspectiveCamera(24, 1, 0.1, 100);
			v.area.appendChild(v.canvas);
			medir(v);
		}).catch(function (erro) { if (window.console) { console.warn(erro); } });
	}

	function medir(v) {
		var dpr = Math.min(window.devicePixelRatio || 1, 3);
		var w = Math.round(v.area.clientWidth * dpr), h = Math.round(v.area.clientHeight * dpr);
		if (!v.cena || !w || !h) { return; }
		v.w = v.canvas.width = w;
		v.h = v.canvas.height = h;
		var c = v.camara, k = v.coisa, ty = Math.tan(c.fov * Math.PI / 360), tx = ty * w / h;
		var longe = Math.max(k.meio / tx, k.alto / ty) + k.fundo;
		c.aspect = w / h;
		c.position.set(0, Math.sin(k.el) * longe, Math.cos(k.el) * longe);
		c.lookAt(0, 0, 0);
		c.updateProjectionMatrix();
		v.suja = true;
	}

	function desenhar(v, t) {
		// pouco depois de largar, a peça volta à posição
		if (v.alvo && Date.now() - v.mexido > 2500) { v.alvo *= 0.95; if (Math.abs(v.alvo) < 0.01) { v.alvo = 0; } }
		v.gira += (v.alvo - v.gira) * 0.16;
		v.coisa.mexer(t, v.gira + v.rato);
		if (tela.width < v.w || tela.height < v.h) { renderer.setSize(Math.max(tela.width, v.w), Math.max(tela.height, v.h), false); }
		renderer.setViewport(0, 0, v.w, v.h);
		renderer.setScissor(0, 0, v.w, v.h);
		renderer.render(v.cena, v.camara);
		v.ctx.clearRect(0, 0, v.w, v.h);
		v.ctx.drawImage(tela, 0, tela.height - v.h, v.w, v.h, 0, 0, v.w, v.h);
		v.suja = false;
		if (!v.pronta) {
			v.pronta = true;
			v.area.classList.add('al-3d--pronto');
		}
	}

	/* Arrastar roda a peça; um toque simples continua a abrir a ligação. */
	function mexivel(v) {
		var antes = null, andou = 0, ligacao = v.area.closest('a');
		if (ligacao) {
			ligacao.draggable = false;
			ligacao.addEventListener('click', function (e) {
				if (andou > 8) { e.preventDefault(); }
				andou = 0;
			});
		}
		v.area.addEventListener('pointerdown', function (e) { antes = e.clientX; andou = 0; });
		v.area.addEventListener('pointermove', function (e) {
			v.suja = true;
			if (antes === null) {
				if (e.pointerType === 'mouse' && !calmo.matches) {
					var r = v.area.getBoundingClientRect();
					v.rato = ((e.clientX - r.left) / r.width - 0.5) * 0.45;
				}
				return;
			}
			var d = e.clientX - antes;
			antes = e.clientX;
			andou += Math.abs(d);
			v.alvo = Math.max(-0.75, Math.min(0.75, v.alvo + d * 0.009));
			v.mexido = Date.now();
			if (andou > 8 && !v.area.hasPointerCapture(e.pointerId)) { v.area.setPointerCapture(e.pointerId); }
		});
		['pointerup', 'pointercancel', 'pointerleave'].forEach(function (tipo) {
			v.area.addEventListener(tipo, function () { antes = null; v.rato = 0; v.suja = true; });
		});
	}

	var olho = new IntersectionObserver(function (entradas) {
		entradas.forEach(function (e) {
			var v = vistas[areas.indexOf(e.target)];
			v.visivel = e.isIntersecting;
			if (v.visivel && !v.pedida) { montar(v); }
			v.suja = true;
		});
	}, { rootMargin: '150px' });
	var regua = new ResizeObserver(function (entradas) {
		entradas.forEach(function (e) { medir(vistas[areas.indexOf(e.target)]); });
	});
	vistas.forEach(function (v) {
		mexivel(v);
		olho.observe(v.area);
		regua.observe(v.area);
	});

	var parado = false;
	// Se o telemóvel retirar o 3D a meio, voltam as imagens paradas.
	tela.addEventListener('webglcontextlost', function () {
		parado = true;
		vistas.forEach(function (v) { v.area.classList.remove('al-3d--pronto'); });
	});

	window.requestAnimationFrame(function quadro(agora) {
		if (parado) { return; }
		window.requestAnimationFrame(quadro);
		vistas.forEach(function (v) {
			// com "menos movimento" só se redesenha quando alguma coisa muda
			if (v.visivel && v.cena && v.w && (v.suja || !calmo.matches || v.alvo || Math.abs(v.gira) > 0.002)) {
				desenhar(v, agora / 1000);
			}
		});
	});
})();
