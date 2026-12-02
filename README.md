# Cedardesk

Cedardesk's Restaurant Budget is the restaurant record: a customer, a job, a price, and the person who did the work.

![Dashboard of Cedardesk](docs/screenshots/dashboard.svg)

Restaurant Budget is the restaurant desk Cedardesk runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedardesk
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0103`
- Three roles: owner, lead, and floor
- Sample rows that name Cedardesk and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 203 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedardesk uses Restaurant Budget to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0103`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedardesk only.

## Books

### Restaurant Budget

Table `b0103_record`.

- **Budget name** (`budget_name`, string)
- **Period** (`period_label`, string)
- **Planned** (`planned_amt`, decimal)
- **Budget note** (`budget_note`, text)
- **Table** (`table_code`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Restaurant Budget record 1 · Mateo Ibarra Cedardesk · Cedardesk · 1997.00
- Restaurant Budget record 2 · Sofia Fernandes Cedardesk · Cedardesk · 2021.00
- Restaurant Budget record 3 · Camila Ibarra Cedardesk · Cedardesk · 2045.00
- Restaurant Budget record 4 · Andre Fernandes Cedardesk · Cedardesk · 2069.00

### Accounts · Restaurant Budget

Table `b0103_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Phone** (`phone_no`, string)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Restaurant Budget party 1 · Lucia Ibarra Cedardesk · Cedardesk · 2008.00
- Restaurant Budget party 2 · Diego Fernandes Cedardesk · Cedardesk · 2032.00
- Restaurant Budget party 3 · Valentina Ibarra Cedardesk · Cedardesk · 2056.00
- Restaurant Budget party 4 · Noah Fernandes Cedardesk · Cedardesk · 2080.00

### Money · Cedardesk

Table `b0103_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Restaurant Budget cash 1 · Isabella Ibarra Cedardesk · Cedardesk · 2019.00
- Restaurant Budget cash 2 · Leo Fernandes Cedardesk · Cedardesk · 2043.00
- Restaurant Budget cash 3 · Maya Ibarra Cedardesk · Cedardesk · 2067.00
- Restaurant Budget cash 4 · Owen Fernandes Cedardesk · Cedardesk · 2091.00

### Crew · Buenos Aires

Table `b0103_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Restaurant Budget crew 1 · Mateo Ibarra Cedardesk · Cedardesk · 2030.00
- Restaurant Budget crew 2 · Sofia Fernandes Cedardesk · Cedardesk · 2054.00
- Restaurant Budget crew 3 · Camila Ibarra Cedardesk · Cedardesk · 2078.00
- Restaurant Budget crew 4 · Andre Fernandes Cedardesk · Cedardesk · 2102.00

### Suppliers · Restaurant Budget

Table `b0103_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Restaurant Budget supply 1 · Lucia Ibarra Cedardesk · Cedardesk · 2041.00
- Restaurant Budget supply 2 · Diego Fernandes Cedardesk · Cedardesk · 2065.00
- Restaurant Budget supply 3 · Valentina Ibarra Cedardesk · Cedardesk · 2089.00
- Restaurant Budget supply 4 · Noah Fernandes Cedardesk · Cedardesk · 2113.00

### Diary · Cedardesk

Table `b0103_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Restaurant Budget diary 1 · Isabella Ibarra Cedardesk · Cedardesk · 2052.00
- Restaurant Budget diary 2 · Leo Fernandes Cedardesk · Cedardesk · 2076.00
- Restaurant Budget diary 3 · Maya Ibarra Cedardesk · Cedardesk · 2100.00
- Restaurant Budget diary 4 · Owen Fernandes Cedardesk · Cedardesk · 2124.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedardesk Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Ibarra Cedardesk | manager@restaurant-budget.test | password | Money, crew, and suppliers |
| Sofia Fernandes Cedardesk | staff@restaurant-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Budget**. The first sample already there is “Restaurant Budget record 1 · Mateo Ibarra Cedardesk · Cedardesk”.
3. The lead checks **Money · Cedardesk** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Restaurant Budget**.
5. The day closes with a line on **Diary · Cedardesk**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedardesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedardesk uses it for the desk assistant: draft a reply, summarize **Diary · Cedardesk**, or turn a restaurant note into a customer message in the language of Argentina.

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

Cedardesk uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `CEDA-0103`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Budget stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedardesk in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

