# Changelog

Changes of the yuf skeleton, newest first. A new project copies the skeleton once and is not upgraded from it: follow
yuf's [UPGRADE.md](https://github.com/Actra-AG/yuf/blob/main/UPGRADE.md) in existing projects instead. Older
versions: see the Git tags.

## v1.22.0 (2026-12-23)

- Requires PHP 8.6, `actra/yuf` ^13.0 and `actra/coding-standard` ^2.8. DDEV must be 1.25.6 or newer.
- The route `/auto/` sets `requiresView: false`: since yuf v13, a page without view class is a 404 by default. Use it
  only for routes whose content files are all public.

## v1.21.0 (2026-12-12)

- Requires `actra/yuf` ^12.1.1. `.env.example.php` shows the optional key `csp` (`reportOnly` locally or on stage,
  `off` only with `debug`).

## v1.20.1 (2026-12-10)

- `setup.sh` rejects apostrophes in the copyright holder: they broke the PHP string in `.php-cs-fixer.dist.php`.

## v1.20.0 (2026-12-10)

- Requires `actra/yuf` ^12.0 and `actra/coding-standard` ^2.7. Both routes set `requiresLogin: false`;
  `public/index.php` and `docs/views.md` show `requiresLogin: true` with `publicFileTitles:` for login areas, the
  `__Host-` session cookie and `LoginTarget::remote(rateLimiter:)`.
- The test helper uses the project directory as base directory: sub-templates from the template data must lie below
  it.

## v1.19.0 (2026-11-30)

- Requires `actra/yuf` ^9.0 (`SessionSettings(sameSiteMode:)` replaces `isSameSiteStrict:`, form posts from other
  sites are refused unless the route sets `acceptsCrossSitePost: true`; the skeleton uses neither).
- New error doc `app/error_docs/continue.html`: the "Continue" page for links from other sites to routes with
  `requiresStrictContext`. `public/index.php` shows in a comment how a project with login turns on
  `SameSiteModeEnum::LAX_WITH_STRICT_COMPANION`.

## v1.18.10 (2026-11-26)

- Requires `actra/yuf` ^8.22 (`allowedDomains` accepts `*.example.ch` and a `HostPolicy`, required
  `DbSettings(timeZone:)`, response headers of a view, cURL requests pinned to checked IP addresses). The test helper
  passes `allowedDomains` as `HostPatterns`.
- Requires `actra/coding-standard` ^2.6 (deployment targets and live sync of `vendor/bin/deploy`; no action needed).

## v1.18.9 (2026-11-08)

- Requires `actra/yuf` ^8.17 (required `Clock` arguments, shared login checks at every request,
  `HtmlSanitizer::isAllowedUrl()`; the skeleton uses none of the changed classes).
- Requires `actra/coding-standard` ^2.4: the Composer scripts print no progress output.

## v1.18.8 (2026-11-08)

- Requires `actra/yuf` ^8.14.1 (v8.13.0 and v8.14.0 are withdrawn; French and Italian texts of forms, tables and
  login results).
- Requires `actra/coding-standard` ^2.3 (rules for AI assistants and public repositories; no action needed).

## v1.18.7 (2026-11-08)

- `setup.sh` sets `'debug' => true` in `.env.php` of the new DDEV project (error details, changed templates without
  clearing the cache). `.env.example.php` keeps `false` for production.

## v1.18.6 (2026-11-08)

- `setup.sh` refuses to run inside a DDEV project.
- Requires `actra/yuf` ^8.13 (login page on another host with a server-side hand-over, shared login, test helpers
  for views). `docs/views.md` shows `LoginTarget::remote(url:, loginHandOver:, handOverPath:)`.
- Requires `actra/coding-standard` ^2.2 (no named variadic arguments of PHP built-ins).

## v1.18.5 (2026-11-08)

- Requires `actra/yuf` ^8.11 (typed login target `LoginTarget`, login page on another host, HTML body and attachments
  of received mails). `docs/views.md` shows `withLoginTarget()` instead of `withLoginPath()`.
- Requires `actra/coding-standard` ^2.1 (`UPDATE` and `DELETE` only by primary or unique key).
- `AGENTS.md` of new projects is shorter: no rules that the coding standard, `composer.json` or `README.md` already
  state; new `TODO:` for the frontend review.

## v1.18.4 (2026-10-31)

- Requires `actra/yuf` ^8.7.1 (routes with the language of the request, `SentMailListener`, new `App` shortcuts) and
  `actra/coding-standard` ^2.0 (named arguments in the order of the parameters).
- `.php-cs-fixer.dist.php` declares the type of the header helper, as the template of the coding standard.

## v1.18.3 (2026-10-29)

- GitHub release for every version tag, with the section of this file as release notes. New projects are unchanged.

## v1.18.2 (2026-10-29)

- Requires `actra/yuf` ^8.4.0 (new IMAP mailbox reader `actra\yuf\mailbox`, no changes in the skeleton).
