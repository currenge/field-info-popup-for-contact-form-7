# Field Info Popup for Contact Form 7: Frequently Asked Questions

This document answers questions about every part of Field Info Popup for Contact Form 7: the icons, the popups, the settings page, the form builder, languages, the line-wrap warning, stored data, security, accessibility, compatibility and troubleshooting. For a step-by-step guide with screenshots, see the [README](README.md).

## Use at your own risk

Field Info Popup for Contact Form 7 is free software, provided **"as is", without warranty of any kind**, either expressed or implied, including the implied warranties of merchantability and fitness for a particular purpose. **You use it at your own risk.** The authors and copyright holders are not liable for any damage or loss that results from using the plugin, including loss of data or a failure to work with other software. This follows sections 11 and 12 of the GNU General Public License version 2; the binding text is in the [LICENSE](LICENSE) file. This summary is not legal advice. Please test the plugin on a staging site first and keep current backups.

---

## Contents

1. [General](#general)
2. [Installation and requirements](#installation-and-requirements)
3. [The settings page](#the-settings-page)
4. [The icon](#the-icon)
5. [The popup](#the-popup)
6. [Popup text and allowed HTML](#popup-text-and-allowed-html)
7. [The form builder](#the-form-builder)
8. [Field types](#field-types)
9. [Languages and text direction](#languages-and-text-direction)
10. [The line-wrap warning](#the-line-wrap-warning)
11. [Data, deactivation and uninstall](#data-deactivation-and-uninstall)
12. [Security and privacy](#security-and-privacy)
13. [Accessibility](#accessibility)
14. [Compatibility](#compatibility)
15. [Troubleshooting](#troubleshooting)
16. [License, warranty and support](#license-warranty-and-support)

---

## General

### What does the plugin do?

It adds a small round blue "i" icon right after the label of the Contact Form 7 fields that you choose. When a visitor clicks or taps the icon, or presses Enter or Space while the icon has keyboard focus, a popup opens with a title and a short text that you wrote in the admin. You manage everything from one settings page.

### Who is it for?

It is for site owners who use Contact Form 7 and want to explain some fields without making the form longer, for example why a phone number is needed or what each option in a drop-down list means.

### Does it change my forms?

No. Existing forms are not changed. The icons are added to the form HTML when the page is shown, and they disappear as soon as you turn them off or deactivate the plugin. The only time the plugin writes to Contact Form 7 is when you create a new form with the form builder.

### Does it work with form plugins other than Contact Form 7?

No. It works only with Contact Form 7.

### Does it need jQuery or another library?

No. The popup is written in plain JavaScript and the plugin loads no third-party libraries.

---

## Installation and requirements

### What do I need?

WordPress 7.1 or later, PHP 8.3 or later, and Contact Form 7 installed and active.

### Why can't I activate the plugin?

The plugin declares Contact Form 7 as a required plugin. WordPress does not activate it until Contact Form 7 is installed and active. Install and activate Contact Form 7 first.

### What happens if I deactivate Contact Form 7 later?

The icons stop appearing, because there are no Contact Form 7 forms on the page. The settings page shows a message that Contact Form 7 is not active. Your popup texts are kept and come back when you activate Contact Form 7 again.

### Which PHP versions were tested?

The plugin was tested on PHP 8.3, 8.4, 8.5 and 8.6 with WordPress 7.1 and Contact Form 7 6.2. Other versions may work but were not tested.

### Who can use the settings page?

Only users who can manage site options (the `manage_options` capability, which administrators have). Creating a form also needs the Contact Form 7 capability to edit forms.

---

## The settings page

### Where is the settings page?

Under **Settings > Field Info Popup for Contact Form 7** in the WordPress admin.

### What is on the page?

From top to bottom: the page title, a language button, a short explanation, the "Use at your own risk" notice, one box for each Contact Form 7 form, and the form builder ("Create a new form").

### What does each form box show?

The form title, the form language, a link to edit the form in Contact Form 7, and a table with one row per field. Each row has the **Icon** checkbox, the field label with the field name and type, the **Popup title** and the **Popup text**. Each form box has its own **Save** button.

### Does saving one form box change other forms?

No. Each Save button saves only its own form.

### Why is a field missing from the list?

Fields that have no visible label are not listed: hidden fields, submit buttons, response messages, character counters, CAPTCHA and similar service fields. A field name that appears more than once in a form is listed once.

### I changed a form in Contact Form 7. Do I need to do anything?

Reload the settings page. The field list is read from the form every time the page opens. If you renamed or removed a field that had popup text, the form box shows a yellow note with the old field names. That text is not shown on the site, and it is removed the next time you save that form box. For a renamed field, check the new field name and write the popup again.

### Why was my save refused with "changed in another window"?

Someone saved the same form after you opened the settings page, in another browser window or from another administrator account. To protect their changes, your save is refused and nothing is changed. Reload the page and make your changes again.

### Why did I get "The form no longer exists"?

The form was deleted in Contact Form 7 after you opened the settings page. Nothing was saved, because there is no form to save to.

### Will I lose my changes if I leave the page?

If a form box has changes you have not saved, your browser asks you before you leave the page, switch the page language or save another form box. Each form box has its own Save button.

### Can I use the settings page on a phone?

Yes. On small screens each field is shown as a block, with the popup title and text boxes at full width.

### Why did I get the message that the form was too large to save?

PHP limits how many form inputs it accepts in one request (the `max_input_vars` setting). If a form box has so many fields that some inputs were cut off, the plugin does not save anything, so that it never saves half of your settings. Ask your host to raise `max_input_vars`, or split the form.

### Can I preview a popup on the settings page?

The **Popup appearance** box has a preview that shows the background color and the title and text CSS while you type. To see a real popup with your texts, open a page with the form.

### Is there a guide inside the plugin?

Yes. The **How it works** tab of the settings page explains every step with a screenshot, in English, or in Hebrew when the page is in Hebrew.

---

## The icon

### Where exactly is the icon placed?

Right after the last word of the label text, inside the label, so it stays on the same line even when your theme shows labels as blocks or as flex or grid boxes. The icon and the last word are kept together: if they do not fit at the end of a line, both move to the next line, so the icon never sits alone on a line. Clicking the label text still moves to the field, and clicking the icon only opens the popup.

The plugin looks for the label in this order:

1. A `<label>` whose `for` attribute points to the field.
2. A `<label>` that wraps the field. This is how the default Contact Form 7 template is written.
3. A `<label>` without a `for` attribute right before the field. The plugin links it to the field.
4. The `<legend>` of a `<fieldset>` around a group of checkboxes or radio buttons.
5. A short line of text (up to 150 characters) right before the field, after the last line break, for example a title above a group of radio buttons. The plugin uses it to name the field or the group for screen readers.
6. The label of a single checkbox item, for example an acceptance box.

If it finds none of these, it shows no icon for that field.

### Why is the label (or legend) as wide as the field below it?

So the icon always has room on the heading line. The heading that holds an icon (a label, a legend, or the line around a short text title) is made a block as wide as its column, which is the width of a full-width field below it. A legend is otherwise only as wide as its text, which on a phone can push the icon onto the next line. This is done by the plugin's stylesheet, with no measuring script. The line break that Contact Form 7 puts after a label is hidden, because the block already ends the line. If your theme places the label beside the field in a flex or grid row, the label keeps its place and fills its own cell. If the fieldset has a visible border, a full-width legend covers the top border line. Inside the heading, 28 pixels are kept free at the end of every line of text for the icon, so a long heading wraps a little earlier and the icon still stays right after its last word.

### Why does a field I checked have no icon?

A field gets an icon only when its **Icon** box is checked **and** its popup text is not empty. Also check that the field has a visible label in the Contact Form 7 form (see the previous question).

### Can I change the popup colors and fonts?

Yes. In the **Popup appearance** box on the Settings tab you can choose the popup background color and write CSS for the popup title and for the popup text, for example `color: #0a4b78; font-size: 20px`. The settings apply to every popup on the site. Write declarations only, without a selector or braces, and use color codes such as `#333333`: functions such as `rgb()` and `url()` are removed when you save.

### What does the icon look like? Can I change it?

It is a 16 pixel blue circle with a white "i", drawn as inline SVG, with a small gap from the label. You can override its look in your theme's CSS with the class `fipop-icon`. Changing the plugin files is not recommended, because updates replace them.

### Can I have more than one icon per field?

No. Each field has one icon and one popup.

### Does the icon submit the form?

No. The icon is a button of type `button`, so it never submits the form.

---

## The popup

### How does a visitor open and close the popup?

Open it by clicking or tapping the icon, or by pressing Enter or Space when the icon has focus. Close it with the **×** button, by clicking the dark area outside the popup, or by pressing Escape.

### What if I leave the popup title empty?

The popup uses the field label as its title.

### How long can the title be?

Up to 80 characters. Longer titles are cut when you save.

### How does the popup look on a phone?

It takes the width of the screen minus a 16 pixel margin on each side, up to a maximum width of 500 pixels, and it is centered. When the text is long, the popup scrolls.

### Is the popup the same as Fancybox?

No. The look and the behavior are modeled on a common lightbox style, but the code is new and does not use Fancybox or any other library.

### Does the popup animate?

It fades in briefly. When the visitor's system asks for reduced motion, it opens without animation.

---

## Popup text and allowed HTML

### Which HTML can I use in the popup text?

Paragraphs (`<p>`), line breaks (`<br>`), bold (`<strong>`), italic (`<em>`), bulleted and numbered lists (`<ul>`, `<ol>`, `<li>`) and links (`<a href="...">`).

### Which links are allowed?

Links that start with `https:`, `http:` or `mailto:`. Other links, such as `javascript:` or relative links, lose their address when you save.

### What happens to other HTML?

It is removed when you save, and it is filtered again when the popup is shown. Scripts and style blocks are removed together with their content. Attributes such as `onclick`, `style` or `class` are removed.

### Can I put an image or a video in the popup?

No. Images, videos, iframes and forms are not allowed.

### Can I use shortcodes in the popup text?

No. Shortcodes are shown as plain text.

### Can I write plain text without HTML?

Yes. A blank line between two pieces of text starts a new paragraph, and a single line break becomes a line break. You do not need to write `<p>` yourself.

---

## The form builder

### What is the form builder?

The "Create a new form" section at the bottom of the settings page. It creates a Contact Form 7 form for you from a simple list of fields, so you do not need to write Contact Form 7 form tags.

### What do I fill in?

A form title, a form language, and one row per field: the field type, the label, the Required checkbox and, for some types, the options.

### Which languages can I choose for a new form?

English, plus every language that is installed in your WordPress site. To add a language, install it under **Settings > General > Site Language** first.

### What does the form language change?

It is saved as the form's locale in Contact Form 7. It decides the language of the plugin texts in the form (such as the submit button text and the popup close button) and the direction of the popups.

### How many fields can a form have?

Up to 100 fields in the builder, and up to 100 options per field. The **Add field** button is turned off when the list has 100 rows.

### Is a submit button added?

Yes, when your list has no submit button, the plugin adds one at the end.

### Does the new form send email?

Yes. The plugin sets up the Contact Form 7 mail with a subject that includes the form title and a message body that lists every field by its label. If the form has an email field, it is used as the Reply-To address. You can change the mail settings in the Contact Form 7 editor.

### Can I edit a form from the plugin page?

No. Use the **Edit in Contact Form 7** link. The plugin page only manages icons and popups.

### Can I use special characters in labels, such as quotes or square brackets?

Yes. Labels are escaped before they are written into the form, so characters such as `<`, `"`, `[` and `]` are shown as text and cannot create extra form tags.

---

## Field types

### Which field types can the builder create?

Text, email, URL, phone, number, range, date, long text (textarea), drop-down list, checkboxes, radio buttons, acceptance, quiz, file upload, hidden and submit button.

### Which field types can show an icon?

Every field type that has a visible label, in any Contact Form 7 form, whether you created it with the builder or in Contact Form 7. Hidden fields, submit buttons and service fields (such as CAPTCHA) cannot.

### Where does the icon go for checkboxes and radio buttons?

After the title of the group: the `<legend>` of the `<fieldset>` that groups the options (forms created by the builder use this structure), a `<label>` right before the group, or a short line of text right before the group.

### How do I write quiz options?

One question per line, written as `question|answer`, for example `What is 2+3?|5`.

### Why is "Required" not available for some types?

Contact Form 7 has no required version of radio buttons, quiz, hidden fields or submit buttons, so the builder disables the Required checkbox for these types.

---

## Languages and text direction

### Which interface languages does the plugin have?

English (the default) and Hebrew. The Hebrew interface needs the Hebrew translation of the plugin. The plugin ZIP file has no translation files: WordPress downloads them from translate.wordpress.org for the languages installed on the site. Without a Hebrew translation, the page is in English and the language button is not shown.

### Which language does the settings page use?

Your WordPress admin language: Hebrew when it is Hebrew, English otherwise. The button at the top of the page switches the page between English and Hebrew for your user only. Other administrators are not affected.

### Why is the menu item always in English?

The menu item **Field Info Popup for Contact Form 7** is kept in English on purpose, so it is easy to find in every language.

### How does the popup choose its language and direction?

It uses, in this order: the language of the form in Contact Form 7, the nearest `lang` attribute around the form on the page, the page language, and the site language. Hebrew is shown right to left with Hebrew texts. Every other language is shown left to right with English texts.

### Is my popup text translated?

No. The plugin shows the text you wrote. Write the popup text in the language of the form. If you have the same form in two languages, create two forms and write the popups for each.

### Can I translate the plugin into another language?

Yes. After the plugin is published on WordPress.org, anyone can translate it on translate.wordpress.org, and WordPress delivers the approved translations to sites automatically. For your own site only, you can also use the `languages/field-info-popup-for-contact-form-7.pot` template with a tool such as Poedit and save the files as `field-info-popup-for-contact-form-7-xx_XX.po` and `.mo` in `wp-content/languages/plugins/`. The text domain is `field-info-popup-for-contact-form-7`. Note that the popup itself has built-in texts only in English and Hebrew.

---

## The line-wrap warning

### What is the line-wrap warning?

The plugin keeps 28 pixels free at the end of every line of a heading, and the icon sits there, so normally the icon never adds a line. If something on your site removes that space (for example a theme rule) and the icon then pushes the last word of a label onto a new line, the plugin detects this and tells you, so you can decide what to do.

### Who sees it?

Only logged-in users who can manage options. Visitors never see the outline, and their browsers never send reports.

### What do I see on the site?

A red dashed outline around the icon that caused the wrap. Hovering over it shows a short explanation.

### What do I see on the settings page?

A red warning next to the field, with the screen width at which the wrap happened.

### When is the check made?

When an administrator opens a page with the form, and again when the browser window is resized.

### How do I fix a wrap?

The cause can be a long label or the layout of your theme. You can shorten the label in the Contact Form 7 editor, adjust the theme, or uncheck the Icon box of that field. The plugin never hides or shortens labels by itself.

### How do I clear a warning?

Save the form box on the settings page. Saving clears the warnings of that form. If the wrap still happens, the warning comes back the next time an administrator views the form.

---

## Data, deactivation and uninstall

### What does the plugin store?

Four options that are not loaded on every page: `fipop_entries` (for each form and field, the icon setting, title and text), `fipop_wrap_reports` (the screen width of the last line-wrap report for each field), `fipop_style` (the popup appearance) and `fipop_version` (the installed version and the version it was updated from). It also stores each administrator's settings page language in the user meta key `fipop_admin_lang`.

### Does the plugin store visitor data?

No. It stores nothing about visitors and sets no cookies.

### What happens when I deactivate the plugin?

The icons disappear from the site. All settings are kept.

### What happens when I delete the plugin?

When you delete it from the Plugins page, its uninstall routine removes all four options and the user meta. On a multisite network, it does this for every site. Your Contact Form 7 forms, including forms created with the builder, are **not** deleted.

### How do I update the plugin by uploading a new ZIP file?

You do not need to delete the old version. Go to **Plugins > Add New Plugin > Upload Plugin**, choose the new ZIP file and click **Install Now**. WordPress shows the installed version and the uploaded version side by side. Click **Replace current with uploaded**. Your popup texts and settings are kept.

### How do I know that the installed files are complete and from the right version?

Open the **How it works** tab and look at the **File check** box at the bottom. It compares the MD5 checksum of every installed file with the list `checksums.json` that comes inside the ZIP file, and names any changed, missing or extra file. It also shows the installed version and the version it was updated from. The check runs on your server only.

### What happens when I delete a Contact Form 7 form?

The plugin removes the popup settings and warnings of that form.

### Can I back up or move my popup settings?

They are regular WordPress options, so any full database backup or migration tool that copies the options table includes them.

---

## Security and privacy

### Does the plugin contact external services?

No. It makes no external requests, loads no external files, and has no tracking, analytics or ads.

### How are admin actions protected?

Every action (save, create form, switch language, line-wrap report) checks the user's capability and a WordPress nonce. Creating a form also checks the Contact Form 7 capability. Form IDs must be whole numbers of an existing form, and field names must belong to that form.

### How is the popup text made safe?

It is filtered with an allowlist of tags and link protocols when it is saved and again when it is shown. Scripts and style blocks are removed, and link addresses that do not start with an allowed protocol are removed. The data that the page needs is passed to JavaScript as escaped JSON.

### Can a visitor change my settings?

No. Visitors and logged-in users without the needed capability are refused. This was tested with a subscriber account (also when it sent an administrator's nonce) and with requests that have no nonce.

### Is the plugin completely secure?

No one can prove that software is completely secure. The plugin follows WordPress security practices and was reviewed and tested against injection and access-control attacks, but problems may still exist. Keep WordPress, Contact Form 7, your theme and your plugins up to date. If you find a security problem, report it privately to the plugin author.

---

## Accessibility

### Is the icon accessible to keyboard users?

Yes. It is a real button. Tab reaches it, and Enter or Space opens the popup.

### What do screen readers announce?

The icon has a name such as "More information about Email" (in Hebrew when the form is Hebrew). The popup is announced as a dialog, with its title as its name.

### Where does keyboard focus go?

Into the popup when it opens. Tab and Shift+Tab stay inside the popup. When the popup closes, focus returns to the icon that opened it.

### Was it tested with a screen reader?

No. Keyboard behavior, focus and ARIA attributes were tested with automated browser tests, but not with a real screen reader. We cannot promise compliance with any accessibility standard.

---

## Compatibility

### Does it work with my theme?

It should work with any theme that shows Contact Form 7 forms normally. It was tested with the Twenty Twenty-Five, Twenty Twenty-Four and Twenty Twenty-Three themes, a simple classic theme, and test pages that copy common theme label styles (block, flex, grid and inline labels, two-column rows), in English and Hebrew, on screens from 320 to 1280 pixels wide. Themes with unusual label markup may still change where the icon appears.

### Does it work with page caching?

The icons are added in the browser from data in the page HTML, so cached pages show them. The line-wrap check needs a logged-in administrator, and most caching plugins do not serve cached pages to logged-in users. A full-page cache was simulated by saving a visitor's page as a static file: the icons and popups worked, and the copy held no administrator data. Real caching plugins were not tested.

### Does it work on multisite?

Each site has its own settings. Uninstall cleans every site. Multisite was not tested on a real network.

### Can I have several forms on one page?

Yes. Each form gets its own icons and popups.

### Does it work with forms loaded later by JavaScript?

The plugin adds icons when the page loads. Forms that are inserted into the page later by other scripts were not tested.

---

## Troubleshooting

### I saved, but no icon appears on the site.

1. Check that the Icon box is checked and the popup text is not empty.
2. Check that you are looking at the same form (compare the form title and ID).
3. Clear your page cache and browser cache.
4. Check that the field has a visible label in Contact Form 7.

### The icon appears, but nothing happens when I click it.

Another script on the page may have stopped with an error. Open the browser console and look for errors. Try switching to a default theme and turning off other plugins one at a time on a staging site.

### The popup is in the wrong direction or language.

Check the form language in Contact Form 7 (the form's locale). If the form has no language, the popup uses the nearest `lang` attribute on the page, then the site language.

### The settings page is in the wrong language.

Use the language button at the top of the settings page. Your choice is saved for your user. If there is no button, the Hebrew translation of the plugin is not installed yet; see "Which interface languages does the plugin have?".

### My popup text lost some HTML after saving.

Only the allowed tags and link protocols are kept. See [Popup text and allowed HTML](#popup-text-and-allowed-html).

### I see a red outline around an icon.

That is the line-wrap warning, which only administrators see. See [The line-wrap warning](#the-line-wrap-warning).

---

## License, warranty and support

### What is the license?

GNU General Public License version 2 or (at your option) any later version. See [LICENSE](LICENSE).

### Is there a warranty?

No. The plugin is provided "as is", without warranty of any kind, and you use it at your own risk. See [Use at your own risk](#use-at-your-own-risk) at the top of this document.

### Is support guaranteed?

No. Support, if offered, is given on a best-effort basis.

### Can I change the plugin and share my version?

Yes, under the terms of the GNU General Public License. Your version must keep the same license.
