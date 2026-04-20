# Credit Card Offers — Laravel Frontend

A Laravel 12 web application that serves as the read-only frontend for Sri Lankan credit card offers. The database is populated by a separate [Python scraper](../credit-card-scraper/) — this app only reads.

## Tech Stack

- **PHP 8.2+** / **Laravel 12**
- **MySQL** (raw SQL via `DB::select()` — no Eloquent models)
- **Vite** for frontend assets

## Pages

| Route | Description |
|---|---|
| `/` | Homepage — stats, top offers, bank list, categories |
| `/merchants` | Filterable merchant listing (by category, bank, search, sort) |
| `/compare` | Side-by-side credit card comparison (`?cards=1,5,12`) |

## API Endpoints

| Endpoint | Description |
|---|---|
| `GET /api/search?q=` | Search offers by merchant name (with fuzzy suggestions) |
| `GET /api/stats` | Database stats (bank/card/merchant/offer counts) |
| `GET /api/banks` | List all banks with card and offer counts |
| `GET /api/top-offers` | Top offers by discount (`?category=`, `?bank=`, `?limit=`) |

## Project Structure

```
app/
├── Http/Controllers/
│   ├── HomeController.php        # Homepage
│   ├── MerchantController.php    # Merchant listing with filters
│   ├── CompareController.php     # Card comparison tool
│   └── ApiController.php         # JSON API endpoints
├── Services/
│   └── OfferRepository.php       # All database queries (read-only)
resources/views/
├── index.blade.php               # Homepage view
├── merchants.blade.php           # Merchant listing view
└── compare.blade.php             # Card comparison view
```

## Database

This app reads from a MySQL database (`cc_scraper`) with the following tables:

- `banks` — Bank names, slugs, websites
- `cards` — Card details (name, tier, type, fees, features)
- `merchants` — Merchant names, categories, normalized names
- `offers` — Discount offers with validity dates and conditions
- `card_offers` — Many-to-many link between cards and offers

All writes are owned by the Python scraper.

## Setup

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL with the `cc_scraper` database (populated by the Python scraper)

### Install

```bash
git clone <repo-url>
cd credit-card-scraper-laravel

# One-command setup (install deps, generate key, run migrations, build assets)
composer setup
```

Or manually:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### Configure

Update `.env` with your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cc_scraper
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Run

```bash
# Development (serves app + queue + logs + vite concurrently)
composer dev

# Or just the PHP server
php artisan serve
```

The app will be available at `http://localhost:8000`.

## Key Features

- **Merchant search** with fuzzy matching (SOUNDEX + prefix)
- **Merchant name normalization** — strips common suffixes (plc, ltd, lanka, etc.)
- **Filtering** by category, bank, and sort order (popular, discount, name, banks)
- **Credit card comparison** — select multiple cards to compare side-by-side
- **Top offers** ranked by discount percentage

## License

[MIT](https://opensource.org/licenses/MIT)
