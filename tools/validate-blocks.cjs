/**
 * Valide un balisage de blocs comme l'éditeur de WordPress : chaque bloc doit être reconnu
 * sans « contenu inattendu ». Usage : npm run validate -- page.html [autre.html…]
 * Outil de développement (paquets officiels @wordpress/*), jamais livré avec le thème.
 */
const { JSDOM } = require( 'jsdom' );
const fs = require( 'node:fs' );

const dom = new JSDOM( '<!doctype html><html><body></body></html>', { url: 'https://localhost/' } );
globalThis.window = dom.window;
globalThis.document = dom.window.document;
for ( const key of [ 'navigator', 'Node', 'HTMLElement', 'Element', 'DOMParser', 'MutationObserver', 'getComputedStyle', 'CustomEvent', 'Event' ] ) {
	try {
		if ( ! ( key in globalThis ) ) {
			globalThis[ key ] = dom.window[ key ];
		}
	} catch ( e ) {}
}
window.matchMedia = () => ( { matches: false, addListener() {}, removeListener() {}, addEventListener() {}, removeEventListener() {} } );

// Silence : avertissements de React et de WordPress sans rapport avec la validation.
const log = console.log;
console.warn = console.error = console.info = () => {};

require( '@wordpress/block-editor' );
const blocks = require( '@wordpress/blocks' );
const el = require( '@wordpress/element' ).createElement;
const { InnerBlocks } = require( '@wordpress/block-editor' );
require( '@wordpress/block-library' ).registerCoreBlocks();

// Blocs du thème (attributs lus dans leur block.json) et réglages du thème sur les blocs du cœur.
for ( const dir of fs.readdirSync( __dirname + '/../blocks' ) ) {
	const meta = JSON.parse( fs.readFileSync( `${ __dirname }/../blocks/${ dir }/block.json`, 'utf8' ) );
	const hasInner = fs.readFileSync( `${ __dirname }/../blocks/${ dir }/index.js`, 'utf8' ).includes( 'InnerBlocks.Content' );
	blocks.registerBlockType( meta.name, { ...meta, apiVersion: 3, edit: () => null, save: () => ( hasInner ? el( InnerBlocks.Content ) : null ) } );
}
const add = ( name, attributes ) => Object.assign( blocks.getBlockType( name ).attributes, attributes );
for ( const name of [ 'core/group', 'core/columns', 'core/cover', 'core/media-text', 'core/gallery', 'core/details', 'mrz/carousel' ] ) {
	add( name, { mrzMotion: { type: 'string', default: '' } } );
}
add( 'core/cover', { mrzParallax: { type: 'string', default: '' }, mrzVideoMobile: { type: 'boolean', default: false } } );

let invalid = 0;
const walk = ( list, path ) => list.forEach( ( block, index ) => {
	const here = `${ path } > ${ block.name }[${ index }]`;
	if ( ! block.isValid ) {
		invalid++;
		log( `INVALIDE ${ here }` );
		( block.validationIssues || [] ).forEach( ( issue ) => log( '   ' + ( issue.args || [] ).slice( 1 ).map( ( a ) => String( typeof a === 'string' ? a : JSON.stringify( a ) ).slice( 0, 300 ) ).join( ' | ' ) ) );
	}
	walk( block.innerBlocks || [], here );
} );

const files = process.argv.slice( 2 );
if ( ! files.length ) {
	log( 'Usage : npm run validate -- page.html' );
	process.exit( 2 );
}
for ( const file of files ) {
	walk( blocks.parse( fs.readFileSync( file, 'utf8' ) ), file );
}
log( invalid ? `${ invalid } bloc(s) invalide(s)` : 'Tous les blocs sont valides.' );
process.exit( invalid ? 1 : 0 );
