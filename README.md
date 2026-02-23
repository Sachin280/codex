# PHP Contact Form Backend (Full Example)

This project provides a complete contact form example using plain PHP with built-in `mail()` sending.

## Features

- Accepts POST fields: `name`, `email`, `phone`, `message`
- Validates all fields (required, length, format)
- Sanitizes incoming input
- Adds header injection protection
- Sends email via `mail()`
- Includes a ready-to-use HTML form

## Files

- `index.html` — Front-end contact form
- `contact.php` — Secure backend handler

## Setup

1. Put the files on a PHP-enabled server.
2. Edit `contact.php` and set your destination email:

   ```php
   $recipientEmail = 'your-email@example.com';
   ```

3. (Optional but recommended) Update sender domain in headers:

   ```php
   'From: no-reply@example.com',
   ```

4. Ensure your server is configured to send mail using PHP `mail()`.

## Run locally

```bash
php -S localhost:8000
```

Then open:

- http://localhost:8000/index.html

## Example request (cURL)

```bash
curl -i -X POST http://localhost:8000/contact.php \
  -d "name=Jane Doe" \
  -d "email=jane@example.com" \
  -d "phone=+1 555 123 4567" \
  -d "message=Hello from contact form"
```

## Security Measures Implemented

- Input sanitization using `trim()` and `strip_tags()`
- Strong server-side validation for every field
- Header injection detection for name/email/phone
- Restricts endpoint to `POST` only
- Uses controlled email headers, preventing untrusted header input

## PHPMailer Option

If you want SMTP delivery, swap `mail()` with PHPMailer. Keep the same validation and sanitization logic from `contact.php`.

