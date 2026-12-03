# Boldfield

In Oslo, Boldfield runs Agency Control Panel as the daily book of the office, from the first quote to the paid invoice.

![Dashboard of Boldfield](docs/screenshots/dashboard.svg)

Agency Control Panel is the professional services desk Boldfield runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldfield
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0666`
- Three roles: owner, lead, and floor
- Sample rows that name Boldfield and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 766 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldfield uses Agency Control Panel to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0666`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldfield only.

## Books

### Agency Control Panel

Table `b0666_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Matter note** (`matter_note`, text)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Agency Control Panel record 1 · Elena Rossi Boldfield · Boldfield · 3094.00
- Agency Control Panel record 2 · Jonas Berg Boldfield · Boldfield · 3118.00
- Agency Control Panel record 3 · Ines Rossi Boldfield · Boldfield · 3142.00
- Agency Control Panel record 4 · Hugo Berg Boldfield · Boldfield · 3166.00

### Accounts · Agency Control Panel

Table `b0666_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Agency Control Panel party 1 · Greta Rossi Boldfield · Boldfield · 3105.00
- Agency Control Panel party 2 · Luca Berg Boldfield · Boldfield · 3129.00
- Agency Control Panel party 3 · Freya Rossi Boldfield · Boldfield · 3153.00
- Agency Control Panel party 4 · Mateo Berg Boldfield · Boldfield · 3177.00

### Money · Boldfield

Table `b0666_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Agency Control Panel cash 1 · Clara Rossi Boldfield · Boldfield · 3116.00
- Agency Control Panel cash 2 · Soren Berg Boldfield · Boldfield · 3140.00
- Agency Control Panel cash 3 · Petra Rossi Boldfield · Boldfield · 3164.00
- Agency Control Panel cash 4 · Nolan Berg Boldfield · Boldfield · 3188.00

### Crew · Oslo

Table `b0666_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Agency Control Panel crew 1 · Elena Rossi Boldfield · Boldfield · 3127.00
- Agency Control Panel crew 2 · Jonas Berg Boldfield · Boldfield · 3151.00
- Agency Control Panel crew 3 · Ines Rossi Boldfield · Boldfield · 3175.00
- Agency Control Panel crew 4 · Hugo Berg Boldfield · Boldfield · 3199.00

### Suppliers · Agency Control Panel

Table `b0666_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Agency Control Panel supply 1 · Greta Rossi Boldfield · Boldfield · 3138.00
- Agency Control Panel supply 2 · Luca Berg Boldfield · Boldfield · 3162.00
- Agency Control Panel supply 3 · Freya Rossi Boldfield · Boldfield · 3186.00
- Agency Control Panel supply 4 · Mateo Berg Boldfield · Boldfield · 3210.00

### Diary · Boldfield

Table `b0666_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Agency Control Panel diary 1 · Clara Rossi Boldfield · Boldfield · 3149.00
- Agency Control Panel diary 2 · Soren Berg Boldfield · Boldfield · 3173.00
- Agency Control Panel diary 3 · Petra Rossi Boldfield · Boldfield · 3197.00
- Agency Control Panel diary 4 · Nolan Berg Boldfield · Boldfield · 3221.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldfield Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Boldfield | manager@agency-control-panel.test | password | Money, crew, and suppliers |
| Jonas Berg Boldfield | staff@agency-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Agency Control Panel**. The first sample already there is “Agency Control Panel record 1 · Elena Rossi Boldfield · Boldfield”.
3. The lead checks **Money · Boldfield** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Agency Control Panel**.
5. The day closes with a line on **Diary · Boldfield**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldfield uses it for the desk assistant: draft a reply, summarize **Diary · Boldfield**, or turn a professional services note into a customer message in the language of Norway.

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

Boldfield uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `BOLD-0666`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Agency Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Agency Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldfield in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

