# Donut Delight Ordering System

Donut Delight Ordering System is a Laravel-based donut shop application with a Blade web interface, REST API, admin product/order management, and a Flutter client in `donut_flutter`.

## Tech Stack

- PHP 8.2+
- Laravel 12
- Laravel Sanctum
- MySQL or MariaDB
- Composer
- Node.js and npm
- Vite
- Flutter SDK 3.4+

## Before Uploading to GitHub

Do not upload generated dependencies or private environment files. This project already ignores common files such as `.env`, `vendor`, `node_modules`, Laravel build output, and Flutter build output.

Use these steps from the project root:

```bash
git status
git add .
git commit -m "Initial Donut Delight ordering system"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
git push -u origin main
```

Replace `YOUR_USERNAME` and `YOUR_REPOSITORY` with your GitHub account and repository name.

If you already added a remote before, update it instead:

```bash
git remote set-url origin https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
git push -u origin main
```

## Installation After Cloning

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
cd YOUR_REPOSITORY
```

### 2. Install Laravel Dependencies

```bash
composer install
```

### 3. Create the Environment File

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

On macOS/Linux:

```bash
cp .env.example .env
```

### 4. Configure the Database

Create a MySQL database named:

```text
donut_system
```

Then update these values in `.env` if your local database settings are different:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donut_system
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate the Laravel App Key

```bash
php artisan key:generate
```

### 6. Run Migrations and Seeders

```bash
php artisan migrate:fresh --seed
```

This creates the tables and sample data, including these login accounts:

```text
Admin:
Email: admin@example.com
Password: password

Customer:
Email: test@example.com
Password: password
```

### 7. Install Frontend Dependencies

```bash
npm install
```

For development:

```bash
npm run dev
```

For production build:

```bash
npm run build
```

### 8. Start the Laravel Server

Open another terminal and run:

```bash
php artisan serve
```

The Laravel app will run at:

```text
http://127.0.0.1:8000
```

The API base URL is:

```text
http://127.0.0.1:8000/api
```

## Flutter Client Setup

The Flutter app is inside the `donut_flutter` folder.

### 1. Install Flutter Dependencies

```bash
cd donut_flutter
flutter pub get
```

### 2. Run on Desktop

```bash
flutter run --dart-define=API_BASE_URL=http://127.0.0.1:8000/api
```

### 3. Run on Android Emulator

Use `10.0.2.2` so the emulator can reach the Laravel server running on your computer:

```bash
flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api
```

### 4. Run on a Physical Phone

Start Laravel so other devices on your Wi-Fi can access it:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Then run Flutter using your computer's local network IP address:

```bash
flutter run --dart-define=API_BASE_URL=http://YOUR_COMPUTER_IP:8000/api
```

Example:

```bash
flutter run --dart-define=API_BASE_URL=http://192.168.1.10:8000/api
```

## Useful Commands

Run Laravel tests:

```bash
php artisan test
```

Run Flutter tests:

```bash
cd donut_flutter
flutter test
```

Clear Laravel cached configuration:

```bash
php artisan config:clear
php artisan cache:clear
```

Reset and reseed the database:

```bash
php artisan migrate:fresh --seed
```

## Troubleshooting

- If the app cannot connect to MySQL, confirm that MySQL is running and that `.env` contains the correct database name, username, and password.
- If Flutter cannot connect to the API on Android emulator, use `http://10.0.2.2:8000/api` instead of `http://127.0.0.1:8000/api`.
- If Flutter cannot connect from a physical phone, use `php artisan serve --host=0.0.0.0 --port=8000`, use your computer's Wi-Fi IP address, and allow the connection through your firewall.
- If environment changes are not applied, run `php artisan config:clear`.
