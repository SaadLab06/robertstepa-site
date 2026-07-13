import { chromium } from 'file:///E:/saad/robert/.omc/node_modules/playwright-core/index.mjs';
import { pathToFileURL } from 'node:url';

const EXE = 'C:\\Users\\LENOVO\\AppData\\Local\\ms-playwright\\chromium-1223\\chrome-win64\\chrome.exe';
const FILE = 'E:\\saad\\robert\\Robert\\salons-professionnels.html';
const OUT = 'E:\\saad\\robert\\.shots\\salons-why-fix.png';

const browser = await chromium.launch({ executablePath: EXE });
const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 }, deviceScaleFactor: 2 });
const page = await ctx.newPage();
await page.goto(pathToFileURL(FILE).href, { waitUntil: 'networkidle' });
await page.waitForTimeout(400);
// Screenshot just the "pourquoi" section for a focused view
const sec = await page.$('section[data-screen-label="Salons — pourquoi"]');
if (sec) { await sec.screenshot({ path: OUT }); } else { await page.screenshot({ path: OUT, fullPage: false }); }
console.log('shot:', OUT);
await browser.close();
console.log('DONE');
