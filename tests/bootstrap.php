<?php
/**
 * PHPUnit bootstrap: loads the WordPress test suite with the plugin active.
 */

// The Composer autoloader also loads the PHPUnit Polyfills that the suite requires.
require_once dirname( __DIR__ ) . '/vendor/autoload.php';

require_once dirname( __DIR__ ) . '/vendor/wp-phpunit/wp-phpunit/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	function () {
		require dirname( __DIR__ ) . '/plugin.php';
	}
);

require dirname( __DIR__ ) . '/vendor/wp-phpunit/wp-phpunit/includes/bootstrap.php';
