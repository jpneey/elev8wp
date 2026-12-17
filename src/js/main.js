/**
 * elev8: front-end script → dist/js/main.js
 *
 * Import only the Bootstrap plugins the site uses; each one sets up its own
 * data-bs-* API on import. Add or remove lines to match the components in
 * src/scss/_bootstrap.scss.
 */
import Collapse from 'bootstrap/js/dist/collapse';
import Dropdown from 'bootstrap/js/dist/dropdown';
import Modal from 'bootstrap/js/dist/modal';
import Offcanvas from 'bootstrap/js/dist/offcanvas';
import Tooltip from 'bootstrap/js/dist/tooltip';

// Expose the plugins for inline or block scripts, e.g. new bootstrap.Modal(el).
window.bootstrap = { Collapse, Dropdown, Modal, Offcanvas, Tooltip };

// Tooltips are opt-in in Bootstrap, so start any on the page.
document.querySelectorAll( '[data-bs-toggle="tooltip"]' ).forEach( ( el ) => {
	Tooltip.getOrCreateInstance( el );
} );
