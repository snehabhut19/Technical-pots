# University of Aberdeen — Homepage (from Figma)

## What's inside
```
university-homepage/
├── index.html          Full homepage markup
├── css/style.css        All styling (colors, layout, responsive rules)
├── js/script.js         Mobile menu toggle + hero dot state
├── assets/images/       Placeholder images — SWAP THESE for your real Figma exports
└── README.md
```

## Before you go live
The images are grey/navy placeholder blocks labeled with their purpose
(e.g. "HERO SKYLINE IMAGE", "STUDENT 1"). Export the real images from
Figma (right-click layer → Export → PNG/JPG @2x) and replace the files
in `assets/images/` **using the exact same filenames** — everything
will update automatically since the CSS/HTML already reference them.

Also replace `logo.svg`, `logo-white.svg`, and `emblem.svg` with your
real logo exports (or just swap the `<img>` src in `index.html` to your
logo's URL from the WordPress media library).

## Colors used (matched from your design)
| Token | Hex | Used for |
|---|---|---|
| `--navy-900` | `#111c2e` | Header, footer, dark backgrounds |
| `--navy-700` | `#082b3f` | Cards on light backgrounds |
| `--yellow` | `#f5c94c` | Buttons, headings on dark sections |
| `--grey-bg` | `#d7e1e3` | Light section backgrounds |

## Adding this to your WordPress theme
You have a few options depending on your setup:

**Option A — Page Builder (Elementor / Divi / etc.)**
Use an "HTML" or "Code" block/widget on your homepage, paste the
contents of the `<body>` from `index.html` into it, then paste the
CSS into your theme's **Additional CSS** (Appearance → Customize →
Additional CSS) or the page builder's custom CSS box.

**Option B — Custom `front-page.php` / `home.php`**
1. Copy `css/style.css` into your theme, e.g. `your-theme/css/homepage.css`
2. Enqueue it in `functions.php`:
   ```php
   function enqueue_homepage_styles() {
       if ( is_front_page() ) {
           wp_enqueue_style( 'homepage-style', get_template_directory_uri() . '/css/homepage.css' );
           wp_enqueue_script( 'homepage-script', get_template_directory_uri() . '/js/homepage.js', [], null, true );
       }
   }
   add_action( 'wp_enqueue_scripts', 'enqueue_homepage_styles' );
   ```
3. Paste the `<body>` content from `index.html` into `front-page.php`
   (keep your theme's `get_header()` / `get_footer()` calls if you
   want to reuse your existing WP header/footer instead of the ones
   here — otherwise remove them from `front-page.php` and use this
   file's header/footer as-is).
4. Upload real images to the Media Library and swap the `assets/images/...`
   paths for the Media Library URLs (or `<?php echo get_theme_file_uri('assets/images/...'); ?>`
   if you keep the images inside your theme folder).

**Option C — Full custom theme replacement**
Rename `index.html` → `front-page.php`, wrap it with WordPress's
templating (`<?php get_header(); ?>` / `<?php get_footer(); ?>`), and
convert the nav menu to `wp_nav_menu()` so it's editable from
Appearance → Menus.

## Notes
- The hero currently has one slide with visual next/prev arrows and
  dots. If you need an actual multi-slide carousel, wire in a
  lightweight slider library (e.g. Swiper.js) — happy to build that
  out if you confirm you have multiple hero slides.
- The "play" button on the Discover Aberdeen Mumbai video is a static
  placeholder — hook it up to a YouTube/Vimeo embed or lightbox when
  you have the real video URL.
- Fully responsive down to mobile (hamburger menu under 720px).
