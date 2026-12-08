<?php
/**
 * Storage and sanitizing of the popup entries and of the line-wrap reports.
 *
 * Entries are kept in one option, not autoloaded:
 * form ID => field name => array( 'show' => bool, 'title' => string, 'content' => string ).
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads, sanitizes and writes the plugin data.
 */
class Fipop_Store {

	/**
	 * Option that holds the popup entries.
	 */
	const OPTION = 'fipop_entries';

	/**
	 * Option that holds the line-wrap reports: form ID => field name => screen width in pixels.
	 */
	const WRAP_OPTION = 'fipop_wrap_reports';

	/**
	 * Maximum length of a popup title, in characters.
	 */
	const TITLE_MAX = 80;

	/**
	 * HTML tags and attributes allowed in the popup content.
	 *
	 * @return array<string, array<string, bool>>
	 */
	public static function allowed_tags() {
		return array(
			'p'      => array(),
			'br'     => array(),
			'strong' => array(),
			'em'     => array(),
			'ul'     => array(),
			'ol'     => array(),
			'li'     => array(),
			'a'      => array( 'href' => true ),
		);
	}

	/**
	 * URL protocols allowed in links inside the popup content.
	 *
	 * @return string[]
	 */
	public static function allowed_protocols() {
		return array( 'http', 'https', 'mailto' );
	}

	/**
	 * Returns all saved entries, normalized.
	 *
	 * @return array<int, array<string, array{show: bool, title: string, content: string}>>
	 */
	public static function all() {
		$value = get_option( self::OPTION, array() );
		$out   = array();
		if ( ! is_array( $value ) ) {
			return $out;
		}
		foreach ( $value as $form_id => $fields ) {
			$form_id = absint( $form_id );
			if ( ! $form_id || ! is_array( $fields ) ) {
				continue;
			}
			foreach ( $fields as $name => $entry ) {
				if ( is_array( $entry ) ) {
					$out[ $form_id ][ (string) $name ] = self::normalize( $entry );
				}
			}
		}
		return $out;
	}

	/**
	 * Returns the saved entries of one form.
	 *
	 * @param int $form_id Contact Form 7 form ID.
	 * @return array<string, array{show: bool, title: string, content: string}>
	 */
	public static function for_form( $form_id ) {
		$all = self::all();
		return isset( $all[ $form_id ] ) ? $all[ $form_id ] : array();
	}

	/**
	 * Returns a short fingerprint of the stored entries of one form. The settings page sends it back
	 * on save, so a save based on an outdated page can be refused.
	 *
	 * @param int $form_id Contact Form 7 form ID.
	 * @return string
	 */
	public static function revision( $form_id ) {
		return md5( (string) wp_json_encode( self::for_form( $form_id ) ) );
	}

	/**
	 * Sanitizes the posted entries of one form and saves them.
	 *
	 * Only field names that exist in the form are kept.
	 *
	 * @param int      $form_id     Contact Form 7 form ID.
	 * @param mixed    $raw         Unslashed posted value: field name => entry.
	 * @param string[] $known_names Field names that exist in the form.
	 * @return void
	 */
	public static function save_form( $form_id, $raw, array $known_names ) {
		$clean = array();
		if ( is_array( $raw ) ) {
			foreach ( $raw as $name => $entry ) {
				$name = (string) $name;
				if ( ! in_array( $name, $known_names, true ) || ! is_array( $entry ) ) {
					continue;
				}
				$clean[ $name ] = self::sanitize_entry( $entry );
			}
		}
		$all = get_option( self::OPTION, array() );
		if ( ! is_array( $all ) ) {
			$all = array();
		}
		$all[ $form_id ] = $clean;
		update_option( self::OPTION, $all, false );
		self::clear_wraps( $form_id );
	}

	/**
	 * Sanitizes one entry.
	 *
	 * @param array $entry Unslashed entry with the keys show, title and content.
	 * @return array{show: bool, title: string, content: string}
	 */
	public static function sanitize_entry( array $entry ) {
		$title   = isset( $entry['title'] ) && is_string( $entry['title'] ) ? sanitize_text_field( $entry['title'] ) : '';
		$content = isset( $entry['content'] ) && is_string( $entry['content'] ) ? $entry['content'] : '';
		return array(
			'show'    => ! empty( $entry['show'] ),
			'title'   => mb_substr( $title, 0, self::TITLE_MAX ),
			'content' => self::clean_html( $content ),
		);
	}

	/**
	 * Cleans popup HTML: removes script and style blocks with their content, then keeps only the allowed tags.
	 *
	 * @param string $html Raw HTML.
	 * @return string
	 */
	public static function clean_html( $html ) {
		$html = (string) preg_replace( '#<(script|style)\b[^>]*>.*?</\1\s*>#is', '', (string) $html );
		$html = trim( wp_kses( $html, self::allowed_tags(), self::allowed_protocols() ) );
		// wp_kses() removes a bad protocol but keeps the rest of the address as a relative link.
		// Keep a link address only when it starts with an allowed protocol.
		$tags = new WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( 'a' ) ) {
			$href = $tags->get_attribute( 'href' );
			if ( is_string( $href ) && ! preg_match( '#^(?:https?:|mailto:)#i', trim( $href ) ) ) {
				$tags->remove_attribute( 'href' );
			}
		}
		return $tags->get_updated_html();
	}

	/**
	 * Cleans an entry for output. Applied again on output, even though it was cleaned on save.
	 *
	 * @param array{show: bool, title: string, content: string} $entry Saved entry.
	 * @return array{title: string, html: string}
	 */
	public static function for_output( array $entry ) {
		return array(
			'title' => trim( wp_strip_all_tags( $entry['title'] ) ),
			// Blank lines become paragraphs; the result is filtered again, so the allowlist always applies last.
			'html'  => self::clean_html( force_balance_tags( wpautop( $entry['content'] ) ) ),
		);
	}

	/**
	 * Tells whether an entry is shown: the box is checked and the content is not empty.
	 *
	 * @param array{show: bool, title: string, content: string} $entry Saved entry.
	 * @return bool
	 */
	public static function is_active( array $entry ) {
		return $entry['show'] && '' !== trim( wp_strip_all_tags( $entry['content'] ) );
	}

	/**
	 * Returns the line-wrap reports of one form.
	 *
	 * @param int $form_id Contact Form 7 form ID.
	 * @return array<string, int> Field name => screen width in pixels.
	 */
	public static function wraps( $form_id ) {
		$all = get_option( self::WRAP_OPTION, array() );
		if ( ! is_array( $all ) || ! isset( $all[ $form_id ] ) || ! is_array( $all[ $form_id ] ) ) {
			return array();
		}
		return array_map( 'absint', $all[ $form_id ] );
	}

	/**
	 * Records that the icon of a field wrapped onto a new line.
	 *
	 * @param int    $form_id Contact Form 7 form ID.
	 * @param string $name    Field name.
	 * @param int    $width   Screen width in pixels when the wrap was seen.
	 * @return void
	 */
	public static function add_wrap( $form_id, $name, $width ) {
		$all = get_option( self::WRAP_OPTION, array() );
		if ( ! is_array( $all ) ) {
			$all = array();
		}
		$all[ $form_id ][ $name ] = $width;
		update_option( self::WRAP_OPTION, $all, false );
	}

	/**
	 * Removes the line-wrap reports of one form.
	 *
	 * @param int $form_id Contact Form 7 form ID.
	 * @return void
	 */
	public static function clear_wraps( $form_id ) {
		$all = get_option( self::WRAP_OPTION, array() );
		if ( is_array( $all ) && isset( $all[ $form_id ] ) ) {
			unset( $all[ $form_id ] );
			update_option( self::WRAP_OPTION, $all, false );
		}
	}

	/**
	 * Removes the settings and wrap reports of a Contact Form 7 form that was deleted.
	 *
	 * @param int     $post_id Deleted post ID.
	 * @param WP_Post $post    Deleted post.
	 * @return void
	 */
	public static function on_deleted_post( $post_id, $post ) {
		if ( ! $post instanceof WP_Post || 'wpcf7_contact_form' !== $post->post_type ) {
			return;
		}
		$all = get_option( self::OPTION, array() );
		if ( is_array( $all ) && isset( $all[ $post_id ] ) ) {
			unset( $all[ $post_id ] );
			update_option( self::OPTION, $all, false );
		}
		self::clear_wraps( (int) $post_id );
	}

	/**
	 * Gives an entry the fixed shape.
	 *
	 * @param array $entry Raw saved entry.
	 * @return array{show: bool, title: string, content: string}
	 */
	private static function normalize( array $entry ) {
		return array(
			'show'    => ! empty( $entry['show'] ),
			'title'   => isset( $entry['title'] ) && is_string( $entry['title'] ) ? $entry['title'] : '',
			'content' => isset( $entry['content'] ) && is_string( $entry['content'] ) ? $entry['content'] : '',
		);
	}
}
