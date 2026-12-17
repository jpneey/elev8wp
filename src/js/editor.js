/**
 * elev8: block editor script → dist/js/editor.js
 *
 * Loaded on the block editor (posts and Site Editor) with the wp-blocks,
 * wp-dom-ready and wp-core-data dependencies (see inc/enqueue.php). Use it for
 * editor-only changes.
 */
const { domReady } = window.wp;
const { unregisterBlockStyle, registerBlockBindingsSource } = window.wp.blocks;

/**
 * Editor preview for the "elev8/site" bindings source (inc/block-parts.php),
 * so the footer copyright shows real text instead of the source label.
 * Registered at load, before any block renders.
 */
const siteValue = ( key, siteName ) => {
	const year = String( new Date().getFullYear() );
	switch ( key ) {
		case 'copyright':
			return `© ${ year } ${ siteName }`;
		case 'year':
			return year;
		case 'name':
			return siteName;
		default:
			return '';
	}
};

if ( registerBlockBindingsSource ) {
	registerBlockBindingsSource( {
		name: 'elev8/site',
		label: 'Site data',
		getValues( { select, bindings } ) {
			const siteName = select( 'core' ).getEntityRecord( 'root', '__unstableBase' )?.name ?? '';
			const values = {};
			for ( const [ attribute, { args } ] of Object.entries( bindings ) ) {
				values[ attribute ] = siteValue( args?.key, siteName );
			}
			return values;
		},
		canUserEditValue: () => false,
	} );
}

domReady( () => {
	// Core block styles that clash with Bootstrap's own versions.
	unregisterBlockStyle( 'core/button', 'outline' );
	unregisterBlockStyle( 'core/image', 'rounded' );
} );
