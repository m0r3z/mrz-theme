/**
 * MRZ Theme : JavaScript du front (vanilla, sans dépendance).
 * Header au défilement, menu mobile, sous-menus.
 */
( function () {
	'use strict';

	var body = document.body;

	/* Header : classe is-scrolled dès que la page défile. */
	var header = document.querySelector( '.mrz-header' );
	if ( header ) {
		/*
		 * Bandeau au-dessus d'un header transparent (fixé en haut) : le header descend de la
		 * partie encore visible du bandeau, puis remonte à mesure qu'il défile. Header
		 * transparent non sticky (absolu) : toute la hauteur du bandeau.
		 * Header classique : rien à faire, le bandeau défile et le header sticky reste.
		 */
		var topbar = document.querySelector( '[data-mrz-topbar]' );
		var shiftHeader = topbar && body.classList.contains( 'mrz-header-transparent' );
		var stickyHeader = body.classList.contains( 'mrz-header-sticky' );
		var topbarHeight = 0;
		var setTopbarVisible = function () {
			var visible = stickyHeader ? Math.max( 0, topbarHeight - window.scrollY ) : topbarHeight;
			document.documentElement.style.setProperty( '--mrz-topbar-visible', visible + 'px' );
		};
		if ( shiftHeader ) {
			var measureTopbar = function () {
				topbarHeight = topbar.offsetHeight;
				setTopbarVisible();
			};
			if ( 'ResizeObserver' in window ) {
				new ResizeObserver( measureTopbar ).observe( topbar );
			} else {
				window.requestAnimationFrame( measureTopbar );
			}
		}

		// Caché en descendant, rendu en remontant et en bas de page (réglage du Customizer).
		var reveal = body.classList.contains( 'mrz-header-reveal' );
		var lastY = window.scrollY;
		var revealHeader = function () {
			var y = window.scrollY;
			if ( window.innerHeight + y >= document.documentElement.scrollHeight - 2 ) {
				header.classList.remove( 'is-hidden' );
			} else if ( Math.abs( y - lastY ) >= 5 ) {
				header.classList.toggle( 'is-hidden', y > lastY && y > header.offsetHeight );
			} else {
				return;
			}
			lastY = y;
		};

		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 10 );
			if ( shiftHeader ) {
				setTopbarVisible();
			}
			if ( reveal ) {
				revealHeader();
			}
		};
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );

		/* Hauteur du header en variable CSS : les ancres s'arrêtent sous un header sticky. */
		var setHeaderHeight = function () {
			document.documentElement.style.setProperty( '--mrz-header-height', header.offsetHeight + 'px' );
		};
		// Le ResizeObserver mesure dès l'affichage, sans forcer de recalcul au chargement.
		if ( 'ResizeObserver' in window ) {
			new ResizeObserver( setHeaderHeight ).observe( header );
		} else {
			window.requestAnimationFrame( setHeaderHeight );
		}
	}

	/* Menu mobile (panneau, plein écran ou sous le header). */
	var panel = document.getElementById( 'mrz-mobile-menu' );
	if ( ! panel ) {
		return;
	}

	var toggles = document.querySelectorAll( '[data-mrz-menu-toggle]' );
	var lastFocus = null;
	var closeTimer = null;
	var isDropdown = 'dropdown' === panel.getAttribute( 'data-mrz-style' );
	/* Plein écran : le header reste visible et actif par-dessus le menu, son burger le ferme. */
	var keepHeader = 'fullscreen' === panel.getAttribute( 'data-mrz-style' ) && header;

	/* Panneau modal : le reste de la page devient inerte, le focus ne peut plus en sortir. */
	var inertElements = [];

	function setPageInert( value ) {
		if ( value ) {
			Array.prototype.forEach.call( body.children, function ( element ) {
				// Les zones d'annonce restent actives : un message doit pouvoir être lu menu ouvert.
				if ( element !== panel && ! ( keepHeader && element.contains( header ) ) && ! element.inert && 'SCRIPT' !== element.tagName && ! element.matches( '[aria-live], [role="status"], [role="alert"], .a11y-speak-intro-text' ) ) {
					element.inert = true;
					inertElements.push( element );
				}
			} );
		} else {
			inertElements.forEach( function ( element ) {
				element.inert = false;
			} );
			inertElements = [];
		}
	}

	function setExpanded( value ) {
		toggles.forEach( function ( toggle ) {
			toggle.setAttribute( 'aria-expanded', value ? 'true' : 'false' );
			// Burger sans libellé visible : son nom dit ce qu'il fait (ouvrir ou fermer).
			var text = toggle.querySelector( '[data-mrz-label-close]' );
			if ( text ) {
				if ( ! text.hasAttribute( 'data-mrz-label-open' ) ) {
					text.setAttribute( 'data-mrz-label-open', text.textContent );
				}
				text.textContent = text.getAttribute( value ? 'data-mrz-label-close' : 'data-mrz-label-open' );
			}
		} );
	}

	function openMenu() {
		clearTimeout( closeTimer );
		lastFocus = document.activeElement;
		/* Sous le header : le menu commence au bas du header, là où il est à l'écran. */
		if ( isDropdown && header ) {
			panel.style.setProperty( '--mrz-menu-top', Math.max( 0, header.getBoundingClientRect().bottom ) + 'px' );
		}
		panel.hidden = false;
		if ( keepHeader ) {
			header.classList.add( 'is-menu-open' );
			/* Le menu commence sous le header, bandeau et barre d'admin compris. */
			panel.style.setProperty( '--mrz-menu-offset', Math.max( 0, header.getBoundingClientRect().bottom - panel.getBoundingClientRect().top ) + 'px' );
		}
		requestAnimationFrame( function () {
			panel.classList.add( 'is-open' );
		} );
		body.classList.add( 'mrz-menu-open' );
		setExpanded( true );
		if ( ! isDropdown ) {
			setPageInert( true );
		}
		var firstFocus = isDropdown || keepHeader ? panel.querySelector( 'nav a' ) : panel.querySelector( '.mrz-offcanvas__close' );
		if ( firstFocus ) {
			firstFocus.focus();
		}
	}

	/* Durée de fermeture (--mrz-menu-close-duration) : le panneau est masqué, la page change, une fois le fondu fini. */
	function closeDuration() {
		var value = getComputedStyle( panel ).getPropertyValue( '--mrz-menu-close-duration' ).trim();
		var number = parseFloat( value );
		if ( isNaN( number ) ) {
			return 300;
		}
		return /ms$/.test( value ) ? number : number * 1000;
	}

	function closeMenu() {
		if ( panel.hidden ) {
			return;
		}
		panel.classList.remove( 'is-open' );
		body.classList.remove( 'mrz-menu-open' );
		setExpanded( false );
		setPageInert( false );
		closeTimer = setTimeout( function () {
			panel.hidden = true;
			if ( keepHeader ) {
				header.classList.remove( 'is-menu-open' );
			}
		}, closeDuration() );
		if ( lastFocus ) {
			lastFocus.focus();
		}
	}

	toggles.forEach( function ( toggle ) {
		toggle.addEventListener( 'click', function () {
			if ( panel.classList.contains( 'is-open' ) ) {
				closeMenu();
			} else {
				openMenu();
			}
		} );
	} );

	panel.querySelectorAll( '[data-mrz-close]' ).forEach( function ( element ) {
		element.addEventListener( 'click', closeMenu );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key ) {
			closeMenu();
		}
	} );

	/*
	 * Transition entre les pages (Customizer) : le menu se ferme d'abord, la page change ensuite.
	 * Sinon la transition part d'une capture avec le menu ouvert et tout s'enchaîne d'un coup.
	 */
	var pageTransition = window.mrzTheme && window.mrzTheme.pageTransition && 'onpagereveal' in window && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	panel.querySelectorAll( 'a' ).forEach( function ( link ) {
		link.addEventListener( 'click', function ( event ) {
			/* Un lien vers une ancre de la page courante ferme le menu. */
			if ( link.hash && link.pathname === window.location.pathname ) {
				closeMenu();
				return;
			}
			// Nouvel onglet, téléchargement, autre site : le navigateur fait comme d'habitude.
			if ( ! pageTransition || event.defaultPrevented || 0 !== event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || ( link.target && '_self' !== link.target ) || link.hasAttribute( 'download' ) || link.origin !== window.location.origin ) {
				return;
			}
			event.preventDefault();
			closeMenu();
			// Le header reprend son apparence en même temps que le panneau s'efface.
			if ( keepHeader ) {
				header.classList.remove( 'is-menu-open' );
			}
			setTimeout( function () {
				window.location.assign( link.href );
			}, closeDuration() );
		} );
	} );

	/* Sous-menus : un bouton ouvre ou ferme chaque niveau. */
	var label = ( window.mrzTheme && window.mrzTheme.i18n && window.mrzTheme.i18n.submenu ) || 'Open submenu';
	panel.querySelectorAll( '.menu-item-has-children > a' ).forEach( function ( link, index ) {
		var submenu = link.parentElement.querySelector( ':scope > .sub-menu' );
		if ( ! submenu ) {
			return;
		}

		submenu.id = 'mrz-submenu-' + index;
		submenu.hidden = true;

		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'mrz-submenu-toggle';
		button.setAttribute( 'aria-expanded', 'false' );
		button.setAttribute( 'aria-controls', submenu.id );
		button.setAttribute( 'aria-label', label + ' : ' + link.textContent.trim() );
		button.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
		link.after( button );

		button.addEventListener( 'click', function () {
			var isOpen = 'true' === button.getAttribute( 'aria-expanded' );
			button.setAttribute( 'aria-expanded', isOpen ? 'false' : 'true' );
			submenu.hidden = isOpen;
		} );
	} );
}() );

/*
 * Sous-menus desktop. Le CSS les ouvre au survol et au clavier ; ce script ajoute :
 * l'ouverture au toucher (premier appui ouvre, second suit le lien), Échap pour
 * fermer, et l'ouverture vers la gauche quand le sous-menu sortirait de l'écran.
 */
( function () {
	var parents = document.querySelectorAll( '.mrz-nav .menu-item-has-children' );
	if ( ! parents.length ) {
		return;
	}

	var lastPointer = 'mouse';
	document.addEventListener( 'pointerdown', function ( event ) {
		lastPointer = event.pointerType;
	}, { passive: true } );

	function closeAll( except ) {
		document.querySelectorAll( '.mrz-nav .menu-item-has-children.is-open' ).forEach( function ( item ) {
			if ( ! except || ! item.contains( except ) ) {
				item.classList.remove( 'is-open' );
			}
		} );
	}

	function placeSubmenu( item ) {
		var submenu = item.querySelector( ':scope > .sub-menu' );
		if ( ! submenu ) {
			return;
		}
		/* Premier niveau : écart entre le lien et le bas du header. */
		var headerBox = item.closest( '.mrz-header' );
		if ( headerBox && ! item.parentElement.closest( '.sub-menu' ) ) {
			var gap = headerBox.getBoundingClientRect().bottom - item.getBoundingClientRect().bottom;
			item.style.setProperty( '--mrz-submenu-offset', Math.max( 0, gap ) + 'px' );
		}
		item.classList.remove( 'mrz-submenu--flip' );
		if ( submenu.getBoundingClientRect().right > document.documentElement.clientWidth ) {
			item.classList.add( 'mrz-submenu--flip' );
		}
	}

	parents.forEach( function ( item ) {
		var link = item.querySelector( ':scope > a' );

		item.addEventListener( 'mouseenter', function () {
			placeSubmenu( item );
		} );
		item.addEventListener( 'focusin', function () {
			placeSubmenu( item );
		} );
		item.addEventListener( 'mouseleave', function () {
			item.classList.remove( 'is-closed' );
		} );
		item.addEventListener( 'focusout', function ( event ) {
			if ( ! item.contains( event.relatedTarget ) ) {
				item.classList.remove( 'is-closed', 'is-open' );
			}
		} );

		if ( link ) {
			link.addEventListener( 'click', function ( event ) {
				if ( 'touch' === lastPointer && ! item.classList.contains( 'is-open' ) ) {
					event.preventDefault();
					closeAll( item );
					placeSubmenu( item );
					item.classList.add( 'is-open' );
				}
			} );
		}
	} );

	/* Un appui en dehors du menu referme les sous-menus ouverts au toucher. */
	document.addEventListener( 'click', function ( event ) {
		if ( ! event.target.closest( '.mrz-nav' ) ) {
			closeAll();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}
		var item = document.activeElement && document.activeElement.closest( '.mrz-nav .menu-item-has-children' );
		if ( ! item ) {
			return;
		}
		/* Mega menu (classe mrz-megamenu sur le premier niveau) : Échap ferme tout le panneau. */
		var mega = item.closest( '.mrz-nav .mrz-megamenu' );
		if ( mega ) {
			item = mega;
		}
		/* Ferme le sous-menu le plus proche et rend le focus à son lien. */
		if ( item.querySelector( ':scope > .sub-menu' ).contains( document.activeElement ) ) {
			item.querySelector( ':scope > a' ).focus();
		}
		item.classList.remove( 'is-open' );
		item.classList.add( 'is-closed' );
	} );
}() );

/* Recherche du header : focus sur le champ à l'ouverture, fermeture par Échap ou clic ailleurs. */
( function () {
	var search = document.querySelector( '.mrz-header-search' );
	if ( ! search ) {
		return;
	}

	search.addEventListener( 'toggle', function () {
		var input = search.querySelector( 'input[type="search"]' );
		if ( search.open && input ) {
			input.focus();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && search.open ) {
			search.open = false;
			search.querySelector( 'summary' ).focus();
		}
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( search.open && ! search.contains( event.target ) ) {
			search.open = false;
		}
	} );
}() );
