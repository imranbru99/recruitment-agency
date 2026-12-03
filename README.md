# Yarrowdock

In Oslo, Yarrowdock runs Recruitment Agency as the daily book of the desk, from the first quote to the paid invoice.

![Dashboard of Yarrowdock](docs/screenshots/dashboard.svg)

Recruitment Agency is the local business desk Yarrowdock runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowdock
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0850`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowdock and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 950 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowdock uses Recruitment Agency to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0850`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowdock only.

## Books

### Recruitment Agency

Table `b0850_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Due** (`due_on`, date)
- **Finished** (`finished`, bool)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Recruitment Agency record 1 · Elena Horvat Yarrowdock · Yarrowdock · 1790.00
- Recruitment Agency record 2 · Jonas Silva Yarrowdock · Yarrowdock · 1814.00
- Recruitment Agency record 3 · Ines Horvat Yarrowdock · Yarrowdock · 1838.00
- Recruitment Agency record 4 · Hugo Silva Yarrowdock · Yarrowdock · 1862.00

### Accounts · Recruitment Agency

Table `b0850_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Recruitment Agency party 1 · Greta Horvat Yarrowdock · Yarrowdock · 1801.00
- Recruitment Agency party 2 · Luca Silva Yarrowdock · Yarrowdock · 1825.00
- Recruitment Agency party 3 · Freya Horvat Yarrowdock · Yarrowdock · 1849.00
- Recruitment Agency party 4 · Mateo Silva Yarrowdock · Yarrowdock · 1873.00

### Money · Yarrowdock

Table `b0850_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Recruitment Agency cash 1 · Clara Horvat Yarrowdock · Yarrowdock · 1812.00
- Recruitment Agency cash 2 · Soren Silva Yarrowdock · Yarrowdock · 1836.00
- Recruitment Agency cash 3 · Petra Horvat Yarrowdock · Yarrowdock · 1860.00
- Recruitment Agency cash 4 · Nolan Silva Yarrowdock · Yarrowdock · 1884.00

### Crew · Oslo

Table `b0850_crew`.

- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Recruitment Agency crew 1 · Elena Horvat Yarrowdock · Yarrowdock · 1823.00
- Recruitment Agency crew 2 · Jonas Silva Yarrowdock · Yarrowdock · 1847.00
- Recruitment Agency crew 3 · Ines Horvat Yarrowdock · Yarrowdock · 1871.00
- Recruitment Agency crew 4 · Hugo Silva Yarrowdock · Yarrowdock · 1895.00

### Suppliers · Recruitment Agency

Table `b0850_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Recruitment Agency supply 1 · Greta Horvat Yarrowdock · Yarrowdock · 1834.00
- Recruitment Agency supply 2 · Luca Silva Yarrowdock · Yarrowdock · 1858.00
- Recruitment Agency supply 3 · Freya Horvat Yarrowdock · Yarrowdock · 1882.00
- Recruitment Agency supply 4 · Mateo Silva Yarrowdock · Yarrowdock · 1906.00

### Diary · Yarrowdock

Table `b0850_diary`.

- **Owner** (`owner_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Recruitment Agency diary 1 · Clara Horvat Yarrowdock · Yarrowdock · 1845.00
- Recruitment Agency diary 2 · Soren Silva Yarrowdock · Yarrowdock · 1869.00
- Recruitment Agency diary 3 · Petra Horvat Yarrowdock · Yarrowdock · 1893.00
- Recruitment Agency diary 4 · Nolan Silva Yarrowdock · Yarrowdock · 1917.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowdock Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Yarrowdock | manager@recruitment-agency.test | password | Money, crew, and suppliers |
| Jonas Silva Yarrowdock | staff@recruitment-agency.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Recruitment Agency**. The first sample already there is “Recruitment Agency record 1 · Elena Horvat Yarrowdock · Yarrowdock”.
3. The lead checks **Money · Yarrowdock** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Recruitment Agency**.
5. The day closes with a line on **Diary · Yarrowdock**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowdock uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowdock**, or turn a local business note into a customer message in the language of Norway.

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

Yarrowdock uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `YARR-0850`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Recruitment Agency stay readable in the local script. A post, a knowledge article, or a record title from **Recruitment Agency** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowdock in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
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

