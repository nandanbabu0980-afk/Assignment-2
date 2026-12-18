# Online Registration Website

This is a **PHP-based Online Registration Website** (not an installable mobile or desktop application). It is developed using HTML, CSS, JavaScript, jQuery and PHP.

## Features / Constraints Included

- Responsive website layout for desktop and mobile devices.
- Registration form with full name, email, mobile number, date of birth, gender, course/programme and address.
- Mobile number accepts exactly 10 digits.
- Email address is validated for the correct format.
- Applicant must be above 18 years old (must have completed 19 years).
- jQuery validation checks the form before submission.
- Focus automatically moves to the first field that needs correction.
- PHP performs server-side validation.
- On successful submission, a styled page displays the submitted details.
- Print button and New Registration link.
- No database is required. This demo displays submitted details but does not save them.

## Technologies Used

- HTML – Website structure
- CSS – Styling and responsive layout
- JavaScript – Client-side functionality
- jQuery – Form validation
- PHP – Server-side validation and form processing

## Website Files

Keep these three files together in the same website folder:

- `index.php` – Registration form, PHP validation and submitted-details page
- `style.css` – Website styling
- `script.js` – jQuery form validation

## Run the Website Locally Using XAMPP

1. Install and open XAMPP.
2. Copy the `online_registration_website` folder into `C:\xampp\htdocs\`.
3. Start Apache in the XAMPP Control Panel.
4. Open Chrome and visit:

   `http://localhost/online_registration_website/`

5. Fill in the registration form and click Submit Application.

**Note:** PHP requires a PHP-enabled web server. Do not open `index.php` by double-clicking it or using VS Code Live Server.

## Deployment – InfinityFree

The website is uploaded to InfinityFree PHP hosting.

**Hosting provider:** InfinityFree

**Domain:** https://nandan-02.infinityfree.me

**Deployment URL (website folder):**

https://nandan-02.infinityfree.me/online_registration_website/

The website files are uploaded inside the `htdocs/online_registration_website/` folder.

## Important Note

This project is suitable for a college demonstration. It does not store registration details in a database. Do not collect real personal information until secure database storage, access controls, HTTPS and a suitable privacy notice are implemented.
