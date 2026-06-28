# Arabic RTL Quotation & Invoice System

## Requirements

- PHP 8.2+
- Laravel 12
- MySQL

## Installation

```bash
git clone https://github.com/yourusername/quotation-system.git
```

```bash
cd quotation-system
```

```bash
composer install
```

```bash
cp .env.example .env
```

Configure database.

```bash
php artisan key:generate
```

```bash
php artisan migrate --seed
```

```bash
npm install
npm run build
```

```bash
php artisan serve
```

## Features

- Customer CRUD
- Product CRUD
- Arabic RTL Invoice
- Dynamic Item Rows
- Live Totals
- Server-side Validation
- PDF Preview
- Bootstrap 5