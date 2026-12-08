# Changelog

All notable changes to this project will be documented in this file.

## [1.1.0] - 2026-12-08

### Added
- Analytics page in wp-admin. Paste the site's Rybbit private dashboard link
  (Rybbit: Site settings > Dashboard Embed) on the new Dashboard tab and an
  "Analytics" item appears at Dashboard > Analytics, where the Plausible
  plugin put its stats, framing that site's read-only Rybbit dashboard. Administrators, Editors and Website Owners see
  it (`edit_pages`, filter `weave_rybbit_analytics_dashboard_capability`); the
  plugin settings stay admin-only. No API key is stored on the site. Only
  https links on app.rybbit.io (or the configured instance) with a
  /{site}/{key}/ path are accepted. It opens on the last 30 days by default.
- On sites running the Weave Dashboard, Website Owners see it too: the owner
  menu keeps Dashboard's submenu.
- Phone and email click events. Rybbit's outbound link tracking compares
  hostnames, so tel: and mailto: links were never recorded. Clicks now send a
  `phone_click` (with `number`) or `email_click` (with `email`) custom event.
  On by default, Options tab.
- `weave_rybbit_analytics_should_track` filter.

### Changed
- The tracking script URL now carries `?siteId=`, which Rybbit reads before
  `data-site-id`. Script optimisers that rebuild tags and drop data
  attributes no longer break tracking.
- The script tag carries `data-no-optimize`, `data-no-defer` and
  `data-cfasync="false"`. LiteSpeed Cache's "combine external and inline JS"
  was folding the Rybbit script into its bundle, which stopped all tracking
  on canterburyrugbyleague.co.nz without an error.

## [1.0.2] - 2026-08-21

### Fixed
- The GitHub updater wrote its `no_update` entry only when one did not already
  exist. WordPress core populates `no_update` for every plugin it checked,
  including plugins it does not host, and a core entry carries none of our
  metadata, so core's entry always won. The plugin icon and version metadata
  therefore vanished from the Plugins screen whenever the plugin was already up
  to date, and only appeared while an update was pending. The entry is now
  always written. Same fix applied across the Weave and HumanKind plugins.

## [1.0.1] - 2026-02-19

### Added
- Settings link on the Plugins page for quick access to plugin settings.

## [1.0.0] - 2026-02-17

### Added
- Rybbit Analytics tracking script output with configurable Site ID and instance URL.
- Nginx reverse proxy mode for ad blocker bypass.
- Administrator and logged-in user exclusions.
- Configurable script loading strategy (async/defer).
- Gravity Forms event tracking (AJAX and non-AJAX submissions).
- React settings page with @wordpress/components (four tabs).
- GitHub updater for self-hosted automatic updates.
- GitHub Actions release workflow.
- WordPress Playground blueprint for testing.
- Companion Nginx proxy configuration documentation.
