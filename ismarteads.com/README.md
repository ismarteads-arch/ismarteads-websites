# ismarteads.com — agent-readiness changes (not yet deployed)

Only the changed files are kept here; the rest of the site lives on the host.

| Fix | Where |
|---|---|
| MCP server card + read-only MCP server at `/mcp` | `app/agent.php` |
| `Content-Signal` in robots.txt | `app/agent.php` |
| LocalBusiness, WebSite, Service, OfferCatalog JSON-LD | `app/agent.php` |
| Markdown for `Accept: text/markdown` or `?format=md` | `app/agent.php` |
| `Link` header on the homepage, generated llms.txt | `app/agent.php` |

## Deploy
1. Clean and secure the hosting account first.
2. Back up the live `index.php` and `llms.txt` outside `public_html`.
3. Upload `app/agent.php`, then `index.php`.
4. Remove the static `llms.txt` from `public_html` so the generated one is served.
5. Clear the cache, then check `/`, `/robots.txt`, `/llms.txt`, `/.well-known/mcp/server-card.json`.

`ai-input=yes` lets AI assistants quote the site in answers; `ai-train=no` opts out of training.
