# Silverpost

In Paris, Silverpost runs Weekly Farm Review as the daily book of the farm, from the first quote to the paid invoice.

![Dashboard of Silverpost](docs/screenshots/dashboard.svg)

Weekly Farm Review is the agriculture desk Silverpost runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverpost
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0522`
- Three roles: owner, lead, and floor
- Sample rows that name Silverpost and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 622 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverpost uses Weekly Farm Review to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0522`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverpost only.

## Books

### Weekly Farm Review

Table `b0522_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Weekly Farm Review record 1 · Elena Novak Silverpost · Silverpost · 358.00
- Weekly Farm Review record 2 · Jonas Vogel Silverpost · Silverpost · 382.00
- Weekly Farm Review record 3 · Ines Novak Silverpost · Silverpost · 406.00
- Weekly Farm Review record 4 · Hugo Vogel Silverpost · Silverpost · 430.00

### Accounts · Weekly Farm Review

Table `b0522_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Weekly Farm Review party 1 · Greta Novak Silverpost · Silverpost · 369.00
- Weekly Farm Review party 2 · Luca Vogel Silverpost · Silverpost · 393.00
- Weekly Farm Review party 3 · Freya Novak Silverpost · Silverpost · 417.00
- Weekly Farm Review party 4 · Mateo Vogel Silverpost · Silverpost · 441.00

### Money · Silverpost

Table `b0522_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Weekly Farm Review cash 1 · Clara Novak Silverpost · Silverpost · 380.00
- Weekly Farm Review cash 2 · Soren Vogel Silverpost · Silverpost · 404.00
- Weekly Farm Review cash 3 · Petra Novak Silverpost · Silverpost · 428.00
- Weekly Farm Review cash 4 · Nolan Vogel Silverpost · Silverpost · 452.00

### Crew · Paris

Table `b0522_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Weekly Farm Review crew 1 · Elena Novak Silverpost · Silverpost · 391.00
- Weekly Farm Review crew 2 · Jonas Vogel Silverpost · Silverpost · 415.00
- Weekly Farm Review crew 3 · Ines Novak Silverpost · Silverpost · 439.00
- Weekly Farm Review crew 4 · Hugo Vogel Silverpost · Silverpost · 463.00

### Suppliers · Weekly Farm Review

Table `b0522_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Weekly Farm Review supply 1 · Greta Novak Silverpost · Silverpost · 402.00
- Weekly Farm Review supply 2 · Luca Vogel Silverpost · Silverpost · 426.00
- Weekly Farm Review supply 3 · Freya Novak Silverpost · Silverpost · 450.00
- Weekly Farm Review supply 4 · Mateo Vogel Silverpost · Silverpost · 474.00

### Diary · Silverpost

Table `b0522_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Weekly Farm Review diary 1 · Clara Novak Silverpost · Silverpost · 413.00
- Weekly Farm Review diary 2 · Soren Vogel Silverpost · Silverpost · 437.00
- Weekly Farm Review diary 3 · Petra Novak Silverpost · Silverpost · 461.00
- Weekly Farm Review diary 4 · Nolan Vogel Silverpost · Silverpost · 485.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverpost Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Silverpost | manager@weekly-farm-review.test | password | Money, crew, and suppliers |
| Jonas Vogel Silverpost | staff@weekly-farm-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly Farm Review**. The first sample already there is “Weekly Farm Review record 1 · Elena Novak Silverpost · Silverpost”.
3. The lead checks **Money · Silverpost** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Weekly Farm Review**.
5. The day closes with a line on **Diary · Silverpost**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverpost uses it for the desk assistant: draft a reply, summarize **Diary · Silverpost**, or turn a agriculture note into a customer message in the language of France.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Silverpost uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `SILV-0522`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly Farm Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly Farm Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverpost in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

