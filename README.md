# Notes App

A small notes app: add, edit and delete notes. I built it as a practice project for learning Laravel, Inertia and React with Pest tests, using PostgreSQL 16.

## Tech stack

- Laravel 13 (PHP 8.5)
- Inertia.js with React and TypeScript
- PostgreSQL 16 (Docker)
- Pest for tests
- GitHub Actions runs the tests and code checks with PostgreSQL

## Features

- Register and log in
- Add a note
- Edit a note
- Delete a note

## Run it locally

You need PHP, Composer, Node.js and Docker.

```bash
git clone git@github.com:asilbekisaqjonov0-cpu/notes-app.git
cd notes-app
composer install
npm install
cp .env.example .env
php artisan key:generate
docker compose up -d --wait
```

The database runs on port 5433. In `.env` set:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=notes
DB_USERNAME=notes
DB_PASSWORD=secret
```

Then:

```bash
php artisan migrate
composer run dev
```

Open http://localhost:8000/register, create an account, then go to http://localhost:8000/notes.

## Tests

Create the test database once, then run the tests:

```bash
docker compose exec postgres createdb -U notes notes_test
php artisan test
```

`tests/Feature/NotesTest.php` has one test for each action: list, add, edit and delete.

## What I learned

- How a Laravel controller, model and route work together
- How Inertia connects a Laravel controller to a React page
- How to write feature tests with Pest on a real PostgreSQL database
- How to run tests in GitHub Actions with a PostgreSQL service
