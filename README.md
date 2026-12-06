# Goodsite — AI Builds My Website

A Laravel + MySQL app that turns a local business owner's links, notes, PDFs, and photos into a source-grounded, editable website. Gemini drafts the copy with Google Search grounding. Owners must answer open questions before publishing to a public `/s/{slug}` URL.

## Requirements

- PHP 8.2+ with PDO MySQL, cURL, Fileinfo, Mbstring, OpenSSL and XML
- Composer 2
- MySQL 8+
- A Google AI Studio Gemini API key for generation and Google Search grounding

## Run locally

```sh
cp .env.example .env
composer install
php artisan key:generate
# Create the MySQL database named website_builder, or edit the DB_* settings.
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`, create an account, and add a business with at least one link, file, or owner note. Put `GEMINI_API_KEY` in `.env`; the key stays server-side and must never be committed. Generation and Google Search grounding use your Google AI Studio quota. If the free quota is exhausted, Google may require a paid plan.

## How the flow works

1. The owner adds the exact business name and optional city, links, notes, and PDFs/images.
2. Laravel fetches public links with a short timeout. A blocked page is recorded as unavailable so Gemini can ask the owner for details. Gemini Search grounding looks for matching public sources; same-name ambiguity and conflicting business facts are explicitly surfaced as questions.
3. Gemini returns structured sections, factual claims with source references, and open questions. Owners can edit the JSON, regenerate one section, and review sources.
4. Publishing copies the reviewed draft to a separate published snapshot. Further drafts don't alter the live site until republished.

Uploaded files are private under Laravel's local private disk. The MVP accepts PDF, JPG, PNG, and WEBP up to 10 MB each (five files maximum, 13 MB combined). Gemini receives files inline. After publication, uploaded photos are served through the published-site route; PDFs remain private. Do not use this demo for sensitive documents.

## Demo video

See [DEMO.md](DEMO.md) for the five-minute recording outline and current recording status.

## Limitations

- Public pages use a single template; custom themes, custom domains, and analytics are out of scope.
- Public pages are unlisted, not password protected. Anyone with the URL can view a published page.
- Link fetching is best-effort and cannot read pages that require sign-in or block server requests. Owners should supply facts and ask for corrections.
- Publishing requires answers to open questions. If Gemini still sees uncertainty after those answers, the owner must resolve the new questions before the site goes live.
- Email verification, password reset mail, background generation jobs, and collaborative teams are not included.
