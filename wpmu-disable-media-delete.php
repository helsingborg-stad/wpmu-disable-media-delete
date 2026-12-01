<?php

/**
 * Plugin Name:       WPMU disable media delete
 * Plugin URI:        https://github.com/thorbrink/wpmu-disable-media-delete
 * Description:       Disable media delete by config. Typically useful in staging environments using same media files as production.
 * Version:           1.0.0
 * Author:            Thor Brink @ Helsingborg Stad
 * Author URI:        https://github.com/thorbrink
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       wpmu-disable-media-delete
 * Domain Path:       /languages
 */

// Protect agains direct file access
if (!defined('WPINC')) {
    die();
}

define('WPMU_DISABLE_MEDIA_DELETE_PATH', plugin_dir_path(__FILE__));
define('WPMU_DISABLE_MEDIA_DELETE_URL', plugins_url('', __FILE__));
define('WPMU_DISABLE_MEDIA_DELETE_TEMPLATE_PATH', WPMU_DISABLE_MEDIA_DELETE_PATH . 'templates/');
define('WPMU_DISABLE_MEDIA_DELETE_TEXT_DOMAIN', 'wpmu-disable-media-delete');

load_plugin_textdomain(WPMU_DISABLE_MEDIA_DELETE_TEXT_DOMAIN, false, WPMU_DISABLE_MEDIA_DELETE_PATH . '/languages');

require_once WPMU_DISABLE_MEDIA_DELETE_PATH . 'Public.php';

// Register the autoloader
require __DIR__ . '/vendor/autoload.php';

// Start application
new WpmuDisableMediaDelete\App();
