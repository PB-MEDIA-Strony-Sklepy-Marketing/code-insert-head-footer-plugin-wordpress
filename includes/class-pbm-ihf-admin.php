<?php
/**
 * Klasa odpowiedzialna za panel administracyjny.
 *
 * @package PBM_IHF
 */

declare(strict_types=1);

namespace PBM_IHF;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PBM_IHF_Admin
 */
final class PBM_IHF_Admin {

	/**
	 * Akcja nonce.
	 */
	private const NONCE_ACTION = 'pbm_ihf_save_settings';

	/**
	 * Nazwa pola nonce.
	 */
	private const NONCE_FIELD = 'pbm_ihf_nonce';

	/**
	 * Rejestracja hooków admin.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_post_pbm_ihf_save', [ $this, 'handle_form_submit' ] );
		add_action( 'admin_notices', [ $this, 'render_admin_notices' ] );
	}

	/**
	 * Rejestruje pozycję w menu wp-admin.
	 *
	 * @return void
	 */
	public function register_menu(): void {
		add_menu_page(
			__( 'INSERT CODE HEAD - FOOTER', 'pbm-ihf' ),
			__( 'INSERT CODE HEAD - FOOTER', 'pbm-ihf' ),
			PBM_IHF_Plugin::CAPABILITY,
			PBM_IHF_Plugin::MENU_SLUG,
			[ $this, 'render_settings_page' ],
			'dashicons-editor-code',
			80
		);
	}

	/**
	 * Renderuje stronę ustawień.
	 *
	 * @return void
	 */
	public function render_settings_page(): void {
		if ( ! current_user_can( PBM_IHF_Plugin::CAPABILITY ) ) {
			wp_die( esc_html__( 'Brak uprawnień do tej strony.', 'pbm-ihf' ) );
		}

		$settings    = PBM_IHF_Plugin::get_settings();
		$nonce_field = self::NONCE_FIELD;
		$nonce_value = wp_create_nonce( self::NONCE_ACTION );
		$action_url  = admin_url( 'admin-post.php' );

		require PBM_IHF_PLUGIN_DIR . 'admin/views/settings-page.php';
	}

	/**
	 * Obsługuje zapis formularza ustawień (admin-post.php).
	 *
	 * @return void
	 */
	public function handle_form_submit(): void {
		// Weryfikacja uprawnień.
		if ( ! current_user_can( PBM_IHF_Plugin::CAPABILITY ) ) {
			wp_die(
				esc_html__( 'Brak uprawnień do wykonania tej akcji.', 'pbm-ihf' ),
				esc_html__( 'Błąd', 'pbm-ihf' ),
				[ 'response' => 403 ]
			);
		}

		// Weryfikacja nonce (CSRF).
		$nonce = isset( $_POST[ self::NONCE_FIELD ] )
			? sanitize_text_field( wp_unslash( (string) $_POST[ self::NONCE_FIELD ] ) )
			: '';

		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			wp_die(
				esc_html__( 'Weryfikacja bezpieczeństwa nie powiodła się. Spróbuj ponownie.', 'pbm-ihf' ),
				esc_html__( 'Błąd', 'pbm-ihf' ),
				[ 'response' => 403 ]
			);
		}

		/*
		 * UWAGA: Świadomie NIE używamy wp_kses ani wp_kses_post — plugin pozwala
		 * administratorom wstawiać dowolny kod (analogicznie do edytora motywów WP).
		 * Stosujemy tylko wp_unslash, aby cofnąć magic-quotes WordPressa.
		 * Dostęp jest ograniczony przez capability `manage_options`.
		 */
		$head_raw   = isset( $_POST['pbm_ihf_head'] ) ? (string) wp_unslash( $_POST['pbm_ihf_head'] ) : '';   // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$footer_raw = isset( $_POST['pbm_ihf_footer'] ) ? (string) wp_unslash( $_POST['pbm_ihf_footer'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		$data = [
			'head'   => $head_raw,
			'footer' => $footer_raw,
		];

		update_option( PBM_IHF_Plugin::OPTION_NAME, $data, false );

		// Redirect z parametrem sukcesu.
		$redirect_url = add_query_arg(
			[
				'page'             => PBM_IHF_Plugin::MENU_SLUG,
				'pbm_ihf_updated'  => '1',
			],
			admin_url( 'admin.php' )
		);

		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Wyświetla admin notice po zapisie.
	 *
	 * @return void
	 */
	public function render_admin_notices(): void {
		if ( ! isset( $_GET['page'] ) || PBM_IHF_Plugin::MENU_SLUG !== $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		if ( ! isset( $_GET['pbm_ihf_updated'] ) || '1' !== $_GET['pbm_ihf_updated'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		printf(
			'<div class="notice notice-success is-dismissible"><p><strong>%s</strong></p></div>',
			esc_html__( 'Ustawienia zostały zapisane pomyślnie.', 'pbm-ihf' )
		);
	}
}
