# Deploying to panrelief.com

## Before every upload

1. Take a backup in Hostinger (hPanel → Websites → Backups).
2. Check nobody else changed the live plugin since our last upload. For each file you're about to replace:
   ```bash
   curl -s https://panrelief.com/wp-content/plugins/panrelief-widgets/assets/js/panrelief.js | diff - <(git show <last-deployed-commit>:plugin/panrelief-widgets/assets/js/panrelief.js)
   ```
   No output means it's safe to overwrite. Output means merge their change in first. (PHP files can't be fetched; ask the web-dev or use hPanel File Manager to view them.)
3. Run the tests against the local site: `cd tools/test && npm install && node hero.test.js`.

## Upload

Upload the changed files with hPanel → File Manager into `public_html/wp-content/plugins/panrelief-widgets/`, keeping the same folders. `git diff --stat <last-deployed-commit> -- plugin/` lists them.

Always bump `PRX_VERSION` in `panrelief-widgets.php` (both lines), so browsers fetch the new CSS and JS.

## After

1. Elementor → Tools → Regenerate files & data. Then clear the cache in hPanel (Websites → Cache Manager).
2. `node tools/test/hero.test.js https://panrelief.com` should pass.
3. Check the homepage on your phone in a private tab.

## Releases

| Version | Commit | What |
|---|---|---|
| 1.6.5 | `68217e3` | Baseline (what the web-dev built) |
| 1.6.6 | see git log | Hero: no layout jump, headline never half-typed, 7 MB / 3 MB videos, shorter scroll |
| 1.6.7 | see git log | Web-dev: menu buttons (Learn more, Gap Map, Contact us) side by side. Pulled from live. |

### 1.6.6 files

- `panrelief-widgets.php`
- `includes/helpers.php`, `includes/site.php` (also drops the tagline from tab titles)
- `widgets/class-prx-hero.php`, `widgets/class-prx-story.php`
- `assets/js/panrelief.js`, `assets/css/panrelief.css`
- new folder `assets/video/` (`hero-720.mp4`, `hero-portrait.mp4`, `hero-poster.jpg`)

No Elementor or Media Library changes are needed: both widgets already use the default video, which now points at the files in `assets/video/`.
