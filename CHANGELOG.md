# Changelog

## [1.3.0](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.3.2...v1.3.0) (2026-12-28)


### Features

* initial release ([798cf11](https://github.com/Hushscript/hushscript-sdk-php/commit/798cf11698b722a42fbf38888a30fdc66350fa98))
* require guzzle 8 ([4af426b](https://github.com/Hushscript/hushscript-sdk-php/commit/4af426b68243851525780de87e7cd7e977337977))
* require php 8.4 and support php 8.6 ([9f7e853](https://github.com/Hushscript/hushscript-sdk-php/commit/9f7e8533f400421192346edc78925b7dd2fcc238))
* sync with the api spec ([dcd2c05](https://github.com/Hushscript/hushscript-sdk-php/commit/dcd2c054db836ba0f6361b8077e2a98cf4401189))


### Bug Fixes

* compare the language for medical and vet as the api normalizes it ([14f8439](https://github.com/Hushscript/hushscript-sdk-php/commit/14f8439fdade314599fa796e4704be3d84762459))
* **deps:** bump guzzlehttp/guzzle to 8.8.1, guzzlehttp/psr7 to 3.7.0 and james-heinrich/getid3 to 1.9.29 ([8011177](https://github.com/Hushscript/hushscript-sdk-php/commit/80111778123ec4f31eeb0bf4f6ea11d66cd21637))
* **deps:** update dependencies to latest ([4e6fba4](https://github.com/Hushscript/hushscript-sdk-php/commit/4e6fba404e54fb8e1615c1ae8a1e1b9c1f5703f0))
* install pear from the pinned pearweb_phars commit, pear.php.net serves an empty installer ([8dea531](https://github.com/Hushscript/hushscript-sdk-php/commit/8dea5314e5581fada518e45271fd5906c1afb007))
* split subtitles between words in chinese, japanese, thai, lao, khmer, burmese and tibetan, and caption slow speech to its end ([5a0b3fe](https://github.com/Hushscript/hushscript-sdk-php/commit/5a0b3fede0a51ce493ee769fb100de30d9c7671d))
* sync the api spec with production and pin conformance v1.1.0 ([be12c8e](https://github.com/Hushscript/hushscript-sdk-php/commit/be12c8e007f52498bddcb6a986600937f099b387))
* sync the spec with the backend: org summary drops is_owner and owner_user_id (never sent) and adds matter_code_policy, rebill_rate_cents_per_hour and letterhead; upload mode is standard or private; six more upload options; rotate always returns expires_at ([c244c89](https://github.com/Hushscript/hushscript-sdk-php/commit/c244c894bdbe8fc7667ca0055bf8985a34f8f58f))
* translation no longer forces speakers; cap translate_to at 15 targets; regen spec ([2b38e4d](https://github.com/Hushscript/hushscript-sdk-php/commit/2b38e4d4ed55fabb94c8b679d06a695f7ddb6ac0))


### Miscellaneous Chores

* accept truncated coverage percentages and print baseline validation errors ([bbb18e8](https://github.com/Hushscript/hushscript-sdk-php/commit/bbb18e84b57a78df486309fd376f01927c2da6a4))
* allow pear.php.net egress for the php 8.6 xdebug build ([df20256](https://github.com/Hushscript/hushscript-sdk-php/commit/df2025667ed146ae4bdb0de8f2e4bc584ac12ecc))
* **ci:** allow docker hub's s3 blob host in the egress policy ([9e9d151](https://github.com/Hushscript/hushscript-sdk-php/commit/9e9d151292c898d02d1ddc8d0fe32f0e4ceb1fe9))
* **ci:** pin just 1.59.0, the newest install-action ships prebuilt ([1ef861e](https://github.com/Hushscript/hushscript-sdk-php/commit/1ef861ea687ae98862784c4e2871a8375f213d45))
* **deps-dev:** bump phpstan/phpstan-strict-rules to 2.1.1, compare the auto-hint flag strictly ([c732f32](https://github.com/Hushscript/hushscript-sdk-php/commit/c732f32c57d2d8e98a8171782014455be76ae6bd))
* **deps-dev:** bump vimeo/psalm from 6.20.4 to 6.20.5 ([e1b77bc](https://github.com/Hushscript/hushscript-sdk-php/commit/e1b77bcbaa8b938fffb03fe71da6ff667227d65b))
* **deps-dev:** bump vimeo/psalm from 6.20.4 to 6.20.5 ([76a38b9](https://github.com/Hushscript/hushscript-sdk-php/commit/76a38b92ebb18c8775bdcb0486160f504f2939c9))
* **deps:** bump python in /docker ([#3](https://github.com/Hushscript/hushscript-sdk-php/issues/3)) ([2f805bb](https://github.com/Hushscript/hushscript-sdk-php/commit/2f805bb8e4fb5d954a9c583129d5e01c34bba709))
* **deps:** refresh compatible sdk dependencies and ci tools ([d835314](https://github.com/Hushscript/hushscript-sdk-php/commit/d8353149cb090cc367f180f1a8fce775c0ce23cf))
* **deps:** refresh dependencies 2026-12-21 ([22d578a](https://github.com/Hushscript/hushscript-sdk-php/commit/22d578ae04f739fcb030dca70ff5bd983222d8d3))
* **deps:** refresh dev dependencies, actions and image pins ([985d76a](https://github.com/Hushscript/hushscript-sdk-php/commit/985d76a8d25c1f8ba4638d356cb2b92fb1f28d77))
* **deps:** refresh to latest 2026-11-30 ([167bae4](https://github.com/Hushscript/hushscript-sdk-php/commit/167bae4e413b263cce757d5367798a97c4253fe1))
* **deps:** update dependencies to latest ([3ca0614](https://github.com/Hushscript/hushscript-sdk-php/commit/3ca0614efbd68105634b80cda5a4e7ba8d6a686d))
* **deps:** update symfony/filesystem for the path-root advisory ([ae26046](https://github.com/Hushscript/hushscript-sdk-php/commit/ae260466da7b867fe3e63bfc31d121fba2b69c6d))
* fetch debian packages over https in the dev image ([f53550c](https://github.com/Hushscript/hushscript-sdk-php/commit/f53550cbbf89a96588cb49a6251384ac720044b0))
* fold the unreleased notes into the release ([077deef](https://github.com/Hushscript/hushscript-sdk-php/commit/077deef7a230bfc67f05b6456a2d083e0fdb2766))
* keep the release-please changelog out of typos ([592d138](https://github.com/Hushscript/hushscript-sdk-php/commit/592d1389258c8f42891f4bfecf8a574ad5eba4d6))
* keep the release-please changelog out of typos ([48c3e0c](https://github.com/Hushscript/hushscript-sdk-php/commit/48c3e0cd08566236d3e32804b223cff80457c962))
* **main:** release 1.0.0 ([59a3e71](https://github.com/Hushscript/hushscript-sdk-php/commit/59a3e716060a909bed806982b325f76cb19a4c3f))
* **main:** release 1.0.0 ([eccbc71](https://github.com/Hushscript/hushscript-sdk-php/commit/eccbc713de220c4825f92d8c0f6050724132d158))
* **main:** release 1.1.0 ([e403486](https://github.com/Hushscript/hushscript-sdk-php/commit/e403486648e99b9ad9fe92306fc9d04ca52918a0))
* **main:** release 1.1.0 ([eb114c8](https://github.com/Hushscript/hushscript-sdk-php/commit/eb114c888d8ff27fc64b9c7e200a6e45d23a314a))
* **main:** release 1.1.1 ([43ca41d](https://github.com/Hushscript/hushscript-sdk-php/commit/43ca41d923a9a54bde2b45abaad3cea545ff8340))
* **main:** release 1.1.1 ([c4c10a0](https://github.com/Hushscript/hushscript-sdk-php/commit/c4c10a0d35f61269b96632d84d65d63e77dcf9f0))
* **main:** release 1.1.2 ([6c49495](https://github.com/Hushscript/hushscript-sdk-php/commit/6c49495b8e481e973a5d443f96480221048258fe))
* **main:** release 1.1.2 ([a7ac0fb](https://github.com/Hushscript/hushscript-sdk-php/commit/a7ac0fbc53dd724359e7dfc27583e9602b113f79))
* **main:** release 1.1.3 ([805b565](https://github.com/Hushscript/hushscript-sdk-php/commit/805b565de68278038d36de79145b339edc0bc6b5))
* **main:** release 1.1.3 ([e6b225f](https://github.com/Hushscript/hushscript-sdk-php/commit/e6b225fcee2a890a13de7c936000a349dd10859d))
* **main:** release 1.2.0 ([aaca1e2](https://github.com/Hushscript/hushscript-sdk-php/commit/aaca1e2a75959260b9ed3c5b658ec4e07912be4f))
* **main:** release 1.2.0 ([0a1bc87](https://github.com/Hushscript/hushscript-sdk-php/commit/0a1bc87739343ab2bf72735f3a091a3d844af1e1))
* **main:** release 1.2.1 ([906e289](https://github.com/Hushscript/hushscript-sdk-php/commit/906e28924ad3f189a2f6026e5716f28948aee263))
* **main:** release 1.2.1 ([a024db6](https://github.com/Hushscript/hushscript-sdk-php/commit/a024db60a94957813eb56bedfb27fe53e51cceb1))
* **main:** release 1.2.2 ([eabed3f](https://github.com/Hushscript/hushscript-sdk-php/commit/eabed3fbcdb37b768de3ed553e4d92ea6a919564))
* **main:** release 1.2.2 ([7abc785](https://github.com/Hushscript/hushscript-sdk-php/commit/7abc785d18c17a41e1f2cd59ea57cfd4007d810e))
* **main:** release 1.3.0 ([72f60b2](https://github.com/Hushscript/hushscript-sdk-php/commit/72f60b2a502a07f55527d0382ffc0db92a460138))
* **main:** release 1.3.0 ([07a0999](https://github.com/Hushscript/hushscript-sdk-php/commit/07a0999c6a1805a691f71e9129dc3179a36b5ecb))
* **main:** release 1.3.1 ([4fa18cf](https://github.com/Hushscript/hushscript-sdk-php/commit/4fa18cf3c76f607eccc47ae30f1c17fcf79348cb))
* **main:** release 1.3.1 ([5293841](https://github.com/Hushscript/hushscript-sdk-php/commit/5293841625a76a667bdebf718a517b8caf9a50c3))
* **main:** release 1.3.2 ([fc85901](https://github.com/Hushscript/hushscript-sdk-php/commit/fc85901eb7471e86b3dc781c4b9222615c4ed31d))
* **main:** release 1.3.2 ([70eb279](https://github.com/Hushscript/hushscript-sdk-php/commit/70eb27985615464c4f4c1fc4187d8203779db9b5))
* pin conformance to the stt-3.7 suite on develop ([d61c53e](https://github.com/Hushscript/hushscript-sdk-php/commit/d61c53e67e7e8b68efa75901353914f2f1215644))
* promote develop to main ([4e73c5b](https://github.com/Hushscript/hushscript-sdk-php/commit/4e73c5bab4f81c6c7aa2cd39ad9e56f3f1c79ba3))
* promote develop to main ([48d9b17](https://github.com/Hushscript/hushscript-sdk-php/commit/48d9b179d1781f7923e73ca0cbf66e069f5fe17e))
* promote develop to main ([0e68e92](https://github.com/Hushscript/hushscript-sdk-php/commit/0e68e927e8c1a8a6c25a153dfcb5e021ce1abd68))
* promote develop to main ([74a6f71](https://github.com/Hushscript/hushscript-sdk-php/commit/74a6f7105ab467b6259675a444e10c7a6b91bf2c))
* promote develop to main ([d8c2be5](https://github.com/Hushscript/hushscript-sdk-php/commit/d8c2be5f6320c9c49b4604c7f99b036b98ec93ea))
* promote develop to main ([cf77050](https://github.com/Hushscript/hushscript-sdk-php/commit/cf770508838dddf8cb87f8a560079098cc26d305))
* promote develop to main ([c69a6eb](https://github.com/Hushscript/hushscript-sdk-php/commit/c69a6eb48491aa4f40f3bb17ddc2ec6cb46295b0))
* promote develop to main ([02e7b67](https://github.com/Hushscript/hushscript-sdk-php/commit/02e7b67c9e6cec60eb2607e338f1443f6dff9263))
* promote develop to main ([529a817](https://github.com/Hushscript/hushscript-sdk-php/commit/529a81791b8f67c4f1871a003a591b07e4716817))
* promote develop to main ([9e43e88](https://github.com/Hushscript/hushscript-sdk-php/commit/9e43e8835f48ad40fb88a9aaca1f4f4542b99846))
* promote develop to main ([416d463](https://github.com/Hushscript/hushscript-sdk-php/commit/416d463c5a11d6cbf3181ef263ca986ec783e143))
* promote develop to main ([91b79ae](https://github.com/Hushscript/hushscript-sdk-php/commit/91b79aeefd70442575de12d16167392c6d76d96f))
* release notes ([bf439d1](https://github.com/Hushscript/hushscript-sdk-php/commit/bf439d18e5644d8b5f9db087e17643c7efaf7beb))
* release notes for 1.3.0 ([213b0c8](https://github.com/Hushscript/hushscript-sdk-php/commit/213b0c80eeb7a9b1a22425b41600f35781e3dcf3))
* release notes for 1.3.2 ([4adcbb8](https://github.com/Hushscript/hushscript-sdk-php/commit/4adcbb8b5cab128758a35c7a15e020bfa63dd753))
* release notes for 1.3.2 ([b9710b9](https://github.com/Hushscript/hushscript-sdk-php/commit/b9710b94da4a6c06e1d0c24d05f5ea739680fe5d))
* unify dependabot config across sdk repos ([19a9670](https://github.com/Hushscript/hushscript-sdk-php/commit/19a96706c279c2c6a8b484494298c1787a2e035d))

## [1.3.2](https://github.com/Hushscript/hushscript-sdk-php/compare/v1.3.1...v1.3.2) (2026-12-28)


### Bug Fixes

* split subtitles between words in Chinese, Japanese, Thai, Lao, Khmer, Burmese and Tibetan, and caption slow speech to its end ([5a0b3fe](https://github.com/Hushscript/hushscript-sdk-php/commit/5a0b3fede0a51ce493ee769fb100de30d9c7671d))
* text output joins two Chinese or Japanese utterances of one speaker without a space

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
