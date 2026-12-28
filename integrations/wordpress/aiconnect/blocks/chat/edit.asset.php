<?php
/**
 * The editor script's dependencies, which WordPress loads before it.
 *
 * @package AIConnect
 */

return array(
	'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
	'version'      => (string) filemtime( __DIR__ . '/edit.js' ),
);
