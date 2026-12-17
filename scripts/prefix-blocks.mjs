/**
 * Run Autoprefixer over each block's compiled style.css.
 *
 * postcss-cli fails when a glob matches nothing, and a fresh theme may have
 * no blocks yet, so this walks blocks/ itself.
 */
import { readdir, readFile, writeFile, access } from 'node:fs/promises';
import { join } from 'node:path';
import postcss from 'postcss';
import autoprefixer from 'autoprefixer';

const root = 'blocks';
const processor = postcss( [ autoprefixer ] );

const exists = ( path ) => access( path ).then( () => true, () => false );

const dirs = ( await exists( root ) )
	? ( await readdir( root, { withFileTypes: true } ) ).filter( ( d ) => d.isDirectory() )
	: [];

for ( const dir of dirs ) {
	const file = join( root, dir.name, 'style.css' );
	if ( ! ( await exists( file ) ) ) {
		continue;
	}

	const mapFile = `${ file }.map`;
	const prev = ( await exists( mapFile ) ) ? await readFile( mapFile, 'utf8' ) : false;
	const result = await processor.process( await readFile( file, 'utf8' ), {
		from: file,
		to: file,
		map: { prev, inline: false, annotation: 'style.css.map' },
	} );

	await writeFile( file, result.css );
	if ( result.map ) {
		await writeFile( mapFile, result.map.toString() );
	}
}
