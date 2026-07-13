import { chromium } from 'file:///E:/saad/robert/.omc/node_modules/playwright-core/index.mjs';
import { pathToFileURL } from 'node:url';

const EXE = 'C:\\Users\\LENOVO\\AppData\\Local\\ms-playwright\\chromium-1223\\chrome-win64\\chrome.exe';
const DIR = 'E:\\saad\\robert\\servicepage\\';
const OUT = 'E:\\saad\\robert\\.shots\\';

const pages = [
  'salons-professionnels.html',
  'visites-usines.html',
  'recherche-partenaires.html',
  'transport-logistique.html',
  'transactions-franco-polonaises.html',
];

const browser = await chromium.launch({ executablePath: EXE });
const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 }, deviceScaleFactor: 2 });
const page = await ctx.newPage();

for (const f of pages) {
  const url = pathToFileURL(DIR + f).href;
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.waitForTimeout(500);
  const out = OUT + f.replace('.html', '.png');
  await page.screenshot({ path: out, fullPage: true });
  console.log('shot:', out);
}

await browser.close();
console.log('DONE');
