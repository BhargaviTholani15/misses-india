# Dr. Priya Darshini website

Plain PHP 8 with one small MySQL database for the contact form. No build step.

## View it locally

    php -S localhost:8000

Then open http://localhost:8000

The contact form needs MySQL (start it in XAMPP). First time only: create a database called `priya_darshini`
in phpMyAdmin and import `database/priya_darshini.sql` into it. Then copy `inc/config.example.php` to `inc/config.php` and fill it in.

## Reading messages

Open `/admin.php` and sign in. The user name and password are set in `inc/config.php`.
There you read the messages from the Reach out page (`contact.php`) and, under "Social links and contact", change the social media links, email, phone and location shown on the site.
That part needs the `settings` table: on a database set up before it existed, import `database/priya_darshini.sql` again (it only adds what is missing).
To change the password, run this and paste the result into `ADMIN_HASH`:

    php -r "echo password_hash('NEW PASSWORD', PASSWORD_DEFAULT);"

## At launch

1. Create a MySQL database on the host, import `database/priya_darshini.sql`, and put its name, user and password in `inc/config.php`.
   Use a new admin password, and make sure the site runs on https.
2. In `inc/site.php`, set `SITE_URL` to the live address (`https://...`, no slash at the end).
3. In `robots.txt`, add the `Sitemap:` line with the same address.
4. Upload everything except `tests/` and this file. The host needs Apache with PHP 8.0 or newer.
5. In Google Search Console, submit `sitemap.php`.

## Changing things

- Page text: `index.php`, `about.php`, `mrs-india.php`
- The 3D ramp on the home page: `assets/ramp.js`. The portraits along it are listed with their captions in `$walk` in `index.php`.
  `assets/three.min.js` is the three.js library (r188, MIT License); it needs no editing.
- Her service work and the audition report: `inc/work.php` and `inc/report.php`. Each is used on the home page and on one inner page.
- Gallery: `inc/photos.php`. Each photo needs `NAME.webp` and a 560px-wide `NAME-560.webp` in `assets/img`.
- Finale dates and countdown: `FINALE_OPENS` and `finale_status()` in `inc/site.php`, banner in `inc/finale.php`. It switches by itself before, during and after the event.
  After the result is known, update the word "finalist" across the pages. Check the countdown with `php tests/finale_test.php`.
