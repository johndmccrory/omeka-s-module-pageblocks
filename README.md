# Page Blocks: Omeka S module

This module adds additional modular, customizable page elements. It was built to be used in conjunction with [Multilingual](https://github.com/ivyrze/omeka-s-theme-multilingual), but you can, with varying levels of success, use it alongside other themes.

The currently available page blocks are:

* Jumbotron search
* Image banner
* Call to action
* Team members
* List of topics
* Accordion group
* Media + single column
* Two column HTML
* Three column HTML

There are also resource page blocks available:

* Smart embeds

## Installation

Use the zipped releases provided on GitHub for a standard install.

You may also clone the git repository and rename the folder to `PageBlocks`.

## Enhanced Image Banner Block

The theme supports an extended version of the **Page Blocks**
module's Image Banner block, integrating responsive images and
flexible layouts with Omeka S's native block template functionality.

The implementation replaces manually coded HTML banners with reusable,
configurable page blocks, while retaining the theme's existing
Foundation grid, responsive breakpoints and SCSS styling.

### Features

- Four independently selectable image assets.
- Responsive image delivery using the HTML `<picture>` element.
- Support for device-specific image cropping.
- Alternative text, with fallback to the asset's existing alt text.
- H1 page heading and optional subheading.
- Introductory text supporting multiple paragraphs.
- Image captions and attribution.
- Multiple selectable block templates.
- Backward compatibility with the original Image Banner layout
  and tint functionality.

### Available Block Templates

| Template | Description |
| --- | --- |
| Default | Original Page Blocks Image Banner layout, retained for backward compatibility. |
| Full-width image with text overlay | Full-width image with a translucent heading panel and caption beneath. |
| Split image and text | Responsive image and text layout with introductory paragraphs and image attribution. |
| Left-aligned gradient banner | Full-width image with left-aligned white text over a responsive dark gradient. |

Templates can be selected through the block's **Layout** settings
in the Omeka S page editor.

### Responsive Images

Four image assets can be supplied for different viewport widths:

| Image variant | Suggested image width | Viewport width |
| --- | --- | --- |
| Mobile | 600px | Up to 600px |
| Tablet | 1200px | 601–1024px |
| Small desktop | 1600px | 1025–1460px |
| Large desktop | 2000px | Above 1460px |

The smaller image variants are optional. Where an image has not
been supplied, the shared responsive image partial provides
fallback behaviour.

Images are managed through Omeka S's native asset selector,
removing the need to manually upload images to specific
directories or hard-code file paths.

### Split Image and Text Layout

The split layout uses Foundation's responsive grid to adjust
the relative proportions of the image and text:

- Mobile and tablet: vertically stacked image and text.
- Large screens: 7:5 image-to-text column ratio.
- Extra-large screens: 8:4 image-to-text column ratio.

Introductory text is entered as plain text. Paragraphs should
be separated by a blank line and are automatically converted
into HTML paragraph elements.

### Left-aligned Gradient Layout

The gradient layout uses a CSS-generated overlay to improve
the legibility of text displayed directly over the image.

The gradient adapts to the viewport:

- Mobile and tablet: bottom-to-top gradient.
- Large screens: left-to-right gradient.

The original image remains unmodified.

### File Structure

The implementation uses the following theme files:

```text
view/
└── common/
    ├── block-template/
    │   ├── image-banner-overlay.phtml
    │   ├── image-banner-split.phtml
    │   └── image-banner-gradient.phtml
    └── partial/
        └── responsive-banner-image.phtml

asset/
└── scss/
    └── blocks/
        ├── _image-banner.scss
        └── _page-blocks-image-banner.scss

config/
└── theme.ini
```

### Block Template Registration

The templates are registered in `config/theme.ini`:

```ini
block_templates.image-banner.image-banner-overlay = "Full-width image with text overlay"
block_templates.image-banner.image-banner-split = "Split image and text"
block_templates.image-banner.image-banner-gradient = "Left-aligned gradient banner"
```

### Dependencies

- Omeka S 4.1 or later.
- Modified Page Blocks module.
- Foundation Sites.

The modified Page Blocks module extends the original Image
Banner block through `TemplateableBlockLayoutInterface`,
additional image asset selectors, alternative text, caption
and introductory text fields.

The original Page Blocks module is available at:

[Page Blocks – GitHub](https://github.com/arepr/omeka-s-module-pageblocks)

### Backward Compatibility

The original Image Banner block identifier, default template
and tint functionality are retained to preserve compatibility
with existing exhibition pages.

Existing manually coded HTML banners remain supported through
the shared SCSS rules.

### Design Principles

The implementation maintains a separation between content
management, HTML structure and visual presentation:

- **Module:** content management, asset selection and data storage.
- **Block templates:** HTML structure and layout.
- **Shared partials:** reusable responsive image rendering.
- **SCSS:** visual presentation and responsive behaviour.

Additional banner layouts can be introduced through theme-level
block templates without requiring further modifications to
the Page Blocks module.

---

## License

This module uses a GPLv3 license.