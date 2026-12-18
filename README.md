# Support Engineer Ticket System

A Laravel-based ticket management system used for a Software Support Engineer practical assessment. This project covers basic ticket management, database setup, reporting, troubleshooting and common support scenarios.

The repository also includes my answers to the practical assessment tasks, including SQL queries, log analysis, ticket prioritisation and troubleshooting approaches.

## Project Overview

The application provides a ticket management interface where support tickets can be viewed and managed.

The assessment work focuses on understanding how a support engineer handles real-world issues, investigates application problems, works with databases and communicates technical findings.

## Technology Stack

- **Backend:** Laravel 11, PHP
- **Frontend:** React, Tailwind CSS
- **Build Tool:** Vite
- **Database:** SQLite
- **Dependency Management:** Composer, npm

## Project Structure

The Laravel application is located inside `support-ops/ticket-system-main/`.

```text
support-engineer-ticket-system-nuwan/
│
├── support-ops/
│   ├── backup-db.sh
│   ├── check-escalations.php
│   └── ticket-system-main/
│       ├── app/
│       ├── bootstrap/
│       ├── config/
│       ├── database/
│       ├── public/
│       ├── resources/
│       ├── routes/
│       ├── storage/
│       ├── .env.example
│       ├── artisan
│       ├── composer.json
│       └── package.json
│
├── Practical-Tasks.md
├── Hands-On-Practical-Report.md
└── README.md
```

## Assessment Tasks

### 1. Application Setup

- Set up the Laravel application locally.
- Install PHP dependencies using Composer.
- Configure the environment and SQLite database.
- Run database migrations and seed sample ticket records.
- Start the Laravel development server.

### 2. Ticket Management

- Reviewed the existing ticket management implementation.
- Checked how ticket priorities are displayed.
- Confirmed priority-based colour coding:
  - High – Red
  - Medium – Yellow
  - Low – Green

### 3. Ticket Reporting

Implemented a custom Artisan command:

```bash
php artisan tickets:report
```

The report includes:

- Total number of tickets.
- Open and closed ticket counts.
- Open tickets grouped by priority.
- Average resolution time, where available.
- Age of the oldest open high-priority ticket.

CSV output is also supported:

```bash
php artisan tickets:report --csv
```

The CSV report is saved under:

```text
storage/app/reports/
```

### 4. Practical Support Scenarios

The assessment documentation covers:

- Ticket prioritisation based on business impact.
- Application log analysis.
- Database connection troubleshooting.
- SQL queries for attendance and inactive users.
- Safe invoice total correction.
- Network printer troubleshooting.
- Jira ticket preparation.
- Basic help desk documentation.

### 5. Invoice Investigation

An invoice mismatch scenario was investigated.

**Invoice:** INV-1042

| Description | Amount |
|---|---:|
| Stored invoice total | LKR 45,000 |
| Active invoice items | LKR 43,500 |
| Difference | LKR 1,500 |

The difference matches a soft-deleted invoice item. The investigation includes the SQL query, findings, expected result and escalation details.

## Running the Project

### Requirements

- PHP 8.2 or higher
- Composer 2+
- Node.js 18+
- npm

PHP 8.4 was used during local setup.

### 1. Clone the Repository

```bash
git clone https://github.com/nuwanmataraarachchi/support-engineer-ticket-system-nuwan.git
cd support-engineer-ticket-system-nuwan
```

### 2. Navigate to the Laravel Project

```bash
cd support-ops/ticket-system-main
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env`:

```env
DB_CONNECTION=sqlite
```

Create the SQLite database file:

```bash
touch database/database.sqlite
```

### 5. Run Migrations and Seed Data

```bash
php artisan migrate
php artisan db:seed
```

### 6. Install Frontend Dependencies

```bash
npm install
```

### 7. Start the Application

Start the Laravel server:

```bash
php artisan serve
```

In a separate terminal, start Vite:

```bash
npm run dev
```

Open the application in your browser:

```text
http://127.0.0.1:8000/tickets
```

If port 8000 is already in use, Laravel may start on another available port. Use the URL displayed in the terminal.

## Running the Ticket Report

From the Laravel project directory:

```bash
php artisan tickets:report
```

To generate a CSV report:

```bash
php artisan tickets:report --csv
```

## Assessment Documentation

| Document | Description |
|---|---|
| `Practical-Tasks.md` | Practical task answers and invoice investigation |
| `Hands-On-Practical-Report.md` | Ticket prioritisation, log analysis, SQL and support scenarios |
| `README.md` | Project overview and setup instructions |

## Notes

- The project uses SQLite for local development.
- The reporting command uses the available ticket database fields.
- Average resolution time depends on the available ticket timestamps.
- Production database changes should always be verified and performed with proper authorisation.
- Environment files, database files, dependencies and sensitive credentials should not be committed to GitHub.

## Author

**Nuwan Mataraarachchi**

GitHub: [nuwanmataraarachchi](https://github.com/nuwanmataraarachchi)
