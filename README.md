# RM Blocks

RM Blocks provides the Hero, About, Services, Work, Process, Creative and Contact blocks for the portfolio site. It also provides the Project post type and fields, project cards, gallery markup and the `rm_button` shortcode.

## Requirements

- WordPress 6.5 or later and PHP 8.0 or later.
- ACF Pro 6.6 or later for ACF Blocks v3, repeaters, relationships and galleries. If Pro is inactive, RM blocks are unavailable until it is reactivated. Saved block content stays in the post.
- Contact Form 7 is optional and supplies the form selected in the Contact block.
- Easy Fancybox is optional and supplies the lightbox used by the gallery links.

The plugin owns block registration, fields and markup. The `rm-portfolio` theme provides the layout, typography, spacing, buttons, Work carousel behavior and Fancybox styling and configuration. The theme also uses the plugin's card and gallery renderers in its archive and page templates.

ACF loads shared settings from `acf-json/`. RM-owned configuration saves are routed there by key. Built-in block field groups come from their `blocks/*/fields.json` files unless ACF already loaded that key.

## Regression checks

Run `php tests/reliability.php` and `php tests/reliability.php --without-acf` from the plugin directory. The checks use stand-ins for WordPress and ACF and run without a database.
