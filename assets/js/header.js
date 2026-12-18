/**
 * Compact header on desktop scroll. Presentation only: the header's
 * reserved height lives in CSS, so toggling the class never shifts layout.
 */
import { store } from '@wordpress/interactivity';

const desktop = window.matchMedia( '(min-width: 75rem)' );

const { state } = store( 'light/header', {
	state: {
		isCompact: false,
	},
	callbacks: {
		update() {
			state.isCompact = desktop.matches && window.scrollY > 32;
		},
	},
} );
