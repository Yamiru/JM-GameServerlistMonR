/**
 * @package     Game Server List MonR
 * @copyright   (C) 2026 Yamiru
 * @license     GNU General Public License version 3 or later
 */

( function () {
	'use strict';

	var opts = Joomla.getOptions( 'mod_gameserverlistmonr' ) || {};

	function copyText( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			// Some browsers and embedded views deny the async API; fall back instead of failing silently.
			return navigator.clipboard.writeText( text ).catch( function () {
				return legacyCopy( text );
			} );
		}
		return legacyCopy( text );
	}

	function legacyCopy( text ) {
		var ta = document.createElement( 'textarea' );
		ta.value = text;
		ta.style.position = 'fixed';
		ta.style.opacity = '0';
		document.body.appendChild( ta );
		ta.select();
		document.execCommand( 'copy' );
		document.body.removeChild( ta );
		return Promise.resolve();
	}

	function refresh( list ) {
		if ( list.classList.contains( 'gsl-loading' ) ) {
			return;
		}
		list.classList.add( 'gsl-loading' );
		fetch( opts.url + encodeURIComponent( list.dataset.mid ), { credentials: 'same-origin' } )
			.then( function ( res ) {
				if ( ! res.ok ) {
					throw new Error( res.status );
				}
				return res.json();
			} )
			.then( function ( json ) {
				// HTML is built and escaped server-side (tmpl/default_rows.php).
				list.querySelector( '.gsl-body' ).innerHTML = json.data.html;
				list.querySelector( '.gsl-updated' ).textContent = json.data.updated;
			} )
			.catch( function () {
				list.querySelector( '.gsl-updated' ).textContent = opts.error;
			} )
			.finally( function () {
				list.classList.remove( 'gsl-loading' );
			} );
	}

	document.addEventListener( 'click', function ( e ) {
		var copy = e.target.closest( '.gsl-list [data-copy]' );
		if ( copy ) {
			copyText( copy.getAttribute( 'data-copy' ) ).then( function () {
				var label = copy.textContent;
				copy.classList.add( 'gsl-copied' );
				copy.textContent = opts.copied;
				setTimeout( function () {
					copy.classList.remove( 'gsl-copied' );
					copy.textContent = label;
				}, 1500 );
			} );
			return;
		}
		var button = e.target.closest( '.gsl-refresh' );
		if ( button ) {
			refresh( button.closest( '.gsl-list' ) );
		}
	} );

	document.querySelectorAll( '.gsl-list' ).forEach( function ( list ) {
		var seconds = parseInt( list.getAttribute( 'data-refresh' ), 10 );
		if ( seconds > 0 ) {
			setInterval( function () {
				if ( ! document.hidden ) {
					refresh( list );
				}
			}, seconds * 1000 );
		}
	} );
} )();
