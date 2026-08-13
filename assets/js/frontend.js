/**
 * SQCC Page Templates — front-end behaviour.
 * Vanilla JS, no framework dependency. Delegated where practical so it
 * survives Elementor's editor re-renders.
 */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( e ) {
		/* ---- FAQ accordion ---- */
		var q = e.target.closest( '.sqcc-faq-q' );
		if ( q ) {
			var item = q.closest( '.sqcc-faq-item' );
			var open = item.classList.contains( 'is-open' );
			item.parentElement.querySelectorAll( '.sqcc-faq-item.is-open' ).forEach( function ( el ) {
				if ( el !== item ) {
					el.classList.remove( 'is-open' );
				}
			} );
			item.classList.toggle( 'is-open', ! open );
		}

		/* ---- Insights category filter chips ---- */
		var chip = e.target.closest( '.sqcc-filt' );
		if ( chip ) {
			var grid = chip.closest( '.sqcc-insights-grid' );
			if ( grid ) {
				grid.querySelectorAll( '.sqcc-filt' ).forEach( function ( el ) {
					el.setAttribute( 'aria-pressed', el === chip ? 'true' : 'false' );
				} );
				var cat = chip.getAttribute( 'data-cat' );
				grid.querySelectorAll( '.sqcc-card[data-cat]' ).forEach( function ( card ) {
					var show = cat === 'all' || card.getAttribute( 'data-cat' ) === cat;
					card.style.display = show ? '' : 'none';
				} );
			}
		}

		/* ---- Article reader open/close (Insights grid) ---- */
		var openBtn = e.target.closest( '[data-sqcc-read]' );
		if ( openBtn ) {
			var reader = document.getElementById( openBtn.getAttribute( 'data-sqcc-read' ) );
			if ( reader ) {
				reader.classList.add( 'is-open' );
			}
		}
		var closeBtn = e.target.closest( '.sqcc-reader-back' );
		if ( closeBtn ) {
			closeBtn.closest( '.sqcc-reader' ).classList.remove( 'is-open' );
		}

		/* ---- Project Tabs (Phuket 9 pricing) ---- */
		var tabBtn = e.target.closest( '.sqcc-tab-btn' );
		if ( tabBtn ) {
			var section = tabBtn.closest( '.sqcc-project-tabs-section' );
			if ( section ) {
				var index = tabBtn.getAttribute( 'data-sqcc-tab' );
				section.querySelectorAll( '.sqcc-tab-btn' ).forEach( function ( btn ) {
					var isActive = btn === tabBtn;
					btn.classList.toggle( 'is-active', isActive );
					btn.setAttribute( 'aria-selected', isActive ? 'true' : 'false' );
				} );
				section.querySelectorAll( '.sqcc-tabs-panel' ).forEach( function ( panel ) {
					panel.classList.toggle( 'is-active', panel.getAttribute( 'data-sqcc-panel' ) === index );
				} );
			}
		}
	} );

	/* Mobile nav toggle, if a theme header hands off to us via this class. */
	document.addEventListener( 'click', function ( e ) {
		var burger = e.target.closest( '.sqcc-burger' );
		if ( burger ) {
			var nav = document.querySelector( burger.getAttribute( 'data-target' ) );
			if ( nav ) {
				nav.classList.toggle( 'open' );
			}
		}
	} );
} )();
