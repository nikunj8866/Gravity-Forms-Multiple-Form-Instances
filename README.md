# Multiple Form Instances Add-on for Gravity Forms

[![CI](https://github.com/nikunj8866/Gravity-Forms-Multiple-Form-Instances/actions/workflows/ci.yml/badge.svg)](https://github.com/nikunj8866/Gravity-Forms-Multiple-Form-Instances/actions/workflows/ci.yml)

Run the same Gravity Forms form more than once on a page, with AJAX, without conflicts. Published on [WordPress.org](https://wordpress.org/plugins/multiple-gf-form-on-single-page/).

User documentation and FAQ are in [readme.txt](readme.txt).

## How it works

The first copy of a form keeps its form ID, so a page with one copy works as it does without the plugin. Each further copy gets a random ID, used in place of the form ID in HTML IDs, classes and scripts. Field names, submitted values and visible text are never changed, so the server still sees the real form.

| Hook | What the plugin does |
|---|---|
| `gform_get_form_filter` | Rewrites the form markup and adds a hidden `gform_random_id` field that keeps the ID across submissions |
| `gform_get_form_confirmation_filter` | Rewrites the confirmation to match the form it replaces |
| `gform_footer_init_scripts_filter` | Repeats the footer scripts for every copy |
| `gform_ajax_submission_result` | Rewrites pages loaded by the `ajax` submission method |
| `gform_tabindex` | Turns off the numbered tab order, which made Tab jump between forms |
| `gform_form_settings_fields` | Adds the switch that turns the plugin off for one form |
| `init` | Restores the real form ID for uploads and `ajax` submissions |

Use the `gform_multiple_instances_strings` filter to replace more strings. Use `gform_multiple_instances_enabled` to turn the plugin off by code. Every copy has the classes `gform_wrapper_original_id_{form}` and `field_original_id_{form}_{field}` for styling.

## Development

```bash
composer install
composer lint        # security and PHP compatibility checks
composer test        # PHPUnit
composer package     # build build/multiple-gf-form-on-single-page.zip (uses .distignore)
```

## Project layout

| Path | Purpose |
|---|---|
| `gf-multiple-form-instances.php` | Plugin header and the form ID replacement |
| `includes/`, `css/`, `js/` | Dismissible admin notice for Broken Image Fallback |
| `.wordpress-org/` | WordPress.org icons, banner and screenshots (SVN `assets/`) |
| `bin/wporg-assets/` | Sources for the icon and banners |
| `tests/` | PHPUnit tests |

Only the files not listed in `.distignore` ship in the plugin zip.

## One-time setup

In the GitHub repository, under **Settings > Secrets and variables > Actions**:

1. Add the secrets `SVN_USERNAME` and `SVN_PASSWORD` (your WordPress.org SVN login).
2. Add the variable `WPORG_DEPLOY_ENABLED` with the value `true`. This turns on automatic readme and image updates.

## Releasing

1. Set the new version in two places:
   - `Version:` in `gf-multiple-form-instances.php`
   - `Stable tag:` in `readme.txt`
2. Add a changelog entry to `readme.txt`. If needed, update `Tested up to` there too.
3. Commit and push to `main`, and wait for CI to pass.
4. On GitHub, publish a release with a tag equal to the version, for example `1.4` (no `v`).

Publishing the release runs `.github/workflows/deploy.yml`, which checks that the versions match, deploys to WordPress.org SVN and attaches the zip to the release.

To change only the readme or images, push the change to `main`. `.github/workflows/wporg-assets.yml` updates the listing without a release.

Versions 1.0 to 1.3 were imported from WordPress.org. Don't publish GitHub releases for them.

## License

GPL-2.0-or-later. Gravity Forms is a trademark of Rocketgenius, Inc. This plugin is not affiliated with or endorsed by them.
