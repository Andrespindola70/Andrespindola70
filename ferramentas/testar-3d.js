// Testa as páginas iniciais com 3D, num telemóvel, com e sem WebGL. Serve antes e depois de publicar:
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
	const browser = await chromium.launch({ args: ['--use-angle=swiftshader', '--enable-unsafe-swiftshader', '--ignore-gpu-blocklist'] });
	try {
		for (const semWebgl of [false, true]) {
			await ales(browser, urlAles, semWebgl);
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
