# Sablepost

Farm Training is the operating desk Sablepost uses in Singapore for agriculture work: customers, stock, money, and the people on the farm.

![Dashboard of Sablepost](docs/screenshots/dashboard.svg)

Farm Training is the agriculture desk Sablepost runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sablepost
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0545`
- Three roles: owner, lead, and floor
- Sample rows that name Sablepost and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 645 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sablepost uses Farm Training to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0545`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sablepost only.

## Books

### Farm Training

Table `b0545_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Field note** (`field_note`, text)
- **Owner** (`owner_name`, string)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Farm Training record 1 · Hana Tan Sablepost · Sablepost · 795.00
- Farm Training record 2 · Kenji Pham Sablepost · Sablepost · 819.00
- Farm Training record 3 · Mei Tan Sablepost · Sablepost · 843.00
- Farm Training record 4 · Sora Pham Sablepost · Sablepost · 867.00

### Accounts · Farm Training

Table `b0545_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Farm Training party 1 · Minh Tan Sablepost · Sablepost · 806.00
- Farm Training party 2 · Aya Pham Sablepost · Sablepost · 830.00
- Farm Training party 3 · Wei Tan Sablepost · Sablepost · 854.00
- Farm Training party 4 · Haruto Pham Sablepost · Sablepost · 878.00

### Money · Sablepost

Table `b0545_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Farm Training cash 1 · Linh Tan Sablepost · Sablepost · 817.00
- Farm Training cash 2 · Jiwoo Pham Sablepost · Sablepost · 841.00
- Farm Training cash 3 · An Tan Sablepost · Sablepost · 865.00
- Farm Training cash 4 · Riku Pham Sablepost · Sablepost · 889.00

### Crew · Singapore

Table `b0545_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Farm Training crew 1 · Hana Tan Sablepost · Sablepost · 828.00
- Farm Training crew 2 · Kenji Pham Sablepost · Sablepost · 852.00
- Farm Training crew 3 · Mei Tan Sablepost · Sablepost · 876.00
- Farm Training crew 4 · Sora Pham Sablepost · Sablepost · 900.00

### Suppliers · Farm Training

Table `b0545_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Farm Training supply 1 · Minh Tan Sablepost · Sablepost · 839.00
- Farm Training supply 2 · Aya Pham Sablepost · Sablepost · 863.00
- Farm Training supply 3 · Wei Tan Sablepost · Sablepost · 887.00
- Farm Training supply 4 · Haruto Pham Sablepost · Sablepost · 911.00

### Diary · Sablepost

Table `b0545_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Farm Training diary 1 · Linh Tan Sablepost · Sablepost · 850.00
- Farm Training diary 2 · Jiwoo Pham Sablepost · Sablepost · 874.00
- Farm Training diary 3 · An Tan Sablepost · Sablepost · 898.00
- Farm Training diary 4 · Riku Pham Sablepost · Sablepost · 922.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sablepost Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Sablepost | manager@farm-training.test | password | Money, crew, and suppliers |
| Kenji Pham Sablepost | staff@farm-training.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Training**. The first sample already there is “Farm Training record 1 · Hana Tan Sablepost · Sablepost”.
3. The lead checks **Money · Sablepost** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Farm Training**.
5. The day closes with a line on **Diary · Sablepost**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sablepost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sablepost uses it for the desk assistant: draft a reply, summarize **Diary · Sablepost**, or turn a agriculture note into a customer message in the language of Singapore.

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

Sablepost uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `SABL-0545`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Training stay readable in the local script. A post, a knowledge article, or a record title from **Farm Training** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sablepost in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

