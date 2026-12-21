# PanRelief-Site

Code for panrelief.com: the `panrelief-widgets` WordPress plugin (Elementor widgets, site JS/CSS) plus the tools around it.

| Path | What |
|---|---|
| `plugin/panrelief-widgets/` | The plugin. This is what gets uploaded to `wp-content/plugins/`. |
| `brand/` | Emblem and site icon sources. |
| `tools/` | Video encoding and browser tests. |
| `local/` | Local copy of the site for testing. |
| `DEPLOY.md` | How to ship a change to the live site. |

## Run the site locally

One-time: `brew install php mariadb wp-cli && brew services start mariadb`, then

```bash
local/setup.sh <backup.tar.gz> <backup.sql>   # rebuilds local/site from a Hostinger backup
local/serve.sh                                 # http://localhost:8881, admin: localdev / localdev
```

The local site uses the repo's plugin folder directly, so edits show on refresh. It never sends email.

Page layouts and text live in Elementor (the database), not in this repo.
