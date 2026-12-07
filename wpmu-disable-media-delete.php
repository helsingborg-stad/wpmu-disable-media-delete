<?php

/**
 * Plugin Name:       WPMU disable media delete
 * Plugin URI:        https://github.com/thorbrink/wpmu-disable-media-delete
 * Description:       Disable media delete by config. Typically useful in staging environments using same media files as production.
 * Version: 0.2.4
 * Requires PHP:      8.2
 * Author:            Thor Brink @ Helsingborg Stad
 * Author URI:        https://github.com/thorbrink
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       wpmu-disable-media-delete
 * Domain Path:       /languages
 */

use WpmuDisableMediaDelete\App;
use WpmuDisableMediaDelete\Config\ConstantMediaDeleteConfig;
use WpService\Implementations\NativeWpService;
use WpService\Implementations\WpServiceWithTextDomain;

// Protect against direct file access
if (!defined('WPINC')) {
    die();
}

define('WPMU_DISABLE_MEDIA_DELETE_PATH', plugin_dir_path(__FILE__));
define('WPMU_DISABLE_MEDIA_DELETE_TEXT_DOMAIN', 'wpmu-disable-media-delete');

// Load translations by absolute path, so it works both as a plugin and as a must-use plugin.
add_action('init', static function (): void {
    $moFile = WPMU_DISABLE_MEDIA_DELETE_PATH . 'languages/' . WPMU_DISABLE_MEDIA_DELETE_TEXT_DOMAIN . '-' . determine_locale() . '.mo';
    load_textdomain(WPMU_DISABLE_MEDIA_DELETE_TEXT_DOMAIN, $moFile);
});

// Register the autoloader
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
}

// Start application
$wpService = new WpServiceWithTextDomain(new NativeWpService(), WPMU_DISABLE_MEDIA_DELETE_TEXT_DOMAIN);
(new App($wpService, new ConstantMediaDeleteConfig()))->addHooks();
