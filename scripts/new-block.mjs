/**
 * Scaffold a new SCF block.
 *
 *   npm run block:new -- <slug> "<Title>"
 *   npm run block:new -- team-grid "Team grid"
 *
 * Creates blocks/<slug>/{block.json,render.php,style.scss} and
 * acf-json/group_elev8_<slug>.json (an empty field group already linked to
 * the block). Add fields in Custom Fields → Field Groups; saving writes them
 * back to the JSON file. Then run `npm run build` (or `npm run watch`).
 */
import { mkdir, writeFile, access } from 'node:fs/promises';
import { join } from 'node:path';

const [ slug, titleArg ] = process.argv.slice( 2 );

if ( ! slug || ! /^[a-z][a-z0-9-]*$/.test( slug ) ) {
	console.error( 'Usage: npm run block:new -- <slug> "<Title>"   (slug: lowercase letters, numbers, hyphens)' );
	process.exit( 1 );
}

const title = titleArg || slug.replace( /-/g, ' ' ).replace( /^\w/, ( c ) => c.toUpperCase() );
const dir = join( 'blocks', slug );
const groupFile = join( 'acf-json', `group_elev8_${ slug }.json` );

const exists = ( p ) => access( p ).then( () => true, () => false );
if ( ( await exists( dir ) ) || ( await exists( groupFile ) ) ) {
	console.error( `Block "${ slug }" already exists.` );
	process.exit( 1 );
}

const blockJson = {
	$schema: 'https://schemas.wp.org/trunk/block.json',
	apiVersion: 3,
	name: `acf/${ slug }`,
	title,
	description: '',
	category: 'elev8',
	icon: 'block-default',
	keywords: [],
	textdomain: 'elev8',
	style: 'file:./style.css',
	supports: {
		align: [ 'full' ],
		anchor: true,
		html: false,
		jsx: true,
		color: { background: true, text: true },
		spacing: { padding: [ 'top', 'bottom' ], margin: [ 'top', 'bottom' ] },
	},
	attributes: {
		align: { type: 'string', default: 'full' },
		style: {
			type: 'object',
			default: { spacing: { padding: { top: 'var:preset|spacing|6', bottom: 'var:preset|spacing|6' } } },
		},
	},
	acf: { mode: 'preview', renderTemplate: 'render.php', blockVersion: 3 },
};

const renderPhp = `<?php
/**
 * ${ title } block.
 *
 * Fields: acf-json/group_elev8_${ slug }.json
 *
 * @package elev8
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

// $elev8_example = get_field( 'example' );

$elev8_template = array(
	array(
		'core/heading',
		array(
			'level'       => 2,
			'placeholder' => __( 'Heading', 'elev8' ),
		),
	),
);
?>
<section <?php echo elev8_block_attrs( $block, array( '${ slug }' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="container">
		<?php elev8_inner_blocks( $elev8_template ); ?>
	</div>
</section>
`;

const styleScss = `@import "../../src/scss/config";

.${ slug } {
}
`;

const group = {
	key: `group_elev8_${ slug }`,
	title: `Block: ${ title }`,
	fields: [],
	location: [ [ { param: 'block', operator: '==', value: `acf/${ slug }` } ] ],
	menu_order: 0,
	position: 'normal',
	style: 'default',
	label_placement: 'top',
	instruction_placement: 'label',
	hide_on_screen: '',
	active: true,
	description: '',
	show_in_rest: 0,
	modified: Math.floor( Date.now() / 1000 ),
};

await mkdir( dir, { recursive: true } );
await writeFile( join( dir, 'block.json' ), JSON.stringify( blockJson, null, 2 ) + '\n' );
await writeFile( join( dir, 'render.php' ), renderPhp );
await writeFile( join( dir, 'style.scss' ), styleScss );
await writeFile( groupFile, JSON.stringify( group, null, 4 ) + '\n' );

console.log( `Created acf/${ slug } ("${ title }"):
  ${ dir }/block.json
  ${ dir }/render.php
  ${ dir }/style.scss
  ${ groupFile }

Next: add fields in Custom Fields → Field Groups → "Block: ${ title }", then run npm run build.` );
