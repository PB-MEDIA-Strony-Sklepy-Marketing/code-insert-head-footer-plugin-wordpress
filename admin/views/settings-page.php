<?php
/**
 * Template strony ustawień pluginu.
 *
 * @package PBM_IHF
 *
 * @var array{head: string, footer: string} $settings    Zapisane ustawienia.
 * @var string                              $nonce_field Nazwa pola nonce.
 * @var string                              $nonce_value Wartość nonce.
 * @var string                              $action_url  URL akcji formularza.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1><span class="dashicons dashicons-editor-code" style="font-size:30px;width:30px;height:30px;vertical-align:middle;"></span> <?php esc_html_e( 'INSERT CODE HEAD - FOOTER', 'pbm-ihf' ); ?></h1>

	<p class="description" style="max-width:800px;font-size:14px;">
		<?php
		esc_html_e(
			'Wklej tutaj dowolny kod HTML, JavaScript lub CSS, który ma zostać wstrzyknięty globalnie do hooków wp_head i wp_footer na wszystkich stronach frontendu.',
			'pbm-ihf'
		);
		?>
	</p>

	<div class="notice notice-info inline" style="max-width:800px;">
		<p>
			<strong><?php esc_html_e( 'Uwaga bezpieczeństwa:', 'pbm-ihf' ); ?></strong>
			<?php
			esc_html_e(
				'Plugin pozwala na wstawianie dowolnego kodu wykonywalnego (skrypty, style). Dostęp mają wyłącznie administratorzy. Wprowadzaj wyłącznie zaufany kod.',
				'pbm-ihf'
			);
			?>
		</p>
	</div>

	<form method="post" action="<?php echo esc_url( $action_url ); ?>">
		<input type="hidden" name="action" value="pbm_ihf_save" />
		<input type="hidden" name="<?php echo esc_attr( $nonce_field ); ?>" value="<?php echo esc_attr( $nonce_value ); ?>" />

		<table class="form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row">
						<label for="pbm_ihf_head">
							<strong><?php esc_html_e( 'Kod dla wp_head', 'pbm-ihf' ); ?></strong>
						</label>
					</th>
					<td>
						<textarea
							id="pbm_ihf_head"
							name="pbm_ihf_head"
							rows="18"
							class="large-text code"
							style="font-family:Consolas,Monaco,'Courier New',monospace;font-size:13px;width:100%;max-width:900px;"
							spellcheck="false"
							placeholder="<?php esc_attr_e( '<!-- np. Google Analytics, Tag Manager, Meta Pixel, custom CSS -->', 'pbm-ihf' ); ?>"
						><?php echo esc_textarea( $settings['head'] ); ?></textarea>
						<p class="description">
							<?php esc_html_e( 'Kod zostanie wyrenderowany w hooku wp_head — przed zamknięciem tagu </head>.', 'pbm-ihf' ); ?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="pbm_ihf_footer">
							<strong><?php esc_html_e( 'Kod dla wp_footer', 'pbm-ihf' ); ?></strong>
						</label>
					</th>
					<td>
						<textarea
							id="pbm_ihf_footer"
							name="pbm_ihf_footer"
							rows="18"
							class="large-text code"
							style="font-family:Consolas,Monaco,'Courier New',monospace;font-size:13px;width:100%;max-width:900px;"
							spellcheck="false"
							placeholder="<?php esc_attr_e( '<!-- np. chat widgety, skrypty śledzące, custom JS -->', 'pbm-ihf' ); ?>"
						><?php echo esc_textarea( $settings['footer'] ); ?></textarea>
						<p class="description">
							<?php esc_html_e( 'Kod zostanie wyrenderowany w hooku wp_footer — przed zamknięciem tagu </body>.', 'pbm-ihf' ); ?>
						</p>
					</td>
				</tr>
			</tbody>
		</table>

		<?php submit_button( __( 'Zapisz zmiany', 'pbm-ihf' ) ); ?>
	</form>

	<hr />
	<p style="color:#666;font-size:12px;">
		<?php
		printf(
			/* translators: %s: nazwa autora */
			esc_html__( 'Plugin: PB MEDIA INSERT HEAD - FOOTER · v%1$s · %2$s', 'pbm-ihf' ),
			esc_html( PBM_IHF_VERSION ),
			'PB MEDIA'
		);
		?>
	</p>
</div>
