# Cedarroom

Tax Tracker Education is the operating desk Cedarroom uses in Lagos for education work: customers, stock, money, and the people on the campus.

![Dashboard of Cedarroom](docs/screenshots/dashboard.svg)

Tax Tracker Education is the education desk Cedarroom runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedarroom
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0353`
- Three roles: owner, lead, and floor
- Sample rows that name Cedarroom and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 453 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedarroom uses Tax Tracker Education to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0353`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedarroom only.

## Books

### Tax Tracker Education

Table `b0353_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Fee balance** (`fee_balance`, decimal)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Tax Tracker Education record 1 · Amara Diallo Cedarroom · Cedarroom · 1947.00
- Tax Tracker Education record 2 · Chika Bello Cedarroom · Cedarroom · 1971.00
- Tax Tracker Education record 3 · Kwame Diallo Cedarroom · Cedarroom · 1995.00
- Tax Tracker Education record 4 · Amina Bello Cedarroom · Cedarroom · 2019.00

### Accounts · Tax Tracker Education

Table `b0353_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Customer since** (`since_on`, date)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Tax Tracker Education party 1 · Jelani Diallo Cedarroom · Cedarroom · 1958.00
- Tax Tracker Education party 2 · Zuri Bello Cedarroom · Cedarroom · 1982.00
- Tax Tracker Education party 3 · Kofi Diallo Cedarroom · Cedarroom · 2006.00
- Tax Tracker Education party 4 · Ayo Bello Cedarroom · Cedarroom · 2030.00

### Money · Cedarroom

Table `b0353_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Tax Tracker Education cash 1 · Imani Diallo Cedarroom · Cedarroom · 1969.00
- Tax Tracker Education cash 2 · Thabo Bello Cedarroom · Cedarroom · 1993.00
- Tax Tracker Education cash 3 · Nia Diallo Cedarroom · Cedarroom · 2017.00
- Tax Tracker Education cash 4 · Sefu Bello Cedarroom · Cedarroom · 2041.00

### Crew · Lagos

Table `b0353_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Tax Tracker Education crew 1 · Amara Diallo Cedarroom · Cedarroom · 1980.00
- Tax Tracker Education crew 2 · Chika Bello Cedarroom · Cedarroom · 2004.00
- Tax Tracker Education crew 3 · Kwame Diallo Cedarroom · Cedarroom · 2028.00
- Tax Tracker Education crew 4 · Amina Bello Cedarroom · Cedarroom · 2052.00

### Suppliers · Tax Tracker Education

Table `b0353_supply`.

- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Tax Tracker Education supply 1 · Jelani Diallo Cedarroom · Cedarroom · 1991.00
- Tax Tracker Education supply 2 · Zuri Bello Cedarroom · Cedarroom · 2015.00
- Tax Tracker Education supply 3 · Kofi Diallo Cedarroom · Cedarroom · 2039.00
- Tax Tracker Education supply 4 · Ayo Bello Cedarroom · Cedarroom · 2063.00

### Diary · Cedarroom

Table `b0353_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Tax Tracker Education diary 1 · Imani Diallo Cedarroom · Cedarroom · 2002.00
- Tax Tracker Education diary 2 · Thabo Bello Cedarroom · Cedarroom · 2026.00
- Tax Tracker Education diary 3 · Nia Diallo Cedarroom · Cedarroom · 2050.00
- Tax Tracker Education diary 4 · Sefu Bello Cedarroom · Cedarroom · 2074.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedarroom Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Cedarroom | manager@tax-tracker-education.test | password | Money, crew, and suppliers |
| Chika Bello Cedarroom | staff@tax-tracker-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Tax Tracker Education**. The first sample already there is “Tax Tracker Education record 1 · Amara Diallo Cedarroom · Cedarroom”.
3. The lead checks **Money · Cedarroom** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Tax Tracker Education**.
5. The day closes with a line on **Diary · Cedarroom**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedarroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedarroom uses it for the desk assistant: draft a reply, summarize **Diary · Cedarroom**, or turn a education note into a customer message in the language of Nigeria.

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

Cedarroom uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `CEDA-0353`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Tax Tracker Education stay readable in the local script. A post, a knowledge article, or a record title from **Tax Tracker Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedarroom in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

