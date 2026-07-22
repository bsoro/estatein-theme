import { defineConfig } from 'vite';
import { resolve } from 'node:path';
import { existsSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';

const distDir = resolve(import.meta.dirname, 'dist');
const hotFile = resolve(distDir, 'hot');

/**
 * Writes `dist/hot` while the dev server runs so the PHP side
 * (app/Core/Vite.php) knows to load assets from the dev server.
 */
function wordpressHotFile() {
	return {
		name: 'estatein:hot-file',
		configureServer(server) {
			server.httpServer?.once('listening', () => {
				const address = server.httpServer.address();
				const protocol = server.config.server.https ? 'https' : 'http';
				const host =
					typeof address === 'object' && address
						? `${protocol}://localhost:${address.port}`
						: 'http://localhost:5173';
				mkdirSync(distDir, { recursive: true });
				writeFileSync(hotFile, host);
			});

			const cleanup = () => {
				if (existsSync(hotFile)) rmSync(hotFile);
				process.exit();
			};
			process.on('SIGINT', cleanup);
			process.on('SIGTERM', cleanup);
		},
	};
}

export default defineConfig({
	plugins: [wordpressHotFile()],
	base: './',
	build: {
		outDir: 'dist',
		manifest: true,
		emptyOutDir: true,
		rollupOptions: {
			input: {
				main: resolve(import.meta.dirname, 'resources/js/main.js'),
				styles: resolve(import.meta.dirname, 'resources/scss/main.scss'),
			},
		},
	},
	server: {
		cors: true,
		strictPort: false,
		port: 5173,
	},
	css: {
		preprocessorOptions: {
			scss: {
				api: 'modern-compiler',
			},
		},
	},
});
