# Multiple Form Instances Add-on for Gravity Forms

[![CI](https://github.com/nikunj8866/Gravity-Forms-Multiple-Form-Instances/actions/workflows/ci.yml/badge.svg)](https://github.com/nikunj8866/Gravity-Forms-Multiple-Form-Instances/actions/workflows/ci.yml)

Run the same Gravity Forms form more than once on a page, with AJAX, without conflicts. Published on [WordPress.org](https://wordpress.org/plugins/multiple-gf-form-on-single-page/).

User documentation and FAQ are in [readme.txt](readme.txt).

## How it works

The plugin hooks `gform_get_form_filter` and replaces the form ID in the form's HTML IDs and scripts with a random ID, so each copy is unique. A hidden `gform_random_id` field keeps that ID across submissions. Use the `gform_multiple_instances_strings` filter to change the list of replacements.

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
| `.wordpress-org/` | WordPress.org icons and banner (SVN `assets/`) |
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
2. Add a changelog entry to `readme.txt`. If needed, update `Tested up to` in both files.
3. Commit and push to `main`, and wait for CI to pass.
4. On GitHub, publish a release with a tag equal to the version, for example `1.4` (no `v`).

Publishing the release runs `.github/workflows/deploy.yml`, which checks that the versions match, deploys to WordPress.org SVN and attaches the zip to the release.

To change only the readme or images, push the change to `main`. `.github/workflows/wporg-assets.yml` updates the listing without a release.

Versions 1.0 to 1.3 were imported from WordPress.org. Don't publish GitHub releases for them.

## License

GPL-2.0-or-later. Gravity Forms is a trademark of Rocketgenius, Inc. This plugin is not affiliated with or endorsed by them.
