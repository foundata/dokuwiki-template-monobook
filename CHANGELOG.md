# Changelog

<!--
SPDX-FileCopyrightText: foundata GmbH <https://foundata.com>
SPDX-License-Identifier: GPL-2.0-only
-->

Notable, user-facing changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
Releases use the DokuWiki date format (`YYYY-MM-DD`).


## [Unreleased]

### Added

- Each namespace can have its own logo. Thanks to
  [RJWoodhead](https://github.com/foundata/dokuwiki-template-monobook/pull/21)
  for the proposal.
- Add custom footer content with `conf/footer.html`. Thanks to
  [camlafit](https://github.com/foundata/dokuwiki-template-monobook/pull/20)
  for the suggestion.
- Navigation can use the nearest readable page in the current namespace
  or a parent. Thanks to
  [brians1196](https://github.com/foundata/dokuwiki-template-monobook/issues/8)
  for the suggestion.
- Custom tabs can use translated labels and page links with the Translation
  plugin. Thanks to
  [retostauss](https://github.com/foundata/dokuwiki-template-vector/issues/14)
  for the suggestion.

### Changed

- Renamed "Toolbox" to "Tools" in seven languages and updated the Korean
  search labels. Thanks to
  [araname](https://github.com/foundata/dokuwiki-template-monobook/pull/4)
  for the suggestion.

### Fixed

- The PDF tab appears only when viewing a saved page or revision. Thanks to
  [snathan100](https://github.com/foundata/dokuwiki-template-monobook/issues/28)
  for reporting the misleading tab in the editor.
- The Translation plugin shows the current language again, so visitors can
  open the language dropdown in the sidebar.


## [2026-12-31]

### Changed

- The optional donation button now requires your own URL in
  `monobook_donate_url`.

### Fixed

- Signing out works on DokuWiki Librarian and Mort. Thanks to
  [jheim2](https://github.com/foundata/dokuwiki-template-monobook/pull/25) and
  [JoergCH](https://github.com/foundata/dokuwiki-template-monobook/issues/27).
- PDF exports keep the selected revision. Thanks to
  [micgro42](https://github.com/foundata/dokuwiki-template-monobook/pull/22) and
  [snathan100](https://github.com/foundata/dokuwiki-template-monobook/issues/28).
- Disabling exports no longer hides other page actions.
- Namespace searches keep the originating page.
- Translated sidebars and image references respect page permissions. Thanks to
  [Klap-in](https://github.com/foundata/dokuwiki-template-monobook/pull/11)
  for the translation helper fix.
- Print views load `user/print.css`. Thanks to
  [iolsmit](https://github.com/foundata/dokuwiki-template-monobook/pull/19).
- Template assets load on Apache 2.4 without `mod_access_compat`.

[unreleased]: https://github.com/foundata/dokuwiki-template-monobook/compare/2026-12-31...HEAD
[2026-12-31]: https://github.com/foundata/dokuwiki-template-monobook/releases/tag/2026-12-31
