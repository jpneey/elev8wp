/**
 * Generate theme.json's design tokens from the Sass variables.
 *
 *   npm run theme-json             Update theme.json.
 *   npm run theme-json -- --check  Exit 1 if theme.json is out of date (CI).
 *   npm run theme-json -- --watch  Update whenever the Sass changes.
 *
 * Compiles src/scss/theme-json.scss (which maps Bootstrap/Sass variables to
 * theme.json settings), reads the values back from the CSS, and writes them
 * into theme.json. Only these keys are generated; the rest of theme.json is
 * edited by hand and left as it is:
 *
 *   settings.color.palette
 *   settings.typography.fontFamilies
 *   settings.typography.fontSizes
 *   settings.spacing.spacingSizes
 *   settings.layout.contentSize / wideSize
 *   styles.spacing.padding.left / right
 *   styles.elements.button: border radius, padding, font size, line height
 */
import { readFile, writeFile } from 'node:fs/promises';
import { watch } from 'node:fs';
import * as sass from 'sass';
import postcss from 'postcss';

const SOURCE = 'src/scss/theme-json.scss';
const TARGET = 'theme.json';
const args = new Set( process.argv.slice( 2 ) );

/** "primary" → "Primary", "h2" → "Heading 2", "font-sans" → "Font sans". */
const label = ( slug ) => {
	const heading = /^h([1-6])$/.exec( slug );
	if ( heading ) {
		return `Heading ${ heading[ 1 ] }`;
	}
	const words = slug.replace( /[-_]+/g, ' ' );
	return words.charAt( 0 ).toUpperCase() + words.slice( 1 );
};

/** Compile the token file and return { ruleName: [ [ slug, value ], … ] }. */
function readTokens() {
	const { css } = sass.compile( SOURCE, {
		loadPaths: [ 'node_modules', 'src/scss' ],
		style: 'expanded',
		quietDeps: true,
		silenceDeprecations: [ 'import' ],
	} );

	const tokens = {};
	postcss.parse( css ).walkRules( ( rule ) => {
		const name = rule.selector.replace( /^\./, '' );
		tokens[ name ] = [];
		rule.walkDecls( /^--/, ( decl ) => {
			tokens[ name ].push( [ decl.prop.slice( 2 ), decl.value.trim() ] );
		} );
	} );

	for ( const required of [ 'palette', 'font-families', 'font-sizes', 'spacing-sizes', 'layout', 'root-padding', 'button' ] ) {
		if ( ! tokens[ required ]?.length ) {
			throw new Error( `${ SOURCE } has no values for .${ required }` );
		}
	}
	return tokens;
}

/** Set a nested key, creating objects on the way. Keeps existing key order. */
const set = ( obj, path, value ) => {
	const keys = path.split( '.' );
	const last = keys.pop();
	const parent = keys.reduce( ( o, k ) => ( o[ k ] ??= {} ), obj );
	parent[ last ] = value;
};

function apply( theme, tokens ) {
	const map = ( name ) => Object.fromEntries( tokens[ name ] );

	set( theme, 'settings.color.palette', tokens.palette.map( ( [ slug, color ] ) => ( { slug, name: label( slug ), color } ) ) );

	set( theme, 'settings.typography.fontFamilies', tokens[ 'font-families' ].map( ( [ slug, fontFamily ] ) => ( { slug, name: label( slug ), fontFamily } ) ) );

	set( theme, 'settings.typography.fontSizes', tokens[ 'font-sizes' ].map( ( [ slug, size ] ) => ( { slug, name: label( slug ), size } ) ) );

	set( theme, 'settings.spacing.spacingSizes', tokens[ 'spacing-sizes' ].map( ( [ slug, size ] ) => ( { slug, name: `${ slug } (${ size })`, size } ) ) );

	const layout = map( 'layout' );
	set( theme, 'settings.layout.contentSize', layout.contentSize );
	set( theme, 'settings.layout.wideSize', layout.wideSize );

	const { x } = map( 'root-padding' );
	set( theme, 'styles.spacing.padding.left', x );
	set( theme, 'styles.spacing.padding.right', x );

	const button = map( 'button' );
	set( theme, 'styles.elements.button.border.radius', button.radius );
	set( theme, 'styles.elements.button.spacing.padding', {
		top: button[ 'padding-y' ],
		bottom: button[ 'padding-y' ],
		left: button[ 'padding-x' ],
		right: button[ 'padding-x' ],
	} );
	set( theme, 'styles.elements.button.typography.fontSize', button[ 'font-size' ] );
	set( theme, 'styles.elements.button.typography.lineHeight', button[ 'line-height' ] );

	return theme;
}

/**
 * JSON with 2-space indent, but short flat objects and arrays of scalars on
 * one line (palette entries, units lists), as theme.json is written by hand.
 */
function format( value, indent = '' ) {
	const inner = indent + '  ';
	const isScalar = ( v ) => v === null || typeof v !== 'object';

	if ( isScalar( value ) ) {
		return JSON.stringify( value );
	}

	const entries = Array.isArray( value ) ? value.map( ( v ) => [ null, v ] ) : Object.entries( value );
	if ( ! entries.length ) {
		return Array.isArray( value ) ? '[]' : '{}';
	}

	const [ open, close ] = Array.isArray( value ) ? [ '[', ']' ] : [ '{', '}' ];
	const parts = entries.map( ( [ k, v ] ) => ( k === null ? '' : JSON.stringify( k ) + ': ' ) + format( v, inner ) );

	if ( entries.every( ( [ , v ] ) => isScalar( v ) ) ) {
		const line = `${ open } ${ parts.join( ', ' ) } ${ close }`;
		if ( line.length + indent.length <= 110 ) {
			return line;
		}
	}

	return `${ open }\n${ parts.map( ( p ) => inner + p ).join( ',\n' ) }\n${ indent }${ close }`;
}

async function run() {
	const current = await readFile( TARGET, 'utf8' );
	const next = format( apply( JSON.parse( current ), readTokens() ) ) + '\n';

	if ( args.has( '--check' ) ) {
		if ( next !== current ) {
			console.error( `${ TARGET } is out of date with the Sass variables. Run: npm run theme-json` );
			process.exit( 1 );
		}
		console.log( `${ TARGET } is up to date.` );
		return;
	}

	if ( next === current ) {
		console.log( `${ TARGET } already up to date.` );
		return;
	}
	await writeFile( TARGET, next );
	console.log( `Updated ${ TARGET } from the Sass variables.` );
}

await run();

if ( args.has( '--watch' ) ) {
	let timer;
	const rerun = () => {
		clearTimeout( timer );
		timer = setTimeout( () => run().catch( ( e ) => console.error( e.message ) ), 150 );
	};
	for ( const file of [ 'src/scss/_variables.scss', SOURCE ] ) {
		watch( file, rerun );
	}
	console.log( 'Watching the Sass variables for theme.json…' );
}
