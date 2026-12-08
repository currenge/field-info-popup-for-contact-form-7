<?php
/**
 * Bridge to Contact Form 7: lists forms and their fields, and creates new forms.
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads and creates Contact Form 7 forms through the public API of that plugin.
 */
class Fipop_CF7 {

	/**
	 * Form-tag types that have no visible label, so no icon is offered for them.
	 */
	const NO_ICON_TYPES = array( 'hidden', 'submit', 'response', 'count', 'reflection', 'output', 'captchac', 'recaptcha', 'turnstile', 'stripe' );

	/**
	 * Tells whether Contact Form 7 is loaded.
	 *
	 * @return bool
	 */
	public static function available() {
		return class_exists( 'WPCF7_ContactForm' );
	}

	/**
	 * Returns all Contact Form 7 forms.
	 *
	 * @return WPCF7_ContactForm[]
	 */
	public static function forms() {
		if ( ! self::available() ) {
			return array();
		}
		return WPCF7_ContactForm::find(
			array(
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
	}

	/**
	 * Returns one form, or null when the ID is not a Contact Form 7 form.
	 *
	 * @param int $form_id Form ID.
	 * @return WPCF7_ContactForm|null
	 */
	public static function form( $form_id ) {
		if ( ! self::available() || ! $form_id ) {
			return null;
		}
		$form = wpcf7_contact_form( $form_id );
		return $form instanceof WPCF7_ContactForm ? $form : null;
	}

	/**
	 * Returns the fields of a form that can get an icon, in form order.
	 *
	 * @param WPCF7_ContactForm $form Form.
	 * @return array<int, array{name: string, type: string, label: string}>
	 */
	public static function fields( $form ) {
		$template = (string) $form->prop( 'form' );
		$fields   = array();
		$seen     = array();
		foreach ( $form->scan_form_tags() as $tag ) {
			$name = (string) $tag->name;
			$type = (string) $tag->basetype;
			if ( '' === $name || isset( $seen[ $name ] ) || in_array( $type, self::NO_ICON_TYPES, true ) ) {
				continue;
			}
			$seen[ $name ] = true;
			$fields[]      = array(
				'name'  => $name,
				'type'  => $type,
				'label' => self::label_of( $template, $tag ),
			);
		}
		return $fields;
	}

	/**
	 * Returns the field names of a form that can get an icon.
	 *
	 * @param WPCF7_ContactForm $form Form.
	 * @return string[]
	 */
	public static function field_names( $form ) {
		return array_column( self::fields( $form ), 'name' );
	}

	/**
	 * Returns the language of a form: its Contact Form 7 locale, or an empty string when it has none.
	 *
	 * @param WPCF7_ContactForm $form Form.
	 * @return string
	 */
	public static function locale_of( $form ) {
		return (string) $form->locale();
	}

	/**
	 * Returns the URL of the Contact Form 7 editor for a form.
	 *
	 * @param int $form_id Form ID.
	 * @return string
	 */
	public static function edit_url( $form_id ) {
		return add_query_arg(
			array(
				'page'   => 'wpcf7',
				'post'   => (int) $form_id,
				'action' => 'edit',
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Field types offered when a form is created from the plugin page.
	 *
	 * Keys are Contact Form 7 form-tag types. The value says whether the type
	 * can be required and whether it takes a list of options.
	 *
	 * @return array<string, array{label: string, required: bool, options: bool}>
	 */
	public static function builder_types() {
		return array(
			'text'       => array( 'label' => __( 'Text', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'email'      => array( 'label' => __( 'Email', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'url'        => array( 'label' => __( 'URL', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'tel'        => array( 'label' => __( 'Phone', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'number'     => array( 'label' => __( 'Number', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'range'      => array( 'label' => __( 'Range', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'date'       => array( 'label' => __( 'Date', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'textarea'   => array( 'label' => __( 'Long text', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'select'     => array( 'label' => __( 'Drop-down list', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => true ),
			'checkbox'   => array( 'label' => __( 'Checkboxes', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => true ),
			'radio'      => array( 'label' => __( 'Radio buttons', 'field-info-popup-for-contact-form-7' ), 'required' => false, 'options' => true ),
			'acceptance' => array( 'label' => __( 'Acceptance', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'quiz'       => array( 'label' => __( 'Quiz', 'field-info-popup-for-contact-form-7' ), 'required' => false, 'options' => true ),
			'file'       => array( 'label' => __( 'File upload', 'field-info-popup-for-contact-form-7' ), 'required' => true, 'options' => false ),
			'hidden'     => array( 'label' => __( 'Hidden', 'field-info-popup-for-contact-form-7' ), 'required' => false, 'options' => false ),
			'submit'     => array( 'label' => __( 'Submit button', 'field-info-popup-for-contact-form-7' ), 'required' => false, 'options' => false ),
		);
	}

	/**
	 * Creates a Contact Form 7 form from a list of field definitions.
	 *
	 * @param string $title  Form title (already sanitized).
	 * @param string $locale Form language (already validated).
	 * @param array  $rows   Field rows: array( 'type', 'label', 'required', 'options' ), already sanitized.
	 * @return int|WP_Error New form ID, or an error.
	 */
	public static function create_form( $title, $locale, array $rows ) {
		if ( ! self::available() ) {
			return new WP_Error( 'fipop_no_cf7', __( 'Contact Form 7 is not active.', 'field-info-popup-for-contact-form-7' ) );
		}
		$types = self::builder_types();
		$parts = array();
		$mail  = array();
		$names = array();
		$email = '';
		$has_submit = false;
		foreach ( $rows as $index => $row ) {
			$type = $row['type'];
			if ( ! isset( $types[ $type ] ) ) {
				continue;
			}
			$label = $row['label'];
			if ( 'submit' === $type ) {
				$parts[]    = '<p>[submit "' . self::quote( '' !== $label ? $label : __( 'Submit', 'field-info-popup-for-contact-form-7' ) ) . '"]</p>';
				$has_submit = true;
				continue;
			}
			$name    = self::unique_name( $label, $index + 1, $names );
			$names[] = $name;
			$star    = ( $types[ $type ]['required'] && $row['required'] && 'acceptance' !== $type ) ? '*' : '';
			$id      = 'fipop-' . $name . '-' . strtolower( wp_generate_password( 4, false ) );
			$options = '';
			foreach ( $row['options'] as $option ) {
				$options .= ' "' . self::quote( $option ) . '"';
			}
			$mail[] = self::quote( '' !== $label ? $label : $name ) . ': [' . $name . ']';
			if ( 'email' === $type && '' === $email ) {
				$email = $name;
			}
			$label_html = self::template_text( $label );
			switch ( $type ) {
				case 'hidden':
					$parts[] = '[hidden ' . $name . $options . ']';
					break;
				case 'checkbox':
				case 'radio':
					$extra   = 'radio' === $type ? ' default:1' : '';
					$parts[] = "<fieldset>\n<legend>" . $label_html . "</legend>\n[" . $type . $star . ' ' . $name . ' use_label_element' . $extra . $options . "]\n</fieldset>";
					break;
				case 'acceptance':
					$optional = $row['required'] ? '' : ' optional';
					$parts[]  = '<p>[acceptance ' . $name . $optional . '] ' . $label_html . ' [/acceptance]</p>';
					break;
				case 'select':
					$parts[] = '<p><label for="' . esc_attr( $id ) . '">' . $label_html . "</label><br />\n[select" . $star . ' ' . $name . ' id:' . $id . ' include_blank' . $options . ']</p>';
					break;
				default:
					$parts[] = '<p><label for="' . esc_attr( $id ) . '">' . $label_html . "</label><br />\n[" . $type . $star . ' ' . $name . ' id:' . $id . $options . ']</p>';
			}
		}
		if ( ! $has_submit ) {
			$parts[] = '<p>[submit "' . self::quote( __( 'Submit', 'field-info-popup-for-contact-form-7' ) ) . '"]</p>';
		}

		$form = WPCF7_ContactForm::get_template(
			array(
				'title'  => $title,
				'locale' => $locale,
			)
		);
		$mail_prop                       = $form->prop( 'mail' );
		$mail_prop                       = is_array( $mail_prop ) ? $mail_prop : array();
		$mail_prop['subject']            = '[_site_title] "' . self::quote( $title ) . '"';
		$mail_prop['body']               = implode( "\n", $mail ) . "\n\n-- \n[_site_title] [_site_url]";
		$mail_prop['additional_headers'] = '' !== $email ? 'Reply-To: [' . $email . ']' : '';
		$form->set_properties(
			array(
				'form' => implode( "\n\n", $parts ),
				'mail' => $mail_prop,
			)
		);
		$form->save();
		$form_id = (int) $form->id();
		if ( ! $form_id ) {
			return new WP_Error( 'fipop_save_failed', __( 'The form could not be saved.', 'field-info-popup-for-contact-form-7' ) );
		}
		return $form_id;
	}

	/**
	 * Finds the visible label of a form-tag in the form template.
	 *
	 * Looks for a label element linked with the tag's id option, then for a label
	 * element that wraps the tag, then for the legend of a fieldset that holds it.
	 *
	 * @param string        $template Form template.
	 * @param WPCF7_FormTag $tag      Form-tag.
	 * @return string Plain-text label, or an empty string.
	 */
	private static function label_of( $template, $tag ) {
		$id = (string) $tag->get_id_option();
		if ( '' !== $id && preg_match( '/<label[^>]*\bfor=["\']' . preg_quote( $id, '/' ) . '["\'][^>]*>(.*?)<\/label>/is', $template, $m ) ) {
			return self::plain( $m[1] );
		}
		$raw = preg_quote( (string) $tag->type, '/' ) . '\s+' . preg_quote( (string) $tag->name, '/' ) . '[\s\]]';
		if ( preg_match( '/<label[^>]*>((?:(?!<\/label>).)*?)\[' . $raw . '/is', $template, $m ) ) {
			return self::plain( $m[1] );
		}
		if ( preg_match( '/<legend[^>]*>(.*?)<\/legend>(?:(?!<\/fieldset>).)*?\[' . $raw . '/is', $template, $m ) ) {
			return self::plain( $m[1] );
		}
		if ( 'acceptance' === $tag->basetype && is_string( $tag->content ) ) {
			return self::plain( $tag->content );
		}
		return '';
	}

	/**
	 * Turns template HTML into plain text on one line.
	 *
	 * @param string $html Template fragment.
	 * @return string
	 */
	private static function plain( $html ) {
		$text = wp_strip_all_tags( (string) preg_replace( '/\[[^\]]*\]/', '', $html ) );
		$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}

	/**
	 * Escapes text for the form template: HTML special characters, and the square brackets
	 * that Contact Form 7 would otherwise read as the start or end of a form-tag.
	 *
	 * @param string $text Plain text.
	 * @return string
	 */
	private static function template_text( $text ) {
		return str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), esc_html( $text ) );
	}

	/**
	 * Makes a value safe to put inside a double-quoted form-tag value.
	 *
	 * @param string $value Value.
	 * @return string
	 */
	private static function quote( $value ) {
		return str_replace( array( '"', '[', ']' ), '', $value );
	}

	/**
	 * Builds a unique Contact Form 7 field name from a label.
	 *
	 * @param string   $label Field label.
	 * @param int      $index Position of the field, from 1.
	 * @param string[] $taken Names already used.
	 * @return string
	 */
	private static function unique_name( $label, $index, array $taken ) {
		$base = trim( (string) preg_replace( '/[^a-z0-9]+/', '-', strtolower( remove_accents( $label ) ) ), '-' );
		if ( '' === $base || ! preg_match( '/^[a-z]/', $base ) ) {
			$base = 'field-' . $index;
		}
		$base = substr( $base, 0, 40 );
		$name = $base;
		$n    = 2;
		while ( in_array( $name, $taken, true ) ) {
			$name = $base . '-' . $n;
			++$n;
		}
		return $name;
	}
}
