# Goodsite — AI Builds My Website

Goodsite uses Laravel and MySQL to turn owner-provided business details, links, PDFs, and photos into an editable website. The default local builder does not call an AI API, so owners can create and regenerate sites without running into an API quota. It uses owner-supplied facts and asks about missing details rather than inventing them. Optional Gemini mode supports AI generation and Google Search grounding for accounts with available quota and access.

## Requirements

- PHP 8.2+ with PDO MySQL, cURL, Fileinfo, Mbstring, OpenSSL and XML
- Composer 2
- MySQL 8+
- Optional Gemini API key for Gemini mode

## Run locally

```sh
cp .env.example .env
composer install
php artisan key:generate
# Create the MySQL database named website_builder, or edit the DB_* settings.
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`, create an account, and add a business with a link, file, or owner note. The default `WEBSITE_BUILDER_DRIVER=local` does not call Gemini and can be used repeatedly. Local mode drafts from information entered by the owner, stores supplied links for reference, and asks about missing details. Paste important PDF text into the notes; uploaded photos can appear in the gallery.

To opt into Gemini, set `WEBSITE_BUILDER_DRIVER=gemini` and add `GEMINI_API_KEY` to `.env`. Gemini availability and Search grounding depend on your Google AI account quota and billing tier. The key stays server-side and must never be committed.

## How the flow works

1. The owner adds the exact business name and optional city, links, notes, and PDFs/images.
2. Laravel fetches public links with a short timeout. A blocked page is recorded as unavailable so the owner can supply details.
3. Local mode creates editable sections from owner-provided facts, carries source links into the draft, and asks about missing details. Optional Gemini mode can search public sources and interpret uploaded PDFs/images.
4. Owners can edit the draft, regenerate one section, answer open questions, and publish to a public `/s/{slug}` URL. Published and draft versions remain separate.

Uploaded files stay private except photos displayed on published sites. The MVP accepts PDF, JPG, PNG, and WEBP up to 10 MB each (five files maximum, 13 MB combined). Do not use this demo for sensitive documents.

## Demo video

See [DEMO.md](DEMO.md) for the five-minute recording outline and current recording status.

## Limitations

- Local mode does not use an AI service or perform web search. It cannot extract PDF text; paste the needed text into the notes.
- Optional Gemini mode may be limited by model quota or billing access.
- Public pages use a single template; custom themes, custom domains, and analytics are out of scope.
- Public pages are unlisted, not password protected. Anyone with the URL can view a published page.
- Link fetching is best-effort and cannot read pages that require sign-in or block server requests.
- Publishing requires answers to open questions. If details remain unclear, resolve the new questions before the site goes live.
- Email verification, password reset mail, background generation jobs, and collaborative teams are not included.
