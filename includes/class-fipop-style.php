<?php
/**
 * Popup appearance: background color and extra CSS for the popup title and text.
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stores, cleans and prints the popup appearance settings.
 */
class Fipop_Style {

	/**
	 * Option that holds the settings, not autoloaded.
	 */
	const OPTION = 'fipop_style';

	/**
	 * Most characters kept in one CSS box.
	 */
	const CSS_MAX = 2000;

	/**
	 * Default popup background, the same as in fipop-front.css.
	 */
	const DEFAULT_BG = '#fffbcc';

	/**
	 * Returns the saved settings with every key present.
	 *
	 * @return array{bg: string, title_css: string, body_css: string}
	 */
	public static function get() {
		$value = get_option( self::OPTION, array() );
		$value = is_array( $value ) ? $value : array();
		return array(
			'bg'        => isset( $value['bg'] ) && is_string( $value['bg'] ) ? (string) sanitize_hex_color( $value['bg'] ) : '',
			'title_css' => isset( $value['title_css'] ) && is_string( $value['title_css'] ) ? self::clean_css( $value['title_css'] ) : '',
			'body_css'  => isset( $value['body_css'] ) && is_string( $value['body_css'] ) ? self::clean_css( $value['body_css'] ) : '',
		);
	}

	/**
	 * Cleans and saves posted settings. Empty values bring back the defaults.
	 *
	 * @param mixed $raw Unslashed posted values.
	 * @return void
	 */
	public static function save( $raw ) {
		$raw   = is_array( $raw ) ? $raw : array();
		$clean = array(
			'bg'        => isset( $raw['bg'] ) && is_string( $raw['bg'] ) ? (string) sanitize_hex_color( trim( $raw['bg'] ) ) : '',
			'title_css' => isset( $raw['title_css'] ) && is_string( $raw['title_css'] ) ? self::clean_css( $raw['title_css'] ) : '',
			'body_css'  => isset( $raw['body_css'] ) && is_string( $raw['body_css'] ) ? self::clean_css( $raw['body_css'] ) : '',
		);
		update_option( self::OPTION, $clean, false );
	}

	/**
	 * Keeps only CSS declarations that WordPress allows in a style attribute.
	 * Tags, selectors, braces, comments, url() and anything after the length limit are removed.
	 *
	 * @param string $css CSS declarations, such as "color: #333; font-weight: 700".
	 * @return string
	 */
	public static function clean_css( $css ) {
		$css = wp_strip_all_tags( $css );
		$css = preg_replace( '#/\*.*?\*/#s', '', $css );
		// Braces end a declaration, so text after a brace can never become a new selector or rule.
		$css  = str_replace( array( '{', '}' ), ';', $css );
		$css  = mb_substr( trim( preg_replace( '/\s+/', ' ', $css ) ), 0, self::CSS_MAX );
		$kept = array();
		foreach ( explode( ';', $css ) as $declaration ) {
			$declaration = trim( $declaration );
			// One property, one colon, one value; no at-rules, escapes, tags or url().
			if ( ! preg_match( '/^[a-z-]+\s*:\s*[^:<>\\\\@"\']+$/i', $declaration ) || false !== stripos( $declaration, 'url(' ) || false !== stripos( $declaration, 'expression' ) ) {
				continue;
			}
			$declaration = trim( safecss_filter_attr( $declaration ), " ;\t\n\r\0\x0B" );
			if ( '' !== $declaration ) {
				$kept[] = $declaration;
			}
		}
		return implode( '; ', $kept );
	}

	/**
	 * Builds the CSS that applies the settings to the popup, or an empty string when nothing is set.
	 *
	 * @return string
	 */
	public static function inline_css() {
		$style = self::get();
		$rules = array();
		if ( '' !== $style['bg'] ) {
			$rules[] = '.fipop-overlay .fipop-dialog{background:' . $style['bg'] . ';}';
		}
		if ( '' !== $style['title_css'] ) {
			$rules[] = '.fipop-overlay .fipop-dialog .fipop-title{' . $style['title_css'] . ';}';
		}
		if ( '' !== $style['body_css'] ) {
			$rules[] = '.fipop-overlay .fipop-dialog .fipop-body{' . $style['body_css'] . ';}';
		}
		return implode( "\n", $rules );
	}

	/**
	 * Prints the appearance box of the settings page.
	 *
	 * @return void
	 */
	public static function render_box() {
		$style = self::get();
		echo '<div class="fipop-form-box fipop-style-box" id="fipop-style">';
		echo '<h2>' . esc_html__( 'Popup appearance', 'field-info-popup-for-contact-form-7' ) . '</h2>';
		Fipop_Admin::notice_for( Fipop_Admin::STYLE );
		echo '<p>' . esc_html__( 'These settings apply to every popup on the site. Leave a box empty to use the default look.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="fipop-style-form">';
		wp_nonce_field( 'fipop_save_style' );
		echo '<input type="hidden" name="action" value="fipop_save_style" />';
		echo '<table class="form-table" role="presentation"><tbody>';

		echo '<tr><th scope="row"><label for="fipop-style-bg">' . esc_html__( 'Popup background color', 'field-info-popup-for-contact-form-7' ) . '</label></th><td>';
		printf(
			'<input type="text" id="fipop-style-bg" name="fipop_style[bg]" value="%1$s" class="fipop-color" data-default-color="%2$s" maxlength="7" aria-describedby="fipop-style-bg-help" />',
			esc_attr( $style['bg'] ),
			esc_attr( self::DEFAULT_BG )
		);
		/* translators: %s: default color code, such as #fffbcc. */
		echo '<p class="description" id="fipop-style-bg-help">' . esc_html( sprintf( __( 'A color code such as #ffffff. The default is %s (light yellow).', 'field-info-popup-for-contact-form-7' ), self::DEFAULT_BG ) ) . '</p>';
		echo '</td></tr>';

		self::render_css_row( 'title_css', __( 'CSS for the popup title', 'field-info-popup-for-contact-form-7' ), $style['title_css'], 'color: #1d2327; font-size: 20px; font-weight: 700' );
		self::render_css_row( 'body_css', __( 'CSS for the popup text', 'field-info-popup-for-contact-form-7' ), $style['body_css'], 'color: #333333; font-size: 15px; line-height: 1.6' );

		echo '</tbody></table>';
		echo '<p class="description">' . esc_html__( 'Write CSS declarations only, separated by semicolons, without a selector or braces. Use color codes such as #333333. Declarations that WordPress does not allow in a style attribute, functions such as rgb() or url(), and quotes are removed when you save.', 'field-info-popup-for-contact-form-7' ) . '</p>';

		echo '<h3 class="fipop-preview-heading">' . esc_html__( 'Preview', 'field-info-popup-for-contact-form-7' ) . '</h3>';
		echo '<div class="fipop-preview" aria-hidden="true"><div class="fipop-preview-dialog">';
		echo '<p class="fipop-preview-title">' . esc_html__( 'Popup title', 'field-info-popup-for-contact-form-7' ) . '</p>';
		echo '<p class="fipop-preview-body">' . esc_html__( 'This is how the popup text looks with these settings.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		echo '</div></div>';

		submit_button( __( 'Save appearance', 'field-info-popup-for-contact-form-7' ), 'primary', 'submit', true, array( 'id' => 'fipop-style-save' ) );
		echo '</form></div>';
	}

	/**
	 * Prints one CSS box of the appearance form.
	 *
	 * @param string $key     Setting key.
	 * @param string $label   Visible label.
	 * @param string $value   Saved value.
	 * @param string $example Example shown under the box.
	 * @return void
	 */
	private static function render_css_row( $key, $label, $value, $example ) {
		$id = 'fipop-style-' . str_replace( '_', '-', $key );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		printf(
			'<textarea id="%1$s" name="fipop_style[%2$s]" rows="3" class="large-text code fipop-css" dir="ltr" maxlength="%3$d" aria-describedby="%1$s-help">%4$s</textarea>',
			esc_attr( $id ),
			esc_attr( $key ),
			(int) self::CSS_MAX,
			esc_textarea( $value )
		);
		/* translators: %s: example CSS declarations. */
		echo '<p class="description" id="' . esc_attr( $id ) . '-help">' . esc_html( sprintf( __( 'Example: %s', 'field-info-popup-for-contact-form-7' ), $example ) ) . '</p>';
		echo '</td></tr>';
	}

	/**
	 * Loads the WordPress color picker on the settings page.
	 *
	 * @return void
	 */
	public static function enqueue_admin() {
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
	}
}
