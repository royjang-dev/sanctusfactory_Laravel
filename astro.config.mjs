import { defineConfig } from 'astro/config';
import tailwindcss from '@tailwindcss/vite';
import settings from './src/data/site.json' with { type: 'json' };

// The address comes from "domain" in src/data/site.json, or else from the GitHub repository name
// (https://<owner>.github.io/<repo>/). On your own PC the site runs at http://localhost:4321/.
const [owner, repo] = (process.env.GITHUB_REPOSITORY ?? '').split('/');
const pages = owner ? `https://${owner.toLowerCase()}.github.io` : 'http://localhost:4321';

export default defineConfig({
    site: settings.domain ? `https://${settings.domain}` : pages,
    base: settings.domain || !repo || repo.toLowerCase().endsWith('.github.io') ? '/' : `/${repo}`,
    trailingSlash: 'always',
    vite: { plugins: [tailwindcss()] },
});
