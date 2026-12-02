# Agency Snippets Starter

30 small snippets that come up on almost every client site: security defaults, admin cleanup, branding, staging safety, a few Gravity Forms settings. Fork it, change what you need, and point your client sites at your fork.

Each snippet is one file with a header comment that says what it does, the scope it expects and anything to check first. Every PHP file passes `php -l`. Nothing here runs until you turn it on.

## What's in it

| Area | Snippets |
|---|---|
| Security | disable XML-RPC, hide the WordPress version, generic login errors, disable the theme and plugin file editors, hide the users REST endpoint from visitors, disable author archives, application passwords for admins only |
| Admin and branding | login logo links to the site, login page brand colors (CSS), agency credit in the admin footer, support widget on the dashboard, tidy dashboard, hide the toolbar for non-admins, keep subscribers out of wp-admin, quiet auto-update emails |
| Staging | noindex on non-production, environment label in the toolbar, maintenance mode for visitors |
| Performance and cleanup | disable emojis, keep 10 revisions, slow the Heartbeat API, no self-pingbacks, disable comments site-wide |
| Content and theme | shorter excerpts, page slug body class, current year shortcode, lowercase upload file names |
| Gravity Forms | scroll to the confirmation, label visibility setting, stop counting form views |

## Layout

```
snippets.json          manifest Code Snippet Manager reads
snippets/<id>.php      one snippet per file (one .css)
tools/build-manifest.php   recomputes hashes after you edit a file
```

`snippets.json` follows the GitHub collection format of GravityOps Code Snippet Manager (manifest version 1):

- `collection`: `name`, `slug` (lowercase letters, numbers and hyphens) and `version` are required. Any other keys are kept as collection details.
- each entry in `snippets`: `id`, `name`, `type` (`php`, `js`, `css` or `html`), `file` (a relative path), `version` and `hash` are required. `description`, `tags`, `scope`, `requires` and `changelog_url` are optional.
- `hash` is `sha256:` followed by the SHA-256 of the file's exact bytes. A file that doesn't match its hash is refused, so run `php tools/build-manifest.php` after every edit, and bump that snippet's `version`.

## Use it with Code Snippet Manager

GitHub collections need the Premium or Agency plan of GravityOps Code Snippet Manager.

1. Fork this repo (or use it as a template) so you control what your clients' sites pull.
2. In WordPress, open Code Snippet Manager, go to the Collections tab and add your repository's URL. The manifest is read from the branch in the URL, or from `main`, then `master`.
3. Snippets arrive inactive. Depending on the collection's install mode, they're all added or listed for you to pick. Turn on what the client needs.
4. When you push a change, the next sync stages it as a pending update for review. It's applied straight away only if you've turned on auto-update for that collection, and changes the plugin rates as warnings always wait for you.
5. A snippet you remove from the manifest is marked as orphaned on the site rather than deleted.

## Use it without Code Snippet Manager

The files are plain WordPress code. Paste a PHP file's contents (without the opening `<?php` if your tool adds its own) into any snippet plugin, or drop the files into `wp-content/mu-plugins/`. The CSS file needs a login-page enqueue if you go the mu-plugin route.

## Before you turn one on

Read the header. A few snippets change behavior people notice: keeping subscribers out of wp-admin, hiding the users endpoint, stopping Gravity Forms view counts, maintenance mode. Test on staging first, and set `WP_ENVIRONMENT_TYPE` to `production` on the live site so the staging snippets know where they are.

## License

GPL-2.0-or-later. Maintained by [BrightLeaf Digital](https://brightleafdigital.io/gravityops-code-snippet-manager/).
