# Support Desk

A small support desk built with Laravel. Support agents log in, record customer problems as tickets and look them up later.

I'm building this to learn Laravel, with help from Claude (an AI coding assistant).

## What works now

- Login and logout, with a limit on repeated attempts
- A paged list of tickets with status and priority
- Creating and viewing tickets, with checks on the details entered
- Automated tests that run on every push

## Coming next

- Change a ticket's status
- Filter tickets by status
- Notes on tickets
- Stripe test webhooks
- Send a bug to Linear

## Run it on your computer

You need PHP 8.3 or newer and Composer.

```
composer setup
php artisan serve
```

Open http://localhost:8000 and log in with `demo@example.com` and the password `password`. This login is for local use only.

Run the tests with `php artisan test`.
