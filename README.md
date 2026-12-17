# ScholarEase - Scholarship Application Portal

A Web Application Development assignment. "Your financial situation should never stop you from achieving your dreams."
The eligibility rules are for demonstration only and are not official government rules.

## Aim and objectives
Aim: a simple, friendly online scholarship application with a transparent eligibility check.
Objectives: collect details in clear sections; validate in the browser and on the server; load data with AJAX/JSON;
show live completion progress; explain every eligibility decision; work on phones, tablets and desktops.

## Technology stack
HTML5, CSS3, JavaScript, jQuery 3.7.1, AJAX, PHP 8 (7.4+ should work), JSON, optional MySQL (PDO).
Font Awesome icons and Poppins/Inter fonts come from CDNs.

## Folder structure
    SCHOLAREASE/
    |-- index.php            Home page and application form
    |-- process.php          Validates the POST data and decides eligibility
    |-- success.php          Result page (reads the session only)
    |-- error.php            Friendly error page
    |-- includes/            config.php, functions.php, database.php, header.php, footer.php
    |-- css/style.css
    |-- js/script.js         js/vendor/ holds a backup copy of jQuery
    |-- data/categories.json
    |-- images/              Optional local photos
    |-- database/scholarship.sql
    |-- tests/run-tests.php
    `-- README.md

## Features
Responsive navigation, hero, information sections, four-part form, live progress bar, inline validation,
AJAX category loading with fallback, server validation, CSRF protection, per-criterion results, printing.

## Form fields
| Field | Name | Type | Rule |
|---|---|---|---|
| Full name | full_name | text | 2-60 letters, spaces, . ' - |
| Email | email | email | name@domain.tld, max 100 |
| Mobile | mobile | tel | 10 digits starting 6-9, optional +91 |
| Password | password | password | 8-64 with upper, lower, digit, symbol |
| Confirm password | confirm_password | password | must match |
| Date of birth | dob | date | real date, not in the future |
| Gender | gender | radio | one selected |
| Category | category | select | from categories.json |
| Course | course | select | from the list in config.php |
| Marks | marks | number | 0-100 |
| Institution | institution | text | 2-120 characters |
| Family income | income | number | 0 or more |
| Documents | documents[] | checkbox | at least one |
| Reason | reason | textarea | 30-600 characters |
| Declaration | declaration | checkbox | must be ticked |

## Client-side validation (js/script.js)
The `rules` object has one function per field returning an error message or ''. The same functions drive the
inline messages and the progress bar, so the bar counts only VALID fields (percent = valid / 15).
On submit, all rules run; if any fail, submission stops and the page scrolls to the first one.
If you change a limit, change it in both script.js and includes/functions.php.

## AJAX and JSON
`loadCategories()` calls `$.getJSON('data/categories.json')`. While waiting it shows a loading message.
`.done()` fills the dropdown; `.fail()` adds a built-in list, explains why and offers "Try loading again".

## PHP server-side validation
process.php accepts only POST, checks the CSRF token, then calls `validate_application()`.
Browser checks can be bypassed, so every rule is checked again. Output goes through `e()` (htmlspecialchars).
Passwords are validated and then discarded: there is no login, so they are never stored, hashed or displayed.
If you add login later, store `password_hash($password, PASSWORD_DEFAULT)` and check it with `password_verify()`.
The result is kept in the session, the session ID is regenerated, and the browser is redirected to success.php.

## Eligibility rules (includes/config.php)
1. Family income <= Rs 2,50,000
2. Marks >= 60%
3. Category is General, OBC, SC, ST or EWS

All three must pass, and all are checked even if one fails. Because the dropdown offers only those five,
rule 3 cannot fail as shipped. To demonstrate it, add {"id":"Other","label":"Other"} to categories.json.

## Run locally
Built-in PHP server:

    cd SCHOLAREASE
    php -S localhost:8000

Open http://localhost:8000. Do not double-click the files: PHP and AJAX need a server.

XAMPP: copy the SCHOLAREASE folder into `C:\xampp\htdocs\`, start Apache, open http://localhost/SCHOLAREASE/.

## Testing
Automated: `php tests/run-tests.php`

| # | Scenario | Expected |
|---|---|---|
| 1 | 180000, 78%, OBC | Eligible |
| 2 | 300000, 78%, OBC | Not eligible: income |
| 3 | 180000, 45%, OBC | Not eligible: marks |
| 4 | 300000, 45%, OBC | Not eligible: income and marks |
| 5 | Invalid email | Rejected in browser and server |
| 6 | Invalid mobile | Rejected in browser and server |
| 7 | Passwords differ | Rejected |
| 8 | Missing mandatory field | Message beside the field |
| 9 | Declaration unticked | Rejected |
| 10 | Rename categories.json | Fallback list and retry button |
| 11 | Open success.php in a new private window | Redirect to error page |

To see server-side rejection in the browser: open developer tools, run `$('#application-form').off('submit')`
in the Console, then submit bad values.

## Optional MySQL
1. Import database/scholarship.sql (phpMyAdmin > Import).
2. Create a database user with only INSERT rights on the table.
3. Set the environment variables before starting PHP:

       SCHOLAREASE_DB_DSN=mysql:host=localhost;dbname=scholarease;charset=utf8mb4
       SCHOLAREASE_DB_USER=your_user
       SCHOLAREASE_DB_PASS=your_password

   In XAMPP, add `SetEnv NAME value` lines to the Apache configuration and restart Apache.
If the database is unreachable, the error is logged and the student still sees the result.

## Deployment (PHP hosting)
1. Choose a host that supports PHP 7.4+ and HTTPS.
2. Upload the folder contents to public_html (tests/ and README.md can be left out).
3. Make sure PHP sessions work and `display_errors` is off.
4. The .htaccess files protect includes/, database/ and tests/ on Apache. On Nginx, block them in the server config.
5. Run the tests above on the live address. Do not collect real student data with this demonstration.

## Limitations
No login, document upload, admin panel or email. No rate limiting. Photos, fonts and icons need internet access.
