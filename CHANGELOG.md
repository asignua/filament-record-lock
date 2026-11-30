# Changelog

All notable changes to `asignua/filament-record-lock` are documented here.

## v1.2.1 - 2026-11-30

- UUID / ULID keys: verified end to end. The test suite now also runs with a UUID user model (`FILAMENT_RECORD_LOCK_TEST_USER_KEY=uuid`, an extra CI job); no code change was needed and existing installs need nothing. See "UUID / ULID keys" in the README.

## v1.2.0 - 2026-11-10

- Requires Filament ^5.11.2; no deprecated Filament API was in use, so no code changes.
- Laravel 13 deprecations: the workbench panel uses `PreventRequestForgery` (with a `VerifyCsrfToken` fallback for Laravel 12). Laravel 12 is still supported.

## v1.1.0 - 2026-11-03
- Optional real-time reaction (`realtime.enabled` / `RECORD_LOCK_REALTIME`, auto-on for reverb / pusher / ably): a private
  channel per record, a `RecordLockChanged` broadcast when a lock is released or taken over, and an Echo subscription
  in the lock notice (also for modal edits) that runs the existing heartbeat at once. The heartbeat is unchanged; disabled means no behaviour
  change. Optional own Echo bootstrap (`realtime.echo` = `plugin` / `filament` / `host`, `realtime.client`; same keys as
  filament-chat and filament-kanban), initialised once per page so it coexists with those plugins. See "Real-time (optional)" in the README.

## v1.0.0 - 2026-10-25
- Pessimistic record locking for Filament 5: `HasLocks` model trait, `UsesResourceLock` for Edit pages and
  `UsesSimpleResourceLock` for modal edits, a heartbeat that renews the lock, release on leave through
  `navigator.sendBeacon`, a blocking notice with "Back to list", "View read-only" and a gated "Unlock and edit".
- A save from a page that no longer holds the lock is refused; a record changed while the lock had lapsed is detected.
- `RecordLockColumn`, `ReleaseLockAction`, `ReleaseLocksBulkAction`, the read-only "Record locks" manager,
  the `RecordLockTakenOver` event, the `record-lock:prune` command (scheduled).
- Integer, UUID and ULID keys; configurable table and connection; translations in ten languages.
- Review fixes: lock state is `#[Locked]`; renewals no longer rely on affected-row counts (MySQL); string-key eager loading
  (PostgreSQL); own save no longer marks the page stale; all Edit-page actions are lock-guarded; heartbeat re-creates rows
  with the page token; manager closed on tenant panels without `scopeManagerQuery()`; atomic `takeOver()`; unknown
  morph types do not crash the manager; the poll element is pinned to the viewport.
- API-compatible with `kenepa/resource-lock` where it makes sense (see the migration section of the README).
