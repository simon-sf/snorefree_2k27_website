# SF_2k27

WordPress block theme for the Snore Free App website (snorefree.com).

## Requirements

- A current WordPress release with block-theme support (`theme.json` v3)
- PHP with WordPress's supported version for that release

## Structure

| Path | Purpose |
|---|---|
| `templates/` | Block templates |
| `parts/` | Header and footer template parts |
| `patterns/` | Registered block patterns |
| `blocks/icon-card/` | Custom Icon Card block |
| `inc/` | Theme helpers and the icon registry |
| `assets/` | CSS, JS, images, and fonts |
| `theme.json` | Design tokens and global styles |
| `functions.php` | Theme setup, asset loading, and registrations |

## Development and deployment

This theme is developed against a local WordPress installation. Theme asset
URLs use `get_template_directory_uri()`, so they follow the site URL.

Content, Site Editor templates, and global styles live in the WordPress
database. When moving the database between environments, run a
serialized-safe URL replacement (for example WP-CLI `search-replace`) for the
old and new site URLs. Do not use a plain SQL `UPDATE` on serialized data.

## Status

This is an export of the current block-theme work. Some exported pattern
content still contains local development URLs and placeholder assets; these
must be replaced before production use.
