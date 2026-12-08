<?php
/**
 * Admin page under Settings: choose fields, write popup texts, create forms, switch the page language.
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers and renders the admin page and handles its requests.
 */
class Fipop_Admin {

	/**
	 * Page slug.
	 */
	const SLUG = 'field-info-popup-for-contact-form-7';

	/**
	 * Capability needed for the page and every action on it.
	 */
	const CAP = 'manage_options';

	/**
	 * Capability of Contact Form 7 that is also needed to create a form.
	 */
	const CF7_CAP = 'wpcf7_edit_contact_forms';

	/**
	 * Most field rows accepted when a form is created.
	 */
	const MAX_ROWS = 100;

	/**
	 * Most options accepted for one field.
	 */
	const MAX_OPTIONS = 100;

	/**
	 * Notice target that means the form builder box.
	 */
	const BUILDER = -1;

	/**
	 * Notice target that means the popup appearance box.
	 */
	const STYLE = -2;

	/**
	 * Hook suffix of the page, set when the menu is registered.
	 *
	 * @var string
	 */
	private static $hook = '';

	/**
	 * Registers the admin hooks.
	 *
	 * @return void
	 */
	public static function boot() {
		if ( ! is_admin() ) {
			return;
		}
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'admin_post_fipop_save_form', array( __CLASS__, 'handle_save' ) );
		add_action( 'admin_post_fipop_create_form', array( __CLASS__, 'handle_create' ) );
		add_action( 'admin_post_fipop_set_lang', array( __CLASS__, 'handle_lang' ) );
		add_action( 'admin_post_fipop_save_style', array( __CLASS__, 'handle_save_style' ) );
		add_action( 'wp_ajax_fipop_wrap', array( __CLASS__, 'handle_wrap' ) );
		add_filter( 'removable_query_args', array( __CLASS__, 'removable_args' ) );
	}

	/**
	 * Removes the notice arguments from the address bar after the page loads, so a reload does not repeat the notice.
	 *
	 * @param string[] $args Query arguments that WordPress removes.
	 * @return string[]
	 */
	public static function removable_args( $args ) {
		$args[] = 'fipop_notice';
		$args[] = 'fipop_form';
		return $args;
	}

	/**
	 * Adds the page under Settings. The menu title stays in English in every language.
	 *
	 * @return void
	 */
	public static function add_page() {
		self::$hook = (string) add_options_page(
			__( 'Field Info Popup for Contact Form 7', 'field-info-popup-for-contact-form-7' ),
			__( 'Field Info Popup for Contact Form 7', 'field-info-popup-for-contact-form-7' ),
			self::CAP,
			self::SLUG,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Loads the admin CSS and JS on the plugin page only.
	 *
	 * @param string $hook Hook suffix of the current admin page.
	 * @return void
	 */
	public static function enqueue( $hook ) {
		if ( '' === self::$hook || $hook !== self::$hook ) {
			return;
		}
		$deps = array();
		if ( 'help' !== self::current_tab() ) {
			Fipop_Style::enqueue_admin();
			$deps = array( 'wp-color-picker' );
		}
		wp_enqueue_style( 'fipop-admin', FIPOP_URL . 'assets/css/fipop-admin.css', array(), FIPOP_VERSION );
		wp_enqueue_script( 'fipop-admin', FIPOP_URL . 'assets/js/fipop-admin.js', $deps, FIPOP_VERSION, true );
	}

	/**
	 * Prints the page in the admin language of the current user.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'You do not have permission to view this page.', 'field-info-popup-for-contact-form-7' ), '', array( 'response' => 403 ) );
		}
		$locale = Fipop_I18n::admin_locale();
		Fipop_I18n::with_locale(
			$locale,
			static function () use ( $locale ) {
				self::render_page( $locale );
			}
		);
	}

	/**
	 * Prints the page body.
	 *
	 * @param string $locale Page language, en_US or he_IL.
	 * @return void
	 */
	private static function render_page( $locale ) {
		$hebrew = Fipop_I18n::is_hebrew( $locale );
		printf(
			'<div class="wrap fipop-admin" dir="%1$s" lang="%2$s">',
			esc_attr( $hebrew ? 'rtl' : 'ltr' ),
			esc_attr( $hebrew ? 'he' : 'en' )
		);
		echo '<div class="fipop-head"><h1>' . esc_html__( 'Field Info Popup for Contact Form 7', 'field-info-popup-for-contact-form-7' ) . '</h1>';
		// The switch is offered only when a Hebrew translation of the plugin is installed.
		if ( Fipop_I18n::hebrew_available() ) {
			self::render_lang_switch( $hebrew );
		}
		echo '</div>';
		$tab = self::current_tab();
		self::render_tabs( $tab );
		self::render_notice( 0 );

		if ( 'help' === $tab ) {
			Fipop_Help::render( $hebrew );
			echo '</div>';
			return;
		}

		if ( ! Fipop_CF7::available() ) {
			echo '<div class="notice notice-error inline"><p>' . esc_html__( 'Contact Form 7 is not active. Activate it to use this plugin.', 'field-info-popup-for-contact-form-7' ) . '</p></div></div>';
			return;
		}

		echo '<p class="fipop-intro">' . esc_html__( 'Check the box next to a field to show an information icon next to its label. Then write the popup title and text.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		echo '<p class="fipop-disclaimer" role="note"><strong>' . esc_html__( 'Use at your own risk.', 'field-info-popup-for-contact-form-7' ) . '</strong> ' . esc_html__( 'This plugin is free software, provided "as is", without warranty of any kind. The authors are not liable for any damage or loss that results from using it. Test it on a staging site and keep backups.', 'field-info-popup-for-contact-form-7' ) . '</p>';

		$forms = Fipop_CF7::forms();
		if ( ! $forms ) {
			echo '<p>' . esc_html__( 'There are no Contact Form 7 forms yet. Create one below.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		}
		foreach ( $forms as $form ) {
			self::render_form_box( $form );
		}
		Fipop_Style::render_box();
		if ( current_user_can( self::CF7_CAP ) ) {
			self::render_builder();
		}
		echo '</div>';
	}

	/**
	 * Returns the selected tab: settings or help.
	 *
	 * @return string
	 */
	private static function current_tab() {
		// Read-only display flag: it only selects which tab is printed.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab = isset( $_GET['tab'] ) && is_string( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		return 'help' === $tab ? 'help' : 'settings';
	}

	/**
	 * Returns the address of one tab of the page.
	 *
	 * @param string $tab Tab: settings or help.
	 * @return string
	 */
	private static function tab_url( $tab ) {
		$url = add_query_arg( array( 'page' => self::SLUG ), admin_url( 'options-general.php' ) );
		return 'help' === $tab ? add_query_arg( 'tab', 'help', $url ) : $url;
	}

	/**
	 * Prints the tab links.
	 *
	 * @param string $current Selected tab.
	 * @return void
	 */
	private static function render_tabs( $current ) {
		$tabs = array(
			'settings' => __( 'Settings', 'field-info-popup-for-contact-form-7' ),
			'help'     => __( 'How it works', 'field-info-popup-for-contact-form-7' ),
		);
		echo '<nav class="nav-tab-wrapper fipop-tabs" aria-label="' . esc_attr__( 'Page sections', 'field-info-popup-for-contact-form-7' ) . '">';
		foreach ( $tabs as $key => $label ) {
			printf(
				'<a href="%1$s" class="nav-tab%2$s"%3$s>%4$s</a>',
				esc_url( self::tab_url( $key ) ),
				$key === $current ? ' nav-tab-active' : '',
				$key === $current ? ' aria-current="page"' : '',
				esc_html( $label )
			);
		}
		echo '</nav>';
	}

	/**
	 * Prints the notice of the last action when it belongs to the given box.
	 *
	 * @param int $target Form id, self::BUILDER or self::STYLE.
	 * @return void
	 */
	public static function notice_for( $target ) {
		self::render_notice( $target );
	}

	/**
	 * Prints the language switch button.
	 *
	 * @param bool $hebrew Whether the page is in Hebrew now.
	 * @return void
	 */
	private static function render_lang_switch( $hebrew ) {
		$target = $hebrew ? 'en_US' : 'he_IL';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="fipop-lang">';
		wp_nonce_field( 'fipop_set_lang' );
		echo '<input type="hidden" name="action" value="fipop_set_lang" />';
		echo '<input type="hidden" name="fipop_lang" value="' . esc_attr( $target ) . '" />';
		echo '<input type="hidden" name="fipop_tab" value="' . esc_attr( self::current_tab() ) . '" />';
		// The button text is the name of the target language in that language, so it is readable before switching.
		printf(
			'<button type="submit" class="button" lang="%1$s" dir="%2$s" aria-describedby="fipop-lang-desc">%3$s</button>',
			esc_attr( $hebrew ? 'en' : 'he' ),
			esc_attr( $hebrew ? 'ltr' : 'rtl' ),
			esc_html( $hebrew ? 'English' : 'עברית' )
		);
		echo '<span id="fipop-lang-desc" hidden>' . esc_html__( 'Switch the page language', 'field-info-popup-for-contact-form-7' ) . '</span>';
		echo '</form>';
	}

	/**
	 * Prints the result notice of the last action, chosen from a fixed list.
	 * A notice about one form is printed inside the box of that form; any other notice at the top of the page.
	 *
	 * @param int $form_id Form whose box is being printed, or 0 for the top of the page.
	 * @return void
	 */
	private static function render_notice( $form_id ) {
		// Read-only display flags set by this plugin's own redirect; they only select one of the fixed messages below.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$code   = isset( $_GET['fipop_notice'] ) ? sanitize_key( wp_unslash( $_GET['fipop_notice'] ) ) : '';
		$target = isset( $_GET['fipop_form'] ) && is_string( $_GET['fipop_form'] ) ? sanitize_key( wp_unslash( $_GET['fipop_form'] ) ) : '';
		if ( 'builder' === $target ) {
			$target = self::BUILDER;
		} elseif ( 'style' === $target ) {
			$target = self::STYLE;
		} else {
			$target = absint( $target );
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( $target !== (int) $form_id ) {
			return;
		}
		$messages = array(
			'saved'   => array( 'success', __( 'Settings saved.', 'field-info-popup-for-contact-form-7' ) ),
			'created' => array( 'success', __( 'The form was created in Contact Form 7.', 'field-info-popup-for-contact-form-7' ) ),
			'invalid' => array( 'error', __( 'The request was not valid. Nothing was changed.', 'field-info-popup-for-contact-form-7' ) ),
			'nofield' => array( 'error', __( 'Add at least one field with a label.', 'field-info-popup-for-contact-form-7' ) ),
			'failed'  => array( 'error', __( 'The form could not be created.', 'field-info-popup-for-contact-form-7' ) ),
			'noform'   => array( 'error', __( 'The form no longer exists in Contact Form 7. Nothing was saved.', 'field-info-popup-for-contact-form-7' ) ),
			'stale'    => array( 'error', __( 'This form was changed in another window or by another user after you opened this page, so nothing was saved. Reload the page and make your changes again.', 'field-info-popup-for-contact-form-7' ) ),
			'toolarge' => array( 'error', __( 'The form has too many fields for your server to receive in one request, so nothing was saved. Ask your host to raise the PHP setting max_input_vars.', 'field-info-popup-for-contact-form-7' ) ),
		);
		if ( isset( $messages[ $code ] ) ) {
			printf(
				'<div class="notice notice-%1$s inline fipop-notice" role="status"><p>%2$s</p></div>',
				esc_attr( $messages[ $code ][0] ),
				esc_html( $messages[ $code ][1] )
			);
		}
	}

	/**
	 * Prints the box of one form: its fields with the icon settings.
	 *
	 * @param WPCF7_ContactForm $form Form.
	 * @return void
	 */
	private static function render_form_box( $form ) {
		$form_id = (int) $form->id();
		$fields  = Fipop_CF7::fields( $form );
		$saved   = Fipop_Store::for_form( $form_id );
		$wraps   = Fipop_Store::wraps( $form_id );
		$locale  = Fipop_CF7::locale_of( $form );

		echo '<div class="fipop-form-box" id="fipop-form-' . esc_attr( (string) $form_id ) . '">';
		echo '<h2>' . esc_html( $form->title() ) . '</h2>';
		self::render_notice( $form_id );
		echo '<p class="fipop-meta">';
		/* translators: %s: language name. */
		echo esc_html( sprintf( __( 'Form language: %s', 'field-info-popup-for-contact-form-7' ), '' !== $locale ? Fipop_I18n::display_name( $locale ) : __( 'not set', 'field-info-popup-for-contact-form-7' ) ) );
		if ( current_user_can( self::CF7_CAP ) ) {
			echo ' | <a href="' . esc_url( Fipop_CF7::edit_url( $form_id ) ) . '">' . esc_html__( 'Edit in Contact Form 7', 'field-info-popup-for-contact-form-7' ) . '</a>';
		}
		echo '</p>';

		$orphans = array_diff( array_keys( $saved ), array_column( $fields, 'name' ) );
		if ( $orphans && $fields ) {
			echo '<div class="notice notice-warning inline"><p>';
			/* translators: %l: comma-separated list of field names. */
			echo esc_html( wp_sprintf( __( 'Popup text is saved for fields that are no longer in this form: %l. It is not shown, and it will be removed when you save this form.', 'field-info-popup-for-contact-form-7' ), array_values( $orphans ) ) );
			echo '</p></div>';
		}

		if ( ! $fields ) {
			echo '<p>' . esc_html__( 'This form has no fields with a label.', 'field-info-popup-for-contact-form-7' ) . '</p></div>';
			return;
		}

		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'fipop_save_form' );
		echo '<input type="hidden" name="action" value="fipop_save_form" />';
		echo '<input type="hidden" name="fipop_form" value="' . esc_attr( (string) $form_id ) . '" />';
		echo '<input type="hidden" name="fipop_rev" value="' . esc_attr( Fipop_Store::revision( $form_id ) ) . '" />';
		echo '<p class="description" id="fipop-hint-' . esc_attr( (string) $form_id ) . '">' . esc_html__( 'Allowed in the popup text: paragraphs, line breaks, bold, italic, lists and links.', 'field-info-popup-for-contact-form-7' ) . ' ' . esc_html__( 'Leave a blank line between paragraphs.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		echo '<table class="widefat striped fipop-table"><thead><tr>';
		echo '<th scope="col" class="fipop-col-show">' . esc_html__( 'Icon', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '<th scope="col">' . esc_html__( 'Field', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '<th scope="col">' . esc_html__( 'Popup title', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '<th scope="col">' . esc_html__( 'Popup text', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '</tr></thead><tbody>';
		foreach ( $fields as $i => $field ) {
			self::render_field_row( $form_id, $i, $field, $saved, $wraps );
		}
		echo '</tbody></table>';
		// Arrives only when PHP received the whole form (max_input_vars can cut long forms short).
		echo '<input type="hidden" name="fipop_complete" value="1" />';
		submit_button( __( 'Save', 'field-info-popup-for-contact-form-7' ), 'primary', 'submit', true, array( 'id' => 'fipop-save-' . $form_id ) );
		echo '</form></div>';
	}

	/**
	 * Prints one field row.
	 *
	 * @param int                   $form_id Form ID.
	 * @param int                   $i       Row index.
	 * @param array                 $field   Field: name, type, label.
	 * @param array<string, array>  $saved   Saved entries of the form.
	 * @param array<string, int>    $wraps   Line-wrap reports of the form.
	 * @return void
	 */
	private static function render_field_row( $form_id, $i, array $field, array $saved, array $wraps ) {
		$name  = $field['name'];
		$entry = isset( $saved[ $name ] ) ? $saved[ $name ] : array( 'show' => false, 'title' => '', 'content' => '' );
		$base  = 'fipop_entries[' . $name . ']';
		$uid   = 'fipop-' . $form_id . '-' . $i;
		$label = '' !== $field['label'] ? $field['label'] : $name;

		echo '<tr>';
		echo '<td class="fipop-col-show"><input type="hidden" name="' . esc_attr( $base . '[show]' ) . '" value="0" />';
		printf(
			'<input type="checkbox" id="%1$s-show" name="%2$s" value="1"%3$s />',
			esc_attr( $uid ),
			esc_attr( $base . '[show]' ),
			checked( $entry['show'], true, false )
		);
		echo '</td>';
		echo '<th scope="row"><label for="' . esc_attr( $uid ) . '-show"><strong>' . esc_html( $label ) . '</strong></label><br />';
		echo '<code dir="ltr">' . esc_html( $name ) . '</code> <span class="fipop-type">' . esc_html( $field['type'] ) . '</span>';
		if ( isset( $wraps[ $name ] ) ) {
			echo '<p class="fipop-wrap-warning" role="note">';
			/* translators: %d: screen width in pixels. */
			echo esc_html( sprintf( __( 'Warning: on a screen %d px wide, the label and the icon did not fit on one line. This can come from a long label or from the theme layout. You can shorten the label, adjust the theme, or turn off the icon.', 'field-info-popup-for-contact-form-7' ), $wraps[ $name ] ) );
			echo '</p>';
		}
		echo '</th>';
		printf(
			'<td><label class="screen-reader-text" for="%1$s-title">%2$s</label><input type="text" class="regular-text" id="%1$s-title" name="%3$s" value="%4$s" maxlength="%5$d" dir="auto" /></td>',
			esc_attr( $uid ),
			/* translators: %s: field label. */
			esc_html( sprintf( __( 'Popup title for %s', 'field-info-popup-for-contact-form-7' ), $label ) ),
			esc_attr( $base . '[title]' ),
			esc_attr( $entry['title'] ),
			(int) Fipop_Store::TITLE_MAX
		);
		printf(
			'<td><label class="screen-reader-text" for="%1$s-content">%2$s</label><textarea id="%1$s-content" name="%3$s" rows="4" cols="40" aria-describedby="%5$s" dir="auto">%4$s</textarea>',
			esc_attr( $uid ),
			/* translators: %s: field label. */
			esc_html( sprintf( __( 'Popup text for %s', 'field-info-popup-for-contact-form-7' ), $label ) ),
			esc_attr( $base . '[content]' ),
			esc_textarea( $entry['content'] ),
			esc_attr( 'fipop-hint-' . $form_id )
		);
		if ( $entry['show'] && ! Fipop_Store::is_active( $entry ) ) {
			echo '<p class="description">' . esc_html__( 'The icon is not shown because the popup text is empty.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		}
		echo '</td></tr>';
	}

	/**
	 * Prints the form builder that creates a new Contact Form 7 form.
	 *
	 * @return void
	 */
	private static function render_builder() {
		$types = Fipop_CF7::builder_types();
		echo '<div class="fipop-form-box fipop-builder" id="fipop-builder"><h2>' . esc_html__( 'Create a new form', 'field-info-popup-for-contact-form-7' ) . '</h2>';
		self::render_notice( self::BUILDER );
		echo '<p class="description">' . esc_html__( 'The form is saved in Contact Form 7. Edit it later in the Contact Form 7 editor.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'fipop_create_form' );
		echo '<input type="hidden" name="action" value="fipop_create_form" />';
		echo '<table class="form-table" role="presentation"><tr><th scope="row"><label for="fipop-new-title">' . esc_html__( 'Form title', 'field-info-popup-for-contact-form-7' ) . '</label></th>';
		echo '<td><input type="text" class="regular-text" id="fipop-new-title" name="fipop_title" maxlength="200" required /></td></tr>';
		echo '<tr><th scope="row"><label for="fipop-new-locale">' . esc_html__( 'Form language', 'field-info-popup-for-contact-form-7' ) . '</label></th><td><select id="fipop-new-locale" name="fipop_locale">';
		foreach ( Fipop_I18n::form_locales() as $code => $name ) {
			echo '<option value="' . esc_attr( $code ) . '">' . esc_html( $name ) . '</option>';
		}
		echo '</select></td></tr></table>';

		/* translators: %d: row number in the list of new fields. Keep the word used for "Remove". */
		echo '<table class="widefat fipop-rows" data-max-rows="' . esc_attr( (string) self::MAX_ROWS ) . '" data-remove-label="' . esc_attr__( 'Remove field %d', 'field-info-popup-for-contact-form-7' ) . '"><thead><tr>';
		echo '<th scope="col">' . esc_html__( 'Field type', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '<th scope="col">' . esc_html__( 'Label', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '<th scope="col">' . esc_html__( 'Required', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '<th scope="col">' . esc_html__( 'Options (one per line)', 'field-info-popup-for-contact-form-7' ) . '</th>';
		echo '<th scope="col"><span class="screen-reader-text">' . esc_html__( 'Remove', 'field-info-popup-for-contact-form-7' ) . '</span></th>';
		echo '</tr></thead><tbody>';
		for ( $i = 0; $i < 3; $i++ ) {
			self::render_builder_row( $i, $types, $i + 1 );
		}
		echo '</tbody></table>';
		echo '<template id="fipop-row-template">';
		self::render_builder_row( '__i__', $types, 0 );
		echo '</template>';
		echo '<p><button type="button" class="button fipop-add-row" aria-describedby="fipop-max-rows">' . esc_html__( 'Add field', 'field-info-popup-for-contact-form-7' ) . '</button></p>';
		/* translators: %d: maximum number of fields in one new form. */
		echo '<p class="description" id="fipop-max-rows">' . esc_html( sprintf( __( 'A form can have up to %d fields.', 'field-info-popup-for-contact-form-7' ), self::MAX_ROWS ) ) . '</p>';
		echo '<p class="description">' . esc_html__( 'For a quiz, write each option as question|answer. A submit button is added when the list has none.', 'field-info-popup-for-contact-form-7' ) . '</p>';
		submit_button( __( 'Create form', 'field-info-popup-for-contact-form-7' ), 'primary', 'submit', true, array( 'id' => 'fipop-create' ) );
		echo '</form></div>';
	}

	/**
	 * Prints one row of the form builder.
	 *
	 * @param int|string $i      Row index, or the placeholder __i__ in the row template.
	 * @param array      $types  Builder field types.
	 * @param int        $number Row number in the accessible name of the Remove button; the script renumbers rows.
	 * @return void
	 */
	private static function render_builder_row( $i, array $types, $number ) {
		$base = 'fipop_rows[' . $i . ']';
		$uid  = 'fipop-row-' . $i;
		echo '<tr class="fipop-row">';
		echo '<td><label class="screen-reader-text" for="' . esc_attr( $uid ) . '-type">' . esc_html__( 'Field type', 'field-info-popup-for-contact-form-7' ) . '</label>';
		echo '<select id="' . esc_attr( $uid ) . '-type" name="' . esc_attr( $base . '[type]' ) . '" class="fipop-type-select">';
		foreach ( $types as $key => $type ) {
			printf(
				'<option value="%1$s" data-options="%2$s" data-required="%3$s">%4$s</option>',
				esc_attr( $key ),
				esc_attr( $type['options'] ? '1' : '0' ),
				esc_attr( $type['required'] ? '1' : '0' ),
				esc_html( $type['label'] )
			);
		}
		echo '</select></td>';
		echo '<td><label class="screen-reader-text" for="' . esc_attr( $uid ) . '-label">' . esc_html__( 'Label', 'field-info-popup-for-contact-form-7' ) . '</label>';
		echo '<input type="text" id="' . esc_attr( $uid ) . '-label" name="' . esc_attr( $base . '[label]' ) . '" maxlength="200" /></td>';
		echo '<td><label class="screen-reader-text" for="' . esc_attr( $uid ) . '-req">' . esc_html__( 'Required', 'field-info-popup-for-contact-form-7' ) . '</label>';
		echo '<input type="checkbox" id="' . esc_attr( $uid ) . '-req" name="' . esc_attr( $base . '[required]' ) . '" value="1" class="fipop-req" aria-describedby="' . esc_attr( $uid ) . '-req-note" />';
		echo '<span class="fipop-req-note description" id="' . esc_attr( $uid ) . '-req-note" hidden>' . esc_html__( 'Not available for this field type.', 'field-info-popup-for-contact-form-7' ) . '</span></td>';
		echo '<td><label class="screen-reader-text" for="' . esc_attr( $uid ) . '-opts">' . esc_html__( 'Options (one per line)', 'field-info-popup-for-contact-form-7' ) . '</label>';
		echo '<textarea id="' . esc_attr( $uid ) . '-opts" name="' . esc_attr( $base . '[options]' ) . '" rows="2" cols="24" class="fipop-opts"></textarea></td>';
		printf(
			'<td><button type="button" class="button-link fipop-remove-row" aria-label="%1$s">%2$s</button></td>',
			/* translators: %d: row number in the list of new fields. Keep the word used for "Remove". */
			esc_attr( sprintf( __( 'Remove field %d', 'field-info-popup-for-contact-form-7' ), $number ) ),
			esc_html__( 'Remove', 'field-info-popup-for-contact-form-7' )
		);
		echo '</tr>';
	}

	/**
	 * Saves the icon settings of one form.
	 *
	 * @return void
	 */
	public static function handle_save() {
		self::guard_cap();
		check_admin_referer( 'fipop_save_form' );
		$form_id = self::posted_id( 'fipop_form' );
		$form    = Fipop_CF7::form( $form_id );
		if ( ! $form ) {
			self::back( $form_id ? 'noform' : 'invalid' );
		}
		if ( empty( $_POST['fipop_complete'] ) ) {
			self::back( 'toolarge', $form_id );
		}
		$rev = isset( $_POST['fipop_rev'] ) && is_string( $_POST['fipop_rev'] ) ? sanitize_key( wp_unslash( $_POST['fipop_rev'] ) ) : '';
		if ( ! hash_equals( Fipop_Store::revision( $form_id ), $rev ) ) {
			self::back( 'stale', $form_id );
		}
		// Each value is sanitized per key in Fipop_Store::save_form(): unknown field names are dropped,
		// the title goes through sanitize_text_field() and the text through wp_kses() with a fixed tag list.
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw = isset( $_POST['fipop_entries'] ) ? wp_unslash( $_POST['fipop_entries'] ) : array();
		Fipop_Store::save_form( $form_id, $raw, Fipop_CF7::field_names( $form ) );
		self::back( 'saved', $form_id );
	}

	/**
	 * Creates a Contact Form 7 form from the builder rows.
	 *
	 * @return void
	 */
	public static function handle_create() {
		self::guard_cap();
		check_admin_referer( 'fipop_create_form' );
		if ( ! current_user_can( self::CF7_CAP ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'field-info-popup-for-contact-form-7' ), '', array( 'response' => 403 ) );
		}
		$title = isset( $_POST['fipop_title'] ) ? sanitize_text_field( wp_unslash( $_POST['fipop_title'] ) ) : '';
		$title = mb_substr( $title, 0, 200 );
		if ( '' === $title ) {
			$title = __( 'Untitled', 'field-info-popup-for-contact-form-7' );
		}
		$locale  = isset( $_POST['fipop_locale'] ) ? sanitize_text_field( wp_unslash( $_POST['fipop_locale'] ) ) : '';
		$allowed = array_keys( Fipop_I18n::form_locales() );
		if ( ! in_array( $locale, $allowed, true ) ) {
			self::back( 'invalid', self::BUILDER );
		}
		// Each row is sanitized field by field in sanitize_rows().
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$rows = self::sanitize_rows( isset( $_POST['fipop_rows'] ) ? wp_unslash( $_POST['fipop_rows'] ) : array() );
		$named = array_filter(
			$rows,
			static function ( $row ) {
				return 'submit' !== $row['type'] && '' !== $row['label'];
			}
		);
		if ( ! $named ) {
			self::back( 'nofield', self::BUILDER );
		}
		// Default texts written into the form (such as the submit button) use the form language.
		$result = Fipop_I18n::with_locale(
			$locale,
			static function () use ( $title, $locale, $rows ) {
				return Fipop_CF7::create_form( $title, $locale, $rows );
			}
		);
		if ( is_wp_error( $result ) ) {
			self::back( 'failed', self::BUILDER );
		}
		self::back( 'created', (int) $result );
	}

	/**
	 * Saves the admin page language of the current user.
	 *
	 * @return void
	 */
	public static function handle_lang() {
		self::guard_cap();
		check_admin_referer( 'fipop_set_lang' );
		$locale = isset( $_POST['fipop_lang'] ) ? sanitize_text_field( wp_unslash( $_POST['fipop_lang'] ) ) : '';
		Fipop_I18n::set_admin_locale( $locale );
		$tab = isset( $_POST['fipop_tab'] ) && is_string( $_POST['fipop_tab'] ) ? sanitize_key( wp_unslash( $_POST['fipop_tab'] ) ) : '';
		if ( 'help' === $tab ) {
			wp_safe_redirect( self::tab_url( 'help' ) );
			exit;
		}
		self::back( '' );
	}

	/**
	 * Saves the popup appearance settings.
	 *
	 * @return void
	 */
	public static function handle_save_style() {
		self::guard_cap();
		check_admin_referer( 'fipop_save_style' );
		// Each value is cleaned in Fipop_Style::save(): the color by sanitize_hex_color(), the CSS by Fipop_Style::clean_css().
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw = isset( $_POST['fipop_style'] ) ? wp_unslash( $_POST['fipop_style'] ) : array();
		Fipop_Style::save( $raw );
		self::back( 'saved', self::STYLE );
	}

	/**
	 * Records a line-wrap report sent by the icon script for a logged-in administrator.
	 *
	 * @return void
	 */
	public static function handle_wrap() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_send_json_error( null, 403 );
		}
		check_ajax_referer( 'fipop_wrap', 'nonce' );
		$form_id = self::posted_id( 'form' );
		$name    = isset( $_POST['field'] ) && is_string( $_POST['field'] ) ? sanitize_text_field( wp_unslash( $_POST['field'] ) ) : '';
		$width   = self::posted_id( 'width' );
		$form    = Fipop_CF7::form( $form_id );
		if ( ! $form || ! in_array( $name, Fipop_CF7::field_names( $form ), true ) || $width < 1 || $width > 20000 ) {
			wp_send_json_error( null, 400 );
		}
		Fipop_Store::add_wrap( $form_id, $name, $width );
		wp_send_json_success();
	}

	/**
	 * Reads a posted positive whole number. Anything else (negative, decimal, array, text) gives 0.
	 * Callers check the nonce before calling this.
	 *
	 * @param string $key Field name.
	 * @return int
	 */
	private static function posted_id( $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$raw = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		if ( '' === $raw || ! ctype_digit( $raw ) || strlen( $raw ) > 10 ) {
			return 0;
		}
		return (int) $raw;
	}

	/**
	 * Stops an admin-post request when the user lacks the plugin capability.
	 * Each handler checks its nonce right after this call.
	 *
	 * @return void
	 */
	private static function guard_cap() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'field-info-popup-for-contact-form-7' ), '', array( 'response' => 403 ) );
		}
	}

	/**
	 * Cleans the rows posted by the form builder.
	 *
	 * @param mixed $raw Unslashed posted rows.
	 * @return array<int, array{type: string, label: string, required: bool, options: string[]}>
	 */
	private static function sanitize_rows( $raw ) {
		$types = Fipop_CF7::builder_types();
		$rows  = array();
		if ( ! is_array( $raw ) ) {
			return $rows;
		}
		foreach ( array_slice( $raw, 0, self::MAX_ROWS ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$type = isset( $row['type'] ) && is_string( $row['type'] ) ? sanitize_key( $row['type'] ) : '';
			if ( ! isset( $types[ $type ] ) ) {
				continue;
			}
			$label   = isset( $row['label'] ) && is_string( $row['label'] ) ? mb_substr( sanitize_text_field( $row['label'] ), 0, 200 ) : '';
			$options = array();
			if ( $types[ $type ]['options'] && isset( $row['options'] ) && is_string( $row['options'] ) ) {
				foreach ( preg_split( '/\r\n|\r|\n/', $row['options'] ) as $line ) {
					$line = mb_substr( sanitize_text_field( $line ), 0, 200 );
					if ( '' !== $line ) {
						$options[] = $line;
					}
				}
				$options = array_slice( $options, 0, self::MAX_OPTIONS );
			}
			if ( '' === $label && 'submit' !== $type && 'hidden' !== $type ) {
				continue;
			}
			$rows[] = array(
				'type'     => $type,
				'label'    => $label,
				'required' => ! empty( $row['required'] ),
				'options'  => $options,
			);
		}
		return $rows;
	}

	/**
	 * Redirects back to the plugin page and stops.
	 *
	 * @param string $notice  Notice code, or an empty string for none.
	 * @param int    $form_id Form whose box shows the notice, self::BUILDER for the form builder, self::STYLE for the appearance box, or 0 for the top of the page.
	 * @return never
	 */
	private static function back( $notice, $form_id = 0 ) {
		$url = add_query_arg( array( 'page' => self::SLUG ), admin_url( 'options-general.php' ) );
		if ( '' !== $notice ) {
			$url = add_query_arg( 'fipop_notice', $notice, $url );
		}
		if ( self::BUILDER === $form_id ) {
			$url  = add_query_arg( 'fipop_form', 'builder', $url );
			$url .= '#fipop-builder';
		} elseif ( self::STYLE === $form_id ) {
			$url  = add_query_arg( 'fipop_form', 'style', $url );
			$url .= '#fipop-style';
		} elseif ( $form_id ) {
			$url  = add_query_arg( 'fipop_form', (int) $form_id, $url );
			$url .= '#fipop-form-' . (int) $form_id;
		}
		wp_safe_redirect( $url );
		exit;
	}
}
