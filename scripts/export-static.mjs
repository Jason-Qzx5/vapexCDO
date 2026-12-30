import { cp, mkdir, rm, writeFile } from 'node:fs/promises';
import path from 'node:path';

const appOrigin = 'http://127.0.0.1:8000';
const pagesBaseUrl = process.env.PAGES_BASE_URL;
const outputDirectory = path.resolve('docs');

if (!pagesBaseUrl) {
    throw new Error('PAGES_BASE_URL must be set to the GitHub Pages project URL.');
}

const productList = await fetchPage('/products');
const detailPaths = [...productList.matchAll(/\/products\/([a-z0-9][a-z0-9-]*)(?=["/?#])/g)]
    .map((match) => `/products/${match[1]}`)
    .filter((route, index, routes) => routes.indexOf(route) === index);
const routes = [
    { source: '/products', destination: 'products/index.html' },
    ...detailPaths.map((route) => ({
        source: route,
        destination: `${route.slice(1)}/index.html`,
    })),
    ...['about', 'contact', 'faq', 'privacy', 'terms', 'legal'].map((page) => ({
        source: `/${page}`,
        destination: `${page}/index.html`,
    })),
];

await rm(outputDirectory, { recursive: true, force: true });
await mkdir(outputDirectory, { recursive: true });

for (const route of routes) {
    const html = route.source === '/products' ? productList : await fetchPage(route.source);
    const destination = path.join(outputDirectory, route.destination);
    await mkdir(path.dirname(destination), { recursive: true });
    await writeFile(destination, html);
}

await writeFile(path.join(outputDirectory, 'index.html'), productList);
await cp('public/build', path.join(outputDirectory, 'build'), { recursive: true });
await mkdir(path.join(outputDirectory, 'storage'), { recursive: true });
await cp('storage/app/public/products', path.join(outputDirectory, 'storage/products'), { recursive: true });

async function fetchPage(route) {
    const response = await fetch(new URL(route, appOrigin));

    if (!response.ok) {
        throw new Error(`Failed to export ${route}: HTTP ${response.status}`);
    }

    return (await response.text()).replaceAll(appOrigin, pagesBaseUrl);
}

console.log(`Exported ${routes.length + 1} pages to ${outputDirectory} for ${pagesBaseUrl}`);
