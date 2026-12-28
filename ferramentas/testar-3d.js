// Testa as páginas com 3D, num telemóvel, com e sem WebGL. Serve antes e depois de publicar:
//   NODE_PATH=$(npm root -g) node ferramentas/testar-3d.js https://espindola.biz/ https://espindola.biz/al3sd/
const assert = require('assert');
const { chromium } = require('playwright');

async function abrir(browser, url, semWebgl) {
	const p = await browser.newPage({ viewport: { width: 390, height: 844 } });
	const erros = [];
	p.on('pageerror', (e) => erros.push(e.message));
	// endereços "http" numa página "https" partem o 3D em alguns telemóveis.
	p.on('console', (m) => { if (/Mixed Content/.test(m.text())) { erros.push(m.text().slice(0, 200)); } });
	if (semWebgl) {
		await p.addInitScript(() => {
			const original = HTMLCanvasElement.prototype.getContext;
			HTMLCanvasElement.prototype.getContext = function (tipo, ...resto) {
				return /webgl/.test(tipo) ? null : original.call(this, tipo, ...resto);
			};
		});
	}
	await p.goto(url, { waitUntil: 'load' });
	assert.strictEqual(await p.evaluate(() => document.documentElement.scrollWidth), 390, url + ': desloca para o lado');
	return { p, erros };
}

const pedido = async (p, seletor) => decodeURIComponent(await p.locator(seletor).getAttribute('href'));

// O Livro de Reclamações tem de se ver no fim da página, sem nada por cima (a lei pede-o visível).
async function reclamacoes(p) {
	for (const width of [360, 1024, 390]) { // acaba na largura do teste
		await p.setViewportSize({ width, height: 844 });
		for (let i = 0; i < 2; i++) {
			await p.evaluate(() => window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'instant' }));
			await p.waitForTimeout(400);
		}
		const livre = await p.locator('a[href*="livroreclamacoes.pt"]').first().evaluate((a) => {
			const botao = document.querySelector('.ales-wa-float'), f = botao && botao.getBoundingClientRect();
			return [...a.getClientRects()].every((r) => a.contains(document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2))
				&& !(f && Math.hypot(Math.max(f.left - r.right, r.left - f.right, 0), Math.max(f.top - r.bottom, r.top - f.bottom, 0)) < 8));
		});
		assert(livre, p.url() + ' (' + width + ' px): Livro de Reclamações tapado ou fora da vista');
	}
}

async function ales(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
	await p.getByRole('button', { name: 'Porto', exact: true }).click();
	assert.match(await pedido(p, '.ales-rotas__pedir'), /Aeroporto do Porto → Centro do Porto\./);
	await p.getByRole('button', { name: 'Douro (Pinhão)' }).click();
	assert.match(await pedido(p, '.ales-rotas__pedir'), /Aeroporto do Porto → Douro \(Pinhão\)\./);
	assert.strictEqual(await p.locator('.ales-mapa').isVisible(), !semWebgl, 'mapa');
	await reclamacoes(p);
	assert.deepStrictEqual(erros, []);
	await p.close();
}

// Todas as imagens 3D têm de abrir (uma imagem partida faz o decode() falhar).
const imagens = (p) => p.evaluate(async () => {
	const todas = [...document.querySelectorAll('.al-portal img, .al-seg img')];
	todas.forEach((i) => { i.loading = 'eager'; });
	await Promise.all(todas.map((i) => i.decode().catch(() => { throw new Error('imagem partida: ' + i.src); })));
	return todas.length;
});

// O que está desenhado numa área em 3D: quantos pontos pintados tem, e uma cópia para comparar.
const desenho = (area) => area.locator('.al-3d__tela').evaluate((c) => {
	const d = c.getContext('2d').getImageData(0, 0, c.width, c.height).data;
	let pintados = 0;
	for (let i = 3; i < d.length; i += 4) { if (d[i] > 200) { pintados += 1; } }
	return { parte: pintados / (c.width * c.height), copia: c.toDataURL() };
});

async function pronta(p, area) {
	await area.scrollIntoViewIfNeeded();
	await area.locator('xpath=self::*[contains(@class, "al-3d--pronto")]').waitFor();
	const d = await desenho(area);
	assert(d.parte > 0.01, 'área 3D vazia'); // peças finas (o estetoscópio) pintam pouco
	return d.copia;
}

async function portal(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
	const portas = await p.locator('.al-porta').evaluateAll((l) => l.map((a) => new URL(a.href).pathname.split('/').filter(Boolean).pop()));
	assert.deepStrictEqual(portas, ['al3sd', 'transfer', 'seguros']);
	assert.match(await p.locator('.al-webmail').getAttribute('href'), /\/webmail\/$/);
	assert.strictEqual(await p.locator('.al-logo.al-com-3d').count(), semWebgl ? 0 : 1, 'logo 3D');
	await imagens(p);
	await reclamacoes(p);
	const carro = p.locator('.al-porta__cena').nth(1);
	if (semWebgl) {
		assert.strictEqual(await p.locator('.al-3d__tela').count(), 0);
		assert(await carro.locator('img').isVisible(), 'sem 3D tem de ficar a imagem');
	} else {
		for (let i = 0; i < 3; i++) { await pronta(p, p.locator('.al-porta__cena').nth(i)); }
		const antes = await pronta(p, carro);
		await p.waitForTimeout(700);
		assert.notStrictEqual((await desenho(carro)).copia, antes, 'o 3D não se mexe');
		// quem pede menos movimento vê o 3D parado; arrastar roda-o sem abrir a ligação.
		await p.emulateMedia({ reducedMotion: 'reduce' });
		await p.reload({ waitUntil: 'load' });
		const parado = await pronta(p, carro);
		await p.waitForTimeout(700);
		assert.strictEqual((await desenho(carro)).copia, parado, 'devia estar parado');
		const r = await carro.boundingBox();
		await p.mouse.move(r.x + 10, r.y + r.height / 2);
		await p.mouse.down();
		await p.mouse.move(r.x + r.width - 10, r.y + r.height / 2, { steps: 10 });
		await p.mouse.up();
		await p.waitForTimeout(700);
		assert.notStrictEqual((await desenho(carro)).copia, parado, 'arrastar não roda');
		assert.strictEqual(p.url(), url, 'arrastar abriu a ligação');
		await carro.click();
		await p.waitForURL(/\/transfer\/$/);
	}
	assert.deepStrictEqual(erros, []);
	await p.close();
}

async function seguros(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
	if (!semWebgl) { await pronta(p, p.locator('.al-heroi__cena')); }
	for (const grupo of ['Para si', 'Para empresas']) {
		await p.getByRole('button', { name: grupo }).click();
		assert.strictEqual(await p.locator('.al-cartao:visible').count(), 9, 'seguros ' + grupo);
		if (!semWebgl) {
			const artes = p.locator('.al-cartao__arte:visible');
			for (let i = 0; i < 9; i++) { await pronta(p, artes.nth(i)); }
		}
	}
	assert.strictEqual(await p.locator('.al-3d__tela').count(), semWebgl ? 0 : 19, 'áreas em 3D');
	// só há dois destinos: a simulação do agente e o WhatsApp.
	const destinos = await p.locator('.al-cartao a, .al-acoes a, .al-seg__topo .al-btn').evaluateAll((l) => l.map((a) => a.href));
	assert(destinos.length === 42 && destinos.every((d) => d === 'https://agentes.tranquilidade.pt/viseu/generali-tranquilidade-agente-andre-espindola' || d.startsWith('https://wa.me/351924786464?text=')), 'destino inesperado');
	// sem publicidade à seguradora no que se lê.
	const lido = await p.evaluate(() => [document.title, document.body.textContent, ...[...document.querySelectorAll('meta, img')].map((e) => e.content || e.alt)].join(' '));
	assert.doesNotMatch(lido, /tranquilidade|generali/i);
	assert.strictEqual(await imagens(p), 37, 'imagens');
	await reclamacoes(p);
	assert.deepStrictEqual(erros, []);
	await p.close();
}

async function al3sd(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
	await p.waitForLoadState('networkidle'); // as imagens tardias empurram os botões
	await p.locator('#al3sd-texto').fill('Joana');
	await p.getByRole('button', { name: 'Gota' }).click();
	await p.locator('[data-cor="branco"]').click();
	// peça branca com letras brancas não se lê: as letras passam a pretas.
	assert.match(await pedido(p, '.al3sd-atelier__pedir'), /Texto: Joana\nFormato: Gota\nCor da peça: Branco\nCor das letras: Preto/);
	assert.strictEqual(await p.locator('.al3sd-atelier__peca').isVisible(), !semWebgl, 'porta-chaves');
	assert.strictEqual(await p.locator('.al3sd-impressora.tem-3d').count(), semWebgl ? 0 : 1, 'impressora');
	assert.deepStrictEqual(erros, []);
	await p.close();
}

(async () => {
	const [urlAles, urlAl3sd] = process.argv.slice(2);
	assert(urlAles && urlAl3sd, 'uso: node ferramentas/testar-3d.js <url-ales> <url-al3sd>');
	const browser = await chromium.launch({ args: ['--use-angle=swiftshader', '--enable-unsafe-swiftshader', '--ignore-gpu-blocklist'] });
	try {
		for (const semWebgl of [false, true]) {
			await portal(browser, urlAles, semWebgl);
			await ales(browser, new URL('transfer/', urlAles).href, semWebgl);
			await seguros(browser, new URL('seguros/', urlAles).href, semWebgl);
			await al3sd(browser, urlAl3sd, semWebgl);
			console.log('OK', semWebgl ? 'sem WebGL' : 'com 3D');
		}
	} finally {
		await browser.close();
	}
})().catch((e) => {
	console.error('FALHOU:', e.message);
	process.exit(1);
});
