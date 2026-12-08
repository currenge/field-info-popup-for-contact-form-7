<?php
/**
 * "How it works" tab: step-by-step help with screenshots, version record and the MD5 file check.
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints the help tab, records the installed version and checks the plugin files against checksums.json.
 */
class Fipop_Help {

	/**
	 * Option that records the installed version, not autoloaded.
	 */
	const VERSION_OPTION = 'fipop_version';

	/**
	 * File, inside the plugin folder, that lists the MD5 of every other plugin file (JSON).
	 */
	const CHECKSUMS = 'checksums.json';

	/**
	 * Most files examined by the file check.
	 */
	const MAX_FILES = 2000;

	/**
	 * Records the installed version once after each install or update, including an update by ZIP upload.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		$record = get_option( self::VERSION_OPTION, array() );
		$record = is_array( $record ) ? $record : array();
		$stored = isset( $record['version'] ) && is_string( $record['version'] ) ? $record['version'] : '';
		if ( FIPOP_VERSION === $stored ) {
			return;
		}
		// Version 1.0.0 did not record its version. Its saved popup texts show that it was installed before.
		if ( '' === $stored && false !== get_option( 'fipop_entries' ) ) {
			$stored = '1.0.0';
		}
		// Data saved by 1.0.0 needs no change in 1.0.1. Later versions add their steps here, keyed by $stored.
		update_option(
			self::VERSION_OPTION,
			array(
				'version'  => FIPOP_VERSION,
				'previous' => $stored,
				'updated'  => time(),
			),
			false
		);
	}

	/**
	 * Returns the version record.
	 *
	 * @return array{version: string, previous: string, updated: int}
	 */
	public static function record() {
		$record = get_option( self::VERSION_OPTION, array() );
		$record = is_array( $record ) ? $record : array();
		return array(
			'version'  => isset( $record['version'] ) && is_string( $record['version'] ) ? $record['version'] : '',
			'previous' => isset( $record['previous'] ) && is_string( $record['previous'] ) ? $record['previous'] : '',
			'updated'  => isset( $record['updated'] ) ? absint( $record['updated'] ) : 0,
		);
	}

	/**
	 * Returns the help steps in display order.
	 *
	 * @return array<int, array{id: string, title: string, text: string[], image: string}>
	 */
	private static function steps() {
		return array(
			array(
				'id'    => 'menu',
				'title' => __( 'Open the settings page', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'In the WordPress admin, go to Settings > Field Info Popup for Contact Form 7. Only administrators can open this page.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '01-menu.png',
			),
			array(
				'id'    => 'builder',
				'title' => __( 'Create a form (optional)', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'If you do not have a Contact Form 7 form yet, use the "Create a new form" box at the bottom of the Settings tab. Choose the form language, add fields and click Create form.', 'field-info-popup-for-contact-form-7' ),
					__( 'The form is saved in Contact Form 7, and you edit it there later. You can skip this step if you already have forms.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '02-builder.png',
			),
			array(
				'id'    => 'fields',
				'title' => __( 'Choose fields and write the popup texts', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'Each Contact Form 7 form has its own box on the Settings tab. Check the Icon box next to a field, then write the popup title and the popup text.', 'field-info-popup-for-contact-form-7' ),
					__( 'The popup text can have paragraphs, line breaks, bold, italic, lists and links. The icon is shown only when the popup text is not empty.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '03-fields.png',
			),
			array(
				'id'    => 'save',
				'title' => __( 'Save the form', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'Click Save under the form. A green message confirms that the settings were saved. Each form is saved on its own, so save every form that you change.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '04-save.png',
			),
			array(
				'id'    => 'appearance',
				'title' => __( 'Set the popup appearance', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'In the Popup appearance box, choose a background color, and add CSS for the popup title and for the popup text, such as a color, a font size or a font weight.', 'field-info-popup-for-contact-form-7' ),
					__( 'The preview shows the result before you save. Click Save appearance. The settings apply to every popup on the site.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '05-appearance.png',
			),
			array(
				'id'    => 'icons',
				'title' => __( 'See the icons on your site', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'Open a page that shows the form. A small blue "i" icon appears right after the last word of the label of each chosen field, on the same line as the label.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '06-icons.png',
			),
			array(
				'id'    => 'popup',
				'title' => __( 'Open the popup', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'Click or tap the icon, or move to it with the Tab key and press Enter or Space. The popup opens with your title and text.', 'field-info-popup-for-contact-form-7' ),
					__( 'Close it with the × button, with the Escape key, or with a click outside the box.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '07-popup.png',
			),
			array(
				'id'    => 'hebrew',
				'title' => __( 'Hebrew and right-to-left forms', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'When the Hebrew translation of the plugin is installed, click the עברית button at the top of this page to show the whole page in Hebrew, from right to left. Click English to switch back. The choice is saved for your user only.', 'field-info-popup-for-contact-form-7' ),
					__( 'A form whose language is Hebrew shows its icons and popups from right to left.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '08-hebrew.png',
			),
			array(
				'id'    => 'warning',
				'title' => __( 'If the icon moves to a new line', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'When you view a form while you are logged in as an administrator, the plugin checks whether the icon pushed the label onto a new line. Visitors never see this check.', 'field-info-popup-for-contact-form-7' ),
					__( 'If it happened, the icon gets a red dashed outline on the site, and the Settings tab shows a warning next to the field with the screen width. Shorten the label or adjust the theme.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '09-warning.png',
			),
			array(
				'id'    => 'update',
				'title' => __( 'Update the plugin by uploading a ZIP file', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'You do not need to delete the old version first. Go to Plugins > Add New Plugin > Upload Plugin, choose the new ZIP file and click Install Now.', 'field-info-popup-for-contact-form-7' ),
					__( 'WordPress shows the current version and the uploaded version side by side. Click "Replace current with uploaded". Your popup texts and settings are kept.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '10-update.png',
			),
			array(
				'id'    => 'check',
				'title' => __( 'Check the plugin files (MD5)', 'field-info-popup-for-contact-form-7' ),
				'text'  => array(
					__( 'The File check box at the bottom of this tab compares the MD5 of each installed plugin file with the list that comes inside the ZIP file (checksums.json). When every file matches, the installed files are exactly the files of this version, and no file of an older version is left.', 'field-info-popup-for-contact-form-7' ),
					__( 'A changed, missing or extra file is listed by name. The check runs on your server only and sends nothing out. To check the ZIP file itself before you upload it, compare its MD5 with the value published with the release.', 'field-info-popup-for-contact-form-7' ),
				),
				'image' => '11-check.png',
			),
		);
	}

	/**
	 * Prints the help tab.
	 *
	 * @param bool $hebrew Whether the page is in Hebrew.
	 * @return void
	 */
	public static function render( $hebrew ) {
		echo '<div class="fipop-help">';
		echo '<h2>' . esc_html__( 'How it works', 'field-info-popup-for-contact-form-7' ) . '</h2>';
		$intro = array(
			__( 'The plugin adds a small information icon next to the labels of Contact Form 7 fields that you choose. Clicking the icon opens a popup with a title and a text that you write on the Settings tab.', 'field-info-popup-for-contact-form-7' ),
			__( 'The texts are saved in the database of this site, for each form and each field. Contact Form 7 forms are not changed, except forms that you create with the form builder of this plugin.', 'field-info-popup-for-contact-form-7' ),
			__( 'On the site, a small script finds the label of each chosen field and places the icon right after the last word of the label, so the icon stays on the same line as the label. The popup works with a mouse, a touch screen, a keyboard and a screen reader.', 'field-info-popup-for-contact-form-7' ),
			__( 'The plugin does not connect to any outside service and does not set cookies.', 'field-info-popup-for-contact-form-7' ),
		);
		foreach ( $intro as $paragraph ) {
			echo '<p>' . esc_html( $paragraph ) . '</p>';
		}

		echo '<nav class="fipop-help-toc" aria-labelledby="fipop-help-toc-title"><h3 id="fipop-help-toc-title">' . esc_html__( 'Steps', 'field-info-popup-for-contact-form-7' ) . '</h3><ol>';
		foreach ( self::steps() as $step ) {
			echo '<li><a href="#fipop-step-' . esc_attr( $step['id'] ) . '">' . esc_html( $step['title'] ) . '</a></li>';
		}
		echo '</ol></nav>';

		$folder = $hebrew ? 'he' : 'en';
		foreach ( self::steps() as $number => $step ) {
			echo '<section class="fipop-step" id="fipop-step-' . esc_attr( $step['id'] ) . '">';
			/* translators: 1: step number, 2: step title. */
			echo '<h3>' . esc_html( sprintf( __( 'Step %1$d: %2$s', 'field-info-popup-for-contact-form-7' ), $number + 1, $step['title'] ) ) . '</h3>';
			foreach ( $step['text'] as $paragraph ) {
				echo '<p>' . esc_html( $paragraph ) . '</p>';
			}
			self::render_image( $folder, $step['image'], $step['title'] );
			echo '</section>';
		}

		self::render_file_check();
		echo '</div>';
	}

	/**
	 * Prints one screenshot from assets/help, if the file is there.
	 *
	 * @param string $folder Language folder, en or he.
	 * @param string $file   File name.
	 * @param string $alt    Text alternative.
	 * @return void
	 */
	private static function render_image( $folder, $file, $alt ) {
		$path = FIPOP_DIR . 'assets/help/' . $folder . '/' . $file;
		if ( ! is_readable( $path ) ) {
			return;
		}
		$size = wp_getimagesize( $path );
		printf(
			'<figure class="fipop-shot"><img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" loading="lazy" decoding="async" /></figure>',
			esc_url( FIPOP_URL . 'assets/help/' . $folder . '/' . $file ),
			/* translators: %s: step title. */
			esc_attr( sprintf( __( 'Screenshot: %s', 'field-info-popup-for-contact-form-7' ), $alt ) ),
			$size ? (int) $size[0] : 0,
			$size ? (int) $size[1] : 0
		);
	}

	/**
	 * Compares the plugin files with checksums.json.
	 *
	 * @return array{list: bool, total: int, matched: int, changed: string[], missing: string[], extra: string[]}
	 */
	public static function file_check() {
		$result = array(
			'list'    => false,
			'total'   => 0,
			'matched' => 0,
			'changed' => array(),
			'missing' => array(),
			'extra'   => array(),
		);
		$list = FIPOP_DIR . self::CHECKSUMS;
		if ( ! is_readable( $list ) ) {
			return $result;
		}
		$expected = array();
		// The format is {"files": {"relative/path": "32 hex digits of MD5", ...}}.
		$data  = wp_json_file_decode( $list, array( 'associative' => true ) );
		$files = is_array( $data ) && isset( $data['files'] ) && is_array( $data['files'] ) ? $data['files'] : array();
		foreach ( $files as $path => $md5 ) {
			$path = (string) $path;
			if ( ! is_string( $md5 ) || ! preg_match( '#^[a-f0-9]{32}$#', $md5 ) || ! preg_match( '#^[A-Za-z0-9._/-]{1,200}$#', $path ) ) {
				continue;
			}
			if ( false !== strpos( $path, '..' ) || '/' === $path[0] ) {
				continue;
			}
			$expected[ $path ] = $md5;
		}
		if ( ! $expected ) {
			return $result;
		}
		$result['list']  = true;
		$result['total'] = count( $expected );

		$actual = self::plugin_files();
		foreach ( $expected as $path => $md5 ) {
			if ( ! isset( $actual[ $path ] ) ) {
				$result['missing'][] = $path;
			} elseif ( md5_file( FIPOP_DIR . $path ) === $md5 ) {
				++$result['matched'];
			} else {
				$result['changed'][] = $path;
			}
		}
		foreach ( array_keys( $actual ) as $path ) {
			// Translation files added by the site owner in the languages folder are not part of the release.
			if ( preg_match( '#^languages/[^/]+\.(?:po|mo|l10n\.php)$#', $path ) ) {
				continue;
			}
			if ( ! isset( $expected[ $path ] ) && self::CHECKSUMS !== $path ) {
				$result['extra'][] = $path;
			}
		}
		sort( $result['extra'] );
		return $result;
	}

	/**
	 * Lists the files inside the plugin folder by their relative path.
	 *
	 * @return array<string, true>
	 */
	private static function plugin_files() {
		$files = array();
		$root  = wp_normalize_path( untrailingslashit( FIPOP_DIR ) );
		$walk  = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) );
		foreach ( $walk as $file ) {
			if ( ! $file->isFile() ) {
				continue;
			}
			$files[ ltrim( substr( wp_normalize_path( $file->getPathname() ), strlen( $root ) ), '/' ) ] = true;
			if ( count( $files ) >= self::MAX_FILES ) {
				break;
			}
		}
		return $files;
	}

	/**
	 * Prints the version record and the result of the file check.
	 *
	 * @return void
	 */
	private static function render_file_check() {
		$record = self::record();
		$check  = self::file_check();
		echo '<section class="fipop-form-box fipop-check" id="fipop-file-check">';
		echo '<h2>' . esc_html__( 'File check', 'field-info-popup-for-contact-form-7' ) . '</h2>';
		echo '<ul>';
		/* translators: %s: version number. */
		echo '<li>' . esc_html( sprintf( __( 'Installed version: %s', 'field-info-popup-for-contact-form-7' ), FIPOP_VERSION ) ) . '</li>';
		if ( '' !== $record['previous'] ) {
			/* translators: 1: earlier version number, 2: date and time. */
			echo '<li>' . esc_html( sprintf( __( 'Updated from version %1$s on %2$s.', 'field-info-popup-for-contact-form-7' ), $record['previous'], wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $record['updated'] ) ) ) . '</li>';
		}
		echo '</ul>';

		if ( ! $check['list'] ) {
			echo '<div class="notice notice-warning inline"><p>' . esc_html__( 'The list checksums.json is missing or empty, so the files cannot be checked. Upload the complete ZIP file of the plugin again.', 'field-info-popup-for-contact-form-7' ) . '</p></div>';
			echo '</section>';
			return;
		}
		$ok = ! $check['changed'] && ! $check['missing'] && ! $check['extra'];
		if ( $ok ) {
			/* translators: %d: number of files. */
			echo '<div class="notice notice-success inline"><p>' . esc_html( sprintf( _n( 'All %d file matches the MD5 list of this version.', 'All %d files match the MD5 list of this version.', $check['total'], 'field-info-popup-for-contact-form-7' ), $check['total'] ) ) . '</p></div>';
		} else {
			/* translators: 1: number of matching files, 2: number of files in the list. */
			echo '<div class="notice notice-error inline"><p>' . esc_html( sprintf( __( '%1$d of %2$d files match the MD5 list of this version. Upload the complete ZIP file of the plugin again and choose "Replace current with uploaded".', 'field-info-popup-for-contact-form-7' ), $check['matched'], $check['total'] ) ) . '</p></div>';
		}
		$groups = array(
			'changed' => __( 'Changed files (the MD5 is different):', 'field-info-popup-for-contact-form-7' ),
			'missing' => __( 'Missing files:', 'field-info-popup-for-contact-form-7' ),
			'extra'   => __( 'Extra files that are not part of this version:', 'field-info-popup-for-contact-form-7' ),
		);
		foreach ( $groups as $key => $heading ) {
			if ( ! $check[ $key ] ) {
				continue;
			}
			echo '<p class="fipop-check-' . esc_attr( $key ) . '"><strong>' . esc_html( $heading ) . '</strong></p><ul class="fipop-check-list" dir="ltr">';
			foreach ( $check[ $key ] as $path ) {
				echo '<li><code>' . esc_html( $path ) . '</code></li>';
			}
			echo '</ul>';
		}
		echo '</section>';
	}
}
