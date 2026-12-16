# Changelog

## [4.2.3](https://github.com/roadrunner-php/http/compare/v4.2.2...v4.2.3) (2026-12-16)


### Bug Fixes

* **psalm:** mark optional request context keys as optional ([#54](https://github.com/roadrunner-php/http/issues/54)) ([f744f5d](https://github.com/roadrunner-php/http/commit/f744f5d95b9d2f1cab4e8c473d303b73eedb3f88))


### Documentation

* add Codecov badge to README ([#56](https://github.com/roadrunner-php/http/issues/56)) ([f997e70](https://github.com/roadrunner-php/http/commit/f997e7053dc47125963a8f0567c343bd94798871))

## [4.2.2](https://github.com/roadrunner-php/http/compare/v4.2.1...v4.2.2) (2026-12-14)


### Bug Fixes

* skip header names outside [A-Za-z0-9-] in server params ([#51](https://github.com/roadrunner-php/http/issues/51)) ([5a05d27](https://github.com/roadrunner-php/http/commit/5a05d271241e1f70672339842f231384e6f6ad2a))

## [4.2.1](https://github.com/roadrunner-php/http/compare/v4.2.0...v4.2.1) (2026-10-19)


### Bug Fixes

* require roadrunner/roadrunner instead of spiral/roadrunner ([d44c6fc](https://github.com/roadrunner-php/http/commit/d44c6fcf17546cac64087e792b8a605a21400b94))

## [4.2.0](https://github.com/roadrunner-php/http/compare/v4.1.0...v4.2.0) (2026-10-10)


### Features

* migrate tests to Testo, require PHP 8.2 ([#44](https://github.com/roadrunner-php/http/issues/44)) ([25629e5](https://github.com/roadrunner-php/http/commit/25629e58715e5221c7d05b6c0b259ed983899634))
* rename the package to roadrunner/http ([#48](https://github.com/roadrunner-php/http/issues/48)) ([3af371e](https://github.com/roadrunner-php/http/commit/3af371e27481a11ff599577d1eb6b5267db89100))
* support RoadRunner v3 ([#36](https://github.com/roadrunner-php/http/issues/36)) ([6ad9a4e](https://github.com/roadrunner-php/http/commit/6ad9a4e4a3ba8b584b66e6350cda9f58230fc8ba))


### Bug Fixes

* keep numeric header names in filterHeaders() ([#35](https://github.com/roadrunner-php/http/issues/35)) ([f88a365](https://github.com/roadrunner-php/http/commit/f88a36591f6c529fc2adda0688530d044e70994a))
* **tests:** build proto request from payload data in empty-body test ([#41](https://github.com/roadrunner-php/http/issues/41)) ([09c6eec](https://github.com/roadrunner-php/http/commit/09c6eec8215c9e08b7716ad31abe415875f71520))


### Documentation

* refresh README ([#40](https://github.com/roadrunner-php/http/issues/40)) ([56d6dce](https://github.com/roadrunner-php/http/commit/56d6dce34d18f1e9649d577debaefab7c2a0e717))


### Code Refactoring

* mark overriding methods with #[\Override] ([#47](https://github.com/roadrunner-php/http/issues/47)) ([178a77d](https://github.com/roadrunner-php/http/commit/178a77d8a250229dcf4c4cb6b313aa7e0d7f6ca9))
