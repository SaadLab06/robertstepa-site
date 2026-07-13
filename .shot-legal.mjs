import { chromium } from 'file:///E:/saad/robert/.omc/node_modules/playwright-core/index.mjs';
import { pathToFileURL } from 'node:url';

const EXE = 'C:\\Users\\LENOVO\\AppData\\Local\\ms-playwright\\chromium-1223\\chrome-win64\\chrome.exe';
const DIR = 'E:\\saad\\robert\\Robert\\';
const OUT = 'E:\\saad\\robert\\.shots\\';

const pages = ['mentions-legales.html', 'politique-confidentialite.html'];

const browser = await chromium.launch({ executablePath: EXE });
const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 }, deviceScaleFactor: 2 });
const page = await ctx.newPage();

for (const f of pages) {
  const url = pathToFileURL(DIR + f).href;
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.waitForTimeout(400);
  const out = OUT + f.replace('.html', '.png');
  await page.screenshot({ path: out, fullPage: true });
  console.log('shot:', out);
}

await browser.close();
console.log('DONE');
