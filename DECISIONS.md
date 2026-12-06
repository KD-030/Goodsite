# Decisions

## Choices

- **Laravel 12, Blade, and MySQL.** Laravel is the requested stack. Blade keeps this first version deployable as one PHP service without a separate frontend build. MySQL stores users, project inputs, sources, questions, drafts, and published snapshots.
- **Gemini Developer API over Laravel's HTTP client.** One server-side API call handles content drafting, file understanding, and Google Search grounding. Gemini 2.5 Flash cannot combine grounded search with enforced response schemas, so Laravel validates the JSON response shape after generation. No SDK dependency is needed for the REST call; `GEMINI_API_KEY` is read through Laravel config and never exposed to the browser.
- **Ground facts in content and request review.** The prompt requires a source for factual claims, asks the model to report conflicting facts and ambiguous matches as questions, and preserves those questions for owner review. Public pages show source-backed fact chips.
- **Separate draft and live snapshots.** Regeneration and edits are private until the owner republishes.
- **Private local file storage.** User uploads do not get a public storage URL. Owner-scoped website routes prevent one account from editing another account's website.
- **Best-effort URL reads plus explicit blocked-page note.** A short HTTP timeout avoids hanging on social sites. The page content and fetch outcome are included in generation input.

## Cut

- No custom domain, billing, themes, SEO tuning, analytics, teams, email verification, or password-reset email.
- No background queue or scraping proxy. The first request is synchronous and may take up to two minutes.
- No automatic extraction from Google Business profiles behind login or anti-bot checks; provide an accessible listing link and confirm details in review.
- No production public-web deployment or generated demo video link in this workspace. The runtime dependencies (PHP/Composer) and a screen-recording/upload destination are not available here. `DEMO.md` has the exact recording flow to complete once those are available.

## Next

1. Install PHP/Composer and run migration, lint, and browser verification against MySQL.
2. Add URL-fetch SSRF protections (public-IP/DNS rebinding checks and redirect validation) before accepting untrusted public URLs in production.
3. Record explicit owner confirmation on factual claims, and let owners edit answers in a dedicated form rather than the structured JSON editor.
4. Run generation in a queue with per-user rate limits, usage reporting, and safer upload quotas.
5. Add email verification, reset flows, publication controls, custom themes and domain management.
6. Record the requested five-minute demo for two businesses whose owners or sources have been checked, then host it and add the link here.
