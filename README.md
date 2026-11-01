# Ham Sokhoeurn — Personal Portfolio (Laravel)

A clean, dark-mode personal portfolio for **Ham Sokhoeurn** — Full Stack Developer, IT Student, and Hospitality Technology Specialist.

## Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Copy env
cp .env.example .env
php artisan key:generate
php artisan migrate

# 3. Serve
php artisan serve
```

Visit `http://localhost:8000`

## What's Included

- **Hero** — your photo, name, title, availability badge, stats
- **About** — bio + personal motto + highlight cards
- **Skills** — animated progress bars (Backend, Frontend, Database, Tools) + Languages
- **Experience** — Hospitality Operations & Customer Service timeline
- **Education & Certifications** — USEA, JWOC, CCNA I/II, Hardware Fundamentals
- **Services** — what you offer based on your skillset + Career Objective + Areas of Interest
- **Contact** — validated contact form + your real email/phone/location/socials

## Your Photo

Already placed at `public/images/avatar.jpg` and wired into the Hero section.
To replace it later, just overwrite that file (keep the same filename, or update
the `'avatar'` path in the controller).

## Customise Your Data

All content lives in one place:

```
app/Http/Controllers/PortfolioController.php
```

Edit the `$data` array to update any section — skills, experience, education,
certifications, languages, interests, career objective, contact info, etc.

## Enable Contact Form Email

In `PortfolioController::sendContact()`, uncomment:

```php
Mail::to(config('portfolio.contact_email'))->send(new ContactMail($validated));
```

And create `app/Mail/ContactMail.php` + configure your mail driver in `.env`.

## File Structure

```
app/Http/Controllers/PortfolioController.php   ← all content data
resources/views/
  layouts/app.blade.php                         ← HTML shell
  partials/nav.blade.php                        ← navigation
  partials/footer.blade.php                     ← footer
  portfolio/index.blade.php                     ← all sections
public/css/portfolio.css                        ← full stylesheet
public/js/portfolio.js                          ← scroll & animations
public/images/avatar.jpg                        ← your photo
routes/web.php                                  ← routes
```

