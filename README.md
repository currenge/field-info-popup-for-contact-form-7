# Field Info Popup for Contact Form 7

Field Info Popup for Contact Form 7 is a free WordPress plugin that adds a small round "i" icon next to the labels of Contact Form 7 fields. When a visitor clicks or taps the icon, a popup opens with a short explanation that you write in the WordPress admin. You decide which fields get an icon, and you write the title and the text of each popup on one settings page.

![The icons next to the field labels of a form](docs/screenshots/05-icons-on-form.png)

A Hebrew version of the step-by-step guide is in [README.he.md](README.he.md).

## Use at your own risk

Field Info Popup for Contact Form 7 is free software, and we are happy to share it with you. Please read this section before you install it.

The plugin is provided **"as is", without warranty of any kind**, either expressed or implied, including, but not limited to, the implied warranties of merchantability and fitness for a particular purpose. **You use it at your own risk.** The entire risk as to the quality and performance of the plugin is with you. In no event will the authors, the copyright holders or anyone who modifies or redistributes the plugin be liable to you for damages of any kind, including loss of data, lost business, or a failure of the plugin to work with other software, even if they were told that such damages could happen.

This wording follows sections 11 and 12 ("NO WARRANTY") of the GNU General Public License version 2, which is the license of this plugin. The full, binding text is in the [LICENSE](LICENSE) file. This summary is not legal advice. If you need legal certainty for your situation, ask a lawyer.

In practice, this means:

- Test the plugin on a staging copy of your site before you use it on a live site.
- Keep a current backup of your site files and your database.
- Check your forms after every update of WordPress, Contact Form 7, your theme or this plugin.

The same notice appears on the plugin settings page, in `readme.txt`, in the [FAQ](FAQ.md) and in the header of the main plugin file.

## Requirements

| Item | Version |
| --- | --- |
| WordPress | 7.1 or later |
| PHP | 8.3 or later |
| Contact Form 7 | Must be installed and active |

The plugin declares Contact Form 7 as a required plugin, so WordPress will not let you activate Field Info Popup for Contact Form 7 until Contact Form 7 is active.

## What the plugin does

The plugin has one settings page, under **Settings > Field Info Popup for Contact Form 7**. That page lists every Contact Form 7 form on your site, and under each form it lists the fields of that form. Next to each field there is a checkbox. When you check a field and write a popup title and a popup text, the plugin shows a blue "i" icon right after the label of that field on your site. When a visitor activates the icon, the popup opens and shows your title and text.

The same page also has a form builder. You can use it to create a new Contact Form 7 form without writing Contact Form 7 code: you choose the field types, write the labels, and choose the language of the form. The new form is saved in Contact Form 7 like any other form, and you can edit it later in the Contact Form 7 editor.

The plugin does not change how Contact Form 7 sends email or stores messages. It only adds the icons and the popups.

## Installation

1. Install and activate **Contact Form 7** from **Plugins > Add New**.
2. Install Field Info Popup for Contact Form 7. You can upload the ZIP file from **Plugins > Add New > Upload Plugin**, or copy the `field-info-popup-for-contact-form-7` folder into `wp-content/plugins/` on your server.
3. Activate **Field Info Popup for Contact Form 7** on the **Plugins** page.
4. Open **Settings > Field Info Popup for Contact Form 7**.

![The Field Info Popup for Contact Form 7 item in the Settings menu](docs/screenshots/01-settings-menu.png)

Only users who can manage site options (administrators, with the `manage_options` capability) can see and use the settings page.

## How to use it

### Step 1: Open the settings page

Go to **Settings > Field Info Popup for Contact Form 7**. The page has two tabs: **Settings** and **How it works**. On the Settings tab, at the top you see a short explanation, the "Use at your own risk" notice and a language button. Below them there is one box for each Contact Form 7 form, then the **Popup appearance** box, and at the bottom the form builder.

![The settings page with its notice and the list of forms](docs/screenshots/00-admin-overview.png)

### Step 2 (optional): Create a new form

If you already have Contact Form 7 forms, you can skip this step. To create a new form, scroll to **Create a new form** at the bottom of the page.

1. Write a **Form title**. Visitors do not see the title; it helps you find the form in the admin.
2. Choose the **Form language**. The list shows the languages that are installed on your WordPress site. The language decides the direction of the popups (right to left for Hebrew, left to right for English) and the language of the texts that the plugin adds, such as the submit button.
3. For each field, choose a **Field type**, write a **Label**, and check **Required** if the visitor must fill it in.
4. For a drop-down list, checkboxes, radio buttons or a quiz, write the **Options**, one per line. For a quiz, write each option as `question|answer`.
5. Click **Add field** to add more fields, or **Remove** to delete a row.
6. Click **Create form**.

![The form builder with several field types](docs/screenshots/02-create-form.png)

If the list has no submit button, the plugin adds one for you. You can create up to 100 fields in one form from the builder; the **Add field** button is turned off when the list is full. To change the form later, use the **Edit in Contact Form 7** link in the form box. The plugin page does not edit forms; it only manages icons and popups.

### Step 3: Choose the fields and write the popups

Find the box of your form. Each row shows the field label, the field name and the field type.

1. Check the **Icon** box of each field that needs an explanation.
2. Write a short **Popup title**, up to 80 characters. When the title is empty, the popup uses the field label.
3. Write the **Popup text**. Plain text is fine: a blank line starts a new paragraph, and a single line break stays a line break. You can also use paragraphs (`<p>`), line breaks (`<br>`), bold (`<strong>`), italic (`<em>`), lists (`<ul>`, `<ol>`, `<li>`) and links (`<a href="...">`). Links may start with `https:`, `http:` or `mailto:`. Any other HTML, such as scripts, styles, images or event attributes, is removed when you save.
4. Click **Save**.

![Choosing fields and writing the popup title and text](docs/screenshots/03-choose-fields.png)

After you save, a green message inside the same form box confirms the change. If you try to leave the page while another box has changes you have not saved, your browser asks you first.

Each form box is saved on its own. If someone else saved the same form, in another window or from another account, after you opened the page, your save is refused with a message, so that their changes are not lost. Reload the page and make your changes again.

![The confirmation message after saving](docs/screenshots/04-saved.png)

On a phone or any screen narrower than 782 pixels, each field is shown as a block, with the popup title and popup text one under the other.

![The settings page on a phone-sized screen](docs/screenshots/14-admin-phone.png)

A field gets an icon only when its box is checked **and** its popup text is not empty. Fields that cannot have a visible label, such as hidden fields and submit buttons, are not listed.

### Step 4: Check the result on your site

Open a page that contains the form. Each field you chose now has a blue "i" icon right after its label text, on the same line, even when your theme shows labels as separate blocks.

![The icons on the form](docs/screenshots/05-icons-on-form.png)

Click an icon to open its popup. The popup shows your title and text over a dark background.

![A popup with a paragraph and a link](docs/screenshots/06-popup-english.png)

The popup can also show a list.

![A popup with a bulleted list](docs/screenshots/07-popup-list.png)

To close the popup, click the **×** button, click the dark area outside the popup, or press **Escape**.

### Step 5: Set the popup appearance

The **Popup appearance** box on the Settings tab changes the look of every popup on the site:

- **Popup background color**: choose a color with the color picker, or type a color code such as `#e7f3fb`. Leave it empty for the default light yellow (`#fffbcc`).
- **CSS for the popup title** and **CSS for the popup text**: write CSS declarations, separated by semicolons, for example `color: #0a4b78; font-size: 20px; font-weight: 700`. Do not write a selector or braces.

The preview under the boxes shows the result while you type, before you save. Click **Save appearance** to apply it.

![The Popup appearance box with its preview](docs/screenshots/15-appearance.png)

When you save, the plugin keeps only declarations that WordPress allows in a `style` attribute. It removes selectors, braces, comments, quotes, tags, `@` rules, functions such as `rgb()` and `url()`, and anything longer than 2,000 characters per box. Use color codes such as `#333333` instead of `rgb()`.

### Hebrew and other right-to-left forms

When the form language is Hebrew, the popup is shown right to left, and the close button and the icon labels are in Hebrew.

![A Hebrew popup, right to left](docs/screenshots/08-popup-hebrew.png)

The popup also works on small screens.

![A Hebrew popup on a phone-sized screen](docs/screenshots/09-popup-mobile.png)

### The line-wrap warning

The label, legend or title that holds an icon is made as wide as its column (the width of a full-width field below it), so the icon has room on the heading line. A space of 28 pixels is kept free at the end of every line of the heading text, and the icon sits in that space, right after the last word. So the icon never pushes the text onto an extra line and never sits alone on a line. A long heading simply wraps a little earlier.

The warning below is a safety net: it appears only if something on your site removes that space, for example a theme rule, and the icon then pushes the last word onto a new line. The plugin does not hide or shorten your labels by itself; it tells you, and you decide.

When you are logged in as an administrator and you view a page with the form, the plugin checks each icon. When an icon adds a line to a label, the plugin draws a red dashed outline around that icon on the page. Visitors never see this outline.

![Icons with a red dashed outline on a narrow column](docs/screenshots/10-wrap-on-page.png)

The plugin also saves a short note, and the settings page shows a warning next to that field, with the screen width at which the wrap happened. The cause can be a long label or the layout of your theme. You decide what to do: shorten the label in Contact Form 7, adjust the theme, or turn off the icon for that field. The warning is cleared the next time you save the form box.

![The warning next to a field on the settings page](docs/screenshots/11-wrap-warning.png)

### The language of the settings page

The settings page follows the language of your WordPress admin: it is in Hebrew when your admin language is Hebrew, and in English otherwise. A button at the top of the page switches the page between English and Hebrew for your user only. Other administrators keep their own choice. The Hebrew page and the button need the Hebrew translation of the plugin (see [Languages and translations](#languages-and-translations)); without it the page is in English and the button is not shown. The name of the menu item, **Field Info Popup for Contact Form 7**, always stays in English.

![The language button](docs/screenshots/13-language-button.png)

![The settings page in Hebrew, right to left](docs/screenshots/12-admin-hebrew.png)

## The "How it works" tab

The settings page has two tabs: **Settings** and **How it works**. The **How it works** tab explains the plugin step by step, with a screenshot for each step. It is in English, or in Hebrew when you switch the page to Hebrew, and the screenshots follow the page language. At the bottom of the tab there is the **File check** box (see [Checking the plugin files (MD5)](#checking-the-plugin-files-md5)).

![The How it works tab](docs/screenshots/16-how-it-works-tab.png)

## Updating to a new version

You do not need to delete or deactivate the old version first, and your popup texts and settings are kept.

**From WordPress.org** (after the plugin is published there): update it from **Dashboard > Updates** or from the **Plugins** page, like any other plugin.

**By uploading a ZIP file**:

1. Go to **Plugins > Add New Plugin** and click **Upload Plugin**.
2. Choose the new `field-info-popup-for-contact-form-7.zip` file and click **Install Now**.
3. WordPress sees that the plugin is already installed and shows the current version and the uploaded version side by side.
4. Click **Replace current with uploaded**.

![WordPress compares the installed version with the uploaded version](docs/screenshots/17-update-upload.png)

**Moving from version 1.0.1 (old folder `field-info-popup`)**: version 1.0.2 has a new name and a new folder, so WordPress installs it as a separate plugin instead of replacing the old one.

1. Upload and install `field-info-popup-for-contact-form-7.zip` as described above.
2. On the **Plugins** page, deactivate the old **Field Info Popup** and then activate **Field Info Popup for Contact Form 7**. Your popup texts and settings are kept, because both versions use the same stored options.
3. Remove the old folder `wp-content/plugins/field-info-popup` with a file manager or FTP. Do not click **Delete** on the old plugin in the **Plugins** page: deleting runs its uninstall step, which also removes the saved settings that the new version uses.

The plugin records the installed version (option `fipop_version`). After an update, the **File check** box shows the version you updated from, and the date.

## Checking the plugin files (MD5)

Every ZIP file of the plugin contains a file named `checksums.json`. It lists the MD5 checksum of every other file of that version.

The **File check** box at the bottom of the **How it works** tab reads this list and compares it with the files installed on your server. It shows:

- the installed version, and the version it was updated from;
- a green message when every file matches the list;
- otherwise, the names of files that were changed, files that are missing, and extra files that are not part of this version, such as a file left over from an older version.

If a file does not match, upload the complete ZIP file again and choose **Replace current with uploaded**. The check runs on your own server only. It sends nothing out.

![The File check box: all files match](docs/screenshots/18-file-check.png)

To check a ZIP file **before** you upload it, compare its MD5 checksum with the value published with the release (the file `MD5SUMS.txt` of the release package):

- Windows (PowerShell): `Get-FileHash field-info-popup-for-contact-form-7.zip -Algorithm MD5`
- macOS: `md5 field-info-popup-for-contact-form-7.zip`
- Linux: `md5sum field-info-popup-for-contact-form-7.zip`

## Accessibility

- The icon is a real `<button>` element. It can be reached with the Tab key and activated with Enter or Space.
- Each icon has an accessible name such as "More information about Email", so screen reader users know which field it explains.
- The popup is a modal dialog (`role="dialog"`, `aria-modal="true"`) with its title as the accessible name.
- When the popup opens, keyboard focus moves into it and stays inside it until it closes.
- Escape closes the popup, and focus returns to the icon that opened it.
- The close button has a text label ("Close", or "סגירה" in Hebrew).
- When the visitor's system asks for reduced motion, the popup opens without animation.

These points were tested with automated browser tests. They were not tested with a real screen reader, so we cannot promise full compliance with any accessibility standard.

## Languages and translations

The plugin uses the text domain `field-info-popup-for-contact-form-7`. The `languages` folder contains:

- `field-info-popup-for-contact-form-7.pot`: the English template for new translations.
- `field-info-popup-for-contact-form-7-he_IL.po`: the Hebrew translation, kept in this repository for translators. It is not part of the plugin ZIP file.

Translation files are not included in the plugin ZIP file. When the plugin is installed from WordPress.org, WordPress downloads its translations from [translate.wordpress.org](https://translate.wordpress.org/) for the languages installed on the site. The Hebrew interface and the language button appear only when WordPress has Hebrew installed and a Hebrew translation of the plugin is installed (in `wp-content/languages/plugins/`, or as a `.mo` file in the plugin's `languages` folder).

Without a translation, the popup of a Hebrew form is still shown right to left, with English button labels.

The popup chooses its language in this order: the language you chose for the form in Contact Form 7, then the nearest `lang` attribute around the form on the page, then the page language, then the site language. Hebrew is shown right to left; every other language is shown with the English plugin texts, left to right.

## What the plugin stores

| Where | Name | What it holds |
| --- | --- | --- |
| Option (not autoloaded) | `fipop_entries` | For each form and field: whether the icon is on, the popup title and the popup text. |
| Option (not autoloaded) | `fipop_wrap_reports` | For each form and field: the screen width of the last line-wrap report. |
| Option (not autoloaded) | `fipop_style` | The popup appearance: background color, title CSS and text CSS. |
| Option (not autoloaded) | `fipop_version` | The installed version, the version it was updated from, and the time of the update. |
| User meta | `fipop_admin_lang` | The settings page language that each administrator chose. |

When you delete a Contact Form 7 form, the plugin removes its settings for that form. When you **delete** the plugin from the Plugins page (not only deactivate it), it removes all four options and the user meta on every site of the network. The forms themselves belong to Contact Form 7 and are **not** deleted.

## Security and privacy

- The plugin makes no requests to external services and loads no external files. It has no tracking, no analytics and no advertising.
- Every admin action checks the user's capability and a WordPress nonce. Creating a form also requires the Contact Form 7 capability to edit forms.
- The popup text is filtered with an allowlist of tags and link protocols when you save it and again when it is shown.
- The line-wrap check runs only in the browser of a logged-in administrator, and it sends only a form ID, a field name and a screen width to your own site.
- All data that the plugin prints is escaped.
- The popup appearance CSS is cleaned when it is saved and again when it is printed: only declarations that WordPress allows in a `style` attribute are kept, and the plugin prints them only inside its own popup selectors.

No software can be proven free of security problems. If you find a security issue, please report it privately to the plugin author instead of opening a public issue.

## Files

```
field-info-popup-for-contact-form-7/
├── field-info-popup-for-contact-form-7.php        Main plugin file
├── uninstall.php               Removes the plugin data on delete
├── includes/
│   ├── class-fipop-store.php   Settings storage and HTML filtering
│   ├── class-fipop-cf7.php     Contact Form 7 forms, fields and form builder
│   ├── class-fipop-i18n.php    Languages and directions
│   ├── class-fipop-style.php   Popup appearance settings
│   ├── class-fipop-help.php    "How it works" tab, version record and file check
│   ├── class-fipop-admin.php   Settings page and admin actions
│   └── class-fipop-front.php   Icons and popups on the site
├── assets/
│   ├── css/                    Admin and front-end styles
│   ├── js/                     Admin builder and front-end popup (plain JavaScript)
│   └── help/                   Screenshots of the "How it works" tab (en and he)
├── languages/                  Translation template and Hebrew translation
├── checksums.json              MD5 list of every file, added when the ZIP file is built
├── readme.txt                  WordPress.org readme
├── LICENSE                     GNU General Public License version 2
└── CHANGELOG.md                Version history
```

## Frequently asked questions

See [FAQ.md](FAQ.md) for detailed answers about every part of the plugin.

## License

Field Info Popup for Contact Form 7 is licensed under the GNU General Public License, version 2 or (at your option) any later version. See [LICENSE](LICENSE). The plugin is provided "as is", without warranty of any kind; see [Use at your own risk](#use-at-your-own-risk).
