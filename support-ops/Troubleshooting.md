# Troubleshooting Guide

## Customer Support Ticket Management System

**Technology:** Laravel 11, React, Vite, Tailwind CSS and SQLite/MySQL.

This guide covers five common issues that may happen during development or while using the ticket management system. It includes basic checks to identify the cause before making changes.

---.

## 1. Validation errors are not showing in React

**Problem:**

A user submits the create or edit ticket form with missing or invalid information, but the validation error messages are not displayed in the React interface.

**Possible causes:**
- Laravel validation is working, but the errors are not passed to React.
- The Blade view is missing the `data-errors` attribute.
- React is reading the wrong DOM element or dataset property.
- The form is not displaying the received errors.

**Diagnosis steps:**

1. Submit the form with an empty customer name or issue description.
2. Open browser Developer Tools using `F12` or `Cmd + Option + I`.
3. Check the Network tab and inspect the form submission response.
4. Check whether Laravel returns validation errors.
5. Inspect the page HTML and look for the `data-errors` attribute.
6. Check the browser Console for JavaScript errors.

**Fix:**

The Blade view should pass Laravel validation errors to React.

Example:

```php
data-errors='@json($errors->all())'
```

In the React component, read the errors from the correct DOM element:

```javascript
const formElement = document.getElementById('create-ticket-app');

const errors = JSON.parse(formElement.dataset.errors || '[]');
```

Display the errors in the form so the user can understand what needs to be corrected.

If Laravel is returning the errors correctly but React is not displaying them, check the React error-handling logic rather than changing the backend validation rules.

---

## 2. Vite is not hot-reloading frontend changes

**Problem:**

Changes made to React components or CSS files are not appearing in the browser automatically.

**Possible causes:**
- The Vite development server is not running.
- Node.js dependencies are missing.
- The browser is loading previously built production assets.
- A JavaScript compilation error is preventing updates.
- The application is being accessed using an incorrect URL.

**Diagnosis steps:**

1. Check whether the Vite server is running.
2. Open the terminal where `npm run dev` was started.
3. Look for compilation errors or warnings.
4. Check the browser Console for JavaScript errors.
5. Check the Network tab for failed JavaScript or CSS requests.
6. Confirm that the application is using the Vite development server.

**Fix:**

From the Laravel project directory, run:

```bash
npm install
npm run dev
```

Keep this terminal running while developing.

If the issue continues, stop Vite using `Ctrl + C` and start it again:

```bash
npm run dev
```

If dependencies appear to be missing, reinstall them:

```bash
npm install
```

For production assets, use:

```bash
npm run build
```

Remember: `npm run build` creates production assets. During normal development, use `npm run dev` for hot reloading.

---

## 3. Database connection lost or database errors

**Problem:**

The application displays a database connection error, tickets fail to load, or Laravel cannot execute database queries.

**Possible causes:**
- Database service is stopped (when using MySQL).
- Incorrect database settings in the `.env` file.
- Database file is missing when using SQLite.
- Database migrations have not been executed.
- Laravel is using cached configuration.

**Diagnosis steps:**

1. Check the error message displayed by Laravel.
2. Open the `.env` file and verify the database configuration.
3. Confirm which database connection is being used.
4. If using MySQL, check whether the MySQL service is running.
5. If using SQLite, confirm that `database/database.sqlite` exists.
6. Check whether the required tables have been created.

Useful commands:

```bash
php artisan config:clear
php artisan migrate:status
```

To check the SQLite database file:

```bash
ls -l database/database.sqlite
```

**Fix:**

For this local SQLite setup, make sure `.env` contains:

```env
DB_CONNECTION=sqlite
```

Make sure the database file exists:

```bash
touch database/database.sqlite
```

Then run:

```bash
php artisan config:clear
php artisan migrate
```

If the application is configured to use MySQL instead, verify the database host, port, database name, username and password, and ensure the MySQL service is running.

Do not delete the database file or run `migrate:fresh` as an initial troubleshooting step, because this can remove existing ticket records.

---

## 4. CSRF token mismatch when deleting a ticket

**Problem:**

When a user attempts to delete a ticket, Laravel returns a `419 Page Expired` response or a CSRF token mismatch error.

**Possible causes:**
- The request does not contain a valid CSRF token.
- The CSRF token is missing from the request headers.
- The user's session has expired.
- The request is being sent to an incorrect URL.
- Browser cookies are blocked or unavailable.

**Diagnosis steps:**

1. Open browser Developer Tools.
2. Go to the Network tab.
3. Attempt to delete a ticket.
4. Select the failed request.
5. Check the request URL, HTTP method and response status.
6. Check whether the request contains a valid CSRF token.
7. Check whether the browser is sending the session cookie.

**Fix:**

For requests submitted through a normal Laravel form, include:

```blade
@csrf
```

For JavaScript requests, make sure the CSRF token is available in the page:

```blade
<meta name="csrf-token" content="{{ csrf_token() }}">
```

Then include it in the request headers:

```javascript
const token = document
    .querySelector('meta[name="csrf-token"]')
    .getAttribute('content');

fetch('/tickets/1', {
    method: 'DELETE',
    headers: {
        'X-CSRF-TOKEN': token,
        'Accept': 'application/json'
    }
});
```

The example uses ticket ID `1`; the actual request should use the selected ticket's ID.

If the session has expired, refresh the page and try again. Also check the browser's cookie settings.

---

## 5. Tickets are not filtering or searching correctly

**Problem:**

The ticket list does not display the expected results when filtering by status, searching by customer name, or changing the sorting order.

**Possible causes:**
- Incorrect query parameters are being sent.
- The backend filtering conditions are incorrect.
- The frontend is submitting the wrong filter values.
- Laravel is not receiving the expected request parameters.
- Existing filters are not being preserved when another filter is applied.

**Diagnosis steps:**

1. Open the ticket list page.
2. Apply a status filter or search for a customer name.
3. Open Developer Tools and inspect the Network tab.
4. Check the request URL and query parameters.
5. Verify whether Laravel receives the expected search and status values.
6. Check the database records to confirm matching tickets exist.
7. Inspect the Laravel application log for query or server-side errors.

Check the Laravel log:

```bash
tail -f storage/logs/laravel.log
```

**Fix:**

Verify that the backend receives the correct filter parameters and applies the appropriate query conditions.

For example, a status filter can be applied using:

```php
$query = Ticket::query();

if ($request->filled('status')) {
    $query->where('status', $request->status);
}
```

For customer-name searching:

```php
if ($request->filled('search')) {
    $query->where(
        'customer_name',
        'like',
        '%' . $request->search . '%'
    );
}
```

Make sure the frontend sends the expected parameter names and values.

If the backend returns the correct filtered records but the UI still displays old results, check how the response or page data is being rendered.

---

## General troubleshooting checklist

Before making code changes, I normally check the following:

- [ ] Reproduce the issue and identify the exact steps.
- [ ] Check the browser Console for frontend errors.
- [ ] Check the Network tab for failed requests and response codes.
- [ ] Check Laravel logs at `storage/logs/laravel.log`.
- [ ] Verify database connectivity and application configuration.
- [ ] Check whether the issue affects one user or multiple users.
- [ ] Apply the fix and repeat the original steps to confirm it works.

**Important:** Avoid making changes directly to production data while troubleshooting. Take a database backup before performing any operation that could affect existing records.
