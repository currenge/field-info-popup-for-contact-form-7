=== Field Info Popup for Contact Form 7 ===
Contributors: ziegel
Tags: forms, tooltip, popup, accessibility, help text
Requires at least: 7.1
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a small "i" icon next to Contact Form 7 field labels. The icon opens an accessible popup with help text you write in the admin.

== Description ==

Field Info Popup for Contact Form 7 adds a small round "i" icon next to the label of the Contact Form 7 fields you choose. When a visitor clicks or taps the icon, or presses Enter or Space on it, a popup opens with the title and text you wrote.

Features:

* Settings page under Settings > Field Info Popup for Contact Form 7 lists every Contact Form 7 form with its fields. Check the box next to a field, then write the popup title and text.
* Create new Contact Form 7 forms from the plugin page, with any Contact Form 7 field type, and choose the form language from the languages installed in your site.
* The popup text may contain paragraphs, line breaks, bold, italic, lists and links. Everything else is removed.
* Accessible: the icon is a real button with a descriptive label, the popup is a modal dialog, keyboard focus stays inside it, Escape closes it, and focus returns to the icon.
* English interface, and Hebrew when the Hebrew translation of the plugin is installed. The admin page follows your WordPress admin language (Hebrew when it is Hebrew, English otherwise), and a button switches it for your user only. The popup follows the language of the form: right to left for Hebrew, left to right for English.
* Popup appearance: choose the popup background color and add CSS for the popup title and the popup text, with a live preview.
* "How it works" tab: a step-by-step guide with a screenshot for each step, in English and Hebrew.
* File check: compares every installed file with the MD5 list that comes inside the ZIP file, and shows the installed version and the version it was updated from.
* Line-wrap warning: when an administrator views a form and an icon pushes the last word of a label onto a new line, the icon is outlined on the page and the settings page shows a warning next to that field.
* No external services, no tracking, no library dependencies. The popup is plain JavaScript.

Forms are edited in the Contact Form 7 editor. The plugin page only manages the icons and their popups.

= Use at your own risk =

This plugin is free software, provided "as is", without warranty of any kind, either expressed or implied, including the implied warranties of merchantability and fitness for a particular purpose. You use it at your own risk. The authors and copyright holders are not liable for any damage or loss that results from using it, including loss of data or a failure to work with other software. This follows sections 11 and 12 of the GNU General Public License version 2, which is the binding text. This summary is not legal advice. Please test the plugin on a staging site first and keep current backups.

== Installation ==

1. Install and activate Contact Form 7.
2. Upload the `field-info-popup-for-contact-form-7` folder to `/wp-content/plugins/`, or install the ZIP from Plugins > Add New > Upload Plugin.
3. Activate the plugin.
4. Go to Settings > Field Info Popup for Contact Form 7, check the fields that need an icon, write the popup text and save.

To update by uploading a new ZIP file, you do not need to delete the old version: upload it from Plugins > Add New Plugin > Upload Plugin and click "Replace current with uploaded". Your settings are kept.

== Frequently Asked Questions ==

= Does it work without Contact Form 7? =

No. Contact Form 7 must be active. The plugin declares it as a required plugin.

= Where is the icon placed? =

Right after the last word of the field label, on the same line. The icon and the last word are kept together, so the icon never sits alone on a line. For a group of checkboxes or radio buttons, it goes after the group title: the legend of a fieldset, a label, or a short line of text right before the group.

= What happens to my data when I delete the plugin? =

The popup texts, the line-wrap warnings and the language choice of each user are deleted. Forms created in Contact Form 7 are kept.

= Which fields can have an icon? =

Every field with a visible label. Hidden fields, submit buttons and service fields such as CAPTCHA are not listed.

= Why does a checked field have no icon? =

A field gets an icon only when its box is checked and its popup text is not empty, and only when the field has a visible label.

= Which HTML can I use in the popup text? =

Paragraphs, line breaks, bold, italic, lists and links that start with https:, http: or mailto:. Everything else is removed when you save, and the text is filtered again when it is shown. Plain text works too: a blank line starts a new paragraph.

= Which language does the popup use? =

The language of the form in Contact Form 7, then the nearest lang attribute on the page, then the site language. Hebrew is shown right to left with Hebrew texts; other languages are shown left to right with English texts. Your popup text itself is shown as you wrote it.

= What is the red dashed outline around an icon? =

Only administrators see it. It means that the label and the icon did not fit on one line at that screen width. The settings page shows the same warning next to the field. The cause can be a long label or the theme layout; you can shorten the label in Contact Form 7, adjust the theme, or turn off the icon for that field.

= Is the popup accessible? =

The icon is a real button with a descriptive label, the popup is a modal dialog, focus stays inside it, Escape closes it, and focus returns to the icon. This was tested with automated browser tests, not with a real screen reader.

= Is there a warranty? =

No. The plugin is provided "as is" and you use it at your own risk. See "Use at your own risk" in the description.

= Can I change the popup colors and fonts? =

Yes. In the Popup appearance box, choose the background color and write CSS declarations for the popup title and text, such as `color: #0a4b78; font-size: 20px`. Only declarations that WordPress allows in a style attribute are kept.

= How do I check that the installed files are complete? =

The File check box on the "How it works" tab compares the MD5 checksum of every installed file with the list `checksums.json` inside the ZIP file, and names any changed, missing or extra file. The check runs on your server only.

= Does the plugin send data anywhere? =

No. The only request the plugin makes is a line-wrap report from the browser of a logged-in administrator to your own site.

== Screenshots ==

1. Settings page: check the fields that need an icon and write the popup title and text.
2. The blue "i" icons next to the field labels on the site.
3. A popup with a paragraph and a link.
4. A Hebrew popup, right to left.
5. The form builder: create a Contact Form 7 form with any field type and a form language.
6. The line-wrap warning next to a field on the settings page.
7. The Popup appearance box with its preview.
8. The "How it works" tab with its step-by-step guide.

== Changelog ==

= 1.0.3 =
* Changed: the File check reads checksums.json.
* Changed: translation files are delivered by translate.wordpress.org; the language button appears when a Hebrew translation is installed.
* Changed: Tested up to WordPress 7.2.
* Removed: the Author URI header.

= 1.0.2 =
* Changed: the plugin is renamed to Field Info Popup for Contact Form 7, with the slug and text domain field-info-popup-for-contact-form-7. Saved settings are kept.

= 1.0.1 =
* Added: popup appearance settings (background color, title CSS, text CSS) with a live preview.
* Added: "How it works" tab with a step-by-step guide and screenshots in English and Hebrew.
* Added: version record and MD5 file check against checksums.md5.
* Added: author name in the plugin header.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.0.3 =
Changes to the file check and to how translations are delivered. Your settings are kept.

= 1.0.2 =
New plugin name and folder. If you installed 1.0.1 by hand under the old folder name, deactivate it before you activate this version, and remove the old folder by file manager or FTP: deleting it from the Plugins page would also delete the saved settings.

= 1.0.1 =
Adds popup appearance settings, a "How it works" guide and a file check. Your settings are kept. You can update by uploading the ZIP file and choosing "Replace current with uploaded".

= 1.0.0 =
First release.
