/**
 * Valide un balisage de blocs exactement comme l'éditeur du site : charge les scripts de
 * l'éditeur fournis par WordPress (wp-includes/js/dist, même version que le site), puis
 * signale chaque bloc invalide (« contenu inattendu ») ou enregistré dans un ancien format
 * (accepté, mais réécrit par l'éditeur à l'ouverture).
 *
 * Usage : npm run validate -- page.html [autre.html…]
 * WordPress est cherché quatre dossiers au-dessus du thème (wp-content/themes/mrz-theme/tools),
 * ou dans WP_PATH. Outil de développement, jamais livré avec le thème.
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { JSDOM, VirtualConsole } = require( 'jsdom' );

const wpRoot = process.env.WP_PATH || path.resolve( __dirname, '../../../..' );
const dist = path.join( wpRoot, 'wp-includes/js/dist' );
if ( ! fs.existsSync( dist ) ) {
	console.log( `WordPress introuvable (${ dist }). Lancer depuis un site, ou définir WP_PATH.` );
	process.exit( 2 );
}

const files = process.argv.slice( 2 );
if ( ! files.length ) {
	console.log( 'Usage : npm run validate -- page.html' );
	process.exit( 2 );
}

// Dépendances des scripts, lues dans la liste de WordPress (script-loader-packages.php).
const packages = fs.readFileSync( path.join( wpRoot, 'wp-includes/assets/script-loader-packages.php' ), 'utf8' );
const deps = {};
for ( const match of packages.matchAll( /'([a-z0-9-]+)\.js' => array\(\s*'dependencies' => array\(([^)]*)\)/g ) ) {
	deps[ 'wp-' + match[ 1 ] ] = [ ...match[ 2 ].matchAll( /'([^']+)'/g ) ].map( ( m ) => m[ 1 ] );
}
const vendor = {
	react: 'vendor/react.min.js',
	'react-dom': 'vendor/react-dom.min.js',
	'react-jsx-runtime': 'vendor/react-jsx-runtime.min.js',
	lodash: 'vendor/lodash.min.js',
	moment: 'vendor/moment.min.js',
	'regenerator-runtime': 'vendor/regenerator-runtime.min.js',
	'wp-polyfill': 'vendor/wp-polyfill.min.js',
};
// Dépendances des bibliothèques (script-loader.php de WordPress).
deps[ 'react-dom' ] = [ 'react' ];
deps[ 'react-jsx-runtime' ] = [ 'react' ];
const fileOf = ( handle ) => vendor[ handle ] || ( handle.startsWith( 'wp-' ) ? handle.slice( 3 ) + '.min.js' : null );

// Un bloc accepté dans un ancien format (« Updated Block ») sera réécrit par l'éditeur : signalé comme une erreur.
let outdated = 0;
const report = ( ...args ) => {
	if ( String( args[ 0 ] ).startsWith( 'Updated Block' ) ) {
		outdated++;
		console.log( `ANCIEN FORMAT ${ args[ 1 ] || '' } : accepté, mais l'éditeur le réécrira ; écrire le balisage actuel` );
	}
};
const virtualConsole = new VirtualConsole();
// WordPress annonce la réécriture d'un bloc par console.groupCollapsed( 'Updated Block: %s', nom ).
[ 'log', 'info', 'warn', 'group', 'groupCollapsed' ].forEach( ( level ) => virtualConsole.on( level, report ) );

const dom = new JSDOM( '<!doctype html><html><body></body></html>', { url: 'https://localhost/', runScripts: 'dangerously', pretendToBeVisual: true, virtualConsole } );
const { window } = dom;
window.matchMedia = () => ( { matches: false, addListener() {}, removeListener() {}, addEventListener() {}, removeEventListener() {} } );
window.wpApiSettings = { root: '/', nonce: '' };


const loaded = new Set();
const load = ( handle ) => {
	if ( loaded.has( handle ) ) {
		return;
	}
	loaded.add( handle );
	( deps[ handle ] || [] ).forEach( load );
	const file = fileOf( handle );
	if ( file && fs.existsSync( path.join( dist, file ) ) ) {
		// Une vraie balise <script> : les scripts « use strict » déclarent leurs globales comme dans le navigateur.
		const script = window.document.createElement( 'script' );
		script.textContent = fs.readFileSync( path.join( dist, file ), 'utf8' );
		window.document.head.appendChild( script );
	}
};
[ 'wp-polyfill', 'wp-block-editor', 'wp-block-library' ].forEach( load );

const wp = window.wp;
wp.blockLibrary.registerCoreBlocks();

// Blocs du thème (block.json) et réglages du thème sur les blocs du cœur, comme côté éditeur.
const el = wp.element.createElement;
for ( const dir of fs.readdirSync( path.join( __dirname, '../blocks' ) ) ) {
	const meta = JSON.parse( fs.readFileSync( path.join( __dirname, '../blocks', dir, 'block.json' ), 'utf8' ) );
	const hasInner = fs.readFileSync( path.join( __dirname, '../blocks', dir, 'index.js' ), 'utf8' ).includes( 'InnerBlocks.Content' );
	wp.blocks.registerBlockType( meta.name, { ...meta, edit: () => null, save: () => ( hasInner ? el( wp.blockEditor.InnerBlocks.Content ) : null ) } );
}
const add = ( name, attributes ) => Object.assign( wp.blocks.getBlockType( name ).attributes, attributes );
for ( const name of [ 'core/group', 'core/columns', 'core/cover', 'core/media-text', 'core/gallery', 'core/details', 'mrz/carousel' ] ) {
	add( name, { mrzMotion: { type: 'string', default: '' } } );
}
add( 'core/cover', { mrzParallax: { type: 'string', default: '' }, mrzVideoMobile: { type: 'boolean', default: false } } );

let invalid = 0;
const walk = ( list, where ) => list.forEach( ( block, index ) => {
	const here = `${ where } > ${ block.name }[${ index }]`;
	if ( ! block.isValid ) {
		invalid++;
		console.log( `INVALIDE ${ here }` );
		( block.validationIssues || [] ).forEach( ( issue ) => console.log( '   ' + ( issue.args || [] ).slice( 1 ).map( ( a ) => String( typeof a === 'string' ? a : JSON.stringify( a ) ).slice( 0, 400 ) ).join( ' | ' ) ) );
	}
	walk( block.innerBlocks || [], here );
} );

for ( const file of files ) {
	walk( wp.blocks.parse( fs.readFileSync( file, 'utf8' ) ), path.basename( file ) );
}
if ( invalid || outdated ) {
	console.log( `${ invalid } bloc(s) invalide(s), ${ outdated } bloc(s) dans un ancien format` );
	process.exit( 1 );
}
console.log( 'Tous les blocs sont valides, au format actuel.' );
