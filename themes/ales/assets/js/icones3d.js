/* ALES — os ícones em 3D, desenhados na hora (three.js r147). Os modelos vêm de assets/models/*.js.
   Um só contexto WebGL desenha todas as vistas; cada vista é um canvas 2D. Sem 3D fica a imagem parada. */
(function () {
	'use strict';
	var areas = Array.prototype.slice.call(document.querySelectorAll('[data-al-3d]'));
	if (!areas.length || !window.THREE || !window.ALES3D || !window.IntersectionObserver || !window.ResizeObserver) { return; }
	var calmo = window.matchMedia('(prefers-reduced-motion: reduce)');
	var tela = document.createElement('canvas'), renderer;
	try { renderer = new THREE.WebGLRenderer({ canvas: tela, antialias: true, alpha: true }); } catch (e) { return; }
	renderer.outputEncoding = THREE.sRGBEncoding;
	renderer.toneMapping = THREE.ACESFilmicToneMapping;
	renderer.toneMappingExposure = 1.08;

	/* Estúdio: céu escuro em baixo e claro em cima, com caixas de luz. É o que dá os reflexos. */
	function estudio() {
		var cena = new THREE.Scene(), ceu = new THREE.SphereGeometry(10, 32, 24), cores = [], p = ceu.attributes.position, i, v;
		for (i = 0; i < p.count; i++) {
			v = p.getY(i) / 10;
			v = v > 0 ? 0.16 + 0.5 * v : 0.16 + 0.13 * v;
			cores.push(v, v, v * 1.04);
		}
		ceu.setAttribute('color', new THREE.Float32BufferAttribute(cores, 3));
		cena.add(new THREE.Mesh(ceu, new THREE.MeshBasicMaterial({ side: THREE.BackSide, vertexColors: true })));
		// x, y, z, largura, altura, força
		[[-5, 6, 4, 4, 3, 3.2], [7, 1.5, 3, 2, 5, 1.5], [1, 5, -6, 7, 1.2, 3.5], [-7, 0.5, -2, 1, 4, 1.4], [0, 1, 8, 9, 4, 0.85]].forEach(function (l) {
			var caixa = new THREE.Mesh(new THREE.PlaneGeometry(l[3], l[4]), new THREE.MeshBasicMaterial({ side: THREE.DoubleSide }));
			caixa.material.color.setScalar(l[5]);
			caixa.position.set(l[0], l[1], l[2]);
			caixa.lookAt(0, 0, 0);
			cena.add(caixa);
		});
		var gerador = new THREE.PMREMGenerator(renderer), textura = gerador.fromScene(cena, 0.02).texture;
		gerador.dispose();
		return textura;
	}
	var ambiente = estudio();
	renderer.setScissorTest(true);

	function manchaDeSombra() {
		var c = document.createElement('canvas');
		c.width = c.height = 128;
		var x = c.getContext('2d'), g = x.createRadialGradient(64, 64, 0, 64, 64, 64);
		g.addColorStop(0, 'rgba(0,0,0,.8)');
		g.addColorStop(0.55, 'rgba(0,0,0,.5)');
		g.addColorStop(1, 'rgba(0,0,0,0)');
		x.fillStyle = g;
		x.fillRect(0, 0, 128, 128);
		return new THREE.CanvasTexture(c);
	}
	var sombra = new THREE.MeshBasicMaterial({ map: manchaDeSombra(), transparent: true, depthWrite: false, toneMapped: false });

	/* ---------- modelos ---------- */
	var pacotes = {};
	window.ALES3D.forEach(function (d) {
		var mats = d.m.map(function (m) {
			var base = { roughness: m[3], metalness: m[4] };
			var mat = m[5] > 0 ? new THREE.MeshPhysicalMaterial(base) : new THREE.MeshStandardMaterial(base);
			if (m[5] > 0) { mat.clearcoat = m[5]; mat.clearcoatRoughness = 0.08; }
			mat.color.setRGB(m[0], m[1], m[2]);
			if (m[9] > 0) { mat.emissive.setRGB(m[6], m[7], m[8]); mat.emissiveIntensity = m[9]; }
			return mat;
		});
		Object.keys(d.o).forEach(function (nome) { pacotes[d.n + ':' + nome] = { dados: d.o[nome], mats: mats }; });
	});

	function bytes(texto) {
		var s = window.atob(texto), a = new Uint8Array(s.length), i;
		for (i = 0; i < s.length; i++) { a[i] = s.charCodeAt(i); }
		return a.buffer;
	}

	function malha(g, mats) {
		var geo = new THREE.BufferGeometry(), q = new Int16Array(bytes(g[1])), p = new Float32Array(q.length), i;
		for (i = 0; i < q.length; i++) { p[i] = q[i] / 4096; }
		geo.setAttribute('position', new THREE.BufferAttribute(p, 3));
		geo.setAttribute('normal', new THREE.BufferAttribute(new Int8Array(bytes(g[2])), 3, true));
		geo.setIndex(new THREE.BufferAttribute(new Uint16Array(bytes(g[3])), 1));
		return new THREE.Mesh(geo, mats[g[0]]);
	}

	/* Um modelo, centrado no eixo em que roda, com o raio e a altura que ocupa. */
	function modelo(chave) {
		var fonte = pacotes[chave], corpo = new THREE.Group(), partes = {};
		fonte.dados.p.forEach(function (parte) {
			var g = new THREE.Group();
			g.position.fromArray(parte.o);
			g.userData.casa = g.position.clone();
			parte.g.forEach(function (x) { g.add(malha(x, fonte.mats)); });
			corpo.add(g);
			partes[parte.n] = g;
		});
		corpo.updateMatrixWorld(true);
		var caixa = new THREE.Box3().setFromObject(corpo), centro = caixa.getCenter(new THREE.Vector3()), raio = 0, v = new THREE.Vector3();
		corpo.traverse(function (m) {
			if (!m.isMesh) { return; }
			var p = m.geometry.attributes.position, i;
			for (i = 0; i < p.count; i++) {
				v.fromBufferAttribute(p, i).applyMatrix4(m.matrixWorld);
				raio = Math.max(raio, Math.hypot(v.x - centro.x, v.z - centro.z));
			}
		});
		var alto = caixa.max.y - caixa.min.y;
		corpo.position.set(-centro.x, -centro.y, -centro.z);
		var roda = new THREE.Group(), pousado = new THREE.Group();
		roda.add(corpo);
		pousado.add(roda);
		if (fonte.dados.c) {
			var chao = new THREE.Mesh(new THREE.PlaneGeometry(1, 1), sombra);
			chao.rotation.x = -Math.PI / 2;
			chao.scale.set((caixa.max.x - caixa.min.x) * 1.3, (caixa.max.z - caixa.min.z) * 1.6, 1);
			chao.position.y = -alto / 2 - 0.012;
			roda.add(chao);
		}
		return { no: pousado, roda: roda, partes: partes, raio: raio, alto: alto, az: fonte.dados.v[0] * Math.PI / 180, el: fonte.dados.v[1] * Math.PI / 180 };
	}

	/* ---------- o que mexe em cada botão da página principal ---------- */
	var MOVE = {
		'portas:impressora': function (m, t) {
			var p = m.partes, u = calmo.matches ? 1 : Math.min(1, (t % 9) / 7), k;
			for (k = 0; k < 36; k++) { p['camada' + k].visible = k < Math.ceil(u * 36); }
			var sobe = (u - 1) * 1.12;
			p.portico.position.y = p.portico.userData.casa.y + sobe;
			p.cabeca.position.y = p.cabeca.userData.casa.y + sobe;
			p.cabeca.position.x = u < 1 ? 0.3 * Math.sin(t * 6) : p.cabeca.userData.casa.x;
		},
		'portas:carro': function (m, t) {
			var p = m.partes, k, x;
			for (k = 0; k < 4; k++) {
				p['roda' + k].rotation.z = t * 6;
				// a faixa sai por um lado da estrada e volta pelo outro
				x = (p['faixa' + k].userData.casa.x + t * 1.4 + 1.8) % 3.6 - 1.8;
				p['faixa' + k].position.x = x;
				p['faixa' + k].scale.x = Math.max(0.001, Math.min(1, (1.76 - Math.abs(x)) / 0.17));
			}
			p.carro.position.y = Math.sin(t * 9) * 0.004;
		},
		'portas:escudo': function (m, t) {
			var p = m.partes, k, a, tombo = new THREE.Euler(0.25, 0, 0.21);
			p.escudo.rotation.y = Math.sin(t * 0.8) * 0.25;
			p.aro.rotation.copy(tombo);
			for (k = 0; k < 3; k++) {
				a = t * 0.7 + k * Math.PI * 2 / 3;
				p['orbita' + k].position.set(Math.cos(a) * 1.62, 0, Math.sin(a) * 1.62).applyEuler(tombo);
			}
		}
	};

	/* ---------- arrumação de cada área ---------- */
	function botao(cena, chave) {
		var m = modelo(chave);
		cena.add(m.no);
		var fixo = chave === 'portas:escudo';
		return {
			el: m.el, meio: m.raio, alto: m.alto / 2, fundo: m.raio,
			mexer: function (t, gira) {
				m.roda.rotation.y = -m.az + gira * (fixo ? 0.4 : 1) + (fixo || calmo.matches ? 0 : Math.sin(t * 0.55) * 0.45);
				if (MOVE[chave]) { MOVE[chave](m, t); }
			}
		};
	}

	/* Cartão: a peça principal ao meio e as outras mais pequenas aos lados. */
	function cartao(cena, chaves) {
		// posição de cada peça (x), conforme sejam uma, duas ou três
		var lados = [[0], [0.65, -1.3], [0, -1.95, 1.95]][chaves.length - 1];
		var lista = chaves.map(function (chave, i) {
			// a principal pode ser larga (um carro) sem passar da altura do cartão
			var m = modelo(chave), tam = (i ? 0.64 : 1) * Math.min((i ? 2 : 2.6) / (2 * m.raio), 1.6 / m.alto);
			m.no.scale.setScalar(tam);
			m.no.position.set(lados[i], i ? -0.4 : 0, i ? -0.3 : 0);
			cena.add(m.no);
			return m;
		});
		return {
			el: lista[0].el, meio: [1.35, 2.05, 2.6][chaves.length - 1], alto: 0.82, fundo: 0.55,
			mexer: function (t, gira) {
				lista.forEach(function (m, i) {
					m.roda.rotation.y = -m.az + gira + (calmo.matches ? 0 : Math.sin(t * 0.6 + i * 2.1) * 0.4);
				});
			}
		};
	}

	/* Topo dos seguros: o escudo ao meio e os seguros a girar à volta, por trás e pela frente. */
	function orbita(cena, chave, voltas) {
		var centro = modelo(chave);
		centro.no.scale.setScalar(2.5 / Math.max(2 * centro.raio, centro.alto));
		cena.add(centro.no);
		var itens = voltas.map(function (nome) {
			var m = modelo('seguros:' + nome);
			m.no.scale.setScalar(1.12 / Math.max(2 * m.raio, m.alto * 1.25));
			cena.add(m.no);
			return m;
		});
		return {
			el: 0.2, meio: 2.5, alto: 1.6, fundo: 1.6,
			mexer: function (t, gira) {
				centro.roda.rotation.y = -centro.az * 0.5 + (calmo.matches ? 0 : Math.sin(t * 0.5) * 0.35);
				itens.forEach(function (m, k) {
					var a = (calmo.matches ? 0.4 : t * 0.26) + gira + k * Math.PI * 2 / itens.length;
					m.no.position.set(Math.cos(a) * 1.95, -Math.sin(a) * 0.85 + (calmo.matches ? 0 : Math.sin(t * 1.1 + k * 1.7) * 0.05), Math.sin(a) * 1.5);
					m.roda.rotation.y = -m.az + (calmo.matches ? 0 : Math.sin(t * 0.7 + k) * 0.5);
				});
			}
		};
	}

	/* ---------- vistas ---------- */
	var vistas = areas.map(function (area) {
		var canvas = document.createElement('canvas');
		canvas.className = 'al-3d__tela';
		canvas.setAttribute('aria-hidden', 'true');
		return { area: area, canvas: canvas, ctx: canvas.getContext('2d'), visivel: false, suja: true, gira: 0, alvo: 0, rato: 0 };
	});

	function montar(v) {
		var texto = v.area.getAttribute('data-al-3d').split(':'), pacote = texto[0];
		var chaves = texto[1].split(',').map(function (n) { return pacote + ':' + n; });
		var voltas = v.area.getAttribute('data-al-orbita');
		if (!chaves.every(function (c) { return pacotes[c]; })) { return false; }
		var cena = new THREE.Scene();
		cena.environment = ambiente;
		var sol = new THREE.DirectionalLight(0xffffff, 0.8);
		sol.position.set(-3, 6, 5);
		cena.add(sol);
		v.cena = cena;
		v.coisa = voltas ? orbita(cena, chaves[0], voltas.split(',')) : pacote === 'portas' ? botao(cena, chaves[0]) : cartao(cena, chaves);
		v.camara = new THREE.PerspectiveCamera(24, 1, 0.1, 100);
		v.area.appendChild(v.canvas);
		medir(v);
		return true;
	}

	function medir(v) {
		var dpr = Math.min(window.devicePixelRatio || 1, 3);
		var w = Math.round(v.area.clientWidth * dpr), h = Math.round(v.area.clientHeight * dpr);
		if (!v.cena || !w || !h) { return; }
		v.w = v.canvas.width = w;
		v.h = v.canvas.height = h;
		var c = v.camara, k = v.coisa, ty = Math.tan(c.fov * Math.PI / 360), tx = ty * w / h;
		c.aspect = w / h;
		// longe o bastante para caber a toda a volta
		var longe = Math.max(k.meio / tx, (k.alto * Math.cos(k.el) + k.fundo * Math.sin(k.el)) / ty) * 1.04 + k.fundo * 0.3;
		c.position.set(0, Math.sin(k.el) * longe, Math.cos(k.el) * longe);
		c.lookAt(0, 0, 0);
		c.updateProjectionMatrix();
		v.suja = true;
	}

	function desenhar(v, t) {
		v.gira += (v.alvo - v.gira) * 0.18;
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
			if (antes === null) {
				if (e.pointerType === 'mouse' && !calmo.matches) {
					var r = v.area.getBoundingClientRect();
					v.rato = ((e.clientX - r.left) / r.width - 0.5) * 0.5;
					v.suja = true;
				}
				return;
			}
			var d = e.clientX - antes;
			antes = e.clientX;
			andou += Math.abs(d);
			v.alvo += d * 0.012;
			v.suja = true;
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
			if (v.visivel && !v.cena && !v.falhou) {
				try { v.falhou = !montar(v); } catch (erro) { v.falhou = true; if (window.console) { console.warn(erro); } }
			}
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
			if (v.visivel && v.cena && v.w && (v.suja || !calmo.matches || Math.abs(v.alvo - v.gira) > 0.002)) {
				desenhar(v, agora / 1000);
			}
		});
	});
})();
