/* ALES — página de seguros: escudo 3D com ícones em órbita, filtro e cartões.
   Precisa de three.min.js (r147, MIT) e icones.js. */
(function () {
	'use strict';
	var A = window.AlesIcones;
	if (!A) { return; }

	/* ---------- filtro "Para si" / "Para empresas" (sem JavaScript ficam os dois visíveis) ---------- */
	var botoes = Array.prototype.slice.call(document.querySelectorAll('[data-al-filtro]'));
	var grupos = Array.prototype.slice.call(document.querySelectorAll('[data-al-grupo]'));
	function mostrar(qual) {
		grupos.forEach(function (g) { g.hidden = g.getAttribute('data-al-grupo') !== qual; });
		botoes.forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-al-filtro') === qual)); });
	}
	if (botoes.length) {
		botoes.forEach(function (b) { b.addEventListener('click', function () { mostrar(b.getAttribute('data-al-filtro')); }); });
		document.documentElement.classList.add('al-js');
		mostrar(window.location.hash === '#empresas' ? 'empresas' : 'particulares');
	}

	/* ---------- o escudo com os seguros a girar à volta ---------- */
	function heroi(canvas) {
		var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
		renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
		renderer.outputEncoding = THREE.sRGBEncoding;
		var scene = new THREE.Scene(), camera = new THREE.PerspectiveCamera(32, 1, 0.1, 100), mundo = new THREE.Group();
		A.luzes(scene);
		scene.add(mundo);

		var escudo = A.malha('escudo', 0xf4f4f2, 0x777780);
		escudo.scale.setScalar(1.45);
		mundo.add(escudo);

		var orbita = new THREE.Group();
		orbita.rotation.set(0.3, 0, -0.1);
		mundo.add(orbita);
		var RX = 2.9, RZ = 2.1;
		var nomes = ['carro', 'casa', 'saude', 'animais', 'viagem', 'trabalho', 'vida', 'pasta'];
		var icones = nomes.map(function (nome) {
			var m = A.malha(nome);
			m.scale.setScalar(0.42);
			orbita.add(m);
			return m;
		});
		var curva = [];
		for (var i = 0; i < 128; i++) {
			var a = i / 128 * Math.PI * 2;
			curva.push(new THREE.Vector3(Math.cos(a) * RX, 0, Math.sin(a) * RZ));
		}
		orbita.add(new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(curva), new THREE.LineBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.16 })));

		var pontos = [];
		for (var p = 0; p < 160; p++) { pontos.push((Math.random() - 0.5) * 12, (Math.random() - 0.5) * 8, -Math.random() * 6); }
		var poeira = new THREE.BufferGeometry();
		poeira.setAttribute('position', new THREE.Float32BufferAttribute(pontos, 3));
		var nuvem = new THREE.Points(poeira, new THREE.PointsMaterial({ color: 0xffffff, size: 0.03, transparent: true, opacity: 0.4 }));
		scene.add(nuvem);

		function medir() {
			var w = Math.max(1, canvas.clientWidth), h = Math.max(1, canvas.clientHeight);
			renderer.setSize(w, h, false);
			camera.aspect = w / h;
			var t = 2 * Math.tan(camera.fov * Math.PI / 360);
			camera.position.set(0, 0.2, Math.max(5 / t, 6.6 / (t * camera.aspect)) + 1.2);
			camera.updateProjectionMatrix();
		}
		medir();
		if (window.ResizeObserver) { new ResizeObserver(medir).observe(canvas); } else { window.addEventListener('resize', medir); }

		var mx = 0, my = 0, visivel = true, desenhado = false;
		window.addEventListener('pointermove', function (e) {
			mx = e.clientX / window.innerWidth * 2 - 1;
			my = e.clientY / window.innerHeight * 2 - 1;
		}, { passive: true });
		if (window.IntersectionObserver) {
			new IntersectionObserver(function (es) { visivel = es[es.length - 1].isIntersecting; }).observe(canvas);
		}

		function quadro(agora) {
			requestAnimationFrame(quadro);
			if (!visivel || (A.calmo.matches && desenhado)) { return; }
			var t = A.calmo.matches ? 0.6 : agora / 1000;
			icones.forEach(function (m, k) {
				var a = t * 0.28 + k / icones.length * Math.PI * 2;
				m.position.set(Math.cos(a) * RX, Math.sin(t * 1.3 + k * 1.7) * 0.09, Math.sin(a) * RZ);
				m.rotation.set(-orbita.rotation.x, Math.sin(t * 0.9 + k) * 0.35, -orbita.rotation.z);
			});
			escudo.rotation.y = Math.sin(t * 0.6) * 0.45 + mx * 0.3;
			escudo.position.y = Math.sin(t * 0.9) * 0.07;
			mundo.rotation.x = my * 0.08;
			nuvem.rotation.y = Math.sin(t * 0.05) * 0.2;
			renderer.render(scene, camera);
			desenhado = true;
		}
		requestAnimationFrame(quadro);
	}

	var tela = document.querySelector('canvas[data-al-seguros]');
	if (tela) {
		if (A.temWebGL()) {
			try { heroi(tela); } catch (e) { if (window.console) { console.warn(e); } }
		} else {
			tela.parentNode.innerHTML = '<span class="al-svg al-svg--grande">' + A.svg('escudo') + '</span>';
		}
	}
	A.montar();
	A.inclinar('.al-cartao');
})();
