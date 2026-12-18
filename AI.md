# WordPress Theme — Claude Code Context

  ## Overview

  A WordPress theme for a website that focuses on conscious living & transformation.
  
  ## Project identity
  - Theme name: light
  - WordPress minimum: 7.2
  - PHP minimum: 8.3

  ## Brand Colour Palette

  - Deep Violet #40235F Primary/Branding
  - Amethyst #76519B Buttons and Accents
  - Violet Flame #BA60D1  Highlights and Features
  - Soft Lavender #E8DDF4 Section Backgrounds
  - Warm Ivory #F8F6F2 Main Background
  - White #FFFFFF Navigation and Clean Space
  - Charcoal #333333 Main Text
  - Soft Gold (Accent) #C6A46B


  ## Before you generate anything

  Read the WordPress theme under root folder before writing any new code.
  If blocks exist, read one complete block (block.json + edit.js + render.php) before creating another.
  If patterns exist, read patterns/ before creating a new pattern.
  Match naming, class structure, and file organization to what already exists.

  
  ## JavaScript

  - No jQuery. Use native wp.* APIs or vanilla JS.
  - REST API for async operations. No new wp_ajax_ hooks.
  - ES modules only. No CommonJS require().
  - For interactive blocks: use the Interactivity API (wp-interactivity), not custom event listeners.

  ## Security — non-negotiable

  - Sanitize all input: `sanitize_text_field()`, `absint()`, `wp_kses_post()` — match the function to the data type.
  - Escape all output: `esc_html()`, `esc_url()`, `esc_attr()` — never echo raw.
  - Verify nonces on all form submissions and REST write handlers.
  - Check capabilities before any data write. Use the most specific capability available, not `edit_posts` as a catch-all.
  - `$wpdb->prepare()` on every direct query, no exceptions.

  ## What not to do

  - No deprecated functions. If unsure, check the WP changelog against the version minimum.
  - No hardcoded plugin version in `wp_enqueue_*`. Use the plugin constant.
  - No `extract()`. No short PHP tags.
  - Don't set `publicly_queryable => true` on a CPT unless it needs a public archive.
  - No WP_Query that fetches full post objects when only IDs or meta are needed.
  - No hooks inside class constructors. They go through the Loader.
  - No `update_option()` calls without checking current value first on large data.

  ## Standards

  - PHPCS with WordPress ruleset throughout.
  - All user-facing strings wrapped with the plugin text domain.
  - DocBlocks on all classes and public methods.

  ## Before you call a task done

  Scan the files you created or modified for:
  1. Deprecated functions for this WP version minimum
  2. Unescaped output
  3. Missing capability checks on write operations
  4. Nonces on every form and REST write endpoint
  5. Any `publicly_queryable` set incorrectly
  6. Strings missing internationalization
  7. Hooks registered outside the Loader