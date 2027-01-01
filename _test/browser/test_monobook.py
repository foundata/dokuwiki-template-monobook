# SPDX-FileCopyrightText: foundata GmbH <https://foundata.com>
# SPDX-License-Identifier: GPL-2.0-only
"""Browser regression tests for the monobook template's default navigation."""

import re

from playwright.sync_api import Locator, Page, expect


def article_heading(page: Page) -> Locator:
    return page.get_by_role("heading", name="Elements", exact=True)


def test_discussion_tab_leads_to_talk_page_and_back(page: Page) -> None:
    page.goto("/demo:start")
    expect(page.locator("#ca-nstab-main .selected")).to_be_visible()

    page.locator("#ca-talk a").click()
    expect(page).to_have_url(re.compile(r"/talk:demo:start$"))
    expect(page.locator("#ca-talk .selected")).to_be_visible()
    expect(page.locator("#ca-nstab-main .selected")).to_have_count(0)

    page.locator("#ca-nstab-main a").click()
    expect(page).to_have_url(re.compile(r"/demo:start$"))
    expect(article_heading(page)).to_be_visible()


def test_go_button_opens_the_page_instead_of_searching(page: Page) -> None:
    page.goto("/demo:start")
    page.locator("#p-search input[name='q']").fill("demo:long")
    page.locator("#searchGoButton").click()
    expect(page).to_have_title(re.compile(r"^demo:long\b"))


def test_toolbox_offers_citation_and_printable_view(page: Page) -> None:
    page.goto("/demo:start")
    page.locator("#tb-cite a").click()
    expect(page.locator("#bibliographic_details")).to_contain_text("demo:start")
    expect(article_heading(page)).to_have_count(0)

    # The cited permanent link must lead back to the article.
    permanent = page.get_by_role("main").get_by_role(
        "link", name=re.compile(r"[?&]rev=\d+")
    )
    permanent.first.click()
    expect(article_heading(page)).to_be_visible()

    page.locator("#tb-print a").click()
    expect(page.locator("#column-one")).to_be_hidden()
    expect(article_heading(page)).to_be_visible()
