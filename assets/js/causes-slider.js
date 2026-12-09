( function () {
	'use strict';

	function makeButton( className, label, arrow ) {
		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = className;
		btn.setAttribute( 'aria-label', label );
		btn.textContent = arrow;
		return btn;
	}

	function initSlider( root ) {
		var slides = Array.prototype.slice.call( root.querySelectorAll( '.sf2k27-slider__slide' ) );
		if ( slides.length < 2 ) {
			return;
		}

		// Reuse controls from the markup when present, otherwise create them.
		var controls = root.querySelector( '.sf2k27-slider__controls' );
		var prev;
		var next;
		var dotsWrap;

		if ( controls ) {
			prev = controls.querySelector( '.sf2k27-slider__prev' );
			next = controls.querySelector( '.sf2k27-slider__next' );
			dotsWrap = controls.querySelector( '.sf2k27-slider__dots' );
		} else {
			controls = document.createElement( 'div' );
			controls.className = 'sf2k27-slider__controls';
			prev = makeButton( 'sf2k27-slider__prev', 'Previous slide', '\u2039' );
			dotsWrap = document.createElement( 'div' );
			dotsWrap.className = 'sf2k27-slider__dots';
			next = makeButton( 'sf2k27-slider__next', 'Next slide', '\u203A' );
			controls.appendChild( prev );
			controls.appendChild( dotsWrap );
			controls.appendChild( next );
			root.appendChild( controls );
		}

		var dots = Array.prototype.slice.call( dotsWrap.querySelectorAll( '.sf2k27-slider__dot' ) );

		// Generate one dot per slide if the markup has none.
		if ( ! dots.length ) {
			slides.forEach( function ( _, i ) {
				var dot = document.createElement( 'button' );
				dot.type = 'button';
				dot.className = 'sf2k27-slider__dot';
				dot.setAttribute( 'aria-label', 'Go to slide ' + ( i + 1 ) );
				dotsWrap.appendChild( dot );
			} );
			dots = Array.prototype.slice.call( dotsWrap.querySelectorAll( '.sf2k27-slider__dot' ) );
		}

		var current = 0;

		function show( index ) {
			if ( index < 0 ) {
				index = slides.length - 1;
			}
			if ( index >= slides.length ) {
				index = 0;
			}
			current = index;

			slides.forEach( function ( slide, i ) {
				var active = i === index;
				slide.hidden = ! active;
				slide.setAttribute( 'aria-hidden', active ? 'false' : 'true' );
			} );

			dots.forEach( function ( dot, i ) {
				dot.classList.toggle( 'is-active', i === index );
				dot.setAttribute( 'aria-current', i === index ? 'true' : 'false' );
			} );
		}

		dots.forEach( function ( dot, i ) {
			dot.addEventListener( 'click', function () {
				show( i );
			} );
		} );

		if ( prev ) {
			prev.addEventListener( 'click', function () {
				show( current - 1 );
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				show( current + 1 );
			} );
		}

		root.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowLeft' ) {
				event.preventDefault();
				show( current - 1 );
			} else if ( event.key === 'ArrowRight' ) {
				event.preventDefault();
				show( current + 1 );
			}
		} );

		show( 0 );
	}

	function init() {
		document.querySelectorAll( '.sf2k27-slider' ).forEach( function ( root ) {
			initSlider( root );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
