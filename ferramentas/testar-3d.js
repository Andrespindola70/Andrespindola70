// Testa as páginas com 3D, num telemóvel, com e sem WebGL. Serve antes e depois de publicar:
//   NODE_PATH=$(npm root -g) node ferramentas/testar-3d.js https://espindola.biz/ https://espindola.biz/al3sd/
const assert = require('assert');
const { chromium } = require('playwright');

async function abrir(browser, url, semWebgl) {
	const p = await browser.newPage({ viewport: { width: 390, height: 844 } });
	const erros = [];
	p.on('pageerror', (e) => erros.push(e.message));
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

async function ales(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
	await p.getByRole('button', { name: 'Porto', exact: true }).click();
	assert.match(await pedido(p, '.ales-rotas__pedir'), /Aeroporto do Porto → Centro do Porto\./);
	await p.getByRole('button', { name: 'Douro (Pinhão)' }).click();
	assert.match(await pedido(p, '.ales-rotas__pedir'), /Aeroporto do Porto → Douro \(Pinhão\)\./);
	assert.strictEqual(await p.locator('.ales-mapa').isVisible(), !semWebgl, 'mapa');
	assert.deepStrictEqual(erros, []);
	await p.close();
}

// Os desenhos 3D: cada contorno tem de ter números válidos e pelo menos três pontos.
function icones() {
	global.window = {};
	require('../themes/ales/assets/js/icones.js');
	const { ICONES, contornos } = global.window.AlesIcones;
	for (const [nome, pecas] of Object.entries(ICONES)) {
		for (const peca of pecas) {
			const cs = contornos(peca);
			assert(cs.length && cs.every((c) => c.length >= 3 && c.every((ponto) => ponto.every((v) => Number.isFinite(v) && v >= -1 && v <= 25))), 'ícone inválido: ' + nome);
		}
	}
	delete global.window;
}

async function portal(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
	const portas = await p.locator('.al-porta').evaluateAll((l) => l.map((a) => new URL(a.href).pathname.split('/').filter(Boolean).pop()));
	assert.deepStrictEqual(portas, ['al3sd', 'transfer', 'seguros']);
	assert.match(await p.locator('.al-webmail').getAttribute('href'), /\/webmail\/$/);
	assert.strictEqual(await p.locator('.al-logo.al-com-3d').count(), semWebgl ? 0 : 1, 'logo 3D');
	assert.deepStrictEqual(erros, []);
	await p.close();
}

async function seguros(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
	assert.strictEqual(await p.locator('.al-cartao:visible').count(), 15, 'seguros para si');
	await p.getByRole('button', { name: 'Para empresas' }).click();
	assert.strictEqual(await p.locator('.al-cartao:visible').count(), 10, 'seguros para empresas');
	const destinos = await p.locator('.al-cartao a, .al-acoes a, .al-seg__topo .al-btn').evaluateAll((l) => [...new Set(l.map((a) => a.href))]);
	assert.deepStrictEqual(destinos, ['https://agentes.tranquilidade.pt/viseu/generali-tranquilidade-agente-andre-espindola']);
	assert.strictEqual(await p.locator('.al-svg').count(), semWebgl ? 26 : 0, 'ícones 3D');
	assert.deepStrictEqual(erros, []);
	await p.close();
}

async function al3sd(browser, url, semWebgl) {
	const { p, erros } = await abrir(browser, url, semWebgl);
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
	icones();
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
