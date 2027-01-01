# Changelog

All notable changes to Capell Extension Cookbook are documented here.

## Unreleased

- The example page has the site's own header, footer and colours when Theme Foundation is in use.
- The coverage cards fit a phone: a long method name breaks, and its label goes below it.
- The example page lists the entries of the site at that address, speaks its language, is a whole page that works on a phone, and shows the render hook example. The setting switches the page on and off.
- Creating an enabled entry, as setup does, tells the example subscriber, which publishes the outbound event.
- The written recipes are the shipped source, and a test keeps them so. The menu group is Developer.
- The note in the page editor is shown only to people who may open the cookbook.
- The coverage page marks the summary statistic as not demonstrated. The cookbook shows a dashboard widget instead.
- Lists, clean-ups and links between tables find their rows through an index. Run the new migration.
- `php artisan route:cache` now keeps every admin screen on a site with the cookbook. Before, Pages, Users, Settings and others could answer "not found" afterwards. If you copied the cookbook, make the same change in your `AdminServiceProvider`: see "Which registrar?" in `docs/contribution-map.md`.
- The example manifest now declares its public output cacheable, with the reference guide and entry models as invalidation sources, so pages using the example asset go into the HTML cache. It now shows extension authors the cache-safe default.

## 1.0.0 - 2026-08-29

- Added the first-party public extension-contract reference package.
- Added idempotent lifecycle, Core surface, admin bridge, frontend, settings, metrics, health, and manifest examples.
