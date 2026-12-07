# KFHI Volleyball QR Scanning and Activity Management System

A Laravel web application for managing child participants and guardians during the KFHI volleyball tournament. The system provides QR-code scanning, attendance and meal tracking, guardian management, live division reports, printable QR cards, and spreadsheet exports.

## Key Features

- Scan child QR codes with a device camera or enter a Division and Child number manually.
- Display child, division, QR, attendance, refreshment, and lunch information.
- Mark or undo child attendance, refreshments, and lunch.
- Register additional guardians for a child.
- Track attendance, refreshments, and lunch separately for each guardian.
- Prevent removal of guardians that already have completed activities.
- View live tournament totals and division-wise progress.
- Export tournament activity records to Excel (`.xlsx`) or CSV.
- Generate QR-code image files for every registered child.
- Generate an A4 PDF containing eight QR cards for each division.

## Tournament Structure

The seeded database contains:

- 25 divisions
- 8 children per division
- 200 children in total
- A unique QR code for each child

QR codes use the format:

```text
KFHI-DXX-CXX
```

Example: `KFHI-D01-C08` identifies Division 01, Child 08.

## Activity Dashboard

The dashboard tracks separate totals for children and guardians:

- Child attendance
- Guardian attendance
- Child refreshments
- Guardian refreshments
- Child lunch
- Guardian lunch

The division report shows completion counts and progress percentages for all six activity categories.

## Technology Stack

- PHP 8.2 or newer
- Laravel 12
- MySQL/MariaDB through XAMPP
- Blade templates
- Tailwind CSS 4 and Vite
- JavaScript
- html5-qrcode 2.3.8 for browser camera scanning
- Maatwebsite/Laravel Excel for Excel and CSV exports
- DomPDF for division QR PDF generation
- BaconQrCode for SVG QR-code generation

## Requirements

- PHP 8.2+
- Composer 2
- Node.js 18+ and npm
- XAMPP with Apache and MySQL/MariaDB running
- Camera access in a secure browser context (`localhost` or HTTPS)
- PHP MySQL extensions enabled

Required PHP extensions depend on the selected database and export features, but commonly include:

- `pdo_mysql`
- `mbstring`
- `openssl`
- `fileinfo`
- `gd` or `imagick`

## Installation

From the project directory:

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

### Configure XAMPP MySQL

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin`.
3. Create a database named `kfhi_volleyball`.
4. Confirm the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kfhi_volleyball
DB_USERNAME=root
DB_PASSWORD=
```

The default XAMPP MySQL username is usually `root` and the password is empty. If you changed the XAMPP MySQL password or created another database user, update `DB_USERNAME` and `DB_PASSWORD` accordingly.

Clear cached configuration after changing `.env`:

```powershell
php artisan optimize:clear
```

Run all migrations and seed the divisions, children, and initial activity records:

```powershell
php artisan migrate --seed
```

Create the public storage link:

```powershell
php artisan storage:link
```

Build frontend assets:

```powershell
npm run build
```

Start the application:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser.

For development with hot asset reloading, run Vite in a separate terminal:

```powershell
npm run dev
```

## Generating QR Codes

Generate the SVG QR-code file for every child:

```powershell
php artisan qrcodes:generate
```

Generated files are stored in:

```text
storage/app/public/qrcodes
```

The public URLs are available through `storage/qrcodes/<QR-CODE>.svg` after `php artisan storage:link`.

## Generating Division QR PDFs

QR PDF generation requires each division to contain exactly eight children and requires the child QR SVG files to exist first.

```powershell
php artisan qrcodes:generate
php artisan division-pdfs:generate
```

Generated PDFs are stored in:

```text
storage/app/public/division-pdfs
```

Each PDF is one A4 page divided into two columns and four rows, containing eight printable QR cards.

## Using the Scanner

### Camera Scanning

1. Open the application in a supported browser.
2. Select **Start Camera**.
3. Allow camera permission.
4. Point the rear camera at a child QR card.
5. The scanner stops after a successful match and loads the child's details.
6. Update child or guardian activities from the activity panel.

The browser camera library uses the device's rear-facing camera by default.

### Manual Entry

1. Enter a division number from `01` to `25`.
2. Enter a child number from `01` to `08`.
3. Select **Find Child**.

The application constructs the same QR-code identifier used by the camera scanner.

## Managing Guardians

Every child may have multiple numbered guardian records.

- **Add Another Guardian** creates the next guardian number.
- Guardian activity buttons update attendance, refreshments, and lunch independently.
- Undo actions reset a guardian activity and clear its completion timestamp.
- A guardian can be removed only while all three guardian activities are incomplete.
- Guardian activity updates are protected by database transactions and row locking.

## Exporting Records

The export panel supports:

- Export by division or all divisions
- Excel (`.xlsx`) download
- CSV download

Exports contain division, child, QR-code, child activity, and guardian activity fields. Files use timestamped names such as:

```text
kfhi-activity-report-all-divisions-20261207-153801.xlsx
kfhi-activity-report-division-01-20261207-153801.csv
```

## Database Schema

Main tables:

| Table | Purpose |
| --- | --- |
| `divisions` | Division number and name |
| `children` | Child number, name, division, and unique QR code |
| `attendance` | Child attendance and legacy guardian fields |
| `refreshments` | Child refreshments and legacy guardian fields |
| `lunches` | Child lunch and legacy guardian fields |
| `child_guardians` | Individual guardian activity records |

Key behavior:

- Each child belongs to one division.
- QR codes are unique.
- A child number is unique within a division.
- A guardian number is unique within a child's guardian list.
- Activity timestamps are stored when a status is marked complete and cleared when it is undone.
- Removing a child cascades its attendance, refreshment, lunch, and guardian records.

## Useful Commands

```powershell
# Clear cached configuration
php artisan optimize:clear

# Run migrations
php artisan migrate

# Reset and seed local data
php artisan migrate:fresh --seed

# Start the Laravel server
php artisan serve

# Build frontend assets
npm run build

# Start Vite
npm run dev

# Generate child QR SVG files
php artisan qrcodes:generate

# Generate division QR PDFs
php artisan division-pdfs:generate

# Run tests
php artisan test
```

## MySQL Configuration

The application uses MySQL/MariaDB through XAMPP. Update `.env` with the database connection details:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kfhi_volleyball
DB_USERNAME=root
DB_PASSWORD=
```

Create the database, then run:

```powershell
php artisan migrate --seed
```

## Production Notes

- Configure `.env` with `APP_ENV=production` and `APP_DEBUG=false`.
- Set a strong `APP_KEY` and secure database credentials.
- Build assets before deployment: `npm run build`.
- Configure the web server document root as `public/`.
- Create a scheduled backup for the database.
- Enable HTTPS for reliable camera and secure-browser access.
- Run `php artisan optimize` after deployment.
- Ensure `storage/` and `bootstrap/cache/` are writable.
- Ensure `storage/app/public` is available through a public storage link.

## Testing

Run the project test suite:

```powershell
php artisan test
```

The existing Laravel test structure is in `tests/`; additional feature tests should cover QR lookup, activity updates, guardian restrictions, exports, and seed data.
