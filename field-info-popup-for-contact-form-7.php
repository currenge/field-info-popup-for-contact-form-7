<?php
/**
 * Plugin Name:       Field Info Popup for Contact Form 7
 * Description:       Adds a small "i" information icon next to Contact Form 7 field labels. Clicking the icon opens an accessible popup with text you write in the admin.
 * Version:           1.0.2
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Requires Plugins:  contact-form-7
 * Author:            Currenge
 * Author URI:        https://currenge.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       field-info-popup-for-contact-form-7
 * Domain Path:       /languages
 *
 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License as published by the Free Software
 * Foundation; either version 2 of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY
 * WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
 * PARTICULAR PURPOSE. You use it at your own risk. See the GNU General Public
 * License (the LICENSE file) for more details.
 *
 * @package FieldInfoPopup
 */

defined( 'ABSPATH' ) || exit;

define( 'FIPOP_VERSION', '1.0.2' );
define( 'FIPOP_FILE', __FILE__ );
define( 'FIPOP_DIR', plugin_dir_path( __FILE__ ) );
define( 'FIPOP_URL', plugin_dir_url( __FILE__ ) );

require_once FIPOP_DIR . 'includes/class-fipop-store.php';
require_once FIPOP_DIR . 'includes/class-fipop-cf7.php';
require_once FIPOP_DIR . 'includes/class-fipop-i18n.php';
require_once FIPOP_DIR . 'includes/class-fipop-style.php';
require_once FIPOP_DIR . 'includes/class-fipop-help.php';
require_once FIPOP_DIR . 'includes/class-fipop-admin.php';
require_once FIPOP_DIR . 'includes/class-fipop-front.php';

add_action( 'plugins_loaded', array( 'Fipop_Help', 'maybe_upgrade' ) );
add_action( 'plugins_loaded', array( 'Fipop_Admin', 'boot' ) );
add_action( 'plugins_loaded', array( 'Fipop_Front', 'boot' ) );
add_action( 'deleted_post', array( 'Fipop_Store', 'on_deleted_post' ), 10, 2 );
