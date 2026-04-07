<?php
/**
 * Plugin Name:       PB MEDIA INSERT HEAD - FOOTER
 * Plugin URI:        https://github.com/PB-MEDIA-Strony-Sklepy-Marketing/code-insert-head-footer-plugin-wordpress/
 * Description:       Globalnie wstrzykuje dowolny kod HTML/JS/CSS do hooków wp_head i wp_footer w całej instalacji WordPress. Dostęp tylko dla administratorów.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.2
 * Author:            PIOTROQ - PB MEDIA Studio
 * Author URI:        https://pbmediaonline.pl/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pbm-ihf
 * Domain Path:       /languages
 *
 * @package PBM_IHF
 */

declare(strict_types=1);

// Bezpieczeństwo: blokada bezpośredniego dostępu.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Stałe pluginu.
define( 'PBM_IHF_VERSION', '1.0.0' );
define( 'PBM_IHF_PLUGIN_FILE', __FILE__ );
define( 'PBM_IHF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PBM_IHF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PBM_IHF_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Sprawdzenie minimalnej wersji PHP.
if ( version_compare( PHP_VERSION, '8.2', '<' ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			printf(
				'<div class="notice notice-error"><p>%s</p></div>',
				esc_html__( 'PB MEDIA INSERT HEAD - FOOTER wymaga PHP 8.2 lub nowszego. Wtyczka została dezaktywowana.', 'pbm-ihf' )
			);
		}
	);

	add_action(
		'admin_init',
		static function (): void {
			deactivate_plugins( PBM_IHF_PLUGIN_BASENAME );
		}
	);

	return;
}

// Autoload klas pluginu.
require_once PBM_IHF_PLUGIN_DIR . 'includes/class-pbm-ihf-plugin.php';
require_once PBM_IHF_PLUGIN_DIR . 'includes/class-pbm-ihf-admin.php';
require_once PBM_IHF_PLUGIN_DIR . 'includes/class-pbm-ihf-frontend.php';

/**
 * Bootstrap pluginu — uruchomienie głównej instancji.
 *
 * @return \PBM_IHF\PBM_IHF_Plugin
 */
function pbm_ihf(): \PBM_IHF\PBM_IHF_Plugin {
	return \PBM_IHF\PBM_IHF_Plugin::instance();
}

// Start.
pbm_ihf()->init();
