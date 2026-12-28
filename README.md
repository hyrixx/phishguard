# PhishGuard

A scam awareness training website. Users read lessons, judge messages as **Safe** or **Scam**, and learn from the explanation after each answer.

Web Programming (CSE111), Galala University. Supervisor: Dr. Alwan Atta.

## Features

- Register, log in and log out
- Lessons about common scams
- Quiz with SMS, email, website and phone call scenarios
- Score, risk level, weak spots, points and badges
- Dashboard and leaderboard
- Admin panel: manage scenarios and view statistics
- AI scenario drafts using Google Gemini

## Built with

PHP 8.3+, Laravel 13, MySQL, Blade, Bootstrap 5.3, HTML, CSS and JavaScript

## How to run

You need PHP, Composer and MySQL.

1. Install the dependencies:

   ```
   composer install
   ```

2. Copy `.env.example` to `.env`.
3. Create an empty MySQL database called `phishguard`, and check the `DB_` lines in `.env`.
4. Set up the project:

   ```
   php artisan key:generate
   php artisan migrate --seed
   ```
* Alternatively, you can import phishguard.sql into the empty database and skip migrate --seed.
5. Start the site:

   ```
   php artisan serve
   ```

6. Open http://127.0.0.1:8000

## Demo admin account

- Email: `admin@phishguard.test`
- Password: `password123`

This account is for local testing only. Change the password before putting the site online.

## AI generation (optional)

Add your own Gemini API key to `.env`:

```
GEMINI_API_KEY=your-key
GEMINI_MODEL=gemini-3.5-flash-lite
```

The rest of the site works without it. Bootstrap loads from the internet, so keep a connection for correct styling.

## Note

All messages are simulated examples for training. PhishGuard is not affiliated with any bank.
