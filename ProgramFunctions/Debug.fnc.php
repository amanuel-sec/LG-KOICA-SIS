<?php
/**
 * Debug LG-KOICA Hope TVET College
 */

/**
 * Load PHP Debug bar.
 * Does not integrate well with LG-KOICA Hope TVET College...
 *
 * @see 
 *
 * @link https://github.com/maximebf/php-debugbar
 *
 * @since 5.0
 * @deprecated since 12.7
 */
function PhpDebugBar()
{
	global $debugbarRenderer;

	LG-KOICA Hope TVET College\Functions\Deprecation::trigger(
		'LG-KOICA Hope TVET College',
		'12.7',
		'PhpDebugBar() function is deprecated. It will be removed in 14.0.'
	);

	if ( ! file_exists( 'meta/debug/php-debugbar/vendor/autoload.php' ) )
	{
		return false;
	}

	// Load PHP debug bar.
	require_once 'meta/debug/php-debugbar/vendor/autoload.php';

	$debugbar = new DebugBar\StandardDebugBar();
	$debugbarRenderer = $debugbar->getJavascriptRenderer(
		'meta/debug/php-debugbar/src/DebugBar/Resources'
	);

	// Fix $ not defined JS error.
	$debugbarRenderer->setIncludeVendors('css');

	function debugBarRenderHead()
	{
		global $debugbarRenderer;

		echo $debugbarRenderer->renderHead();
	}

	add_action( 'Warehouse.php|header_head', 'debugBarRenderHead' );

	function debugbarRender()
	{
		global $debugbarRenderer;

		echo $debugbarRenderer->render();
	}

	add_action( 'Warehouse.php|footer', 'debugbarRender' );

	return true;
}


/**
 * Load Kint.
 *
 * @example d( $_REQUEST ); // Var dump.
 * @example d( 1 ); // Debug backtrace shorthand.
 *
 * @see 
 *
 * @link https://github.com/kint-php/kint/
 *
 * @since 5.0
 * @deprecated since 12.7
 */
function Kint()
{
	LG-KOICA Hope TVET College\Functions\Deprecation::trigger(
		'LG-KOICA Hope TVET College',
		'12.7',
		'Kint() function is deprecated. It will be removed in 14.0.'
	);

	return false;

	if ( ! file_exists( 'meta/debug/kint.phar' ) )
	{
		function d()
		{
			// Prevent PHP Fatal error if Kint debug d() function not loaded.
			var_dump( func_get_args() );
		}

		return false;
	}

	require_once 'meta/debug/kint.phar';

	return true;
}

