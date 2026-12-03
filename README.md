# Civicfield

Agency Backup at Civicfield is how a Istanbul office opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Civicfield](docs/screenshots/dashboard.svg)

Agency Backup is the professional services desk Civicfield runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicfield
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0668`
- Three roles: owner, lead, and floor
- Sample rows that name Civicfield and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 768 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicfield uses Agency Backup to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0668`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicfield only.

## Books

### Agency Backup

Table `b0668_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Matter note** (`matter_note`, text)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Agency Backup record 1 · Omar Khan Civicfield · Civicfield · 3132.00
- Agency Backup record 2 · Layla Nasser Civicfield · Civicfield · 3156.00
- Agency Backup record 3 · Hassan Khan Civicfield · Civicfield · 3180.00
- Agency Backup record 4 · Yara Nasser Civicfield · Civicfield · 3204.00

### Accounts · Agency Backup

Table `b0668_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Agency Backup party 1 · Karim Khan Civicfield · Civicfield · 3143.00
- Agency Backup party 2 · Hiba Nasser Civicfield · Civicfield · 3167.00
- Agency Backup party 3 · Samir Khan Civicfield · Civicfield · 3191.00
- Agency Backup party 4 · Dina Nasser Civicfield · Civicfield · 3215.00

### Money · Civicfield

Table `b0668_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Agency Backup cash 1 · Rashid Khan Civicfield · Civicfield · 3154.00
- Agency Backup cash 2 · Salma Nasser Civicfield · Civicfield · 3178.00
- Agency Backup cash 3 · Farid Khan Civicfield · Civicfield · 3202.00
- Agency Backup cash 4 · Amira Nasser Civicfield · Civicfield · 3226.00

### Crew · Istanbul

Table `b0668_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Agency Backup crew 1 · Omar Khan Civicfield · Civicfield · 3165.00
- Agency Backup crew 2 · Layla Nasser Civicfield · Civicfield · 3189.00
- Agency Backup crew 3 · Hassan Khan Civicfield · Civicfield · 3213.00
- Agency Backup crew 4 · Yara Nasser Civicfield · Civicfield · 3237.00

### Suppliers · Agency Backup

Table `b0668_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Agency Backup supply 1 · Karim Khan Civicfield · Civicfield · 3176.00
- Agency Backup supply 2 · Hiba Nasser Civicfield · Civicfield · 3200.00
- Agency Backup supply 3 · Samir Khan Civicfield · Civicfield · 3224.00
- Agency Backup supply 4 · Dina Nasser Civicfield · Civicfield · 3248.00

### Diary · Civicfield

Table `b0668_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Agency Backup diary 1 · Rashid Khan Civicfield · Civicfield · 3187.00
- Agency Backup diary 2 · Salma Nasser Civicfield · Civicfield · 3211.00
- Agency Backup diary 3 · Farid Khan Civicfield · Civicfield · 3235.00
- Agency Backup diary 4 · Amira Nasser Civicfield · Civicfield · 3259.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicfield Owner | admin@example.com | password | Every book, settings, and users |
| Omar Khan Civicfield | manager@agency-backup.test | password | Money, crew, and suppliers |
| Layla Nasser Civicfield | staff@agency-backup.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Agency Backup**. The first sample already there is “Agency Backup record 1 · Omar Khan Civicfield · Civicfield”.
3. The lead checks **Money · Civicfield** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Agency Backup**.
5. The day closes with a line on **Diary · Civicfield**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicfield uses it for the desk assistant: draft a reply, summarize **Diary · Civicfield**, or turn a professional services note into a customer message in the language of Turkey.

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

Civicfield uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `CIVI-0668`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Agency Backup stay readable in the local script. A post, a knowledge article, or a record title from **Agency Backup** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicfield in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

