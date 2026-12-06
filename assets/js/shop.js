/**
 * MRZ Theme : boutique WooCommerce (vanilla).
 * - Panneau du panier : <dialog> ouvert par l'icône du panier, contenu chargé à
 *   l'ouverture par les fragments de WooCommerce (jamais dans le cache de page).
 * - Fiche produit : ajout au panier sans rechargement. Le formulaire est envoyé tel
 *   quel à WooCommerce (variations et champs des plugins compris), qui renvoie les fragments.
 * - Notification légère pour les messages de WooCommerce (ajout, rupture de stock).
 * Chargé seulement sur les pages qui s'en servent (inc/woocommerce.php).
 */
( function () {
	'use strict';

	var settings = window.mrzShop || {};
	var i18n = settings.i18n || {};
	var drawer = document.getElementById( 'mrz-minicart' );
	var toast = document.querySelector( '.mrz-toast' );
	var toastTimer = null;
	var opener = null;

	function endpoint( name ) {
		return ( settings.ajaxUrl || '' ).replace( '%%endpoint%%', name );
	}

	function post( name, body ) {
		return fetch( endpoint( name ), {
			method: 'POST',
			credentials: 'same-origin',
			body: body,
		} ).then( function ( response ) {
			if ( ! response.ok ) {
				throw new Error( response.status );
			}
			return response.json();
		} );
	}

	/* Fragments : chaque sélecteur est remplacé par son HTML (pastille, mini-panier). */
	function applyFragments( fragments ) {
		var focusTarget = cartFocusTarget();
		Object.keys( fragments || {} ).forEach( function ( selector ) {
			if ( 'div.mrz-shop-notices' === selector ) {
				return;
			}
			document.querySelectorAll( selector ).forEach( function ( element ) {
				element.outerHTML = fragments[ selector ];
			} );
		} );
		restoreCartFocus( focusTarget );
		// Pour les plugins qui écoutent WooCommerce.
		if ( window.jQuery ) {
			window.jQuery( document.body ).trigger( 'wc_fragments_refreshed' );
		}
	}

	/* Le mini-panier est remplacé : le focus revient sur la même commande du même article, ou sur le tiroir. */
	function cartFocusTarget() {
		var active = document.activeElement;
		var item = active && active.closest ? active.closest( '[data-mrz-cart-item]' ) : null;
		if ( ! item ) {
			return null;
		}
		var control = [ 'mrz-qty__button--decrease', 'mrz-qty__button--increase', 'qty' ].filter( function ( name ) {
			return active.classList.contains( name );
		} )[ 0 ];
		return { key: item.getAttribute( 'data-mrz-cart-item' ), control: control, dialog: active.closest( 'dialog' ) };
	}

	function restoreCartFocus( target ) {
		if ( ! target || ( document.activeElement && document.activeElement !== document.body && document.contains( document.activeElement ) ) ) {
			return;
		}
		var item = document.querySelector( '[data-mrz-cart-item="' + target.key + '"]' );
		var element = item && target.control ? item.querySelector( '.' + target.control ) : null;
		if ( ! element && target.dialog ) {
			element = document.contains( target.dialog ) ? target.dialog : document.querySelector( 'dialog[open]' );
			if ( element && ! element.hasAttribute( 'tabindex' ) ) {
				element.setAttribute( 'tabindex', '-1' );
			}
		}
		if ( element ) {
			element.focus();
		}
	}

	/* Messages de WooCommerce renvoyés avec les fragments : [ { type, html } ]. */
	function readNotices( fragments ) {
		var holder = document.createElement( 'div' );
		holder.innerHTML = ( fragments && fragments[ 'div.mrz-shop-notices' ] ) || '';
		return Array.prototype.map.call( holder.querySelectorAll( 'p[data-type]' ), function ( notice ) {
			return { type: notice.getAttribute( 'data-type' ), html: notice.innerHTML };
		} );
	}

	/* Notification : role="status" (annoncée sans prendre le focus), fermée après 6 s, en pause au survol et au focus. */
	function hideToast() {
		if ( toast ) {
			toast.classList.remove( 'is-visible' );
			toast.innerHTML = '';
		}
	}

	function startToastTimer() {
		clearTimeout( toastTimer );
		toastTimer = setTimeout( hideToast, 6000 );
	}

	function showToast( notices ) {
		if ( ! toast || ! notices.length ) {
			return;
		}
		toast.innerHTML = '';
		notices.forEach( function ( notice ) {
			var message = document.createElement( 'p' );
			message.className = 'mrz-toast__message mrz-toast__message--' + notice.type;
			message.innerHTML = notice.html;
			toast.appendChild( message );
		} );
		var close = document.createElement( 'button' );
		close.type = 'button';
		close.className = 'mrz-toast__close';
		close.innerHTML = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="20" height="20"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><span class="screen-reader-text">' + ( i18n.close || 'Close' ) + '</span>';
		close.addEventListener( 'click', hideToast );
		toast.appendChild( close );
		toast.classList.add( 'is-visible' );
		startToastTimer();
	}

	if ( toast ) {
		toast.addEventListener( 'mouseenter', function () {
			clearTimeout( toastTimer );
		} );
		toast.addEventListener( 'mouseleave', startToastTimer );
		toast.addEventListener( 'focusin', function () {
			clearTimeout( toastTimer );
		} );
		toast.addEventListener( 'focusout', startToastTimer );
	}

	/* Panneau du panier. */
	function openDrawer( fragments ) {
		if ( ! drawer ) {
			return;
		}
		if ( ! drawer.open ) {
			opener = document.activeElement;
			drawer.showModal();
		}
		if ( fragments ) {
			applyFragments( fragments );
			return;
		}
		drawer.classList.add( 'is-loading' );
		post( 'get_refreshed_fragments', new FormData() )
			.then( function ( data ) {
				applyFragments( data.fragments );
			} )
			.catch( function () {
				// Panier inaccessible : la page du panier prend le relais.
				window.location.href = document.querySelector( '.mrz-cart' ).href;
			} )
			.finally( function () {
				drawer.classList.remove( 'is-loading' );
			} );
	}

	if ( drawer && settings.drawer ) {
		document.addEventListener( 'click', function ( event ) {
			var link = event.target.closest( '.mrz-cart[aria-controls="mrz-minicart"]' );
			if ( link && ! event.metaKey && ! event.ctrlKey && ! event.shiftKey ) {
				event.preventDefault();
				openDrawer();
			}
		} );

		drawer.addEventListener( 'click', function ( event ) {
			// Clic sur le voile (hors du panneau) ou sur la croix.
			if ( event.target === drawer || event.target.closest( '[data-mrz-minicart-close]' ) ) {
				drawer.close();
				return;
			}

			// Retirer un article sans quitter la page.
			var remove = event.target.closest( '.remove_from_cart_button' );
			if ( remove ) {
				event.preventDefault();
				var body = new FormData();
				body.append( 'cart_item_key', remove.getAttribute( 'data-cart_item_key' ) );
				remove.closest( 'li' ).classList.add( 'is-removing' );
				post( 'remove_from_cart', body )
					.then( function ( data ) {
						applyFragments( data.fragments );
					} )
					.catch( function () {
						window.location.href = remove.href;
					} );
			}
		} );

		/*
		 * Quantité d'un article du panneau : − et + (ou saisie au clavier), envoyée après
		 * une courte pause pour regrouper les clics, puis fragments à jour. 0 retire l'article.
		 */
		function sendQuantity( wrapper ) {
			var input = wrapper.querySelector( 'input.qty' );
			var body = new FormData();
			body.append( 'cart_item_key', wrapper.getAttribute( 'data-mrz-cart-item' ) );
			body.append( 'quantity', Math.max( 0, parseInt( input.value, 10 ) || 0 ) );
			// Une pause par article : deux articles changés coup sur coup partent tous les deux.
			clearTimeout( wrapper.mrzQuantityTimer );
			wrapper.mrzQuantityTimer = setTimeout( function () {
				wrapper.closest( 'li' ).classList.add( 'is-removing' );
				post( 'mrz_cart_quantity', body )
					.then( function ( data ) {
						applyFragments( data.fragments );
					} )
					.catch( function () {
						wrapper.closest( 'li' ).classList.remove( 'is-removing' );
						showToast( [ { type: 'error', html: i18n.error || '' } ] );
					} );
			}, 400 );
		}

		drawer.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[data-mrz-cart-item] .mrz-qty__button' );
			if ( ! button ) {
				return;
			}
			var wrapper = button.closest( '[data-mrz-cart-item]' );
			var input = wrapper.querySelector( 'input.qty' );
			if ( button.classList.contains( 'mrz-qty__button--increase' ) ) {
				input.stepUp();
			} else {
				input.stepDown();
			}
			sendQuantity( wrapper );
		} );

		drawer.addEventListener( 'change', function ( event ) {
			var wrapper = event.target.closest( '[data-mrz-cart-item]' );
			if ( wrapper && event.target.matches( 'input.qty' ) ) {
				sendQuantity( wrapper );
			}
		} );

		drawer.addEventListener( 'close', function () {
			if ( opener && opener.focus ) {
				opener.focus();
			}
		} );

		// Listes de produits : ajout en AJAX de WooCommerce (jQuery, déjà chargé dans ce cas).
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'added_to_cart', function ( event, fragments ) {
				openDrawer( fragments );
			} );
		}
	}

	/* Fiche produit : ajout au panier sans rechargement. */
	if ( settings.ajaxSingle ) {
		document.addEventListener( 'submit', function ( event ) {
			var form = event.target.closest( '.product form.cart' );
			if ( ! form || 'get' === ( form.getAttribute( 'method' ) || '' ).toLowerCase() ) {
				return;
			}
			var button = event.submitter || form.querySelector( '[type="submit"]' );
			if ( button && ( button.classList.contains( 'disabled' ) || button.disabled ) ) {
				return; // Variation non choisie : WooCommerce affiche déjà son message.
			}

			event.preventDefault();
			var body = new FormData( form );
			// Le bouton porte l'ID du produit simple (name="add-to-cart") : FormData ne l'inclut pas.
			if ( button && button.name && ! body.has( button.name ) ) {
				body.append( button.name, button.value );
			}
			if ( ! body.has( 'add-to-cart' ) ) {
				form.submit();
				return;
			}

			if ( button ) {
				button.classList.add( 'loading' );
				button.setAttribute( 'aria-busy', 'true' );
			}

			post( 'get_refreshed_fragments', body )
				.then( function ( data ) {
					var notices = readNotices( data.fragments );
					var errors = notices.filter( function ( notice ) {
						return 'error' === notice.type;
					} );
					if ( ! errors.length && drawer && settings.drawer ) {
						openDrawer( data.fragments );
						return;
					}
					applyFragments( data.fragments );
					showToast( errors.length ? errors : notices );
				} )
				.catch( function () {
					showToast( [ { type: 'error', html: i18n.error || '' } ] );
				} )
				.finally( function () {
					if ( button ) {
						button.classList.remove( 'loading' );
						button.removeAttribute( 'aria-busy' );
					}
				} );
		} );
	}

	/*
	 * Boutons + et − autour du champ quantité (fiche produit, page Panier).
	 * Le champ reste : saisie au clavier possible, min, max et pas respectés par stepUp/stepDown.
	 */
	function addQuantityButtons() {
		document.querySelectorAll( '.quantity:not(.mrz-qty) input.qty[type="number"]' ).forEach( function ( input ) {
			var wrapper = input.closest( '.quantity' );
			wrapper.classList.add( 'mrz-qty' );

			[ [ 'decrease', '−', 'beforebegin' ], [ 'increase', '+', 'afterend' ] ].forEach( function ( item ) {
				var button = document.createElement( 'button' );
				button.type = 'button';
				button.className = 'mrz-qty__button mrz-qty__button--' + item[ 0 ];
				button.innerHTML = '<span aria-hidden="true">' + item[ 1 ] + '</span><span class="screen-reader-text">' + ( i18n[ item[ 0 ] ] || item[ 0 ] ) + '</span>';
				button.addEventListener( 'click', function () {
					var before = input.value;
					if ( 'increase' === item[ 0 ] ) {
						input.stepUp();
					} else {
						input.stepDown();
					}
					if ( input.value !== before ) {
						// « Mettre à jour le panier » s'active sur ces événements (cart.js de WooCommerce).
						input.dispatchEvent( new Event( 'input', { bubbles: true } ) );
						input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
					}
				} );
				input.insertAdjacentElement( item[ 2 ], button );
			} );
		} );
	}

	if ( settings.quantityButtons ) {
		addQuantityButtons();
		// Panier mis à jour par WooCommerce : son HTML est remplacé.
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'updated_wc_div updated_cart_totals', addQuantityButtons );
		}
		// Grille de produits remplacée en AJAX (filtres, pagination) : les nouveaux champs reçoivent aussi leurs boutons.
		if ( window.MutationObserver ) {
			new MutationObserver( function ( mutations ) {
				var added = mutations.some( function ( mutation ) {
					return Array.prototype.some.call( mutation.addedNodes, function ( node ) {
						return 1 === node.nodeType && ( node.matches( 'input.qty' ) || node.querySelector( 'input.qty' ) );
					} );
				} );
				if ( added ) {
					addQuantityButtons();
				}
			} ).observe( document.body, { childList: true, subtree: true } );
		}
	}

	/*
	 * Variations en pastilles : chaque groupe de boutons radio pilote le <select> masqué
	 * de WooCommerce (événement change, que son script écoute), et suit ce que ce script
	 * y fait : choix effacé (« Effacer »), choix indisponible pour la combinaison en cours
	 * (option retirée ou désactivée : pastille grisée).
	 */
	// Rupture de stock : aucune variation en stock ne correspond à ce choix, avec les autres
	// choix en cours (données des variations dans la page ; absentes au-delà de 30 variations).
	function isOutOfStock( form, name, value ) {
		var variations;
		try {
			variations = JSON.parse( form.getAttribute( 'data-product_variations' ) || 'false' );
		} catch ( error ) {
			variations = false;
		}
		if ( ! Array.isArray( variations ) ) {
			return false;
		}
		var wanted = {};
		form.querySelectorAll( '.variations select' ).forEach( function ( select ) {
			wanted[ select.name ] = select.name === name ? value : select.value;
		} );
		return ! variations.some( function ( variation ) {
			return variation.is_in_stock && Object.keys( wanted ).every( function ( key ) {
				var attribute = variation.attributes[ key ];
				return ! wanted[ key ] || ! attribute || attribute === wanted[ key ];
			} );
		} );
	}

	function syncSwatches( form ) {
		form.querySelectorAll( '[data-mrz-swatches]' ).forEach( function ( group ) {
			var name = group.getAttribute( 'data-mrz-swatches' );
			var select = form.querySelector( 'select[name="' + name + '"]' );
			if ( ! select ) {
				return;
			}
			group.querySelectorAll( 'input[type="radio"]' ).forEach( function ( radio ) {
				var option = Array.prototype.find.call( select.options, function ( item ) {
					return item.value === radio.value;
				} );
				radio.disabled = ! option || option.disabled;
				radio.checked = select.value === radio.value;
				var label = radio.closest( '.mrz-swatch' );
				var out = ! radio.disabled && isOutOfStock( form, name, radio.value );
				var note = label.querySelector( '.mrz-swatch__note' );
				label.classList.toggle( 'is-out-of-stock', out );
				// Le trait barré ne suffit pas : le lecteur d'écran l'annonce aussi.
				if ( out && ! note ) {
					note = document.createElement( 'span' );
					note.className = 'mrz-swatch__note screen-reader-text';
					note.textContent = ' (' + ( i18n.outOfStock || 'out of stock' ) + ')';
					label.querySelector( '.mrz-swatch__body' ).appendChild( note );
				} else if ( ! out && note ) {
					note.remove();
				}
			} );

			// Couleurs : le nom de la couleur choisie s'affiche à côté du libellé (« Couleur : Moutarde »).
			var heading = group.classList.contains( 'mrz-swatches--colors' ) && select.id ? form.querySelector( 'label[for="' + select.id + '"]' ) : null;
			if ( heading ) {
				var checked = group.querySelector( 'input:checked' );
				var value = heading.querySelector( '.mrz-swatches__value' );
				if ( ! value ) {
					value = document.createElement( 'span' );
					value.className = 'mrz-swatches__value';
					heading.appendChild( value );
				}
				value.textContent = checked ? ( i18n.swatchValue || ': %s' ).replace( '%s', checked.getAttribute( 'data-label' ) ) : '';
			}
		} );
	}

	document.querySelectorAll( 'form.variations_form' ).forEach( function ( form ) {
		if ( ! form.querySelector( '[data-mrz-swatches]' ) ) {
			return;
		}
		( function () {
			form.addEventListener( 'change', function ( event ) {
				var radio = event.target.closest( '[data-mrz-swatches] input[type="radio"]' );
				if ( radio ) {
					var select = form.querySelector( 'select[name="' + radio.closest( '[data-mrz-swatches]' ).getAttribute( 'data-mrz-swatches' ) + '"]' );
					select.value = radio.value;
					select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
				} else if ( event.target.matches( 'select' ) ) {
					syncSwatches( form );
				}
			} );
			// Le script des variations (jQuery) recalcule les options après chaque choix.
			if ( window.jQuery ) {
				window.jQuery( form ).on( 'woocommerce_update_variation_values reset_data', function () {
					syncSwatches( form );
				} );
			}
			syncSwatches( form );
		}() );
	} );

	/* Lien vers les avis (« 2 avis client ») : ouvre l'accordéon des avis. */
	function openDetailsFor( hash ) {
		var target = hash && document.getElementById( hash.slice( 1 ) );
		var details = target && target.closest( 'details' );
		if ( details ) {
			details.open = true;
		}
	}
	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( 'a[href^="#"]' );
		if ( link ) {
			openDetailsFor( link.hash );
		}
	} );
	openDetailsFor( window.location.hash );

	/*
	 * Images empilées (sans diaporama) : WooCommerce ne zoome que la première image.
	 * Les suivantes reçoivent le même zoom, avec ses réglages et ses conditions.
	 */
	function zoomStackedImages() {
		var $ = window.jQuery;

		if ( ! $ ) {
			return;
		}

		$( '.woocommerce-product-gallery[class*="mrz-product-gallery--stacked"]' ).each( function () {
			var gallery = $( this ).data( 'product_gallery' );

			if ( ! gallery || ! gallery.zoom_enabled ) {
				return;
			}

			gallery.$images.slice( 1 ).each( function () {
				gallery.initZoomForTarget( $( this ) );
			} );
		} );
	}

	if ( 'complete' === document.readyState ) {
		zoomStackedImages();
	} else {
		window.addEventListener( 'load', zoomStackedImages );
	}
}() );
