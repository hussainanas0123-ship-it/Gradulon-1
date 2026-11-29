<?php
/**
 * Gradulon theme functions.
 *
 * @package Gradulon
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('GRADULON_VERSION', '1.0.0');
define('GRADULON_DIR', get_template_directory());
define('GRADULON_URI', get_template_directory_uri());

require_once GRADULON_DIR . '/inc/content-data.php';
require_once GRADULON_DIR . '/inc/setup.php';
require_once GRADULON_DIR . '/inc/helpers.php';
