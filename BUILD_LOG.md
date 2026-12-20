# Build Log
## 2026-12-18 — Hostinger-ready
- Compressed images/hyundai_sedan.mp4 16.5MB -> 1.4MB (1280w, H.264 crf28, faststart).
- Added .htaccess (HTTPS redirect, gzip, caching, security headers, 404, dotfile block).
- Added 404.html, robots.txt, favicon.svg, OG/theme meta tags.
- Contact form was non-functional: added contact.php + fetch handler in app.js, honeypot field.
- Bumped app.js cache version to 1.8.0.
- Package: profile-hostinger.zip (excludes .git).
- Not done: actual Hostinger deploy (needs user's hPanel/FTP login); sitemap.xml (needs final domain).

## 2026-12-18 — Content update
- Removed MechFind and Enterprise Management Portal project cards + their images/video.
- Added TechInfinity tab to Work Experience (draft copy, role/dates assumed — confirm).
- Added projects: Fullsheet View (placeholder GIF images/fullsheet_view.gif — swap in real recording) and WhatsApp AI Bot (draft copy).
- Project order: Fullsheet View, WhatsApp AI Bot, Duke Bank AI Engine. Cache version -> 1.9.0.
- Avatar tile spacing: image->icons 10px, icons->Contact button 28px (styles.css, v1.9.2).
- Freelance tab: added Fullsheet View, WhatsApp bot, MechFind and Enterprise Portal bullets; date changed to 2019 - Present.
- Freelance 'other websites' bullet now links vardanntech.com and atsolvochem.com (new tab).
- Fullsheet View: replaced placeholder with real GIF (portfolio_hero.gif, 720x405, 12fps, 4.5MB).
- Fullsheet card: visual now 16:9 full-width (proj-card-visual--media), stack height 780px.
- Current Play tile: now 'Building Archon AI - Multi-Agent System for SMEs / A team of agents for small businesses'.

## 2026-12-18 — Security audit
- Secrets: none in tree or git history. avatar_real.png has no metadata.
- Fixed: self-XSS in console (escapeHtml); target=_blank now rel=noopener noreferrer.
- Hardened contact.php: fixed From domain (set $from_domain!), same-origin check, size cap, type checks, rate limit, header-injection strip, errors hidden.
- .htaccess: CSP, HSTS, COOP, Permissions-Policy; blocks .md/.log/.env/etc, PHP other than contact.php; custom 403.
- Added .well-known/security.txt, robots.txt disallows; CSP verified locally (no violations).
- Open: console shows vedantsh2005@gmail.com but mailto/contact.php use vedantshah@gmail.com (confirm which); Dingos font hotlinked from threejs.paris (CORS-blocked, third-party); set $from_domain; do not upload memory.md/BUILD_LOG.md (now blocked by .htaccess anyway).
- Contact email unified to vedantsh2005@gmail.com (index.html, contact.php, security.txt, console).
- Fullsheet card now plays images/fullsheet_view.mp4 (1280x720, upscaled+denoised from source GIF, 3.3MB) with poster + GIF fallback. Raw footage (walkthrough >480s) not on PC, so true re-render from source was not possible. Trimmed 3 glitchy start frames.

- Freelance tab: title "Freelance Full-Stack Developer @ Remote", dates 2023 - Present, "20+" changed to "10+" solutions.

- StockBot cover (2026-12-20): card 02 (WhatsApp bot) visual replaced by images/stockbot_hero.mp4 (1280x720, 0.78 MB, H.264 crf17, 30fps), re-rendered from the raw 1600px chat/portal recordings (not upscaled from the GIF); phone footage rounded to fix square corners poking past the bezel. Poster images/stockbot_hero_poster.jpg; original GIF kept as fallback. Card text still generic WhatsApp-bot copy.
- StockBot copy (2026-12-20): card 02 retitled "StockBot" with new description/tags from the explainer build log; TechInfinity and Freelance bullets reworded to match.
