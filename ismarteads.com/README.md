# ismarteads.com — agent-readiness changes (deployed 26 Dec 2026)

Only the changed files are kept here; the rest of the site lives on the host.

| Fix | Where |
|---|---|
| MCP server card + read-only MCP server at `/mcp` | `app/agent.php` |
| `Content-Signal` in robots.txt | `app/agent.php` |
| LocalBusiness, WebSite, Service, OfferCatalog JSON-LD | `app/agent.php` |
| Markdown for `Accept: text/markdown` or `?format=md` | `app/agent.php` |
| `Link` header on the homepage, generated llms.txt | `app/agent.php` |

## Live `.htaccess` additions
Added above "Block access to internals" and the real-file rule. Keep them on future uploads.
```
RewriteRule ^(admin|assets|uploads)/.*\.(php|phtml|phar) - [NC,F,L]
RewriteRule ^llms\.txt$ index.php [L]
```

`ai-input=yes` lets AI assistants quote the site in answers; `ai-train=no` opts out of training.
