<?php
/**
 * Recompute every snippet hash in snippets.json after you edit a file.
 *
 * Usage: php tools/build-manifest.php
 * Code Snippet Manager checks each file against its "sha256:<hex>" hash and refuses
 * a file that does not match, so run this before every commit that changes a snippet.
 * Bump the snippet's "version" too, so sites see the change as an update.
 */

$root     = dirname( __DIR__ );
$manifest = json_decode( file_get_contents( $root . '/snippets.json' ), true );
if ( ! is_array( $manifest ) || empty( $manifest['snippets'] ) ) {
	fwrite( STDERR, "snippets.json is missing or invalid.\n" );
	exit( 1 );
}
$changed = 0;
foreach ( $manifest['snippets'] as $i => $snippet ) {
	$path = $root . '/' . $snippet['file'];
	if ( ! is_file( $path ) ) {
		fwrite( STDERR, 'Missing file: ' . $snippet['file'] . "\n" );
		exit( 1 );
	}
	$hash = 'sha256:' . hash_file( 'sha256', $path );
	if ( $hash !== $snippet['hash'] ) {
		$manifest['snippets'][ $i ]['hash'] = $hash;
		++$changed;
		echo 'Updated ' . $snippet['id'] . "\n";
	}
}
file_put_contents( $root . '/snippets.json', json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . "\n" );
echo $changed . " hash(es) updated.\n";
