/* ALES — página principal e página de seguros.
   O logo é montado em 3D (precisa de three.min.js r147, MIT); o resto são imagens 3D já desenhadas. */
(function () {
	'use strict';
	var calmo = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
	function temWebGL() {
		try {
			var c = document.createElement('canvas');
			return !!(window.THREE && (c.getContext('webgl2') || c.getContext('webgl')));
		} catch (e) { return false; }
	}

	/* Contornos do logo da ALES (vetorizados do ficheiro original). */
	var LOGO = {"w":814.8,"h":677.5,"pecas":[{"o":[[735.0,22.5],[619.5,80.8],[533.2,126.8],[477.5,157.8],[435.5,179.8],[355.2,219.8],[314.5,242.8],[306.5,245.8],[301.0,246.0],[297.0,244.5],[293.8,241.0],[292.8,238.2],[292.8,233.0],[362.5,101.8],[363.5,101.5],[369.0,109.2],[387.2,142.5],[405.2,171.5],[494.8,125.5],[476.8,91.0],[439.8,27.0],[431.8,16.0],[425.5,9.8],[420.2,6.0],[410.5,1.8],[398.2,0.0],[309.5,0.0],[307.2,0.8],[303.2,4.8],[297.0,15.0],[109.0,359.0],[96.0,383.8],[94.0,389.2],[200.8,389.5],[226.0,385.5],[247.2,380.5],[289.5,367.5],[322.0,354.5],[363.5,335.5],[389.5,322.5],[422.2,304.5],[455.5,284.5],[498.2,255.5],[543.5,220.5],[578.0,190.8],[611.5,159.5],[669.8,100.0],[708.8,56.0]],"b":[]},{"o":[[479.2,294.2],[486.0,308.0],[532.5,389.5],[645.2,389.2],[557.5,236.8],[550.5,240.8],[515.2,268.8]],"b":[]},{"o":[[89.0,455.5],[57.0,531.8],[0.0,672.5],[52.2,672.5],[67.8,632.2],[69.2,631.0],[165.5,631.0],[167.0,632.5],[183.0,672.5],[234.5,672.8],[232.8,666.2],[224.8,649.5],[146.5,456.2],[145.5,455.5]],"b":[[[116.5,505.8],[118.0,506.8],[150.0,588.5],[149.5,590.0],[84.8,590.0],[84.0,589.2]]]},{"o":[[259.8,455.5],[259.0,456.5],[259.2,672.2],[414.5,672.5],[415.5,666.0],[415.8,641.5],[414.2,628.0],[308.0,628.2],[307.0,627.5],[307.2,456.0]],"b":[]},{"o":[[444.2,455.5],[444.0,672.2],[605.5,672.2],[605.8,635.8],[604.2,628.0],[492.8,628.2],[491.8,627.2],[491.8,586.0],[493.0,585.0],[593.8,584.8],[593.5,542.5],[492.5,542.5],[491.8,541.5],[492.0,501.2],[602.5,501.0],[604.8,490.8],[604.8,461.5],[603.8,456.0]],"b":[]},{"o":[[675.2,457.8],[664.0,463.0],[653.2,470.8],[644.2,481.0],[637.0,495.0],[634.0,505.8],[633.0,524.5],[635.0,536.2],[640.0,548.2],[645.0,555.2],[652.5,562.5],[661.5,568.5],[671.8,573.2],[695.5,580.5],[739.0,589.5],[747.0,591.8],[755.5,595.5],[759.5,598.5],[765.0,605.0],[766.5,612.0],[766.0,616.5],[764.0,621.2],[759.2,626.5],[747.8,632.8],[730.8,636.8],[714.2,636.8],[701.5,633.8],[689.8,627.0],[685.0,622.0],[682.0,617.2],[678.5,606.8],[630.2,606.0],[629.5,607.8],[631.0,620.5],[634.0,631.2],[637.2,638.2],[644.0,648.2],[651.5,655.5],[660.2,661.5],[677.5,669.5],[701.2,675.5],[723.5,677.5],[744.2,676.5],[757.0,674.5],[768.2,671.5],[782.2,665.5],[790.2,660.5],[800.8,650.8],[807.5,641.0],[812.8,627.8],[814.8,615.8],[814.8,603.2],[811.8,588.8],[806.8,578.2],[800.8,570.5],[794.0,564.5],[785.2,559.0],[776.2,554.8],[750.2,546.8],[706.5,537.8],[693.8,532.8],[687.5,528.5],[683.8,524.2],[681.8,519.2],[681.8,510.8],[684.8,504.0],[693.8,496.5],[706.0,492.5],[722.2,491.8],[738.5,494.5],[749.2,499.5],[759.0,508.2],[762.0,512.8],[764.2,518.5],[808.5,519.2],[809.2,518.0],[807.8,506.8],[804.8,496.2],[801.8,489.5],[794.5,478.2],[783.5,467.8],[769.5,459.8],[754.2,454.8],[735.8,451.8],[703.0,451.8],[689.5,453.8]],"b":[]}]};

	function dentro(x, y, p) {
		var d = false;
		for (var i = 0, j = p.length - 1; i < p.length; j = i++) {
			if ((p[i][1] > y) !== (p[j][1] > y) && x < (p[j][0] - p[i][0]) * (y - p[i][1]) / (p[j][1] - p[i][1]) + p[i][0]) { d = !d; }
		}
		return d;
	}

	function noLogo(x, y) {
		return LOGO.pecas.some(function (p) {
			return dentro(x, y, p.o) && !p.b.some(function (b) { return dentro(x, y, b); });
		});
	}

	function material(cor, rugoso, metal, mais) {
		var m = new THREE.MeshStandardMaterial({ color: cor, roughness: rugoso, metalness: metal });
		for (var k in mais) { m[k] = mais[k]; }
		return m;
	}

	function logo(canvas) {
		var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
		renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
		renderer.outputEncoding = THREE.sRGBEncoding;
		var scene = new THREE.Scene(), camera = new THREE.PerspectiveCamera(30, 1, 0.1, 100);
		var grupo = new THREE.Group();
		scene.add(grupo);
		scene.add(new THREE.HemisphereLight(0xffffff, 0x202026, 0.7));
		var sol = new THREE.DirectionalLight(0xffffff, 0.75);
		sol.position.set(-4, 6, 8);
		scene.add(sol);
		var contra = new THREE.DirectionalLight(0xffffff, 0.45);
		contra.position.set(6, -2, -3);
		scene.add(contra);
		var brilho = new THREE.PointLight(0xffffff, 0, 14);
		scene.add(brilho);

		var E = 10 / LOGO.w, alturaLogo = LOGO.h * E;
		function v2(q) { return new THREE.Vector2((q[0] - LOGO.w / 2) * E, (LOGO.h / 2 - q[1]) * E); }

		/* Peça final, lisa. */
		var solido = new THREE.Group();
		// Um pouco de luz própria nas faces: o branco fica igual ao do logo.
		var face = material(0xf4f4f2, 0.42, 0.18, { transparent: true, opacity: 0, emissive: new THREE.Color(0x5c5c5c) });
		var lado = material(0x85858d, 0.32, 0.6, { transparent: true, opacity: 0 });
		LOGO.pecas.forEach(function (p) {
			var forma = new THREE.Shape(p.o.map(v2));
			p.b.forEach(function (b) { forma.holes.push(new THREE.Path(b.map(v2))); });
			var g = new THREE.ExtrudeGeometry(forma, { depth: 0.55, bevelEnabled: true, bevelThickness: 0.06, bevelSize: 0.03, bevelOffset: -0.03, bevelSegments: 2 });
			g.translate(0, 0, -0.28);
			solido.add(new THREE.Mesh(g, [face, lado]));
		});
		grupo.add(solido);

		/* Blocos que montam o logo de baixo para cima, como numa impressão 3D. */
		var passo = LOGO.w / 56, blocos = [], x, y;
		for (y = passo / 2; y < LOGO.h; y += passo) {
			for (x = passo / 2; x < LOGO.w; x += passo) {
				if (noLogo(x, y)) {
					var alvo = v2([x, y]);
					blocos.push({
						x: alvo.x, y: alvo.y,
						dx: alvo.x + (Math.random() - 0.5) * 9, dy: alvo.y - 3 - Math.random() * 6, dz: (Math.random() - 0.3) * 9,
						rx: (Math.random() - 0.5) * 7, ry: (Math.random() - 0.5) * 7,
						atraso: (1 - y / LOGO.h) * 1.5 + Math.random() * 0.35
					});
				}
			}
		}
		var cubos = new THREE.InstancedMesh(new THREE.BoxGeometry(passo * E * 0.9, passo * E * 0.9, 0.55), material(0xf4f4f2, 0.45, 0.25, { emissive: new THREE.Color(0x5c5c5c) }), blocos.length);
		cubos.frustumCulled = false;
		grupo.add(cubos);

		var linha = new THREE.Mesh(new THREE.BoxGeometry(11, 0.025, 0.7), new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0 }));
		grupo.add(linha);

		var pontos = [];
		for (var i = 0; i < 260; i++) { pontos.push((Math.random() - 0.5) * 22, (Math.random() - 0.5) * 13, -Math.random() * 9 + 1); }
		var poeira = new THREE.BufferGeometry();
		poeira.setAttribute('position', new THREE.Float32BufferAttribute(pontos, 3));
		var nuvem = new THREE.Points(poeira, new THREE.PointsMaterial({ color: 0xffffff, size: 0.035, transparent: true, opacity: 0.35 }));
		scene.add(nuvem);

		function medir() {
			var w = Math.max(1, canvas.clientWidth), h = Math.max(1, canvas.clientHeight);
			renderer.setSize(w, h, false);
			camera.aspect = w / h;
			var t = 2 * Math.tan(camera.fov * Math.PI / 360);
			camera.position.set(0, 0, Math.max(alturaLogo * 1.16 / t, 11.4 / (t * camera.aspect)) + 0.5);
			camera.updateProjectionMatrix();
		}
		medir();
		if (window.ResizeObserver) { new ResizeObserver(medir).observe(canvas); } else { window.addEventListener('resize', medir); }

		var obj = new THREE.Object3D(), mx = 0, my = 0, inicio = null, visivel = true;
		window.addEventListener('pointermove', function (e) {
			mx = e.clientX / window.innerWidth * 2 - 1;
			my = e.clientY / window.innerHeight * 2 - 1;
		}, { passive: true });
		canvas.addEventListener('click', function () { inicio = null; });
		if (window.IntersectionObserver) {
			new IntersectionObserver(function (es) { visivel = es[es.length - 1].isIntersecting; }).observe(canvas);
		}

		function suave(u) { return 1 - Math.pow(1 - u, 3); }

		function quadro(agora) {
			requestAnimationFrame(quadro);
			if (!visivel) { return; }
			var t = agora / 1000;
			if (inicio === null) { inicio = t; }
			var passado = calmo.matches ? 99 : t - inicio;
			var fim = 2.75, troca = Math.min(1, Math.max(0, (passado - fim) / 0.6));

			cubos.visible = troca < 1;
			if (cubos.visible) {
				for (var k = 0; k < blocos.length; k++) {
					var b = blocos[k], u = suave(Math.min(1, Math.max(0, (passado - b.atraso) / 0.9)));
					obj.position.set(b.dx + (b.x - b.dx) * u, b.dy + (b.y - b.dy) * u, b.dz * (1 - u));
					obj.rotation.set(b.rx * (1 - u), b.ry * (1 - u), 0);
					obj.scale.setScalar(u === 0 ? 0 : 1 - troca);
					obj.updateMatrix();
					cubos.setMatrixAt(k, obj.matrix);
				}
				cubos.instanceMatrix.needsUpdate = true;
			}
			var opaco = troca >= 1;
			if (face.transparent === opaco) {
				face.transparent = lado.transparent = !opaco;
				face.needsUpdate = lado.needsUpdate = true;
			}
			face.opacity = lado.opacity = troca;
			solido.visible = troca > 0;

			var subida = (passado - 0.45) / 1.6;
			linha.visible = subida > 0 && subida < 1;
			linha.position.y = -alturaLogo / 2 + subida * alturaLogo;
			linha.material.opacity = 0.75 * Math.sin(Math.PI * Math.min(1, Math.max(0, subida)));

			var depois = Math.max(0, passado - fim), ciclo = (depois % 7) / 1.6;
			brilho.intensity = !calmo.matches && depois > 0 && ciclo < 1 ? 1.4 * Math.sin(Math.PI * ciclo) : 0;
			brilho.position.set(-7 + 14 * ciclo, 1.5, 2.2);

			if (!calmo.matches) {
				var ry = Math.sin(t * 0.45) * 0.2 + mx * 0.3, rx = Math.sin(t * 0.31) * 0.04 + my * 0.14;
				grupo.rotation.y += (ry - grupo.rotation.y) * 0.05;
				grupo.rotation.x += (rx - grupo.rotation.x) * 0.05;
				nuvem.rotation.y = Math.sin(t * 0.05) * 0.25 + mx * 0.05;
				nuvem.position.y = Math.sin(t * 0.2) * 0.2;
			}
			renderer.render(scene, camera);
		}
		requestAnimationFrame(quadro);
	}

	/* Seguros: os ícones giram à volta do escudo; os de trás ficam mais pequenos e escuros. */
	function orbita(palco) {
		var itens = Array.prototype.slice.call(palco.querySelectorAll('.al-orbita__item'));
		var visivel = true;
		function pintar(t) {
			var rx = palco.clientWidth * 0.39, ry = palco.clientHeight * 0.3;
			itens.forEach(function (el, k) {
				var a = t * 0.28 + k / itens.length * Math.PI * 2, z = Math.sin(a);
				var x = Math.cos(a) * rx, y = z * ry + Math.sin(t * 1.2 + k * 1.7) * 6;
				el.style.transform = 'translate(-50%, -50%) translate(' + x.toFixed(1) + 'px, ' + y.toFixed(1) + 'px) scale(' + (0.82 + 0.18 * z).toFixed(3) + ')';
				el.style.zIndex = z > 0 ? 3 : 1;
				el.style.filter = 'brightness(' + Math.min(1, 0.85 + 0.35 * z).toFixed(2) + ')';
			});
		}
		pintar(0.6);
		palco.classList.add('al-orbita--pronta');
		if (calmo.matches) {
			window.addEventListener('resize', function () { pintar(0.6); });
			return;
		}
		if (window.IntersectionObserver) {
			new IntersectionObserver(function (es) { visivel = es[es.length - 1].isIntersecting; }).observe(palco);
		}
		(function quadro(agora) {
			requestAnimationFrame(quadro);
			if (visivel && agora) { pintar(agora / 1000); }
		})();
	}

	/* "Para si" / "Para empresas" (sem JavaScript ficam os dois visíveis). */
	function filtro() {
		var botoes = Array.prototype.slice.call(document.querySelectorAll('[data-al-filtro]'));
		var grupos = Array.prototype.slice.call(document.querySelectorAll('[data-al-grupo]'));
		function mostrar(qual) {
			grupos.forEach(function (g) { g.hidden = g.getAttribute('data-al-grupo') !== qual; });
			botoes.forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-al-filtro') === qual)); });
		}
		if (!botoes.length) { return; }
		botoes.forEach(function (b) { b.addEventListener('click', function () { mostrar(b.getAttribute('data-al-filtro')); }); });
		document.documentElement.classList.add('al-js');
		mostrar(window.location.hash === '#empresas' ? 'empresas' : 'particulares');
	}

	/* Inclina o botão ou cartão na direção do rato. */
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

	var tela = document.querySelector('canvas[data-al-logo]');
	if (tela && temWebGL()) {
		try {
			logo(tela);
			tela.parentNode.classList.add('al-com-3d');
		} catch (e) { if (window.console) { console.warn(e); } }
	}
	var palco = document.querySelector('.al-orbita');
	if (palco) { orbita(palco); }
	filtro();
	inclinar('.al-porta, .al-cartao');
})();
