/* ALES — ícones próprios numa grelha 24×24, em 3D (three.js r147) ou em SVG quando não há WebGL.
   Cada ícone é uma lista de peças; em cada peça o primeiro contorno é o de fora e os outros são furos.
   Comandos: M, L, Q, C, Z; O cx cy r (círculo); T x1 y1 x2 y2 w (traço grosso); G cx cy r1 r2 n (roda dentada). */
(function () {
	'use strict';

	var ICONES = {
		escudo: ['M12 1.8 L21.2 5.4 L21.2 11 C21.2 16.6 17.4 20.6 12 22.4 C6.6 20.6 2.8 16.6 2.8 11 L2.8 5.4 Z M12 4.4 L18.8 7 L18.8 11 C18.8 15.2 16 18.4 12 19.9 C8 18.4 5.2 15.2 5.2 11 L5.2 7 Z', 'T 8.4 11.8 11 14.4 2', 'T 11 14.4 15.8 9.2 2'],
		impressora: ['M2.8 21.4 L2.8 3 L5 3 L5 21.4 Z', 'M19 21.4 L19 3 L21.2 3 L21.2 21.4 Z', 'M5 3 L19 3 L19 5.2 L5 5.2 Z', 'M9.6 5.2 L14.4 5.2 L14.4 8.6 L12 11 L9.6 8.6 Z', 'M6.6 18 L17.4 18 L17.4 20.2 L6.6 20.2 Z', 'M9 12.8 L15 12.8 L15 18 L9 18 Z'],
		carro: ['M2.5 16.5 L2.5 12.8 Q2.5 11.6 3.8 11.3 L6.3 10.6 L8.4 7.4 Q9 6.5 10.2 6.5 L15 6.5 Q16 6.5 16.7 7.3 L19.2 10.6 L20.6 11 Q21.7 11.4 21.7 12.7 L21.7 16.5 L19.9 16.5 Q19.7 13.8 17.2 13.8 Q14.7 13.8 14.5 16.5 L9.9 16.5 Q9.7 13.8 7.2 13.8 Q4.7 13.8 4.5 16.5 Z M9.4 8.1 L11.7 8.1 L11.7 10.4 L7.9 10.4 Z M13 8.1 L15.2 8.1 L17 10.4 L13 10.4 Z', 'O 7.2 16.8 2.1 O 7.2 16.8 0.8', 'O 17.2 16.8 2.1 O 17.2 16.8 0.8'],
		moto: ['O 5.2 16.2 3.6 O 5.2 16.2 2.2', 'O 18.8 16.2 3.6 O 18.8 16.2 2.2', 'M4.4 15.4 L8.4 10.8 L12.8 10.8 L14.8 9.2 L13.6 7 L17.4 7 L17.8 8.8 L16.9 9.8 L19.7 15.6 L18 16.5 L15 11.6 L13.2 15.2 L9.2 15.2 L8 13.6 L5.8 16.4 Z'],
		classico: ['M2.5 16.4 L2.5 13.2 Q2.5 12.1 3.7 11.9 L6.4 11.4 Q7.1 6.6 12.2 6.6 Q17 6.6 17.7 11.3 L20.2 11.9 Q21.6 12.4 21.6 14 L21.6 16.4 L19.8 16.4 Q19.6 13.8 17.1 13.8 Q14.6 13.8 14.4 16.4 L9.8 16.4 Q9.6 13.8 7.1 13.8 Q4.6 13.8 4.4 16.4 Z M8.6 11.2 Q9.2 8.4 11.4 8.3 L11.4 11.2 Z M12.8 8.3 Q15.3 8.6 15.8 11.2 L12.8 11.2 Z', 'O 7.1 16.8 2 O 7.1 16.8 0.9', 'O 17.1 16.8 2 O 17.1 16.8 0.9'],
		bicicleta: ['O 5.5 15.5 4 O 5.5 15.5 3.1', 'O 18.5 15.5 4 O 18.5 15.5 3.1', 'T 5.5 15.5 9 9.5 1.1', 'T 9 9.5 16 9.5 1.1', 'T 16 9.5 11.2 15.5 1.1', 'T 11.2 15.5 5.5 15.5 1.1', 'T 9 9.5 11.2 15.5 1.1', 'T 15 6.5 18.5 15.5 1.1', 'T 15 6.5 17.5 6.5 1.1', 'T 7.8 8 10.2 8 1.2'],
		casa: ['M12 2.8 L22.2 11.6 L19.6 11.6 L19.6 21 L14.3 21 L14.3 14.6 L9.7 14.6 L9.7 21 L4.4 21 L4.4 11.6 L1.8 11.6 Z', 'M16.2 3.8 L18.8 3.8 L18.8 8.6 L16.2 6.4 Z'],
		condominio: ['M3.5 21.5 L3.5 3.5 L14.5 3.5 L14.5 21.5 L10.8 21.5 L10.8 17.8 L7.2 17.8 L7.2 21.5 Z M5.8 6 L8 6 L8 8.2 L5.8 8.2 Z M10 6 L12.2 6 L12.2 8.2 L10 8.2 Z M5.8 10.6 L8 10.6 L8 12.8 L5.8 12.8 Z M10 10.6 L12.2 10.6 L12.2 12.8 L10 12.8 Z', 'M15.8 9 L21 9 L21 21.5 L15.8 21.5 Z M17.4 11 L19.4 11 L19.4 13 L17.4 13 Z M17.4 15 L19.4 15 L19.4 17 L17.4 17 Z'],
		saude: ['M8.8 3 L15.2 3 L15.2 8.8 L21 8.8 L21 15.2 L15.2 15.2 L15.2 21 L8.8 21 L8.8 15.2 L3 15.2 L3 8.8 L8.8 8.8 Z'],
		vida: ['M12 21 C6 16.6 2.5 13.2 2.5 8.9 C2.5 5.9 4.8 3.8 7.5 3.8 C9.4 3.8 11 4.8 12 6.5 C13 4.8 14.6 3.8 16.5 3.8 C19.2 3.8 21.5 5.9 21.5 8.9 C21.5 13.2 18 16.6 12 21 Z'],
		acidentes: ['T 6.2 17.8 17.8 6.2 7.6 T 8.5 12.2 11.8 15.5 0.6 T 12.2 8.5 15.5 11.8 0.6 O 11.1 11.1 0.55 O 12.9 12.9 0.55 O 11.1 12.9 0.55 O 12.9 11.1 0.55'],
		trabalho: ['M4 15.4 Q4 8.2 9 6.2 L9 11 L10.4 11 L10.4 4.4 L13.6 4.4 L13.6 11 L15 11 L15 6.2 Q20 8.2 20 15.4 Z', 'M2.2 16.6 L20 16.6 Q22.6 16.6 22.6 18.6 L22.6 19.4 L3.4 19.4 Q2.2 19.4 2.2 18.2 Z'],
		animais: ['M12 11.6 C15 11.6 18.2 16 18.2 18.3 C18.2 20.5 16.1 20.9 14.7 20.3 C13.6 19.9 12.8 19.6 12 19.6 C11.2 19.6 10.4 19.9 9.3 20.3 C7.9 20.9 5.8 20.5 5.8 18.3 C5.8 16 9 11.6 12 11.6 Z', 'O 5 10.9 2.2', 'O 9 6.2 2.4', 'O 15 6.2 2.4', 'O 19 10.9 2.2'],
		viagem: ['M10.8 3.2 Q12 1.6 13.2 3.2 L13.4 8.8 L21.6 13.4 L21.6 15.6 L13.4 13.1 L13.2 18 L15.7 19.8 L15.7 21.6 L12 20.5 L8.3 21.6 L8.3 19.8 L10.8 18 L10.6 13.1 L2.4 15.6 L2.4 13.4 L10.6 8.8 Z'],
		barco: ['M12.6 2.4 L19.8 14.2 L12.6 14.2 Z', 'M11 4.6 L11 14.2 L4.8 14.2 Z', 'M2.2 16 L21.8 16 L18.8 20.2 Q18.3 20.9 17.2 20.9 L6.8 20.9 Q5.7 20.9 5.2 20.2 Z'],
		caca: ['O 12 12 9 O 12 12 7.2', 'O 12 12 4.2 O 12 12 2.4', 'T 12 1.6 12 6.2 1.4', 'T 12 17.8 12 22.4 1.4', 'T 1.6 12 6.2 12 1.4', 'T 17.8 12 22.4 12 1.4'],
		poupanca: ['M4.5 12.2 C4.5 8.6 8 6.6 12 6.6 C13.2 6.6 14.4 6.8 15.4 7.2 L18.6 5.1 L18.3 9 C19.3 9.8 20 10.7 20.3 11.7 L22.1 11.9 L22.1 15.1 L20.1 15.5 C19.5 16.7 18.6 17.7 17.4 18.4 L17.4 21.2 L14.7 21.2 L14.3 19.2 C13.5 19.4 12.8 19.4 12 19.4 C11.2 19.4 10.4 19.3 9.7 19.1 L9.2 21.2 L6.5 21.2 L6.6 17.9 C5.3 16.7 4.7 15.4 4.6 14.1 L2.9 13.7 L2.9 12.1 Z M8.6 9.6 L13.2 9.6 L13.2 10.8 L8.6 10.8 Z O 16.6 11.2 0.9', 'O 10.8 3.4 2.2 O 10.8 3.4 1'],
		rc: ['T 12 4.5 12 19 1.6', 'T 4.8 6.8 19.2 6.8 1.5', 'M7.4 20.9 L16.6 20.9 L16.6 18.9 L7.4 18.9 Z', 'M1.4 13.2 L8.6 13.2 Q8.1 16.8 5 16.8 Q1.9 16.8 1.4 13.2 Z', 'M15.4 13.2 L22.6 13.2 Q22.1 16.8 19 16.8 Q15.9 16.8 15.4 13.2 Z', 'T 4.8 6.8 2 13.2 0.7', 'T 4.8 6.8 8 13.2 0.7', 'T 19.2 6.8 16 13.2 0.7', 'T 19.2 6.8 22 13.2 0.7', 'O 12 4.2 1.7'],
		empresa: ['M2.8 21.2 L2.8 10 L8.4 13.2 L8.4 10 L14 13.2 L14 10 L17.8 12.2 L17.8 3.8 L21.2 3.8 L21.2 21.2 Z M5.6 15.8 L7.8 15.8 L7.8 18.4 L5.6 18.4 Z M10.9 15.8 L13.1 15.8 L13.1 18.4 L10.9 18.4 Z M16.2 15.8 L18.4 15.8 L18.4 18.4 L16.2 18.4 Z'],
		frota: ['M1.8 5.8 L14 5.8 L14 15.6 L1.8 15.6 Z', 'M15 8.8 L19 8.8 L22.2 12.6 L22.2 15.6 L15 15.6 Z M16.6 10.4 L18.4 10.4 L20.6 12.8 L16.6 12.8 Z', 'O 6 17.6 2.2 O 6 17.6 0.9', 'O 18 17.6 2.2 O 18 17.6 0.9'],
		grupo: ['O 12 6.8 3.2', 'M6.4 20.5 Q6.4 12.2 12 12.2 Q17.6 12.2 17.6 20.5 Z', 'O 4.6 9.2 2.2', 'M0.8 19 Q0.8 13.4 4.6 13.4 Q5.8 13.4 6.6 14 Q4.9 16.2 4.9 19 Z', 'O 19.4 9.2 2.2', 'M23.2 19 Q23.2 13.4 19.4 13.4 Q18.2 13.4 17.4 14 Q19.1 16.2 19.1 19 Z'],
		caixa: ['M12 2.4 L21.2 7 L12 11.6 L2.8 7 Z', 'M2.8 8.8 L11.2 13 L11.2 21.8 L2.8 17.6 Z', 'M21.2 8.8 L12.8 13 L12.8 21.8 L21.2 17.6 Z'],
		engrenagem: ['G 12 12 10.4 7.8 8 O 12 12 3.4'],
		portatil: ['M4.6 4.8 L19.4 4.8 Q20.6 4.8 20.6 6 L20.6 16.2 L3.4 16.2 L3.4 6 Q3.4 4.8 4.6 4.8 Z M5.6 7 L18.4 7 L18.4 14 L5.6 14 Z', 'M1.4 17.2 L22.6 17.2 L22.2 18.6 Q21.9 19.3 21.1 19.3 L2.9 19.3 Q2.1 19.3 1.8 18.6 Z'],
		pasta: ['M2.8 8 L21.2 8 L21.2 20 L2.8 20 Z M5 12.6 L19 12.6 L19 13.6 L5 13.6 Z', 'M8.4 7.6 L8.4 5 Q8.4 4 9.4 4 L14.6 4 Q15.6 4 15.6 5 L15.6 7.6 L13.8 7.6 L13.8 5.8 L10.2 5.8 L10.2 7.6 Z']
	};

	/* Transforma uma peça em listas de pontos [x, y]. */
	function contornos(d) {
		var t = d.split(' '), i = 0, saida = [], atual = null, x = 0, y = 0;
		function n() { return parseFloat(t[i++]); }
		function fechar() { if (atual) { saida.push(atual); atual = null; } }
		function arco(lista, cx, cy, r, de, ate, passos) {
			for (var k = 0; k <= passos; k++) {
				var a = de + (ate - de) * k / passos;
				lista.push([cx + r * Math.cos(a), cy + r * Math.sin(a)]);
			}
		}
		while (i < t.length) {
			var c = t[i++], v, p = [], k, u, m;
			// Os comandos de curva e de caminho podem vir colados ao primeiro número ("M12").
			if (c.length > 1) { t.splice(i, 0, c.slice(1)); c = c.charAt(0); }
			if (c === 'M') { fechar(); x = n(); y = n(); atual = [[x, y]]; }
			else if (c === 'L') { x = n(); y = n(); atual.push([x, y]); }
			else if (c === 'Q') {
				v = [x, y, n(), n(), n(), n()];
				for (k = 1; k <= 8; k++) {
					u = k / 8; m = 1 - u;
					atual.push([m * m * v[0] + 2 * m * u * v[2] + u * u * v[4], m * m * v[1] + 2 * m * u * v[3] + u * u * v[5]]);
				}
				x = v[4]; y = v[5];
			} else if (c === 'C') {
				v = [x, y, n(), n(), n(), n(), n(), n()];
				for (k = 1; k <= 12; k++) {
					u = k / 12; m = 1 - u;
					atual.push([m * m * m * v[0] + 3 * m * m * u * v[2] + 3 * m * u * u * v[4] + u * u * u * v[6],
						m * m * m * v[1] + 3 * m * m * u * v[3] + 3 * m * u * u * v[5] + u * u * u * v[7]]);
				}
				x = v[6]; y = v[7];
			} else if (c === 'Z') { fechar(); }
			else if (c === 'O') {
				fechar(); v = [n(), n(), n()];
				arco(p, v[0], v[1], v[2], 0, Math.PI * 2 * 23 / 24, 23);
				saida.push(p);
			} else if (c === 'T') {
				fechar(); v = [n(), n(), n(), n(), n() / 2];
				var a = Math.atan2(v[3] - v[1], v[2] - v[0]);
				arco(p, v[2], v[3], v[4], a - Math.PI / 2, a + Math.PI / 2, 8);
				arco(p, v[0], v[1], v[4], a + Math.PI / 2, a + Math.PI * 1.5, 8);
				saida.push(p);
			} else if (c === 'G') {
				fechar(); v = [n(), n(), n(), n(), n()];
				for (k = 0; k < v[4]; k++) {
					var passo = Math.PI * 2 / v[4], base = k * passo;
					arco(p, v[0], v[1], v[2], base, base + passo * 0.4, 3);
					arco(p, v[0], v[1], v[3], base + passo * 0.55, base + passo * 0.85, 3);
				}
				saida.push(p);
			} else {
				throw new Error('ícone: comando desconhecido ' + c);
			}
		}
		fechar();
		return saida;
	}

	function svg(nome) {
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' + (ICONES[nome] || []).map(function (peca) {
			return '<path fill-rule="evenodd" d="' + contornos(peca).map(function (c) {
				return 'M' + c.map(function (p) { return p[0].toFixed(2) + ' ' + p[1].toFixed(2); }).join('L') + 'Z';
			}).join('') + '"/>';
		}).join('') + '</svg>';
	}

	function temWebGL() {
		try {
			var c = document.createElement('canvas');
			return !!(window.THREE && (c.getContext('webgl2') || c.getContext('webgl')));
		} catch (e) { return false; }
	}

	var calmo = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
	if (window.THREE && THREE.ColorManagement) { THREE.ColorManagement.legacyMode = false; }

	/* ---------- ícone em 3D ---------- */
	var cache = {};
	function malha(nome, corFace, corLado) {
		var e = 2 / 24;
		if (!cache[nome]) {
			cache[nome] = ICONES[nome].map(function (peca, i) {
				var cs = contornos(peca).map(function (c) {
					return c.map(function (p) { return new THREE.Vector2((p[0] - 12) * e, (12 - p[1]) * e); });
				});
				var forma = new THREE.Shape(cs[0]);
				cs.slice(1).forEach(function (f) { forma.holes.push(new THREE.Path(f)); });
				var g = new THREE.ExtrudeGeometry(forma, { depth: 0.26, bevelEnabled: true, bevelThickness: 0.035, bevelSize: 0.022, bevelOffset: -0.022, bevelSegments: 2 });
				g.translate(0, 0, -0.13 + i * 0.004); // o desvio evita que peças sobrepostas cintilem.
				return g;
			});
		}
		var face = new THREE.MeshStandardMaterial({ color: corFace || 0xf4f4f2, roughness: 0.4, metalness: 0.15, emissive: corFace ? 0x000000 : 0x474747 });
		var lado = new THREE.MeshStandardMaterial({ color: corLado || 0x6f6f77, roughness: 0.35, metalness: 0.55 });
		var grupo = new THREE.Group();
		cache[nome].forEach(function (g) { grupo.add(new THREE.Mesh(g, [face, lado])); });
		return grupo;
	}

	function luzes(scene) {
		scene.add(new THREE.HemisphereLight(0xffffff, 0x26262c, 0.75));
		var sol = new THREE.DirectionalLight(0xffffff, 0.8);
		sol.position.set(-3, 4, 5);
		scene.add(sol);
		var contra = new THREE.DirectionalLight(0xffffff, 0.35);
		contra.position.set(4, -1, -3);
		scene.add(contra);
	}

	function cenaIcone(nome, fase) {
		var scene = new THREE.Scene(), camera = new THREE.PerspectiveCamera(30, 1, 0.1, 50);
		var objeto = malha(nome), giro = 0;
		luzes(scene);
		scene.add(objeto);
		camera.position.set(0, 0, 4.4);
		return {
			scene: scene, camera: camera,
			atualizar: function (t, dt, quente) {
				if (quente) { giro += dt * 4; } else if (giro % (Math.PI * 2) > 0.05) { giro += dt * 6; if (giro % (Math.PI * 2) < 0.4) { giro = 0; } }
				objeto.rotation.y = calmo.matches ? -0.35 : Math.sin(t * 1.1 + fase) * 0.5 + giro;
				objeto.rotation.x = 0.08;
			}
		};
	}

	/* ---------- um só renderizador para todos os ícones: desenha cada cena e copia para o canvas 2D ---------- */
	var pintor = null, alvos = [], antes = null, ultimo = 0;

	function ciclo(agora) {
		requestAnimationFrame(ciclo);
		if (agora - ultimo < 31) { return; } // cerca de 30 imagens por segundo chegam e poupam bateria.
		ultimo = agora;
		var dt = antes === null ? 0.033 : Math.min(0.08, (agora - antes) / 1000);
		antes = agora;
		var dpr = Math.min(window.devicePixelRatio || 1, 2);
		alvos.forEach(function (a) {
			if (!a.visivel || (calmo.matches && a.desenhado)) { return; }
			var w = Math.round(a.canvas.clientWidth * dpr), h = Math.round(a.canvas.clientHeight * dpr);
			if (!w || !h) { return; }
			if (a.canvas.width !== w || a.canvas.height !== h) { a.canvas.width = w; a.canvas.height = h; }
			var tela = pintor.domElement;
			if (tela.width < w || tela.height < h) { pintor.setSize(Math.max(tela.width, w), Math.max(tela.height, h), false); }
			a.cena.camera.aspect = w / h;
			a.cena.camera.updateProjectionMatrix();
			a.cena.atualizar(agora / 1000, dt, a.quente);
			pintor.setViewport(0, 0, w, h);
			pintor.setScissor(0, 0, w, h);
			pintor.render(a.cena.scene, a.cena.camera);
			a.ctx.clearRect(0, 0, w, h);
			a.ctx.drawImage(pintor.domElement, 0, pintor.domElement.height - h, w, h, 0, 0, w, h);
			a.desenhado = true;
		});
	}

	/**
	 * Põe os ícones 3D em todos os canvas[data-icone]. "cenas" troca o ícone por uma cena própria.
	 * Sem WebGL, cada canvas é trocado pelo desenho em SVG.
	 */
	function montar(cenas) {
		var telas = Array.prototype.slice.call(document.querySelectorAll('canvas[data-icone]'));
		if (!temWebGL()) {
			telas.forEach(function (c) {
				var s = document.createElement('span');
				s.className = c.className + ' al-svg';
				s.innerHTML = svg(c.getAttribute('data-icone'));
				c.parentNode.replaceChild(s, c);
			});
			return;
		}
		try {
			pintor = new THREE.WebGLRenderer({ antialias: true, alpha: true });
		} catch (e) { return; }
		pintor.setPixelRatio(1);
		pintor.outputEncoding = THREE.sRGBEncoding;
		pintor.setScissorTest(true);
		pintor.setClearColor(0x000000, 0);
		var observador = window.IntersectionObserver && new IntersectionObserver(function (entradas) {
			entradas.forEach(function (en) { en.target.alvo.visivel = en.isIntersecting; en.target.alvo.desenhado = false; });
		});
		telas.forEach(function (canvas, i) {
			var nome = canvas.getAttribute('data-icone');
			var propria = cenas && cenas[canvas.getAttribute('data-cena')];
			var alvo = { canvas: canvas, ctx: canvas.getContext('2d'), cena: propria ? propria() : cenaIcone(nome, i), visivel: true, quente: false };
			canvas.alvo = alvo;
			alvos.push(alvo);
			if (observador) { observador.observe(canvas); }
			var dono = canvas.closest('a, li') || canvas;
			['pointerenter', 'focusin'].forEach(function (ev) { dono.addEventListener(ev, function () { alvo.quente = true; }); });
			['pointerleave', 'focusout'].forEach(function (ev) { dono.addEventListener(ev, function () { alvo.quente = false; }); });
		});
		window.addEventListener('resize', function () { alvos.forEach(function (a) { a.desenhado = false; }); });
		requestAnimationFrame(ciclo);
	}

	/* Inclina o cartão na direção do rato (CSS 3D). */
	function inclinar(seletor) {
		if (calmo.matches) { return; }
		document.querySelectorAll(seletor).forEach(function (el) {
			el.addEventListener('pointermove', function (e) {
				if (e.pointerType === 'touch') { return; }
				var r = el.getBoundingClientRect();
				el.style.setProperty('--ry', ((e.clientX - r.left) / r.width - 0.5) * 16 + 'deg');
				el.style.setProperty('--rx', (0.5 - (e.clientY - r.top) / r.height) * 14 + 'deg');
			});
			el.addEventListener('pointerleave', function () {
				el.style.removeProperty('--rx');
				el.style.removeProperty('--ry');
			});
		});
	}

	window.AlesIcones = { ICONES: ICONES, contornos: contornos, svg: svg, malha: malha, luzes: luzes, montar: montar, inclinar: inclinar, temWebGL: temWebGL, calmo: calmo };
})();
