# Changelog

## [1.3.2](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.3.1...v1.3.2) (2026-12-28)


### Bug Fixes

* split subtitles between words in Chinese, Japanese, Thai, Lao, Khmer, Burmese and Tibetan, and caption slow speech to its end ([5a0b3fe](https://github.com/Hushscript/hushscript-sdk-php/commit/5a0b3fede0a51ce493ee769fb100de30d9c7671d))
* text output joins two Chinese or Japanese utterances of one speaker without a space


### Miscellaneous Chores

* promote develop to main ([4e73c5b](https://github.com/Hushscript/hushscript-sdk-php/commit/4e73c5bab4f81c6c7aa2cd39ad9e56f3f1c79ba3))

## [1.3.1](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.3.0...v1.3.1) (2026-12-21)


### Bug Fixes

* **deps:** bump guzzlehttp/guzzle to 8.8.1, guzzlehttp/psr7 to 3.7.0 and james-heinrich/getid3 to 1.9.29 ([8011177](https://github.com/Hushscript/hushscript-sdk-php/commit/80111778123ec4f31eeb0bf4f6ea11d66cd21637))


### Miscellaneous Chores

* install PEAR in the dev image from a pinned pearweb_phars commit; pear.php.net serves an empty installer
* **ci:** allow docker hub's s3 blob host in the egress policy ([9e9d151](https://github.com/Hushscript/hushscript-sdk-php/commit/9e9d151292c898d02d1ddc8d0fe32f0e4ceb1fe9))
* **ci:** pin just 1.59.0, the newest install-action ships prebuilt ([1ef861e](https://github.com/Hushscript/hushscript-sdk-php/commit/1ef861ea687ae98862784c4e2871a8375f213d45))
* **deps:** refresh dev dependencies, actions and image pins ([985d76a](https://github.com/Hushscript/hushscript-sdk-php/commit/985d76a8d25c1f8ba4638d356cb2b92fb1f28d77))

## [1.3.0](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.2.2...v1.3.0) (2026-12-01)


### Features

* require PHP 8.4 or later (was 8.2) and support PHP 8.6; CI tests 8.4, 8.5 and 8.6 ([9f7e853](https://github.com/Hushscript/hushscript-sdk-php/commit/9f7e8533f400421192346edc78925b7dd2fcc238))

### Bug Fixes

* a media path containing a NUL byte is treated as unreadable on PHP 8.6 too, instead of `stat()` throwing a `ValueError` ([9f7e853](https://github.com/Hushscript/hushscript-sdk-php/commit/9f7e8533f400421192346edc78925b7dd2fcc238))

## [1.2.2](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.2.1...v1.2.2) (2026-11-30)


### Miscellaneous Chores

* **deps:** refresh to latest 2026-11-30 ([167bae4](https://github.com/Hushscript/hushscript-sdk-php/commit/167bae4e413b263cce757d5367798a97c4253fe1))
* promote develop to main ([74a6f71](https://github.com/Hushscript/hushscript-sdk-php/commit/74a6f7105ab467b6259675a444e10c7a6b91bf2c))

## [1.2.1](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.2.0...v1.2.1) (2026-11-27)


### Bug Fixes

* sync the spec with the backend: org summary drops is_owner and owner_user_id (never sent) and adds matter_code_policy, rebill_rate_cents_per_hour and letterhead; upload mode is standard or private; six more upload options; rotate always returns expires_at ([c244c89](https://github.com/Hushscript/hushscript-sdk-php/commit/c244c894bdbe8fc7667ca0055bf8985a34f8f58f))


### Miscellaneous Chores

* promote develop to main ([d8c2be5](https://github.com/Hushscript/hushscript-sdk-php/commit/d8c2be5f6320c9c49b4604c7f99b036b98ec93ea))

## [1.2.0](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.1.3...v1.2.0) (2026-11-27)

### Features

* add the `vet_mode` (Veterinary mode, beta; en, en_au, en_uk, en_us, es, fr, de, de_ch; refused with `medical_mode` and in private mode) and `keep_disfluencies` (free, default off) transcription options, both echoed in the job options summary; the medical language list is synced.

### Bug Fixes

* `translate_to` no longer forces speaker detection on: `speakers: false` is sent as given, translations or not.
* `translate_to` takes up to 15 distinct targets (trimmed, lowercased); more raises `PreflightError` (`invalid_option`) before any request.
* the bundled API spec is regenerated from the current backend and synced with production: `translation_targets` no longer declares `maxItems` (the backend counts the 15-target cap after dedup, as the SDK preflight already does).
* the conformance suite is pinned to the released `v1.1.0` tag.

### Documentation

* README links point at the live pricing page and the SDK section of the developers page; the old `/pricing` and `/sdks` URLs redirect there.

## [1.1.3](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.1.2...v1.1.3) (2026-11-09)


### Miscellaneous Chores

* **deps-dev:** bump phpstan/phpstan-strict-rules to 2.1.1, compare the auto-hint flag strictly ([c732f32](https://github.com/Hushscript/hushscript-sdk-php/commit/c732f32c57d2d8e98a8171782014455be76ae6bd))
* **deps-dev:** bump vimeo/psalm from 6.20.4 to 6.20.5 ([e1b77bc](https://github.com/Hushscript/hushscript-sdk-php/commit/e1b77bcbaa8b938fffb03fe71da6ff667227d65b))
* **deps-dev:** bump vimeo/psalm from 6.20.4 to 6.20.5 ([76a38b9](https://github.com/Hushscript/hushscript-sdk-php/commit/76a38b92ebb18c8775bdcb0486160f504f2939c9))
* promote develop to main ([c69a6eb](https://github.com/Hushscript/hushscript-sdk-php/commit/c69a6eb48491aa4f40f3bb17ddc2ec6cb46295b0))
* promote develop to main ([02e7b67](https://github.com/Hushscript/hushscript-sdk-php/commit/02e7b67c9e6cec60eb2607e338f1443f6dff9263))
* unify dependabot config across sdk repos ([19a9670](https://github.com/Hushscript/hushscript-sdk-php/commit/19a96706c279c2c6a8b484494298c1787a2e035d))

## [1.1.2](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.1.1...v1.1.2) (2026-11-08)


### Miscellaneous Chores

* promote develop to main ([529a817](https://github.com/Hushscript/hushscript-sdk-php/commit/529a81791b8f67c4f1871a003a591b07e4716817))

## [1.1.1](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.1.0...v1.1.1) (2026-10-31)


### Bug Fixes

* **deps:** update dependencies to latest ([4e6fba4](https://github.com/Hushscript/hushscript-sdk-php/commit/4e6fba404e54fb8e1615c1ae8a1e1b9c1f5703f0))


### Miscellaneous Chores

* promote develop to main ([416d463](https://github.com/Hushscript/hushscript-sdk-php/commit/416d463c5a11d6cbf3181ef263ca986ec783e143))

## [1.1.0](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.0.0...v1.1.0) (2026-10-23)


### Features

* require guzzle 8 ([4af426b](https://github.com/Hushscript/hushscript-sdk-php/commit/4af426b68243851525780de87e7cd7e977337977))
* sync with the api spec ([dcd2c05](https://github.com/Hushscript/hushscript-sdk-php/commit/dcd2c054db836ba0f6361b8077e2a98cf4401189))


### Miscellaneous Chores

* **deps:** bump python in /docker ([#3](https://github.com/Hushscript/hushscript-sdk-php/issues/3)) ([2f805bb](https://github.com/Hushscript/hushscript-sdk-php/commit/2f805bb8e4fb5d954a9c583129d5e01c34bba709))
* **deps:** refresh compatible sdk dependencies and ci tools ([d835314](https://github.com/Hushscript/hushscript-sdk-php/commit/d8353149cb090cc367f180f1a8fce775c0ce23cf))
* **deps:** update dependencies to latest ([3ca0614](https://github.com/Hushscript/hushscript-sdk-php/commit/3ca0614efbd68105634b80cda5a4e7ba8d6a686d))
* keep the release-please changelog out of typos ([592d138](https://github.com/Hushscript/hushscript-sdk-php/commit/592d1389258c8f42891f4bfecf8a574ad5eba4d6))
* keep the release-please changelog out of typos ([48c3e0c](https://github.com/Hushscript/hushscript-sdk-php/commit/48c3e0cd08566236d3e32804b223cff80457c962))
* promote develop to main ([91b79ae](https://github.com/Hushscript/hushscript-sdk-php/commit/91b79aeefd70442575de12d16167392c6d76d96f))

## 1.0.0 (2026-10-13)


### Features

* initial release ([798cf11](https://github.com/Hushscript/hushscript-sdk-php/commit/798cf11698b722a42fbf38888a30fdc66350fa98))
