<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site-wide floating WhatsApp button.
 * Lives in the plugin (not the theme) per the client's instruction to keep
 * the current theme's header/footer untouched. Number from client-instructions.png.
 */
class SQCC_Templates_Whatsapp_Button {

	/** E.164, no punctuation, for the wa.me link. */
	const NUMBER = '971524771023';

	/** Human-readable, for display/aria-label only. */
	const NUMBER_DISPLAY = '+971 52 477 1023';

	public static function init() {
		add_action( 'wp_footer', array( __CLASS__, 'render' ) );
	}

	public static function render() {
		if ( is_admin() ) {
			return;
		}
		$number  = self::NUMBER;
		$label   = sprintf(
			/* translators: %s: phone number */
			esc_attr__( 'Chat with SQCC Properties on WhatsApp, %s', 'sqcc-templates' ),
			self::NUMBER_DISPLAY
		);
		$message = rawurlencode( __( "Hi SQCC Properties, I'd like to know more.", 'sqcc-templates' ) );
		$url     = esc_url( "https://wa.me/{$number}?text={$message}" );
		?>
		<a href="<?php echo $url; ?>" class="sqcc-whatsapp-btn" target="_blank" rel="noopener" aria-label="<?php echo $label; ?>">
			<svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true" focusable="false">
				<path fill="currentColor" d="M16.02 3C9.4 3 4 8.4 4 15.02c0 2.4.7 4.63 1.92 6.5L4 29l7.66-1.87a11.9 11.9 0 0 0 4.36.83h.01c6.62 0 12.02-5.4 12.02-12.02C28.05 8.4 22.65 3 16.02 3zm7.03 17.1c-.3.85-1.5 1.56-2.45 1.76-.65.14-1.5.25-4.36-.94-3.66-1.52-6.02-5.24-6.2-5.49-.18-.24-1.48-1.97-1.48-3.76s.93-2.66 1.26-3.02c.3-.34.66-.42.88-.42h.63c.2 0 .48-.08.75.57.3.7.99 2.4 1.08 2.58.09.18.15.4.03.64-.12.24-.18.38-.36.6-.18.2-.38.46-.54.62-.18.18-.37.38-.16.74.21.36.93 1.53 1.99 2.48 1.37 1.22 2.52 1.6 2.88 1.78.36.18.57.15.78-.09.21-.24.9-1.05 1.14-1.41.24-.36.48-.3.8-.18.33.12 2.09.99 2.45 1.17.36.18.6.27.68.42.09.15.09.87-.21 1.72z"/>
			</svg>
		</a>
		<?php
	}
}
SQCC_Templates_Whatsapp_Button::init();
