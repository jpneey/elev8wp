/**
 * Remove build output: dist/ and each block's compiled style.css (+ map).
 */
import { rm, readdir, access } from 'node:fs/promises';
import { join } from 'node:path';

await rm( 'dist', { recursive: true, force: true } );

const exists = await access( 'blocks' ).then( () => true, () => false );
if ( exists ) {
	for ( const dir of await readdir( 'blocks', { withFileTypes: true } ) ) {
		if ( ! dir.isDirectory() ) {
			continue;
		}
		for ( const file of [ 'style.css', 'style.css.map' ] ) {
			await rm( join( 'blocks', dir.name, file ), { force: true } );
		}
	}
}
