# Submission Checklist

Verify before your presentation day.

## Deliverable 1 - SRS

- [ ] Complete SRS document with all 7 sections filled in:
  - [ ] Section 1: Introduction
  - [ ] Section 2: Overall Description
  - [ ] Section 3: Functional Requirements
  - [ ] Section 4: Non-Functional Requirements
  - [ ] Section 5: External Interface Requirements
  - [ ] Section 6: System Models and Diagrams
  - [ ] Section 7: Appendix
- [ ] System diagrams attached:
  - [ ] Use Case Diagram
  - [ ] ERD
  - [ ] Architecture Diagram
- [ ] PDF or DOCX format submitted to the instructor

Submission file:

```text
Add SRS file name or link here.
```

## Deliverable 2 - User Stories

- [ ] User Stories document with all epics and stories
- [ ] At least 15-20+ user stories
- [ ] Each story follows the format: As a [user], I want [goal] so that [reason]
- [ ] Acceptance Criteria included for each story using Given / When / Then format
- [ ] MoSCoW priority assigned to each story
- [ ] Story points assigned to each story
- [ ] Stories grouped into epics
- [ ] Product Backlog Summary table included with:
  - [ ] Story ID
  - [ ] Epic
  - [ ] Priority
  - [ ] Points
  - [ ] Status
- [ ] PDF or DOCX format submitted to the instructor

Submission file:

```text
Add User Stories file name or link here.
```

## Deliverable 3 - Flutter + Laravel App

- [ ] Flutter project folder included with complete source code
  - Project folder: `donut_flutter`
- [ ] Laravel project folder included with complete source code
  - Project folder: repository root
- [ ] `.env.example` included
  - File: `.env.example`
- [ ] Database SQL export file included with structure and sample data
  - Required format: `.sql`
- [ ] Project documentation included
  - File: `PROJECT_DOCUMENTATION.md`
- [ ] System overview included in documentation
- [ ] API list included in documentation
- [ ] ERD included
  - File: `docs/ERD.md`
- [ ] Member contributions included in documentation
- [ ] `README.txt` included with setup instructions for both frontend and backend

## Current Project Evidence

These items already exist in this project and can be used during checking:

- Laravel API routes: `routes/api.php`
- API authentication: Laravel Sanctum
- API CRUD endpoints: `/api/products` and `/api/orders`
- Flutter client folder: `donut_flutter`
- Flutter screens:
  - Login
  - Dashboard
  - Product List
  - Create/Edit Product Form
  - Settings/Profile
- Flutter state management: Provider
- ERD file: `docs/ERD.md`
- Project documentation file: `PROJECT_DOCUMENTATION.md`
- Laravel environment example: `.env.example`

## Final Pre-Presentation Check

- [ ] Run Laravel tests:

```bash
php artisan test
```

- [ ] Confirm Laravel API routes:

```bash
php artisan route:list --path=api
```

- [ ] Run Laravel backend:

```bash
php artisan serve
```

- [ ] Run Flutter frontend:

```bash
cd donut_flutter
flutter pub get
flutter run --dart-define=API_BASE_URL=http://127.0.0.1:8000/api
```

- [ ] Test login using seeded admin account:

```text
Email: admin@example.com
Password: password
```

- [ ] Demonstrate product create, read, update, and delete through the Flutter app
- [ ] Demonstrate API endpoints through Flutter or Postman
- [ ] Show database tables and relationships
- [ ] Make sure all group members can explain their assigned parts

## Remaining Files To Prepare

- [ ] SRS PDF or DOCX
- [ ] User Stories PDF or DOCX
- [ ] Database SQL export file
- [ ] README.txt
- [ ] Final screenshots, if required by instructor
- [ ] Repository link added to documentation
