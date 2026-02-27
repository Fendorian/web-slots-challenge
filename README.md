# Slots Pages - WordPress Plugin

Slots Pages is a modular WordPress plugin designed to manage and display slot content across multiple websites in a scalable and SEO-friendly way.

It provides:
- A custom post type for Slots
- Structured meta fields (rating, provider, RTP, wager limits)
- A dynamic Slots Grid block
- A dynamic Slot Detail block
- Styling and markup extensibility hooks

## Installation

1. Download or clone the repository.
2. Place the `slots-pages` folder inside `wp-content/plugins/`.
3. Activate the plugin in `WP Admin -> Plugins -> Slots Pages -> Activate`.
4. Ensure Advanced Custom Fields (ACF) is installed and activated.

## Slot Management

The plugin registers a Custom Post Type:
- `slot`

Slot fields (via ACF local fields) include:
- Title
- Description
- Featured Image
- Star Rating (1-5)
- Provider Name
- RTP (Return to Player, numeric)
- Minimum Wager
- Maximum Wager

Meta keys:
- `wrsp_star_rating`
- `wrsp_provider_name`
- `wrsp_rtp`
- `wrsp_min_wager`
- `wrsp_max_wager`

Notes:
- ACF fields are registered in code. They appear on the Slot edit screen, but are read-only in ACF admin UI.
- Data is sanitized and validated on save.

## Slots Grid Block

Block name:
- `Slots Grid`

Block attributes:
- Limit (1-50)
- Sorting modes: Recent (last updated) and Random

Usage:
1. Create a new Page.
2. Click the `+` inserter and add the `Slots Grid` block.
3. Configure the limit and sorting in the block settings sidebar.
4. Publish.

The block is server-side rendered for SEO and performance.

## Slot Detail Block

Block name:
- `Slot Detail`

Displays:
- Rating
- Provider
- RTP
- Minimum Wager
- Maximum Wager

Usage:
- Add the block inside a Slot post, or rely on auto-append (default).

Auto-append:
- By default, the plugin appends Slot Detail on single Slot pages.
- Disable it with:

```php
add_filter( 'wrsp_auto_append_slot_detail', '__return_false' );
```

## Styling and Extensibility

Disable default styles:

```php
add_filter( 'wrsp_enqueue_styles', '__return_false' );
```

Override slot card markup:

```php
add_filter( 'wrsp_slot_card_markup', function ( $html, $slot_id ) {
	// Modify HTML here.
	return $html;
}, 10, 2 );
```

Override grid wrapper markup:

```php
add_filter( 'wrsp_slots_grid_wrapper_markup', function ( $html, $attributes ) {
	return $html;
}, 10, 2 );
```

Override slot detail data:

```php
add_filter( 'wrsp_slot_detail_data', function ( $data, $slot_id ) {
	$data['provider'] = strtoupper( $data['provider'] );
	return $data;
}, 10, 2 );
```

Override slot detail markup:

```php
add_filter( 'wrsp_slot_detail_markup', function ( $html, $slot_id, $data ) {
	return $html;
}, 10, 3 );
```

## How To Set Up A Slot Grid Page

1. Create a new Page (e.g. "Slots").
2. Add the `Slots Grid` block.
3. Configure limit and sorting.
4. Publish the page and visit it on the frontend.

## Testing Checklist

1. Create a Slot with a featured image and ACF fields.
2. Open the Slot on the frontend and confirm the Slot Detail section appears.
3. Create a Page with the Slots Grid block and confirm cards render.
4. Disable styles via `wrsp_enqueue_styles` and verify CSS is not loaded.

## Bonus Proposal: Sync Across 150 Sites

Recommended approach:
- Use a central "master" WordPress site as the authoritative source of Slot data.
- Expose Slot data via a custom REST endpoint (versioned).
- Each satellite site pulls updates on schedule using Action Scheduler or WP-Cron.
- Store remote IDs and version hashes to support delta updates and conflict safety.

Pros:
- Clear single source of truth.
- Easy rollout to many sites.
- Supports per-site presentation with local themes/filters.

Cons:
- Requires sync monitoring and retry logic.
- Needs caching and rate limiting at scale.

Alternative:
- WordPress Multisite with shared DB and per-site themes.
- Pros: one dataset, no sync.
- Cons: heavier operations, hosting complexity, less isolation.

## Bonus Proposal: AI Content Workflow

Suggested workflow:
- Use a central content pipeline that generates draft updates per site.
- Include site-specific context in prompts (tone, region, keywords, brand rules).
- Run automatic similarity checks (embeddings) to avoid near-duplicate content.
- Gate all AI changes through human review in an editorial queue.

This balances automation with quality control and prevents duplicate content across sites.

## Requirements

- WordPress 6+
- PHP 8+
- Advanced Custom Fields (for admin UI)

## Architecture Overview

```
includes/
  post-types/
  meta/
  blocks/
assets/
```

Key principles:
- Separation of concerns
- Server-side rendering
- Extensible markup via filters
- Minimal frontend output

## License

Private challenge submission.
