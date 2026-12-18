# Online Registration Website

This is a **PHP website** (not an installable mobile/desktop app). It uses HTML, CSS, JavaScript, jQuery and PHP.

## Features / constraints included

- Responsive website layout for desktop and mobile.
- Registration form with full name, email, mobile number, date of birth, gender, course/programme and address.
- Mobile number accepts **exactly 10 digits**.
- Email address is checked for a valid email format.
- Applicant must be **above 18 years old** (must have completed 19 years).
- jQuery validation checks the form before submission.
- Focus automatically moves to the first field that needs correction.
- PHP repeats the important checks on the server.
- On successful submission, a styled page displays the submitted details.
- Print button and New Registration link.
- No database is required; this demo displays the submitted details but does not save them.

## Website files

Keep these files together in the same website folder:

- `index.php` — form, PHP validation and submitted-details page
- `style.css` — website styling
- `script.js` — jQuery form validation

## Test it on your computer (Windows + XAMPP)

1. Install and open XAMPP.
2. Copy the extracted `online_registration_website` folder into `C:\\xampp\\htdocs\\`.
3. Start **Apache** in the XAMPP Control Panel.
4. Open this address in Chrome: `http://localhost/online_registration_website/`
5. Fill the form and click **Submit Application**.

Do not open `index.php` by double-clicking it or with VS Code Live Server. PHP needs a PHP-enabled web server such as Apache.

## Publish it as a public website using PHP hosting

You need a web-hosting account that supports PHP (for example, InfinityFree or another PHP shared host).

1. Create/sign in to your PHP hosting account and create a website/domain or subdomain.
2. Open the hosting **File Manager**.
3. Open the website's document-root folder. It is commonly named `htdocs`, `public_html` or `www` (use the folder specified by your host).
4. Upload the three website files: `index.php`, `style.css` and `script.js` directly into that document-root folder.
   - Important: `index.php` must be directly inside the document-root folder, not buried inside an extra folder.
5. Visit the domain/subdomain shown in your hosting dashboard. The website should open.

The hosting provider creates the public website URL. This ZIP itself does not create or reserve a domain, and it cannot generate a live URL until you upload it to a hosting account.

## Important note

This is suitable as a demonstration/college project. It does not store applications. Do not collect real personal information until you add secure database storage, access controls, HTTPS and a suitable privacy notice.
