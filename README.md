# Umberyard

Patient Feedback is the operating desk Umberyard uses in Stockholm for healthcare work: customers, stock, money, and the people on the clinic.

![Dashboard of Umberyard](docs/screenshots/dashboard.svg)

Patient Feedback is the healthcare desk Umberyard runs in Stockholm, Sweden. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SEK. Tax is seeded as Moms at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Umberyard
- Admin at `/admin` with a dashboard that counts every book in SEK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `UMBE-0297`
- Three roles: owner, lead, and floor
- Sample rows that name Umberyard and are not the rows of another app
- Chat on the public site
- Sweden profile: SEK, Moms 25%, timezone Europe/Stockholm, locale sv_SE, address 397 Drottninggatan
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Umberyard uses Patient Feedback to keep the day's work in Stockholm: the main record, the people who pay, the money in SEK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Moms, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `UMBE-0297`

This copy is seeded for Sweden (SEK, Moms 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Umberyard only.

## Books

### Patient Feedback

Table `b0297_record`.

- **Chart number** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Fee** (`fee_amount`, decimal)
- **Priority** (`priority_band`, select)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Patient Feedback record 1 · Elena Vogel Umberyard · Umberyard · 883.00
- Patient Feedback record 2 · Jonas Novak Umberyard · Umberyard · 907.00
- Patient Feedback record 3 · Ines Vogel Umberyard · Umberyard · 931.00
- Patient Feedback record 4 · Hugo Novak Umberyard · Umberyard · 955.00

### Accounts · Patient Feedback

Table `b0297_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Open balance** (`open_balance`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Patient Feedback party 1 · Greta Vogel Umberyard · Umberyard · 894.00
- Patient Feedback party 2 · Luca Novak Umberyard · Umberyard · 918.00
- Patient Feedback party 3 · Freya Vogel Umberyard · Umberyard · 942.00
- Patient Feedback party 4 · Mateo Novak Umberyard · Umberyard · 966.00

### Money · Umberyard

Table `b0297_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Patient Feedback cash 1 · Clara Vogel Umberyard · Umberyard · 905.00
- Patient Feedback cash 2 · Soren Novak Umberyard · Umberyard · 929.00
- Patient Feedback cash 3 · Petra Vogel Umberyard · Umberyard · 953.00
- Patient Feedback cash 4 · Nolan Novak Umberyard · Umberyard · 977.00

### Crew · Stockholm

Table `b0297_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Patient Feedback crew 1 · Elena Vogel Umberyard · Umberyard · 916.00
- Patient Feedback crew 2 · Jonas Novak Umberyard · Umberyard · 940.00
- Patient Feedback crew 3 · Ines Vogel Umberyard · Umberyard · 964.00
- Patient Feedback crew 4 · Hugo Novak Umberyard · Umberyard · 988.00

### Suppliers · Patient Feedback

Table `b0297_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Patient Feedback supply 1 · Greta Vogel Umberyard · Umberyard · 927.00
- Patient Feedback supply 2 · Luca Novak Umberyard · Umberyard · 951.00
- Patient Feedback supply 3 · Freya Vogel Umberyard · Umberyard · 975.00
- Patient Feedback supply 4 · Mateo Novak Umberyard · Umberyard · 999.00

### Diary · Umberyard

Table `b0297_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Patient Feedback diary 1 · Clara Vogel Umberyard · Umberyard · 938.00
- Patient Feedback diary 2 · Soren Novak Umberyard · Umberyard · 962.00
- Patient Feedback diary 3 · Petra Vogel Umberyard · Umberyard · 986.00
- Patient Feedback diary 4 · Nolan Novak Umberyard · Umberyard · 1010.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Umberyard Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Umberyard | manager@patient-feedback.test | password | Money, crew, and suppliers |
| Jonas Novak Umberyard | staff@patient-feedback.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Patient Feedback**. The first sample already there is “Patient Feedback record 1 · Elena Vogel Umberyard · Umberyard”.
3. The lead checks **Money · Umberyard** and marks what was paid.
4. Crew changes go on **Crew · Stockholm**. Supplier changes go on **Suppliers · Patient Feedback**.
5. The day closes with a line on **Diary · Umberyard**.
6. Settings is where the owner changes the logo, the Sweden tax, or the SEK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Umberyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Umberyard uses it for the desk assistant: draft a reply, summarize **Diary · Umberyard**, or turn a healthcare note into a customer message in the language of Sweden.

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

Umberyard uses it when a SEK document has to print in the script Stockholm actually uses. An invoice prefix `UMBE-0297`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Patient Feedback stay readable in the local script. A post, a knowledge article, or a record title from **Patient Feedback** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Umberyard in Stockholm
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in SEK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sweden and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

