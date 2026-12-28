=== Multiple Form Instances Add-on for Gravity Forms ===
Contributors: nikunj8866
Donate link: https://paytm.business/link/15669/LL_14630339
Tags: gravity, form, multiple, gravity forms
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 1.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Run multiple instances of the same form on one page (with AJAX) without conflicts. An unofficial add-on for Gravity Forms.

== Description ==

Multiple Form Instances Add-on for Gravity Forms is used in conjunction with the awesome Gravity Forms plugin.

Usually, when you use multiple Gravity Forms with AJAX enabled on the same page, this causes issues with multiple form submission & error display, infinite loading and other issues.

This plugin addresses this issue, allowing multiple forms to be displayed on the same page without any issues.

== Installation ==

1. Install Multiple Form Instances Add-on for Gravity Forms either via the WordPress.org plugin directory, or by uploading the files to your server.
1. Activate the plugin.
1. That's it. You're ready to go!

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
* NEW: The first copy of a form keeps its original IDs, so custom CSS and other add-ons keep working. Only further copies get new IDs.
* NEW: Classes with the original IDs, such as .field_original_id_1_2, to style a field in every copy.
* NEW: A form setting to turn the plugin off for one form, and the gform_multiple_instances_enabled filter.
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

== Frequently Asked Questions ==

= Installation & Configuration =

This plugin does not need any customization.

Simply install and activate it, and it will do its magic with your Gravity Forms.

= How It Works =

In order for the magic to work, various occurences of the form ID are replaced with a random ID when rendering the form. This allows for multiple instances of the same form to be submitted without having the issue of submitting form B when submitting form A.

The first copy of a form on a page keeps its original ID. Only further copies get a random ID.

If a form has already been submitted, the submitted random ID will be preserved and used for the next submissions as well, otherwise a new unique ID is generated.

= How do I style a field in every copy of a form? =

Use the class with the original IDs instead of the HTML ID. For field 2 in form 1, use .field_original_id_1_2 instead of #field_1_2. For the whole form, use .gform_wrapper_original_id_1.

= Can I turn the plugin off for one form? =

Yes. Open the form's settings in Gravity Forms and switch on "Turn off multiple instances for this form". Developers can use the gform_multiple_instances_enabled filter, which receives $enabled (bool) and $form (array).

= Customization (actions & filters) =

The plugin uses the default gform_get_form_filter Gravity Forms filter for performing the replacement.

Additionally, the plugin offers the following actions & filters:

gform_multiple_instances_strings
$strings (array). An array of find => replace pairs. Occurences of "key" will be replaced with the corresponding "value".

$form_id (int). The original form id.

$random_id (int). The new, randomly generated form id.

This filter allows you to add strings that will be replaced. The form ID itself is replaced automatically. The keys are the original strings, and the corresponding values are the strings that keys will be replaced with.


