# RM Blocks

A collection of custom ACF Blocks I built for my portfolio site, [rusmiller.com](https://rusmiller.com/).

![Portfolio homepage in the WordPress editor with List View, the Hero preview, and the expanded ACF field editor](docs/images/block-editor.webp)

## From Flexible Content to blocks

Before Gutenberg matured, I built a modular page builder using ACF Flexible Content in my [Monotone Flex Theme](https://github.com/lancemonotone/monotone-flex-theme). Each layout had its own fields, PHP template, and assets. Editors could assemble a page without having to think about the underlying markup.

RM Blocks carries that same idea into the WordPress block editor. ACF Blocks let me define the editing interface with fields and render the front end in PHP, while taking advantage of the native block editing experience.

This time, the blocks live in a plugin rather than in the theme. The plugin owns the content structure and markup; the theme decides how it all looks.

## The blocks

| Block | Purpose |
| --- | --- |
| Hero | Page heading, introductory copy, and calls to action |
| About | Heading and rich text |
| Work | A selection of projects from the Project post type |
| Services | Services and their descriptions |
| Process | Steps in a working process |
| Creative | A section for creative pursuits |
| Contact | Contact information and an optional Contact Form 7 form |

![WordPress block inserter showing all seven blocks in the RM category alongside the portfolio homepage preview](docs/images/block-inserter.webp)

The plugin also includes the Project post type and its custom fields, reusable project card and gallery renderers, and an `[rm_button]` shortcode with TinyMCE and Quicktags controls.

## How it works

Each block lives in its own directory. For example:

```text
blocks/rm-hero/
  block.json
  fields.json
  template.php
  template-editor.php
  class.block.php
```

- `block.json` defines the block and its editor support.
- `fields.json` defines its ACF fields.
- `template.php` renders the block.
- `template-editor.php` is optional and allows a different editor preview.
- `class.block.php` is optional and provides a place for block-specific hooks.

The plugin discovers block directories automatically. A shared renderer selects the appropriate template, and a field group loader registers the associated ACF fields. Shared field groups and the Project post type are stored in `acf-json/`; the plugin routes saves for its own configurations there without changing other ACF save paths.

Adding another block follows the same directory convention. There's no central list of blocks to maintain for registration, and no npm build step required.

## Requirements and installation

- WordPress 6.5+ and PHP 8.0+.
- [Advanced Custom Fields Pro](https://www.advancedcustomfields.com/pro/) 6.6+ for ACF Blocks v3, repeaters, relationships, and galleries.
- [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) is optional for the Contact block.
- Easy Fancybox is optional for gallery lightboxes.

Place the plugin in `wp-content/plugins/rm-blocks/`, activate ACF Pro and RM Blocks, then look for the RM category in the block inserter.

If ACF Pro is deactivated, the blocks become unavailable until it is reactivated. Existing block content remains in the post.

## Deploy

Pushing `main` (or running the Deploy plugin workflow manually from `main`) runs validation and deploys the plugin to rusmiller.com using explicit FTPS with strict certificate verification. The workflow uses the `FTP_USERNAME` and `FTP_PASSWORD` GitHub Actions secrets. See the [deployment notes](docs/secure-deployment.md). Deploy the plugin through GitHub Actions rather than transferring files by hand.

## A note on styling

I built these blocks alongside my [RM Portfolio theme](https://github.com/lancemonotone/rm-portfolio). The theme provides the layout, typography, spacing, button styles, Work carousel behavior, and Fancybox integration. It also uses the plugin's project card and gallery renderers in its own templates.

The blocks can be registered with other block-enabled themes, but those themes will need to provide their own styling and any corresponding interactive behavior. I prefer to keep those presentation decisions in the theme rather than have the plugin impose a design.

## Regression checks

From the plugin directory:

```bash
php tests/reliability.php
php tests/reliability.php --without-acf
```

These standalone checks use lightweight WordPress and ACF stand-ins and do not require a database. They cover dependency handling, ACF configuration isolation, project visibility, template resolution, repeated block identifiers, empty repeaters, and shortcode markup transformations. They complement, rather than replace, testing in the WordPress editor and browser.

## License

RM Blocks is licensed under [GPL-2.0-or-later](LICENSE).
