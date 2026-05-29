# Donut Flutter Client

This Flutter app integrates with the Laravel API in the repository root.

## Screens

- Login
- Dashboard
- Product List View
- Create/Edit Product Form
- Settings/Profile

## State Management

The app uses Provider:

- `AuthProvider` manages login, logout, token persistence, and profile data.
- `DashboardProvider` loads dashboard API stats.
- `ProductProvider` loads categories and performs product CRUD operations.

## API Base URL

Default API URL:

```bash
http://127.0.0.1:8000/api
```

Android emulator URL:

```bash
flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api
```

Desktop URL:

```bash
flutter run --dart-define=API_BASE_URL=http://127.0.0.1:8000/api
```

Use the seeded admin account for product create, edit, and delete:

```text
admin@example.com
password
```
