/**
 * QA automatisée du redesign P'tite Chipie (aperçu local).
 * - Vérifie erreurs console, requêtes 404, débordement horizontal, IDs dupliqués
 * - Teste : héro (flèches, clavier, compteur), carrousel savons (drag souris,
 *   clavier, flèches, fond), tiroir mobile, recherche, accordéons, quantité,
 *   lien d'évitement, aperçu mouvement réduit
 * - Capture les écrans desktop / tablette / mobile des deux pages
 *
 * Usage : node tools/qa.js [--shots-only]
 */
'use strict';
const path = require('path');
const fs = require('fs');
const http = require('http');
const { chromium } = require('playwright-core');

const ROOT = path.resolve(__dirname, '..');
const SHOTS = path.join(ROOT, 'docs', 'screenshots');
const PORT = 8734;
const results = [];
let failures = 0;

function record(name, ok, detail) {
  results.push({ name, ok, detail: detail || '' });
  if (!ok) { failures++; }
  console.log((ok ? 'PASS' : 'FAIL') + '  ' + name + (detail && !ok ? '  → ' + detail : ''));
}

/* Petit serveur statique servant la racine du dépôt */
function serve() {
  const types = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'text/javascript', '.png': 'image/png', '.jpg': 'image/jpeg', '.webp': 'image/webp', '.svg': 'image/svg+xml', '.woff2': 'font/woff2' };
  const server = http.createServer((req, res) => {
    const urlPath = decodeURIComponent(req.url.split('?')[0]);
    let file = path.join(ROOT, urlPath);
    if (file.endsWith('/')) { file += 'index.html'; }
    fs.readFile(file, (err, data) => {
      if (err) { res.writeHead(404); res.end('not found'); return; }
      res.writeHead(200, { 'Content-Type': types[path.extname(file)] || 'application/octet-stream' });
      res.end(data);
    });
  });
  return new Promise((resolve) => server.listen(PORT, () => resolve(server)));
}

async function collectPageIssues(page) {
  const errors = [];
  const notFound = [];
  page.on('console', (msg) => { if (msg.type() === 'error') { errors.push(msg.text()); } });
  page.on('pageerror', (err) => errors.push(String(err)));
  page.on('response', (res) => { if (res.status() >= 400) { notFound.push(res.status() + ' ' + res.url()); } });
  return { errors, notFound };
}

async function noHorizontalOverflow(page) {
  return page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth + 1);
}

async function run() {
  const shotsOnly = process.argv.includes('--shots-only');
  fs.mkdirSync(SHOTS, { recursive: true });
  const server = await serve();
  const browser = await chromium.launch();
  const base = `http://127.0.0.1:${PORT}/preview/`;

  const viewports = [
    ['desktop-1440', 1440, 900], ['desktop-1280', 1280, 800],
    ['tablet-1024', 1024, 768], ['tablet-768', 768, 1024],
    ['mobile-430', 430, 900], ['mobile-390', 390, 844], ['mobile-360', 360, 800]
  ];

  /* ---------------------------------------------------------- accueil */
  {
    const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await ctx.newPage();
    const issues = await collectPageIssues(page);
    await page.goto(base + 'index.html', { waitUntil: 'networkidle' });

    if (!shotsOnly) {
      record('Accueil : aucune erreur console', issues.errors.length === 0, issues.errors.join(' | '));
      record('Accueil : aucune ressource 404', issues.notFound.length === 0, issues.notFound.join(' | '));
      record('Accueil : pas de débordement horizontal (1440)', await noHorizontalOverflow(page));

      const dupIds = await page.evaluate(() => {
        const seen = {}; const dup = [];
        document.querySelectorAll('[id]').forEach((el) => { if (seen[el.id]) { dup.push(el.id); } seen[el.id] = 1; });
        return dup;
      });
      record('Accueil : aucun ID dupliqué', dupIds.length === 0, dupIds.join(','));

      const h1Count = await page.locator('h1').count();
      record('Accueil : un seul H1', h1Count === 1, 'h1=' + h1Count);

      /* En-tête sticky */
      await page.evaluate(() => window.scrollTo(0, 400));
      await page.waitForTimeout(300);
      record('Accueil : en-tête sticky actif au défilement', await page.locator('.ptc-header.is-sticky').count() === 1);
      await page.evaluate(() => window.scrollTo(0, 0));

      /* Héro : flèches + compteur */
      const counter = page.locator('.ptc-hero__counter [data-current]');
      const before = await counter.textContent();
      await page.locator('.ptc-hero__next').click();
      await page.waitForTimeout(1200);
      const after = await counter.textContent();
      record('Héro : flèche suivante change la diapositive', before !== after, before + '→' + after);
      await page.locator('.ptc-hero__prev').click();
      await page.waitForTimeout(1200);
      record('Héro : flèche précédente fonctionne', (await counter.textContent()) === before);

      /* Héro : clavier (focus dans le carrousel) */
      await page.locator('.ptc-hero .swiper').focus();
      await page.keyboard.press('ArrowRight');
      await page.waitForTimeout(1100);
      record('Héro : navigation clavier (flèche droite)', (await counter.textContent()) !== before);

      /* Menu catégories : liens réels */
      const catHrefs = await page.$$eval('.ptc-catmenu a', (as) => as.map((a) => a.href));
      record('Menu catégories : 5 liens réels ptitechipie.ch', catHrefs.length === 5 && catHrefs.every((h) => h.startsWith('https://ptitechipie.ch/categorie-produit/')), catHrefs.join(' '));

      /* Carrousel savons : flèches + compteur + fond */
      await page.locator('.ptc-soaps').scrollIntoViewIfNeeded();
      await page.waitForTimeout(400);
      const soapCounter = page.locator('.ptc-soaps__counter [data-current]');
      const read = async () => parseInt(await soapCounter.textContent(), 10);
      const start = await read();
      const bg1 = await page.locator('.ptc-soaps').evaluate((el) => getComputedStyle(el).backgroundColor);
      await page.locator('.ptc-soaps__next').click();
      await page.waitForTimeout(1100);
      record('Savons : flèche suivante met à jour le compteur', (await read()) === start + 1, start + '→' + await read());
      const bg2 = await page.locator('.ptc-soaps').evaluate((el) => getComputedStyle(el).backgroundColor);
      record('Savons : la couleur de fond change', bg1 !== bg2, bg1 + ' vs ' + bg2);

      /* Carrousel savons : drag souris */
      const beforeDrag = await read();
      const soapBox = await page.locator('.ptc-soaps .swiper').boundingBox();
      await page.mouse.move(soapBox.x + soapBox.width * 0.7, soapBox.y + soapBox.height / 2);
      await page.mouse.down();
      await page.mouse.move(soapBox.x + soapBox.width * 0.25, soapBox.y + soapBox.height / 2, { steps: 12 });
      await page.mouse.up();
      await page.waitForTimeout(1100);
      record('Savons : glisser à la souris passe au savon suivant', (await read()) === beforeDrag + 1, beforeDrag + '→' + await read());

      /* Carrousel savons : clavier (focus dans le carrousel) */
      const beforeKey = await read();
      await page.locator('.ptc-soaps .swiper').focus();
      await page.keyboard.press('ArrowLeft');
      await page.waitForTimeout(1000);
      record('Savons : navigation clavier', (await read()) === beforeKey - 1, beforeKey + '→' + await read());

      /* Le clavier du carrousel savons ne pilote pas le héro
         (autoplay du héro arrêté pour un test déterministe) */
      await page.evaluate(() => {
        const s = document.querySelector('.ptc-hero .swiper');
        if (s && s.swiper && s.swiper.autoplay) { s.swiper.autoplay.stop(); }
      });
      const heroBefore = await page.locator('.ptc-hero__counter [data-current]').textContent();
      await page.keyboard.press('ArrowRight');
      await page.waitForTimeout(900);
      record('Savons : le clavier reste local (héro inchangé)', (await page.locator('.ptc-hero__counter [data-current]').textContent()) === heroBefore);

      /* CTA savon : URL réelle */
      const cta = await page.locator('.ptc-soaps .swiper-slide').nth(1).locator('a.ptc-btn').getAttribute('href');
      record('Savons : CTA pointe vers une fiche produit réelle', /^https:\/\/ptitechipie\.ch\/produit\//.test(cta), cta);

      /* Le carrousel ne fait pas défiler la page horizontalement */
      record('Savons : pas de débordement horizontal après drag', await noHorizontalOverflow(page));

      /* Recherche : ouverture, champ, action réelle */
      await page.locator('[data-ptc-open-search]').first().click();
      await page.waitForTimeout(400);
      record('Recherche : le voile s’ouvre', await page.locator('.ptc-search-overlay.is-open').count() === 1);
      record('Recherche : focus dans le champ', await page.evaluate(() => document.activeElement.id === 'ptc-search-input'));
      const searchAction = await page.locator('.ptc-search-form').getAttribute('action');
      record('Recherche : formulaire vers la boutique réelle', searchAction === 'https://ptitechipie.ch/');
      await page.keyboard.press('Escape');
      await page.waitForTimeout(400);
      record('Recherche : fermeture par Échap', await page.locator('.ptc-search-overlay.is-open').count() === 0);

      /* Lien d'évitement (sur page fraîchement chargée) */
      await page.reload({ waitUntil: 'networkidle' });
      await page.keyboard.press('Tab');
      const skipFocused = await page.evaluate(() => document.activeElement.classList.contains('ptc-skip-link'));
      record('Accessibilité : lien d’évitement premier focus', skipFocused);

      /* Pied de page */
      const yr = await page.locator('[data-ptc-year]').first().textContent();
      record('Pied de page : année dynamique', yr === String(new Date().getFullYear()), yr);
      const footCols = await page.locator('.ptc-footer__grid > *').count();
      record('Pied de page : quatre colonnes', footCols === 4, 'cols=' + footCols);

      /* Alt des images */
      const missingAlt = await page.$$eval('img', (imgs) => imgs.filter((i) => !i.hasAttribute('alt')).length);
      record('Accueil : toutes les images ont un attribut alt', missingAlt === 0, missingAlt + ' sans alt');
    }
    await ctx.close();
  }

  /* ------------------------------------------- accueil mobile + tiroir */
  if (!shotsOnly) {
    const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true });
    const page = await ctx.newPage();
    await page.goto(base + 'index.html', { waitUntil: 'networkidle' });

    record('Mobile : pas de débordement horizontal (390)', await noHorizontalOverflow(page));

    await page.locator('[data-ptc-open-drawer]').click();
    await page.waitForTimeout(500);
    record('Mobile : le tiroir de menu s’ouvre', await page.locator('.ptc-drawer.is-open').count() === 1);
    const drawerLinks = await page.$$eval('.ptc-drawer__nav a', (as) => as.length);
    record('Mobile : liens du tiroir présents', drawerLinks >= 6, 'liens=' + drawerLinks);
    await page.keyboard.press('Escape');
    await page.waitForTimeout(400);
    record('Mobile : tiroir fermé par Échap', await page.locator('.ptc-drawer.is-open').count() === 0);

    /* Swipe (pointeur tactile) sur le carrousel savons */
    await page.locator('.ptc-soaps').scrollIntoViewIfNeeded();
    await page.waitForTimeout(400);
    const soapCounter = page.locator('.ptc-soaps__counter [data-current]');
    const box = await page.locator('.ptc-soaps .swiper').boundingBox();
    const cy = box.y + box.height / 2;
    await page.mouse.move(box.x + box.width * 0.8, cy);
    await page.mouse.down();
    await page.mouse.move(box.x + box.width * 0.2, cy, { steps: 10 });
    await page.mouse.up();
    await page.waitForTimeout(1100);
    record('Mobile : swipe du carrousel savons', (await soapCounter.textContent()) === '02', await soapCounter.textContent());
    await ctx.close();
  }

  /* ------------------------------------------------------ fiche produit */
  if (!shotsOnly) {
    const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await ctx.newPage();
    const issues = await collectPageIssues(page);
    await page.goto(base + 'produit-savon-alep-dici-40.html', { waitUntil: 'networkidle' });

    record('Produit : aucune erreur console', issues.errors.length === 0, issues.errors.join(' | '));
    record('Produit : aucune ressource 404', issues.notFound.length === 0, issues.notFound.join(' | '));
    record('Produit : un seul H1', (await page.locator('h1').count()) === 1);
    record('Produit : pas de débordement horizontal', await noHorizontalOverflow(page));

    /* Fil d'Ariane */
    const bc = await page.$$eval('.ptc-breadcrumb a', (as) => as.map((a) => a.href));
    record('Produit : fil d’Ariane vers pages réelles', bc.length === 2 && bc[0] === 'https://ptitechipie.ch/' && bc[1].includes('/categorie-produit/savon/'), bc.join(' '));

    /* Prix + stock */
    record('Produit : prix affiché', (await page.locator('.ptc-summary__price .amount').textContent()).includes('9.90'));
    record('Produit : prix au kilo affiché', (await page.locator('.ptc-summary__unit').textContent()).includes('110.00'));
    record('Produit : stock affiché', (await page.locator('.ptc-summary__stock').textContent()).trim() === 'En stock');

    /* Formulaire d'achat réel */
    const form = page.locator('form.ptc-cart-form');
    record('Produit : formulaire vers la boutique réelle', (await form.getAttribute('action')) === 'https://ptitechipie.ch/');
    record('Produit : ID produit réel (223)', (await form.locator('input[name="add-to-cart"]').getAttribute('value')) === '223');

    /* Quantité */
    const qty = page.locator('#ptc-qty-input');
    await page.locator('[data-qty="plus"]').click();
    await page.locator('[data-qty="plus"]').click();
    record('Produit : bouton + de quantité', (await qty.inputValue()) === '3');
    await page.locator('[data-qty="minus"]').click();
    record('Produit : bouton − de quantité', (await qty.inputValue()) === '2');
    await qty.fill('99');
    await qty.dispatchEvent('change');
    record('Produit : limite de stock respectée (max 50)', (await qty.inputValue()) === '50', await qty.inputValue());
    await qty.fill('1');

    /* Accordéons */
    const compoBtn = page.locator('#acc-compo-btn');
    record('Produit : accordéon fermé par défaut', (await compoBtn.getAttribute('aria-expanded')) === 'false');
    await compoBtn.click();
    await page.waitForTimeout(500);
    record('Produit : accordéon s’ouvre (aria-expanded)', (await compoBtn.getAttribute('aria-expanded')) === 'true');
    record('Produit : contenu INCI présent', (await page.locator('#acc-compo').textContent()).includes('Huile d’olive'));
    await compoBtn.press('Enter');
    await page.waitForTimeout(500);
    record('Produit : accordéon au clavier (Entrée referme)', (await compoBtn.getAttribute('aria-expanded')) === 'false');

    /* Zoom galerie */
    await page.locator('.ptc-gallery__main img').first().click();
    record('Produit : zoom de la galerie', await page.locator('.ptc-gallery__main .is-zoomed').count() === 1);
    await page.locator('.ptc-gallery__main img').first().click();

    /* Produits liés */
    const rel = await page.$$eval('.ptc-related .ptc-product-card__link', (as) => as.map((a) => a.href));
    record('Produit : produits liés vers fiches réelles', rel.length === 4 && rel.every((h) => h.startsWith('https://ptitechipie.ch/produit/')), rel.join(' '));

    /* Barre mobile */
    await ctx.close();
    const mctx = await browser.newContext({ viewport: { width: 390, height: 844 } });
    const mpage = await mctx.newPage();
    await mpage.goto(base + 'produit-savon-alep-dici-40.html', { waitUntil: 'networkidle' });
    record('Produit mobile : pas de débordement (390)', await noHorizontalOverflow(mpage));
    await mpage.evaluate(() => window.scrollTo(0, document.body.scrollHeight * 0.6));
    await mpage.waitForTimeout(600);
    record('Produit mobile : barre d’achat sticky visible', await mpage.locator('.ptc-stickybuy.is-visible').count() === 1);
    await mctx.close();
  }

  /* ---------------------------------------------- mouvement réduit */
  if (!shotsOnly) {
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 }, reducedMotion: 'reduce' });
    const page = await ctx.newPage();
    await page.goto(base + 'index.html', { waitUntil: 'networkidle' });
    const autoplayOff = await page.evaluate(() => {
      const el = document.querySelector('.ptc-hero .swiper');
      return !(el && el.swiper && el.swiper.autoplay && el.swiper.autoplay.running);
    });
    record('Mouvement réduit : autoplay du héro désactivé', autoplayOff);
    const revealVisible = await page.evaluate(() => Array.from(document.querySelectorAll('.ptc-reveal')).every((el) => el.classList.contains('is-visible')));
    record('Mouvement réduit : contenu visible sans animation', revealVisible);
    await page.locator('.ptc-hero__next').click();
    await page.waitForTimeout(500);
    record('Mouvement réduit : les contrôles restent fonctionnels', (await page.locator('.ptc-hero__counter [data-current]').textContent()) === '02');
    await ctx.close();
  }

  /* ------------------------------------------------------ captures */
  const shots = [
    ['index.html', 'accueil'],
    ['produit-savon-alep-dici-40.html', 'produit']
  ];
  const shotViewports = [['desktop', 1440, 900], ['tablette', 768, 1024], ['mobile', 390, 844]];
  for (const [file, name] of shots) {
    for (const [label, w, h] of shotViewports) {
      const ctx = await browser.newContext({ viewport: { width: w, height: h } });
      const page = await ctx.newPage();
      await page.goto(base + file, { waitUntil: 'networkidle' });
      await page.evaluate(() => new Promise((r) => setTimeout(r, 800)));
      /* forcer l'apparition des sections + chargement des images paresseuses */
      await page.evaluate(() => {
        document.querySelectorAll('.ptc-reveal').forEach((el) => el.classList.add('is-visible'));
        document.querySelectorAll('img[loading="lazy"]').forEach((img) => { img.loading = 'eager'; });
      });
      await page.evaluate(async () => {
        for (let y = 0; y < document.body.scrollHeight; y += window.innerHeight) {
          window.scrollTo(0, y);
          await new Promise((r) => setTimeout(r, 120));
        }
        window.scrollTo(0, 0);
        await Promise.all(Array.from(document.images).filter((i) => !i.complete)
          .map((i) => new Promise((r) => { i.onload = i.onerror = r; })));
      });
      await page.waitForTimeout(600);
      await page.screenshot({ path: path.join(SHOTS, `${name}-${label}.png`), fullPage: true });
      await ctx.close();
      console.log('SHOT  ' + name + '-' + label + '.png');
    }
  }

  await browser.close();
  server.close();

  console.log('\n===== RÉSULTAT : ' + (results.length - failures) + '/' + results.length + ' tests OK =====');
  fs.writeFileSync(path.join(ROOT, 'docs', 'qa-results.json'), JSON.stringify(results, null, 2));
  process.exit(failures ? 1 : 0);
}

run().catch((e) => { console.error(e); process.exit(1); });
