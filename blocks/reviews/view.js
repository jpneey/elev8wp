/**
 * Reviews slider: previous/next buttons for the scroll-snap track.
 *
 * Loaded only on pages with a Reviews block (viewScript in block.json).
 * Without JavaScript the track still scrolls by swipe or trackpad.
 */
( () => {
	const init = ( slider ) => {
		const track = slider.querySelector( '.reviews__track' );
		const prev = slider.querySelector( '[data-reviews-prev]' );
		const next = slider.querySelector( '[data-reviews-next]' );
		if ( ! track || ! prev || ! next ) {
			return;
		}

		// One slide's width plus the gap.
		const step = () => {
			const slide = track.firstElementChild;
			const gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
			return slide ? slide.getBoundingClientRect().width + gap : track.clientWidth;
		};

		const update = () => {
			const max = track.scrollWidth - track.clientWidth;
			slider.classList.toggle( 'is-scrollable', max > 1 );
			prev.disabled = track.scrollLeft <= 1;
			next.disabled = track.scrollLeft >= max - 1;
		};

		prev.addEventListener( 'click', () => track.scrollBy( { left: -step() } ) );
		next.addEventListener( 'click', () => track.scrollBy( { left: step() } ) );

		// Arrow keys when the track has focus.
		track.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'ArrowRight' || e.key === 'ArrowLeft' ) {
				e.preventDefault();
				track.scrollBy( { left: e.key === 'ArrowRight' ? step() : -step() } );
			}
		} );

		track.addEventListener( 'scroll', update, { passive: true } );
		new ResizeObserver( update ).observe( track );
		update();
	};

	const start = () => document.querySelectorAll( '[data-reviews-slider]' ).forEach( init );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
} )();
