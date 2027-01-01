# Forms & Leads for LaveroAdmin

Build public contact/lead forms and manage incoming submissions with statuses and manager notes.

## Requirements

- PHP >= 8.1
- `laveroadmin/laveroadmin`: `^1.0`

## Installation

```bash
composer require laveroadmin/forms
php artisan migrate
php artisan admin:import forms
```

## Features

- Create and manage public forms (`web_forms` table) with custom field schemas
- Public submission endpoint: `POST /forms/{slug}/submit` with built-in honeypot anti-spam protection
- Submissions inbox (`web_form_submissions` table) with statuses, notes, and IP tracking
- Full English and Russian localization

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish forms
php artisan vendor:publish --tag=lavero-admin-forms-lang
php artisan vendor:publish --tag=lavero-admin-forms-migrations
```

## License

The MIT License (MIT). See [LICENSE](LICENSE).
