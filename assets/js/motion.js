/**
 * MRZ Theme : animations au défilement (vanilla).
 * Ajoute .is-inview à chaque élément à animer quand il entre à l'écran : la transition
 * CSS se joue alors en entier, sans dépendre de la vitesse de défilement.
 * Par défaut, l'animation se joue à l'envers quand on remonte et que l'élément repasse
 * sous la ligne de disparition (plus haute que celle d'apparition), puis de nouveau en
 * redescendant. Réglage « Une seule fois » (window.mrzMotion.once) : une fois apparu, il reste.
 * Chargé seulement si un bloc a une animation (inc/blocks.php), ou sur tout le site
 * quand le surlignage animé est activé (inc/setup.php).
 */
( function () {
	'use strict';

	window.mrzMotionReady = true;

	var replay = ! ( window.mrzMotion && window.mrzMotion.once );
	// Contenu des blocs animés (inc/blocks.php), jamais la première section de la page (LCP),
	// jamais l'image, le voile ni la vidéo d'une Couverture.
	var background = '.wp-block-cover__background, .wp-block-cover__image-background, .mrz-cover__poster, .mrz-section__video, .mrz-section__video-toggle';
	var containers = '.is-layout-grid, .wp-block-columns, .wp-block-gallery, .wp-block-cover__inner-container, .mrz-carousel';
	var notFirst = ':not(.mrz-blocks > :first-child)';
	var selector = [
		':is(.mrz-motion--fade-up, .mrz-motion--fade, .mrz-motion--zoom)' + notFirst + ' > :not(' + background + ')',
		'.mrz-motion--cascade' + notFirst + ' > :not(' + background + ', ' + containers + ')',
		'.mrz-motion--cascade' + notFirst + ' > :is(' + containers + ') > *',
		'.mrz-motion--cascade' + notFirst + ' > .mrz-carousel > .mrz-carousel__track > *',
		// Surlignage animé du mot en couleur des titres (Customizer).
		'.mrz-highlight-animated :is(h1, h2, h3, h4, h5, h6, [data-mrz-heading]) em',
	].join( ',' );
	var targets = document.querySelectorAll( selector );

	// Éléments des blocs : marqués pour le CSS ; en cascade, rang dans la ligne (0, 1, 2).
	Array.prototype.forEach.call( targets, function ( target ) {
		if ( target.matches( 'em' ) ) {
			return;
		}
		target.classList.add( 'is-motion-item' );
		if ( target.closest( '.mrz-motion--cascade' ) ) {
			var siblings = Array.prototype.filter.call( target.parentElement.children, function ( child ) {
				return Array.prototype.indexOf.call( targets, child ) > -1;
			} );
			target.style.setProperty( '--mrz-motion-index', siblings.indexOf( target ) % 3 );
		}
	} );

	if ( ! targets.length ) {
		return;
	}

	// Navigateur trop ancien : tout s'affiche.
	if ( ! ( 'IntersectionObserver' in window ) ) {
		document.documentElement.classList.remove( 'mrz-motion-js' );
		return;
	}

	/*
	 * Deux lignes. Apparition : l'élément qui passe la ligne basse (10 % au-dessus du bas
	 * de l'écran) en descendant s'anime en entier. Disparition, en remontant : dès que son
	 * haut repasse sous une ligne plus haute (30 % au-dessus du bas), l'animation se joue à
	 * l'envers pendant qu'il est encore bien visible. Sorti par le haut, il reste visible.
	 * Réglage « Une seule fois » : pas de disparition.
	 */
	var showObserver = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-inview' );
					if ( ! replay ) {
						showObserver.unobserve( entry.target );
					}
				} else if ( entry.boundingClientRect.top > 0 ) {
					entry.target.classList.remove( 'is-inview' );
				}
			} );
		},
		{ rootMargin: '0px 0px -10% 0px', threshold: 0.05 }
	);

	// Ne retire la classe qu'au passage de la ligne : au chargement, un élément déjà
	// entre les deux lignes s'affiche et reste affiché.
	var aboveHideLine = new WeakMap();
	var hideObserver = replay ? new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				var wasAbove = aboveHideLine.get( entry.target );
				aboveHideLine.set( entry.target, entry.isIntersecting );
				if ( wasAbove && ! entry.isIntersecting && entry.boundingClientRect.top > 0 ) {
					entry.target.classList.remove( 'is-inview' );
				}
			} );
		},
		{ rootMargin: '0px 0px -30% 0px', threshold: 0 }
	) : null;

	targets.forEach( function ( target ) {
		showObserver.observe( target );
		if ( hideObserver ) {
			hideObserver.observe( target );
		}
	} );
}() );
