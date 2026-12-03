# Marrowhall

Supermarket Manager is the operating desk Marrowhall uses in Berlin for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Marrowhall](docs/screenshots/dashboard.svg)

Supermarket Manager is the local business desk Marrowhall runs in Berlin, Germany. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as MwSt at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Marrowhall
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MARR-0889`
- Three roles: owner, lead, and floor
- Sample rows that name Marrowhall and are not the rows of another app
- Chat on the public site
- Germany profile: EUR, MwSt 19%, timezone Europe/Berlin, locale de_DE, address 989 Friedrichstrasse
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Marrowhall uses Supermarket Manager to keep the day's work in Berlin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MwSt, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MARR-0889`

This copy is seeded for Germany (EUR, MwSt 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Marrowhall only.

## Books

### Supermarket Manager

Table `b0889_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Reference** (`reference_code`, string)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Supermarket Manager record 1 · Elena Costa Marrowhall · Marrowhall · 2531.00
- Supermarket Manager record 2 · Jonas Moreau Marrowhall · Marrowhall · 2555.00
- Supermarket Manager record 3 · Ines Costa Marrowhall · Marrowhall · 2579.00
- Supermarket Manager record 4 · Hugo Moreau Marrowhall · Marrowhall · 2603.00

### Accounts · Supermarket Manager

Table `b0889_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Account note** (`account_note`, text)
- **Due** (`due_on`, date)

Sample rows already loaded:

- Supermarket Manager party 1 · Greta Costa Marrowhall · Marrowhall · 2542.00
- Supermarket Manager party 2 · Luca Moreau Marrowhall · Marrowhall · 2566.00
- Supermarket Manager party 3 · Freya Costa Marrowhall · Marrowhall · 2590.00
- Supermarket Manager party 4 · Mateo Moreau Marrowhall · Marrowhall · 2614.00

### Money · Marrowhall

Table `b0889_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Supermarket Manager cash 1 · Clara Costa Marrowhall · Marrowhall · 2553.00
- Supermarket Manager cash 2 · Soren Moreau Marrowhall · Marrowhall · 2577.00
- Supermarket Manager cash 3 · Petra Costa Marrowhall · Marrowhall · 2601.00
- Supermarket Manager cash 4 · Nolan Moreau Marrowhall · Marrowhall · 2625.00

### Crew · Berlin

Table `b0889_crew`.

- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Supermarket Manager crew 1 · Elena Costa Marrowhall · Marrowhall · 2564.00
- Supermarket Manager crew 2 · Jonas Moreau Marrowhall · Marrowhall · 2588.00
- Supermarket Manager crew 3 · Ines Costa Marrowhall · Marrowhall · 2612.00
- Supermarket Manager crew 4 · Hugo Moreau Marrowhall · Marrowhall · 2636.00

### Suppliers · Supermarket Manager

Table `b0889_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Supermarket Manager supply 1 · Greta Costa Marrowhall · Marrowhall · 2575.00
- Supermarket Manager supply 2 · Luca Moreau Marrowhall · Marrowhall · 2599.00
- Supermarket Manager supply 3 · Freya Costa Marrowhall · Marrowhall · 2623.00
- Supermarket Manager supply 4 · Mateo Moreau Marrowhall · Marrowhall · 2647.00

### Diary · Marrowhall

Table `b0889_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Supermarket Manager diary 1 · Clara Costa Marrowhall · Marrowhall · 2586.00
- Supermarket Manager diary 2 · Soren Moreau Marrowhall · Marrowhall · 2610.00
- Supermarket Manager diary 3 · Petra Costa Marrowhall · Marrowhall · 2634.00
- Supermarket Manager diary 4 · Nolan Moreau Marrowhall · Marrowhall · 2658.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Marrowhall Owner | admin@example.com | password | Every book, settings, and users |
| Elena Costa Marrowhall | manager@supermarket-manager.test | password | Money, crew, and suppliers |
| Jonas Moreau Marrowhall | staff@supermarket-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Supermarket Manager**. The first sample already there is “Supermarket Manager record 1 · Elena Costa Marrowhall · Marrowhall”.
3. The lead checks **Money · Marrowhall** and marks what was paid.
4. Crew changes go on **Crew · Berlin**. Supplier changes go on **Suppliers · Supermarket Manager**.
5. The day closes with a line on **Diary · Marrowhall**.
6. Settings is where the owner changes the logo, the Germany tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Marrowhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Marrowhall uses it for the desk assistant: draft a reply, summarize **Diary · Marrowhall**, or turn a local business note into a customer message in the language of Germany.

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

Marrowhall uses it when a EUR document has to print in the script Berlin actually uses. An invoice prefix `MARR-0889`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Supermarket Manager stay readable in the local script. A post, a knowledge article, or a record title from **Supermarket Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Marrowhall in Berlin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Germany and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

