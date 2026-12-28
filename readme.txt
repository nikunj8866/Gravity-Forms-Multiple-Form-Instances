=== Multiple Form Instances Add-on for Gravity Forms ===
Contributors: nikunj8866
Donate link: https://paytm.business/link/15669/LL_14630339
Tags: gravity forms, multiple forms, ajax form, conditional logic, form add-on
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Show the same Gravity Forms form more than once on a page. Every copy submits on its own, with AJAX and conditional logic.

== Description ==

Do you need the same Gravity Forms form twice on one page, for example in the content and again in a popup, sidebar or footer?

By default, both copies share the same HTML IDs. The second copy may stay hidden, submit the wrong form, show errors in the wrong place or keep loading forever.

**Multiple Form Instances Add-on for Gravity Forms** fixes this. It gives each extra copy its own IDs, so every copy works by itself. There is nothing to set up: activate it and add your form as many times as you need.

= What works in every copy =

* AJAX submission, validation errors and confirmation messages
* Conditional logic
* Multi-page forms, with the Next and Previous buttons
* Product totals and calculations
* Date pickers and file uploads, including multi-file uploads
* Fields filled in from the URL, the shortcode or a PHP filter
* The Tab key, which moves through one form at a time

= Made to stay out of the way =

* The first copy of a form keeps its original IDs, so your custom CSS keeps working.
* CSS classes with the original IDs let you style all copies at once.
* You can turn the plugin off for a single form in its settings.

Tested with Gravity Forms 2.10, 3.1 and 3.2. Gravity Forms is a paid plugin and must be installed separately.

This is an unofficial add-on. It is not affiliated with or endorsed by Gravity Forms or Rocketgenius, Inc.

== Installation ==

1. Install and activate Gravity Forms.
2. In WordPress, go to Plugins > Add New, search for "Multiple Form Instances Add-on for Gravity Forms", then install and activate it.
3. Add the same form to a page as many times as you need, with the Gravity Forms block or shortcode.

== Frequently Asked Questions ==

= How do I show the same Gravity Forms form twice on one page? =

Activate this plugin, then add the form's block or shortcode to the page twice. No settings are needed.

= Does it work with conditional logic? =

Yes, since version 1.4. In older versions, forms with conditional logic could stay hidden, so please update.

= Does it work with AJAX turned on? =

Yes. It works with AJAX on or off. With AJAX on, only the copy you submit changes and the others stay as they are.

= Can I use different forms on the same page? =

Yes. Different forms already have different IDs, so the plugin leaves them alone unless one of them appears more than once.

= How do I style a field in every copy of a form? =

Use the class with the original IDs instead of the HTML ID. For field 2 in form 1, use `.field_original_id_1_2` instead of `#field_1_2`. For the whole form, use `.gform_wrapper_original_id_1`.

= Can I turn the plugin off for one form? =

Yes. Open the form's settings in Gravity Forms and switch on "Turn off multiple instances for this form". Developers can use the `gform_multiple_instances_enabled` filter, which receives `$enabled` (bool) and `$form` (array).

= Does it work with Stripe, reCAPTCHA, Signature or other add-ons? =

These add-ons have not been tested with version 1.4. When a form appears once on a page, it keeps its original IDs, which avoids most conflicts. If you still see a problem, turn the plugin off for that form and tell us in the support forum.

= Are there any known limits? =

If a form has a rich text editor field, the editor may only load in the first copy.

= How does it work? =

The first copy of a form on a page keeps its form ID. Each further copy gets a random ID, which replaces the form ID in the HTML and scripts. Field names and submitted values don't change, so entries, notifications and feeds are saved under the original form.

= Can developers replace other strings in the form? =

Yes, with the `gform_multiple_instances_strings` filter. It runs for the copies that get a new ID, and receives:

* `$strings` (array): pairs of find => replace.
* `$form_id` (int): the original form ID.
* `$random_id` (int): the new ID for this copy.

== Screenshots ==

1. The same form twice on one page. Conditional logic works separately in each copy.
2. One copy is submitted while the other shows its own validation errors.
3. Turn the plugin off for a single form in its settings.

== Changelog ==

= 1.4 =
* FIX: Works with current Gravity Forms versions again (tested with 2.10, 3.1 and 3.2).
* FIX: Forms with conditional logic no longer stay hidden.
* FIX: Forms can be submitted again after a validation error, and every copy on the page can be submitted.
* FIX: The Previous button works in multi-page forms.
* FIX: Totals, calculations, date pickers and multi-file uploads work in every copy of a form.
* FIX: The gform_multiple_instances_strings filter now receives $form_id and $random_id, as documented.
* FIX: The Tab key no longer jumps between forms.
* FIX: Uploaded files can be removed after a validation error in every copy.
* NEW: The first copy of a form keeps its original IDs, so custom CSS keeps working and conflicts with other add-ons are less likely. Only further copies get new IDs.
* NEW: Classes with the original IDs, such as .field_original_id_1_2, to style a field in every copy.
* NEW: A form setting to turn the plugin off for one form, and the gform_multiple_instances_enabled filter.
* TWEAK: Requires PHP 7.4 or later.
* TWEAK: Tested with WP 7.2.

= 1.3 =
* TWEAK: Tested with the WP 7.1.

= 1.2 =
* TWEAK: Added Broken Image Fallback plugin promotion notice.

= 1.1 =
* TWEAK: Performed a full code review to meet WordPress.org coding standards.
* TWEAK: Updated plugin description and readme for clarity and compliance with WordPress.org guidelines.
* Compliance: Changed plugin display name to "Multiple Form Instances Add-on for Gravity Forms" to remove trademark from the beginning.

= 1.0 =
Initial version.

== Upgrade Notice ==

= 1.4 =
Fixes hidden conditional logic forms, repeat submissions, multi-page forms and uploads with current Gravity Forms versions. Needs PHP 7.4 or later.
