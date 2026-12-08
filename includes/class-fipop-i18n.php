<?php
/**
 * Language handling: the admin page language of each user, and the popup texts in English and Hebrew.
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Chooses and switches languages for the plugin interface.
 */
class Fipop_I18n {

	/**
	 * User meta key that holds the admin page language chosen with the switch button.
	 */
	const USER_META = 'fipop_admin_lang';

	/**
	 * Interface languages of the plugin. English is the default.
	 */
	const LOCALES = array( 'en_US', 'he_IL' );

	/**
	 * Returns the admin page language of the current user.
	 *
	 * A language chosen with the switch button wins. Otherwise the page follows the
	 * WordPress admin language of the user: Hebrew when it is Hebrew, English in every other case.
	 *
	 * @return string en_US or he_IL.
	 */
	public static function admin_locale() {
		if ( ! self::hebrew_available() ) {
			return 'en_US';
		}
		$chosen = get_user_meta( get_current_user_id(), self::USER_META, true );
		if ( is_string( $chosen ) && in_array( $chosen, self::LOCALES, true ) ) {
			return $chosen;
		}
		return self::is_hebrew( get_user_locale() ) ? 'he_IL' : 'en_US';
	}

	/**
	 * Tells whether the plugin interface can be shown in Hebrew: WordPress has the Hebrew language
	 * installed and a Hebrew translation of this plugin exists, either from translate.wordpress.org
	 * (wp-content/languages/plugins) or in the plugin's own languages folder.
	 *
	 * @return bool
	 */
	public static function hebrew_available() {
		static $available = null;
		if ( null === $available ) {
			$name      = 'field-info-popup-for-contact-form-7-he_IL';
			$available = false;
			if ( in_array( 'he_IL', get_available_languages(), true ) ) {
				foreach ( array( WP_LANG_DIR . '/plugins/', FIPOP_DIR . 'languages/' ) as $dir ) {
					if ( is_readable( $dir . $name . '.mo' ) || is_readable( $dir . $name . '.l10n.php' ) ) {
						$available = true;
						break;
					}
				}
			}
		}
		return $available;
	}

	/**
	 * Saves the admin page language of the current user.
	 *
	 * @param string $locale en_US or he_IL; any other value is ignored.
	 * @return void
	 */
	public static function set_admin_locale( $locale ) {
		if ( in_array( $locale, self::LOCALES, true ) ) {
			update_user_meta( get_current_user_id(), self::USER_META, $locale );
		}
	}

	/**
	 * Runs a callback with the plugin texts in the given language, then restores the previous language.
	 *
	 * @param string   $locale   Locale code.
	 * @param callable $callback Callback to run.
	 * @return mixed What the callback returns.
	 */
	public static function with_locale( $locale, callable $callback ) {
		$switched = ( determine_locale() !== $locale ) && switch_to_locale( $locale );
		try {
			return $callback();
		} finally {
			if ( $switched ) {
				restore_previous_locale();
			}
		}
	}

	/**
	 * Tells whether a locale code is Hebrew.
	 *
	 * @param string $locale Locale code such as he_IL, he-IL or he.
	 * @return bool
	 */
	public static function is_hebrew( $locale ) {
		return 1 === preg_match( '/^he(?:[_-]|$)/i', (string) $locale );
	}

	/**
	 * Maps any locale code to one of the two interface languages of the plugin.
	 *
	 * @param string $locale Locale code.
	 * @return string he or en.
	 */
	public static function short_lang( $locale ) {
		return self::is_hebrew( $locale ) ? 'he' : 'en';
	}

	/**
	 * Returns the texts of the icon and the popup in both interface languages.
	 *
	 * @return array<string, array{about: string, close: string, wrapped: string}>
	 */
	public static function front_strings() {
		$out = array();
		foreach ( self::LOCALES as $locale ) {
			$out[ self::short_lang( $locale ) ] = self::with_locale(
				$locale,
				static function () {
					return array(
						/* translators: %s: field label. */
						'about'   => __( 'More information about %s', 'field-info-popup-for-contact-form-7' ),
						'close'   => __( 'Close', 'field-info-popup-for-contact-form-7' ),
						'wrapped' => __( 'Admin notice: the label and this icon did not fit on one line. See the plugin settings page.', 'field-info-popup-for-contact-form-7' ),
					);
				}
			);
		}
		return $out;
	}

	/**
	 * Returns the languages a new form can use: English plus the languages installed in WordPress.
	 *
	 * @return array<string, string> Locale code => display name.
	 */
	public static function form_locales() {
		$locales = array_unique( array_merge( array( 'en_US' ), get_available_languages() ) );
		$out     = array();
		foreach ( $locales as $locale ) {
			$out[ $locale ] = self::display_name( $locale );
		}
		return $out;
	}

	/**
	 * Returns a readable name for a locale code, without any request to an outside service.
	 *
	 * @param string $locale Locale code.
	 * @return string
	 */
	public static function display_name( $locale ) {
		$known = array(
			'en_US' => 'English',
			'he_IL' => 'עברית',
		);
		if ( isset( $known[ $locale ] ) ) {
			return $known[ $locale ] . ' (' . $locale . ')';
		}
		if ( class_exists( 'Locale' ) ) {
			$name = Locale::getDisplayName( $locale, $locale );
			if ( is_string( $name ) && '' !== $name ) {
				return $name . ' (' . $locale . ')';
			}
		}
		return $locale;
	}
}
