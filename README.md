# Hearthhall

Bakery Manager at Hearthhall is how a Medellin desk opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Hearthhall](docs/screenshots/dashboard.svg)

Bakery Manager is the local business desk Hearthhall runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Hearthhall
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HEAR-0884`
- Three roles: owner, lead, and floor
- Sample rows that name Hearthhall and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 984 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Hearthhall uses Bakery Manager to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HEAR-0884`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Hearthhall only.

## Books

### Bakery Manager

Table `b0884_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Bakery Manager record 1 · Mateo Santos Hearthhall · Hearthhall · 2436.00
- Bakery Manager record 2 · Sofia Oliveira Hearthhall · Hearthhall · 2460.00
- Bakery Manager record 3 · Camila Santos Hearthhall · Hearthhall · 2484.00
- Bakery Manager record 4 · Andre Oliveira Hearthhall · Hearthhall · 2508.00

### Accounts · Bakery Manager

Table `b0884_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Bakery Manager party 1 · Lucia Santos Hearthhall · Hearthhall · 2447.00
- Bakery Manager party 2 · Diego Oliveira Hearthhall · Hearthhall · 2471.00
- Bakery Manager party 3 · Valentina Santos Hearthhall · Hearthhall · 2495.00
- Bakery Manager party 4 · Noah Oliveira Hearthhall · Hearthhall · 2519.00

### Money · Hearthhall

Table `b0884_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Bakery Manager cash 1 · Isabella Santos Hearthhall · Hearthhall · 2458.00
- Bakery Manager cash 2 · Leo Oliveira Hearthhall · Hearthhall · 2482.00
- Bakery Manager cash 3 · Maya Santos Hearthhall · Hearthhall · 2506.00
- Bakery Manager cash 4 · Owen Oliveira Hearthhall · Hearthhall · 2530.00

### Crew · Medellin

Table `b0884_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Bakery Manager crew 1 · Mateo Santos Hearthhall · Hearthhall · 2469.00
- Bakery Manager crew 2 · Sofia Oliveira Hearthhall · Hearthhall · 2493.00
- Bakery Manager crew 3 · Camila Santos Hearthhall · Hearthhall · 2517.00
- Bakery Manager crew 4 · Andre Oliveira Hearthhall · Hearthhall · 2541.00

### Suppliers · Bakery Manager

Table `b0884_supply`.

- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Bakery Manager supply 1 · Lucia Santos Hearthhall · Hearthhall · 2480.00
- Bakery Manager supply 2 · Diego Oliveira Hearthhall · Hearthhall · 2504.00
- Bakery Manager supply 3 · Valentina Santos Hearthhall · Hearthhall · 2528.00
- Bakery Manager supply 4 · Noah Oliveira Hearthhall · Hearthhall · 2552.00

### Diary · Hearthhall

Table `b0884_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)

Sample rows already loaded:

- Bakery Manager diary 1 · Isabella Santos Hearthhall · Hearthhall · 2491.00
- Bakery Manager diary 2 · Leo Oliveira Hearthhall · Hearthhall · 2515.00
- Bakery Manager diary 3 · Maya Santos Hearthhall · Hearthhall · 2539.00
- Bakery Manager diary 4 · Owen Oliveira Hearthhall · Hearthhall · 2563.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Hearthhall Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Hearthhall | manager@bakery-manager.test | password | Money, crew, and suppliers |
| Sofia Oliveira Hearthhall | staff@bakery-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Bakery Manager**. The first sample already there is “Bakery Manager record 1 · Mateo Santos Hearthhall · Hearthhall”.
3. The lead checks **Money · Hearthhall** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Bakery Manager**.
5. The day closes with a line on **Diary · Hearthhall**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Hearthhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Hearthhall uses it for the desk assistant: draft a reply, summarize **Diary · Hearthhall**, or turn a local business note into a customer message in the language of Colombia.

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

Hearthhall uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `HEAR-0884`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Bakery Manager stay readable in the local script. A post, a knowledge article, or a record title from **Bakery Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Hearthhall in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

