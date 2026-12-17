/**
 * BrowserSync: proxies the Local site and reloads on theme changes.
 *
 * Override the site URL with BS_PROXY, e.g. `BS_PROXY=http://other.local npm run dev`.
 */
import browserSync from 'browser-sync';

const proxy = process.env.BS_PROXY || 'http://site.local';

browserSync.create().init( {
	proxy,
	open: false,
	notify: false,
	ghostMode: false,
	files: [
		'dist/css/*.css',
		'dist/js/*.js',
		'blocks/**/*.{css,php,json}',
		'**/*.php',
		'parts/*.html',
		'theme.json',
		'!node_modules/**',
	],
} );
