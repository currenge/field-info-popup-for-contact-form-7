<?php
/**
 * Front end: loads the icon script only on pages that show a Contact Form 7 form with active popups.
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Passes the popup data of each shown form to the browser.
 */
class Fipop_Front {

	/**
	 * Form IDs whose data was already added to the page.
	 *
	 * @var array<int, bool>
	 */
	private static $done = array();

	/**
	 * Whether the shared configuration was already added to the page.
	 *
	 * @var bool
	 */
	private static $config_done = false;

	/**
	 * Registers the front-end hooks.
	 *
	 * @return void
	 */
	public static function boot() {
		add_filter( 'wpcf7_form_elements', array( __CLASS__, 'on_form' ) );
	}

	/**
	 * Runs while Contact Form 7 renders a form. Adds the data of that form and returns the HTML unchanged.
	 *
	 * @param string $html Form HTML.
	 * @return string
	 */
	public static function on_form( $html ) {
		if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
			return $html;
		}
		$form = WPCF7_ContactForm::get_current();
		if ( ! $form instanceof WPCF7_ContactForm ) {
			return $html;
		}
		$form_id = (int) $form->id();
		if ( ! $form_id || isset( self::$done[ $form_id ] ) ) {
			return $html;
		}
		self::$done[ $form_id ] = true;

		$names   = Fipop_CF7::field_names( $form );
		$entries = array();
		foreach ( Fipop_Store::for_form( $form_id ) as $name => $entry ) {
			if ( in_array( $name, $names, true ) && Fipop_Store::is_active( $entry ) ) {
				$entries[ $name ] = Fipop_Store::for_output( $entry );
			}
		}
		if ( ! $entries ) {
			return $html;
		}

		self::enqueue();
		$locale = Fipop_CF7::locale_of( $form );
		$data   = array(
			'lang'   => '' !== $locale ? Fipop_I18n::short_lang( $locale ) : '',
			'fields' => $entries,
		);
		wp_add_inline_script(
			'fipop-front',
			// The type check keeps page elements named "fipopForms" (DOM clobbering) from replacing the data object.
			'window.fipopForms = Object.prototype.toString.call( window.fipopForms ) === "[object Object]" ? window.fipopForms : {}; window.fipopForms[' . $form_id . '] = ' . self::json( $data ) . ';',
			'before'
		);
		return $html;
	}

	/**
	 * Loads the CSS and JS once, with the shared configuration.
	 *
	 * @return void
	 */
	private static function enqueue() {
		wp_enqueue_style( 'fipop-front', FIPOP_URL . 'assets/css/fipop-front.css', array(), FIPOP_VERSION );
		wp_enqueue_script( 'fipop-front', FIPOP_URL . 'assets/js/fipop-front.js', array(), FIPOP_VERSION, true );
		if ( self::$config_done ) {
			return;
		}
		self::$config_done = true;
		$custom = Fipop_Style::inline_css();
		if ( '' !== $custom ) {
			wp_add_inline_style( 'fipop-front', $custom );
		}
		$config = array(
			'siteLang' => Fipop_I18n::short_lang( get_locale() ),
			'strings'  => Fipop_I18n::front_strings(),
		);
		// Line-wrap reports are sent only for logged-in administrators, with a nonce.
		if ( current_user_can( Fipop_Admin::CAP ) ) {
			$config['report'] = array(
				'url'   => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'fipop_wrap' ),
			);
		}
		wp_add_inline_script( 'fipop-front', 'window.fipopConfig = ' . self::json( $config ) . ';', 'before' );
	}

	/**
	 * Encodes data as JSON that is safe inside a script element.
	 *
	 * @param mixed $data Data.
	 * @return string
	 */
	private static function json( $data ) {
		return (string) wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE );
	}
}
