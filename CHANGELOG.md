# Changelog

All notable changes to this project are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project uses [Semantic Versioning](https://semver.org/).

## [1.0.3] - 2026-12-05

### Changed

- The file list for the File check is now `checksums.json` (JSON) instead of `checksums.md5`.
- Translation files are no longer included in the plugin ZIP file. WordPress.org delivers translations through translate.wordpress.org. The Hebrew translation stays in the repository as `languages/field-info-popup-for-contact-form-7-he_IL.po`.
- The language button and the Hebrew settings page are offered only when a Hebrew translation of the plugin is installed.
- readme.txt: "Tested up to" is now 7.2, the current WordPress version.

### Removed

- The Author URI header.

## [1.0.2] - 2026-12-05

### Changed

- The plugin is renamed to "Field Info Popup for Contact Form 7". The folder, the main file, the text domain and the translation files now use the slug `field-info-popup-for-contact-form-7`.
- The settings page address is now `options-general.php?page=field-info-popup-for-contact-form-7`.
- Option names, user meta and CSS classes keep the `fipop_` prefix, so saved popup texts and settings are kept.

## [1.0.1] - 2026-12-04

### Added

- Popup appearance box on the Settings tab: popup background color (WordPress color picker), CSS for the popup title and CSS for the popup text, with a live preview. The CSS is cleaned on save and on output: only declarations that WordPress allows in a `style` attribute are kept, inside the plugin's own popup selectors. Stored in the option `fipop_style`.
- "How it works" tab: an overview and eleven steps, each with a screenshot, in English and Hebrew (the screenshots follow the page language).
- Version record in the option `fipop_version`: the installed version, the version it was updated from, and the time of the update. It is written once after each install or update, including an update by ZIP upload.
- File check on the "How it works" tab: every ZIP file contains `checksums.md5`, and the plugin compares the MD5 of each installed file with it, listing changed, missing and extra files. The check is local and makes no external request.
- Author name and author URI in the plugin header.
- Hebrew guide `README.he.md`.

### Changed

- The settings page has two tabs, Settings and How it works. The language button keeps the current tab.
- Uninstall also removes `fipop_style` and `fipop_version`.

## [1.0.0] - 2026-12-04

### Added

- Settings page under Settings > Field Info Popup for Contact Form 7 that lists Contact Form 7 forms and their fields.
- Per-field checkbox, popup title and popup text (limited HTML: paragraphs, line breaks, bold, italic, lists, links).
- Round "i" icon inside the field label, right after its last word and kept on the same line with it, as an accessible button with a 24 by 28 pixel touch area. The field keeps its exact accessible name.
- Icon placement for labels with a `for` attribute, labels that wrap the field (the default Contact Form 7 template), labels without `for` right before the field, fieldset legends, short text titles above a group of checkboxes or radio buttons, and acceptance boxes. Works with block, flex and grid label styles.
- The heading that holds an icon (label, legend or text title) is a block as wide as its column, set by the stylesheet, so the icon has room on the heading line. Room for the icon is kept free at the end of every line of the heading text, so the icon never adds a line.
- Plain-text popup text: a blank line starts a new paragraph.
- Modal popup in plain JavaScript: focus trap, Escape to close, click outside to close, focus returns to the icon.
- Form builder that creates Contact Form 7 forms with any Contact Form 7 field type and a form language.
- English and Hebrew interface; per-user admin language switch; popup direction follows the form language.
- Line-wrap warning for administrators, on the page and on the settings page.
- Settings page safeguards: a warning before leaving with unsaved changes, notices inside the saved form box, refusal of a save based on an outdated page, a note for stored text of renamed or removed fields, and a stacked layout on small screens.
- English translation template (`.pot`) and Hebrew translation (`he_IL`).
- Data removal on uninstall.
