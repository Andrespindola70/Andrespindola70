/* ALES — mapa dos trajetos em 3D e profundidade na foto do Tesla. Precisa de three.min.js (r147, MIT).
   Contorno de Portugal: Natural Earth (domínio público). */
window.PT_CONTORNO=[[-8.777,41.941],[-8.683,42.008],[-8.59,42.053],[-8.538,42.069],[-8.323,42.115],[-8.266,42.137],[-8.213,42.134],[-8.204,42.112],[-8.174,42.069],[-8.139,42.04],[-8.13,42.018],[-8.213,41.927],[-8.225,41.896],[-8.181,41.837],[-8.174,41.82],[-8.152,41.812],[-8.094,41.814],[-7.991,41.852],[-7.921,41.884],[-7.896,41.871],[-7.693,41.888],[-7.645,41.874],[-7.613,41.858],[-7.513,41.836],[-7.404,41.834],[-7.269,41.864],[-7.21,41.895],[-7.198,41.929],[-7.195,41.955],[-7.178,41.972],[-7.147,41.981],[-7.099,41.964],[-7.03,41.951],[-6.866,41.945],[-6.833,41.964],[-6.777,41.958],[-6.704,41.935],[-6.618,41.942],[-6.575,41.913],[-6.558,41.874],[-6.553,41.79],[-6.559,41.704],[-6.542,41.673],[-6.485,41.664],[-6.392,41.665],[-6.308,41.642],[-6.243,41.602],[-6.222,41.56],[-6.213,41.532],[-6.244,41.516],[-6.289,41.455],[-6.403,41.375],[-6.566,41.304],[-6.69,41.215],[-6.776,41.108],[-6.883,41.062],[-6.916,41.038],[-6.928,41.009],[-6.858,40.878],[-6.836,40.777],[-6.818,40.654],[-6.83,40.619],[-6.836,40.483],[-6.852,40.443],[-6.848,40.411],[-6.822,40.376],[-6.81,40.343],[-6.859,40.301],[-6.948,40.252],[-7.015,40.208],[-7.033,40.168],[-7.028,40.143],[-6.916,40.057],[-6.896,40.022],[-6.911,39.937],[-6.975,39.798],[-7.037,39.714],[-7.047,39.706],[-7.118,39.682],[-7.454,39.681],[-7.536,39.662],[-7.524,39.645],[-7.445,39.536],[-7.363,39.478],[-7.335,39.465],[-7.306,39.338],[-7.172,39.135],[-7.043,39.107],[-6.998,39.056],[-7.006,38.985],[-7.046,38.907],[-7.125,38.827],[-7.22,38.771],[-7.282,38.715],[-7.286,38.649],[-7.306,38.567],[-7.336,38.501],[-7.343,38.457],[-7.106,38.181],[-6.975,38.194],[-6.958,38.188],[-6.981,38.122],[-7.023,38.045],[-7.073,38.03],[-7.185,38.006],[-7.292,37.906],[-7.379,37.786],[-7.444,37.728],[-7.504,37.585],[-7.496,37.524],[-7.467,37.428],[-7.406,37.179],[-7.494,37.168],[-7.834,37.006],[-7.94,37.005],[-8.137,37.077],[-8.484,37.1],[-8.598,37.121],[-8.739,37.075],[-8.848,37.076],[-8.935,37.016],[-8.998,37.032],[-8.926,37.166],[-8.814,37.431],[-8.819,37.592],[-8.792,37.733],[-8.823,37.872],[-8.879,37.959],[-8.802,38.184],[-8.811,38.3],[-8.881,38.447],[-8.668,38.424],[-8.734,38.482],[-8.799,38.518],[-8.862,38.51],[-8.915,38.512],[-9.096,38.455],[-9.187,38.438],[-9.213,38.448],[-9.203,38.539],[-9.25,38.657],[-9.178,38.688],[-9.093,38.697],[-9.021,38.747],[-8.977,38.803],[-9.0,38.903],[-8.938,38.998],[-8.792,39.078],[-8.867,39.066],[-8.954,39.016],[-9.091,38.835],[-9.136,38.743],[-9.252,38.713],[-9.357,38.698],[-9.41,38.708],[-9.474,38.731],[-9.48,38.799],[-9.475,38.853],[-9.431,38.96],[-9.414,39.112],[-9.353,39.248],[-9.357,39.284],[-9.375,39.338],[-9.32,39.391],[-9.251,39.426],[-9.148,39.543],[-9.004,39.821],[-8.838,40.116],[-8.851,40.152],[-8.887,40.179],[-8.873,40.259],[-8.772,40.606],[-8.732,40.651],[-8.685,40.753],[-8.674,40.917],[-8.656,41.029],[-8.66,41.086],[-8.675,41.154],[-8.738,41.285],[-8.806,41.56],[-8.811,41.652],[-8.755,41.698],[-8.846,41.705],[-8.888,41.765],[-8.878,41.832],[-8.777,41.941]];
(function () {
	'use strict';
	if (window.THREE && THREE.ColorManagement) { THREE.ColorManagement.legacyMode = false; }

	var calmo = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };

	/* ---------- base comum: renderizador, ciclo, tamanho, pausa fora do ecrã ---------- */
	function base(canvas, fov) {
		var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
		renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
		renderer.outputEncoding = THREE.sRGBEncoding;
		renderer.shadowMap.enabled = true;
		renderer.shadowMap.type = THREE.PCFSoftShadowMap;
		var scene = new THREE.Scene();
		var camera = new THREE.PerspectiveCamera(fov, 1, 0.1, 200);
		var quadros = 0, vivo = true, visivel = true, raf = 0, antes = null, passo = null, observadores = [];
		var b = {
			renderer: renderer, scene: scene, camera: camera, enquadrar: null,
			medir: function () {
				var p = canvas.parentElement;
				if (!p) { return; }
				var w = Math.max(1, p.clientWidth), h = Math.max(1, p.clientHeight);
				renderer.setSize(w, h, false);
				camera.aspect = w / h;
				camera.updateProjectionMatrix();
				if (b.enquadrar) { b.enquadrar(camera); }
			},
			iniciar: function (fn) {
				passo = fn;
				b.medir();
				raf = requestAnimationFrame(ciclo);
			},
			destruir: function () {
				vivo = false;
				cancelAnimationFrame(raf);
				observadores.forEach(function (o) { o.disconnect(); });
				renderer.dispose();
			}
		};
		function ciclo(agora) {
			if (!vivo) { return; }
			raf = requestAnimationFrame(ciclo);
			var dt = antes === null ? 0.016 : Math.min(0.05, (agora - antes) / 1000);
			antes = agora;
			if (!visivel && quadros > 30) { return; }
			quadros += 1;
			passo(dt, agora / 1000);
			renderer.render(scene, camera);
		}
		if (window.ResizeObserver) {
			var ro = new ResizeObserver(b.medir);
			ro.observe(canvas.parentElement);
			observadores.push(ro);
		}
		if (window.IntersectionObserver) {
			var io = new IntersectionObserver(function (es) { visivel = es[es.length - 1].isIntersecting; });
			io.observe(canvas);
			observadores.push(io);
		}
		return b;
	}

	/* Arrastar com o rato ou o dedo (deixa a página rolar na vertical). */
	function arrastar(el, mover, largar) {
		var ativo = false, x = 0;
		el.style.touchAction = 'pan-y';
		el.style.cursor = 'grab';
		el.addEventListener('pointerdown', function (e) {
			ativo = true; x = e.clientX; el.style.cursor = 'grabbing';
			if (el.setPointerCapture) { el.setPointerCapture(e.pointerId); }
		});
		el.addEventListener('pointermove', function (e) {
			if (!ativo) { return; }
			mover(e.clientX - x); x = e.clientX;
		});
		function fim() { if (ativo) { ativo = false; el.style.cursor = 'grab'; if (largar) { largar(); } } }
		el.addEventListener('pointerup', fim);
		el.addEventListener('pointercancel', fim);
		return { ativo: function () { return ativo; } };
	}

	/* ---------- 3. Mapa de Portugal com os trajetos ---------- */
	var LUGARES = {
		LIS: { nome: 'Aeroporto de Lisboa', curto: 'Lisboa', lat: 38.7742, lon: -9.1342 },
		OPO: { nome: 'Aeroporto do Porto', curto: 'Porto', lat: 41.2421, lon: -8.6781 },
		FAO: { nome: 'Aeroporto de Faro', curto: 'Faro', lat: 37.0176, lon: -7.9697 },
		cascais: { curto: 'Cascais', lat: 38.6968, lon: -9.4215 },
		sintra: { curto: 'Sintra', lat: 38.7979, lon: -9.3882 },
		obidos: { curto: 'Óbidos', lat: 39.3606, lon: -9.1571 },
		nazare: { curto: 'Nazaré', lat: 39.6021, lon: -9.0703 },
		fatima: { curto: 'Fátima', lat: 39.6173, lon: -8.6521 },
		evora: { curto: 'Évora', lat: 38.5714, lon: -7.9135 },
		comporta: { curto: 'Comporta', lat: 38.3803, lon: -8.7857 },
		porto: { curto: 'Centro do Porto', lat: 41.1496, lon: -8.6109 },
		braga: { curto: 'Braga', lat: 41.5454, lon: -8.4265 },
		guimaraes: { curto: 'Guimarães', lat: 41.4425, lon: -8.2918 },
		aveiro: { curto: 'Aveiro', lat: 40.6405, lon: -8.6538 },
		coimbra: { curto: 'Coimbra', lat: 40.2033, lon: -8.4103 },
		douro: { curto: 'Douro (Pinhão)', lat: 41.1896, lon: -7.5466 },
		albufeira: { curto: 'Albufeira', lat: 37.0891, lon: -8.2479 },
		vilamoura: { curto: 'Vilamoura', lat: 37.0758, lon: -8.1178 },
		lagos: { curto: 'Lagos', lat: 37.1028, lon: -8.6732 }
	};
	function projetar(l) {
		var k = 1.6;
		return new THREE.Vector3((l.lon + 7.85) * Math.cos((39.6 * Math.PI) / 180) * k, 0, -(l.lat - 39.57) * k);
	}

	function mapa(canvas, opcoes) {
		var b = base(canvas, 30);
		b.scene.add(new THREE.HemisphereLight('#ffffff', '#101013', 0.85));
		var sol = new THREE.DirectionalLight('#ffffff', 0.55);
		sol.position.set(-6, 9, 3);
		b.scene.add(sol);
		var mundo = new THREE.Group();
		b.scene.add(mundo);

		var contorno = (window.PT_CONTORNO || []).map(function (c) {
			var v = projetar({ lon: c[0], lat: c[1] });
			return new THREE.Vector2(v.x, -v.z);
		});
		var solido = new THREE.Mesh(
			new THREE.ExtrudeGeometry(new THREE.Shape(contorno), { depth: 0.3, bevelEnabled: false }),
			[new THREE.MeshStandardMaterial({ color: '#3a3b41', roughness: 0.95 }), new THREE.MeshStandardMaterial({ color: '#17181b', roughness: 0.9 })]
		);
		solido.rotation.x = -Math.PI / 2;
		solido.position.y = -0.3;
		mundo.add(solido);
		var borda = new THREE.BufferGeometry().setFromPoints(contorno.concat(contorno[0]).map(function (v) { return new THREE.Vector3(v.x, 0.004, -v.y); }));
		mundo.add(new THREE.Line(borda, new THREE.LineBasicMaterial({ color: '#d4d4d8' })));
		var grelha = new THREE.GridHelper(30, 60, '#26272b', '#1a1b1e');
		grelha.position.y = -0.31;
		mundo.add(grelha);

		var branco = new THREE.MeshBasicMaterial({ color: '#ffffff' }), cinza = new THREE.MeshBasicMaterial({ color: '#a1a1aa' });
		var pontos = {}, pulsos = {};
		Object.keys(LUGARES).forEach(function (k) {
			var aero = k === 'LIS' || k === 'OPO' || k === 'FAO';
			var pos = projetar(LUGARES[k]);
			var d = new THREE.Mesh(new THREE.CylinderGeometry(aero ? 0.075 : 0.035, aero ? 0.075 : 0.035, aero ? 0.05 : 0.02, 24), aero ? branco : cinza);
			d.position.set(pos.x, 0.02, pos.z);
			mundo.add(d);
			pontos[k] = d;
			if (aero) {
				var anel = new THREE.Mesh(new THREE.RingGeometry(0.11, 0.135, 40), new THREE.MeshBasicMaterial({ color: '#ffffff', transparent: true, side: THREE.DoubleSide }));
				anel.rotation.x = -Math.PI / 2;
				anel.position.set(pos.x, 0.012, pos.z);
				mundo.add(anel);
				pulsos[k] = anel;
			}
		});

		var rota = null, curva = null, destino = (opcoes && opcoes.destino) || 'obidos', origem = (opcoes && opcoes.origem) || 'LIS', cresce = 0;
		var meioRota = new THREE.Vector3(), comprimento = 1, inteiro = 16, espera = 2.4, vista = { x: 0, z: 0.35, d: 0 }, centro = new THREE.Vector3(), eixo = new THREE.Vector3(0, 1, 0);
		function distancia() {
			if (espera > 0) { return inteiro; }
			return Math.min(inteiro, Math.max(6.8, 5.4 + comprimento * 5) * Math.max(1, 0.95 / b.camera.aspect));
		}
		var viajante = new THREE.Mesh(new THREE.SphereGeometry(0.075, 24, 16), branco);
		var halo = new THREE.Mesh(new THREE.SphereGeometry(0.17, 24, 16), new THREE.MeshBasicMaterial({ color: '#ffffff', transparent: true, opacity: 0.18 }));
		viajante.add(halo);
		mundo.add(viajante);
		var alfinete = new THREE.Group();
		var haste = new THREE.Mesh(new THREE.CylinderGeometry(0.014, 0.014, 0.42, 8), branco);
		haste.position.y = 0.21;
		var cabecaPino = new THREE.Mesh(new THREE.SphereGeometry(0.085, 24, 16), branco);
		cabecaPino.position.y = 0.46;
		alfinete.add(haste); alfinete.add(cabecaPino);
		mundo.add(alfinete);

		function tracar(o, d) {
			origem = o; destino = d; cresce = 0;
			if (rota) { mundo.remove(rota); rota.geometry.dispose(); }
			var a = projetar(LUGARES[o]), z = projetar(LUGARES[d]);
			a.y = 0.04; z.y = 0.04;
			var meio = a.clone().add(z).multiplyScalar(0.5);
			meioRota.copy(meio);
			comprimento = a.distanceTo(z);
			meio.y = 0.2 + comprimento * 0.42;
			curva = new THREE.QuadraticBezierCurve3(a, meio, z);
			var grossura = Math.min(0.022, Math.max(0.01, (5.4 + comprimento * 5) / 700));
			rota = new THREE.Mesh(new THREE.TubeGeometry(curva, 90, grossura, 8, false), branco);
			rota.userData.total = rota.geometry.index.count;
			mundo.add(rota);
			alfinete.position.set(z.x, 0, z.z);
		}

		var rotulos = (opcoes && opcoes.rotulos) || function () { return {}; };
		var v = new THREE.Vector3();
		function porRotulo(el, pos, altura) {
			if (!el) { return; }
			v.copy(pos); v.y = altura;
			mundo.localToWorld(v).project(b.camera);
			var w = canvas.clientWidth, h = canvas.clientHeight;
			var x = ((v.x + 1) / 2) * w, y = ((1 - v.y) / 2) * h;
			el.style.left = x + 'px';
			el.style.top = y + 'px';
			el.style.visibility = x > 20 && x < w - 20 && y > 30 && y < h - 30 ? 'visible' : 'hidden';
		}
		b.enquadrar = function (camera) {
			var meio = Math.tan((camera.fov * Math.PI) / 360);
			inteiro = Math.max(4.5 / meio, 3.0 / (meio * camera.aspect));
			if (!vista.d) { vista.d = inteiro; }
		};
		function olhar(dt) {
			centro.copy(meioRota).applyAxisAngle(eixo, mundo.rotation.y);
			var d = distancia(), perto = espera <= 0 && d < inteiro - 0.5;
			var k = calmo.matches ? 1 : 1 - Math.exp(-dt * 2.4);
			vista.x += ((perto ? centro.x : 0) - vista.x) * k;
			vista.z += ((perto ? centro.z - comprimento * 0.08 : 0.35) - vista.z) * k;
			vista.d += (d - vista.d) * k;
			b.camera.position.set(vista.x, vista.d * 0.82, vista.z + vista.d * 0.6);
			b.camera.lookAt(vista.x, 0, vista.z);
			b.camera.updateMatrixWorld(true);
		}
		var yaw = 0, vel = 0, t = 0;
		var arr = arrastar(canvas, function (dx) { vel = dx * 0.006; yaw += vel; });
		tracar(origem, destino);
		if (calmo.matches) { espera = 0; }
		var ate = null;
		b.iniciar(function (dt, agora) {
			t += dt;
			/* a espera pela aproximação conta em tempo real, mesmo num aparelho lento */
			if (espera > 0) {
				if (ate === null) { ate = agora + espera; }
				if (agora >= ate) { espera = 0; }
			}
			if (!arr.ativo()) { yaw += vel; vel *= 0.9; yaw *= 0.985; }
			mundo.rotation.y = Math.max(-0.7, Math.min(0.7, yaw)) + (calmo.matches ? 0 : Math.sin(t * 0.3) * 0.11);
			cresce = calmo.matches ? 1 : Math.min(1, cresce + dt / 0.9);
			rota.geometry.setDrawRange(0, Math.floor((rota.userData.total * cresce) / 48) * 48);
			var u = calmo.matches ? 0.5 : cresce < 1 ? cresce : ((t * 0.38) % 1);
			viajante.position.copy(curva.getPoint(u));
			Object.keys(pulsos).forEach(function (k) {
				var ativo = k === origem, f = calmo.matches ? 0 : (t * 0.8) % 1;
				var s = (ativo ? 1 + f * 1.8 : 1) * Math.min(1, Math.max(0.45, vista.d / 16));
				pulsos[k].scale.set(s, s, s);
				pulsos[k].material.opacity = ativo ? 1 - f : 0.3;
			});
			olhar(dt);
			var tamanho = Math.min(1, Math.max(0.45, vista.d / 16));
			Object.keys(pontos).forEach(function (k) { pontos[k].scale.set(tamanho, 1, tamanho); });
			viajante.scale.setScalar(tamanho);
			alfinete.scale.setScalar(tamanho);
			mundo.updateMatrixWorld(true);
			var els = rotulos();
			['LIS', 'OPO', 'FAO'].forEach(function (k) { porRotulo(els[k], projetar(LUGARES[k]), 0.1); });
			porRotulo(els.destino, projetar(LUGARES[destino]), 0.55 * tamanho);
		});
		return { destruir: b.destruir, tracar: function (o, d) { espera = 0; tracar(o, d); } };
	}

	/* ---------- 4. Profundidade numa fotografia (camadas em CSS 3D) ---------- */
	function inclinar(area, camadas, chao) {
		var tx = 0, ty = 0, x = 0, y = 0, dentro = false, raf = 0;
		function mover(e) {
			var r = area.getBoundingClientRect();
			tx = Math.max(-1, Math.min(1, ((e.clientX - r.left) / r.width - 0.5) * 2));
			ty = Math.max(-1, Math.min(1, ((e.clientY - r.top) / r.height - 0.5) * 2));
			dentro = true;
		}
		function sair() { dentro = false; }
		area.style.touchAction = 'pan-y';
		area.addEventListener('pointermove', mover);
		area.addEventListener('pointerleave', sair);
		area.addEventListener('pointercancel', sair);
		function ciclo(agora) {
			raf = requestAnimationFrame(ciclo);
			var s = agora / 1000;
			var ax = dentro ? tx : (calmo.matches ? 0 : Math.sin(s * 0.55) * 0.6);
			var ay = dentro ? ty : (calmo.matches ? 0 : Math.cos(s * 0.4) * 0.25);
			x += (ax - x) * 0.07;
			y += (ay - y) * 0.07;
			camadas.style.transform = 'rotateY(' + (x * 8).toFixed(2) + 'deg) rotateX(' + (-y * 4).toFixed(2) + 'deg)';
			if (chao) { chao.style.transform = 'rotate(' + (x * 7).toFixed(2) + 'deg)'; }
		}
		raf = requestAnimationFrame(ciclo);
		return {
			destruir: function () {
				cancelAnimationFrame(raf);
				area.removeEventListener('pointermove', mover);
				area.removeEventListener('pointerleave', sair);
				area.removeEventListener('pointercancel', sair);
			}
		};
	}

	window.Cenas3D = { mapa: mapa, inclinar: inclinar, LUGARES: LUGARES };
}());
