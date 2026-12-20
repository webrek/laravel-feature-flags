# Changelog

All notable changes to `webrek/laravel-feature-flags` are documented here. The
format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and the
project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed

- Disable the dashboard by default and require an authenticated user with the
  `manage-features` ability on every administrative route, including applications
  using an older published middleware configuration.
- Scope the feature manager and its resolution cache to the Laravel request/job
  lifecycle instead of retaining decisions in a worker singleton.
- Add regression coverage for dashboard authorization and lifecycle invalidation.

## [1.2.0] - 2026-06-16

### Added

- Laravel 13 support. The package now installs on Laravel 12 and 13 (PHP 8.2+).

## [1.1.0] - 2026-06-07

### Added

- A web dashboard to toggle features, adjust rollout, and create or delete flags
  at runtime. Server-rendered (no JS build, no CDN), CSRF-protected, with a
  configurable path and middleware under the `dashboard` config key.
- Publishable dashboard views (`--tag=feature-flags-views`).

## [1.0.0] - 2026-06-07

### Added

- Feature manager with `active()`, `inactive()`, `variant()` and a fluent
  `for($scope)` helper.
- Deterministic percentage rollouts and weighted A/B variants, stable per scope.
- Rule-based targeting constraints (`=`, `!=`, `in`, `not_in`, `>`, `>=`, `<`,
  `<=`, `contains`).
- Database and array stores, selectable via config.
- Default scope resolution from the authenticated user, plus the `FeatureScope`
  contract for custom scopes.
- `@feature` Blade directive, a `feature` route middleware and the `feature()`
  helper / `Features` facade.
- Artisan commands: `feature:list`, `feature:activate`, `feature:deactivate`,
  `feature:rollout`.
- Publishable migration for the database store.
