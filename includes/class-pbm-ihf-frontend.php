<?php
/**
 * Klasa odpowiedzialna za wstrzykiwanie kodu na frontendzie.
 *
 * @package PBM_IHF
 */

declare(strict_types=1);

namespace PBM_IHF;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PBM_IHF_Frontend
 */
final class PBM_IHF_Frontend {

	/**
	 * Priorytet wykonania hooków — wysoka liczba = później (po większości pluginów).
	 */
	private const HOOK_PRIORITY = 99;

	/**
	 * Rejestracja hooków frontend.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'wp_head', [ $this, 'output_head' ], self::HOOK_PRIORITY );
		add_action( 'wp_footer', [ $this, 'output_footer' ], self::HOOK_PRIORITY );
	}

	/**
	 * Wypisuje zapisany kod w wp_head.
	 *
	 * UWAGA: Świadomie NIE escapujemy zawartości — to surowy kod HTML/JS/CSS
	 * wprowadzony przez administratora, który MUSI zostać wyrenderowany dosłownie,
	 * aby skrypty śledzące, style i tagi <meta> działały poprawnie.
	 *
	 * @return void
	 */
	public function output_head(): void {
		$settings = PBM_IHF_Plugin::get_settings();

		if ( '' === trim( $settings['head'] ) ) {
			return;
		}

		echo "\n<!-- PB MEDIA INSERT HEAD - FOOTER (head) -->\n";
		echo $settings['head']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo "\n<!-- /PB MEDIA INSERT HEAD - FOOTER (head) -->\n";
	}

	/**
	 * Wypisuje zapisany kod w wp_footer.
	 *
	 * @return void
	 */
	public function output_footer(): void {
		$settings = PBM_IHF_Plugin::get_settings();

		if ( '' === trim( $settings['footer'] ) ) {
			return;
		}

		echo "\n<!-- PB MEDIA INSERT HEAD - FOOTER (footer) -->\n";
		echo $settings['footer']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo "\n<!-- /PB MEDIA INSERT HEAD - FOOTER (footer) -->\n";
	}
}
