<?php
/**
 * PHPUnit bootstrap with the few WordPress functions the plugin calls.
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['mfigf_test_filters'] = array();

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	$GLOBALS['mfigf_test_filters'][ $hook ][] = $callback;
	return true;
}

function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	return add_filter( $hook, $callback, $priority, $accepted_args );
}

function apply_filters( $hook, $value, ...$args ) {
	foreach ( $GLOBALS['mfigf_test_filters'][ $hook ] ?? array() as $callback ) {
		$value = call_user_func( $callback, $value, ...$args );
	}
	return $value;
}

function plugin_dir_path( $file ) {
	return dirname( $file ) . '/';
}

function absint( $value ) {
	return abs( (int) $value );
}

function wp_rand() {
	return random_int( 100000, 999999999 );
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../gf-multiple-form-instances.php';
