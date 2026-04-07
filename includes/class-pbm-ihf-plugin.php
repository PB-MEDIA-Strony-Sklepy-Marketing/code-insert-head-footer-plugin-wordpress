<?php
/**
 * Główna klasa pluginu (singleton).
 *
 * @package PBM_IHF
 */

declare(strict_types=1);

namespace PBM_IHF;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PBM_IHF_Plugin
 *
 * Bootstrap aplikacji — rejestruje moduły Admin i Frontend.
 */
final class PBM_IHF_Plugin {

	/**
	 * Nazwa opcji w wp_options.
	 */
	public const OPTION_NAME = 'pbm_ihf_settings';

	/**
	 * Slug strony ustawień (admin menu).
	 */
	public const MENU_SLUG = 'pbm-ihf-settings';

	/**
	 * Capability wymagana do zarządzania ustawieniami.
	 */
	public const CAPABILITY = 'manage_options';

	/**
	 * Instancja singletona.
	 */
	private static ?self $instance = null;

	/**
	 * Moduł admin.
	 */
	private readonly PBM_IHF_Admin $admin;

	/**
	 * Moduł frontend.
	 */
	private readonly PBM_IHF_Frontend $frontend;

	/**
	 * Konstruktor prywatny — wymuszenie wzorca singleton.
	 */
	private function __construct() {
		$this->admin    = new PBM_IHF_Admin();
		$this->frontend = new PBM_IHF_Frontend();
	}

	/**
	 * Zwraca jedyną instancję pluginu.
	 *
	 * @return self
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Inicjalizacja hooków WordPressa.
	 *
	 * @return void
	 */
	public function init(): void {
		add_action( 'init', [ $this, 'load_textdomain' ] );

		// Rejestracja modułów.
		$this->admin->register();
		$this->frontend->register();

		// Link "Ustawienia" na liście pluginów.
		add_filter(
			'plugin_action_links_' . PBM_IHF_PLUGIN_BASENAME,
			[ $this, 'add_settings_link' ]
		);
	}

	/**
	 * Ładowanie tłumaczeń.
	 *
	 * @return void
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'pbm-ihf',
			false,
			dirname( PBM_IHF_PLUGIN_BASENAME ) . '/languages'
		);
	}

	/**
	 * Dodaje link do strony ustawień obok pluginu na liście wtyczek.
	 *
	 * @param array<int, string> $links Istniejące linki akcji.
	 * @return array<int, string>
	 */
	public function add_settings_link( array $links ): array {
		$settings_url  = admin_url( 'admin.php?page=' . self::MENU_SLUG );
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( $settings_url ),
			esc_html__( 'Ustawienia', 'pbm-ihf' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}

	/**
	 * Pobiera zapisane ustawienia z bazy danych.
	 *
	 * @return array{head: string, footer: string}
	 */
	public static function get_settings(): array {
		$defaults = [
			'head'   => '',
			'footer' => '',
		];

		$saved = get_option( self::OPTION_NAME, $defaults );

		if ( ! is_array( $saved ) ) {
			return $defaults;
		}

		return [
			'head'   => isset( $saved['head'] ) && is_string( $saved['head'] ) ? $saved['head'] : '',
			'footer' => isset( $saved['footer'] ) && is_string( $saved['footer'] ) ? $saved['footer'] : '',
		];
	}

	/**
	 * Blokada klonowania instancji.
	 */
	private function __clone() {}

	/**
	 * Blokada deserializacji instancji.
	 *
	 * @throws \Exception Zawsze.
	 */
	public function __wakeup(): void {
		throw new \Exception( 'Cannot unserialize singleton.' );
	}
}
