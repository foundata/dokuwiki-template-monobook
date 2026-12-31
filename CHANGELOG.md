# Changelog

<!--
SPDX-FileCopyrightText: foundata GmbH <https://foundata.com>
SPDX-License-Identifier: GPL-2.0-only
-->

Notable, user-facing changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
Releases use the DokuWiki date format (`YYYY-MM-DD`).


## [Unreleased]

### Changed

- The optional donation button now requires your own URL in
  `monobook_donate_url`.

### Fixed

- Signing out works on DokuWiki Librarian and Mort.
- PDF exports keep the selected revision. Disabling exports no longer hides
  other page actions.
- Namespace searches keep the originating page.
- Translated sidebars and image references respect page permissions.
- Template assets load on Apache 2.4 without `mod_access_compat`.
