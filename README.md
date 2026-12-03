# Beaconroom

In Medellin, Beaconroom runs Library Manager as the daily book of the campus, from the first quote to the paid invoice.

![Dashboard of Beaconroom](docs/screenshots/dashboard.svg)

Library Manager is the education desk Beaconroom runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beaconroom
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0378`
- Three roles: owner, lead, and floor
- Sample rows that name Beaconroom and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 478 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beaconroom uses Library Manager to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0378`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beaconroom only.

## Books

### Library Manager

Table `b0378_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Class note** (`class_note`, text)
- **Location** (`location_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Library Manager record 1 · Mateo Fernandes Beaconroom · Beaconroom · 2422.00
- Library Manager record 2 · Sofia Ibarra Beaconroom · Beaconroom · 2446.00
- Library Manager record 3 · Camila Fernandes Beaconroom · Beaconroom · 2470.00
- Library Manager record 4 · Andre Ibarra Beaconroom · Beaconroom · 2494.00

### Accounts · Library Manager

Table `b0378_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Credit ok** (`credit_ok`, bool)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Library Manager party 1 · Lucia Fernandes Beaconroom · Beaconroom · 2433.00
- Library Manager party 2 · Diego Ibarra Beaconroom · Beaconroom · 2457.00
- Library Manager party 3 · Valentina Fernandes Beaconroom · Beaconroom · 2481.00
- Library Manager party 4 · Noah Ibarra Beaconroom · Beaconroom · 2505.00

### Money · Beaconroom

Table `b0378_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Library Manager cash 1 · Isabella Fernandes Beaconroom · Beaconroom · 2444.00
- Library Manager cash 2 · Leo Ibarra Beaconroom · Beaconroom · 2468.00
- Library Manager cash 3 · Maya Fernandes Beaconroom · Beaconroom · 2492.00
- Library Manager cash 4 · Owen Ibarra Beaconroom · Beaconroom · 2516.00

### Crew · Medellin

Table `b0378_crew`.

- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Library Manager crew 1 · Mateo Fernandes Beaconroom · Beaconroom · 2455.00
- Library Manager crew 2 · Sofia Ibarra Beaconroom · Beaconroom · 2479.00
- Library Manager crew 3 · Camila Fernandes Beaconroom · Beaconroom · 2503.00
- Library Manager crew 4 · Andre Ibarra Beaconroom · Beaconroom · 2527.00

### Suppliers · Library Manager

Table `b0378_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Library Manager supply 1 · Lucia Fernandes Beaconroom · Beaconroom · 2466.00
- Library Manager supply 2 · Diego Ibarra Beaconroom · Beaconroom · 2490.00
- Library Manager supply 3 · Valentina Fernandes Beaconroom · Beaconroom · 2514.00
- Library Manager supply 4 · Noah Ibarra Beaconroom · Beaconroom · 2538.00

### Diary · Beaconroom

Table `b0378_diary`.

- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Library Manager diary 1 · Isabella Fernandes Beaconroom · Beaconroom · 2477.00
- Library Manager diary 2 · Leo Ibarra Beaconroom · Beaconroom · 2501.00
- Library Manager diary 3 · Maya Fernandes Beaconroom · Beaconroom · 2525.00
- Library Manager diary 4 · Owen Ibarra Beaconroom · Beaconroom · 2549.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beaconroom Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Beaconroom | manager@library-manager.test | password | Money, crew, and suppliers |
| Sofia Ibarra Beaconroom | staff@library-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Library Manager**. The first sample already there is “Library Manager record 1 · Mateo Fernandes Beaconroom · Beaconroom”.
3. The lead checks **Money · Beaconroom** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Library Manager**.
5. The day closes with a line on **Diary · Beaconroom**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beaconroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beaconroom uses it for the desk assistant: draft a reply, summarize **Diary · Beaconroom**, or turn a education note into a customer message in the language of Colombia.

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

Beaconroom uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `BEAC-0378`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Library Manager stay readable in the local script. A post, a knowledge article, or a record title from **Library Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beaconroom in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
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

