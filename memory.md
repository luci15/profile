# Memory — luci15/profile (portfolio)
## Knowledge base
- Static site: index.html, styles.css, app.js, images/. No build step.
- Repo: https://github.com/luci15/profile.git (CNAME was deleted upstream).
- Hostinger: upload contents to `public_html` (index.html at root). PHP available -> contact.php.
- contact.php uses mail(); set `$to`/`$from` to a domain mailbox for deliverability.
- Cache-busting via `?v=` query strings on css/js.
## Work done
- 2026-12-18: Hostinger-ready pass (see BUILD_LOG.md).
- 2026-12-18: Content update — new projects, TechInfinity experience (see BUILD_LOG.md). Fullsheet GIF is a placeholder.

## Media notes
- Card hero media = <video> MP4 (1280x720) + GIF fallback + poster, CSS class proj-card-visual--media (16:9, object-fit: cover). Fullsheet: images/fullsheet_view.*; StockBot: images/stockbot_hero.*.
- StockBot source: Desktop/stockbot-explainer (clips/chat.mp4, clips/portal.mp4, tools/make_hero_gif.py). A 1280x720 variant of the script lives in the session scratchpad only.
