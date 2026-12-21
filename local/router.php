<?php
// Router for `php -S`: serves static files (following the plugin symlink into the
// repo, which the built-in server refuses to do) and sends everything else to WordPress.
$root = __DIR__ . '/site';
$path = urldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
$file = $root . $path;

if ( $path !== '/' && is_file( $file ) && ! preg_match( '/\.php$/i', $file ) ) {
	$types = array(
		'css' => 'text/css', 'js' => 'text/javascript', 'svg' => 'image/svg+xml', 'json' => 'application/json',
		'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'gif' => 'image/gif',
		'ico' => 'image/x-icon', 'mp4' => 'video/mp4', 'webm' => 'video/webm', 'woff2' => 'font/woff2', 'woff' => 'font/woff',
	);
	$ext  = strtolower( pathinfo( $file, PATHINFO_EXTENSION ) );
	$size = filesize( $file );
	header( 'Content-Type: ' . ( $types[ $ext ] ?? 'application/octet-stream' ) );
	header( 'Accept-Ranges: bytes' );
	// Byte ranges, so video seeking and streaming behave like a real host.
	if ( isset( $_SERVER['HTTP_RANGE'] ) && preg_match( '/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m ) ) {
		$start = $m[1] === '' ? max( 0, $size - (int) $m[2] ) : (int) $m[1];
		$end   = ( $m[1] !== '' && $m[2] !== '' ) ? min( (int) $m[2], $size - 1 ) : $size - 1;
		http_response_code( 206 );
		header( "Content-Range: bytes $start-$end/$size" );
		header( 'Content-Length: ' . ( $end - $start + 1 ) );
		$fh = fopen( $file, 'rb' );
		fseek( $fh, $start );
		echo fread( $fh, $end - $start + 1 );
		return true;
	}
	header( 'Content-Length: ' . $size );
	readfile( $file );
	return true;
}

if ( is_file( $file ) && preg_match( '/\.php$/i', $file ) ) {
	chdir( dirname( $file ) );
	$_SERVER['SCRIPT_FILENAME'] = $file;
	$_SERVER['SCRIPT_NAME']     = $path;
	require $file;
	return true;
}

chdir( $root );
$_SERVER['SCRIPT_FILENAME'] = $root . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
require $root . '/index.php';
