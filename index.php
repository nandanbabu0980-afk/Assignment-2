<?php
// Online Registration Website - PHP server-side validation and result display.
$errors = [];
$submitted = false;
$data = [];

function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fields = [
        "full_name" => "Full name",
        "email" => "Email address",
        "phone" => "Mobile number",
        "dob" => "Date of birth",
        "gender" => "Gender",
        "course" => "Course / Programme",
        "address" => "Address"
    ];

    foreach ($fields as $key => $label) {
        $data[$key] = trim($_POST[$key] ?? "");
        if ($data[$key] === "") {
            $errors[] = "$label is required.";
        }
    }

    if (!filter_var($data["email"] ?? "", FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!preg_match('/^[0-9]{10}$/', $data["phone"] ?? "")) {
        $errors[] = "Mobile number must contain exactly 10 digits.";
    }

    if (!empty($data["dob"])) {
        $birthDate = DateTime::createFromFormat('Y-m-d', $data["dob"]);
        $today = new DateTime("today");
        if (!$birthDate || $birthDate->format('Y-m-d') !== $data["dob"]) {
            $errors[] = "Please enter a valid date of birth.";
        } elseif ($birthDate > $today) {
            $errors[] = "Date of birth cannot be in the future.";
        } elseif ($birthDate->diff($today)->y <= 18) {
            $errors[] = "Applicant must be above 18 years old.";
        }
    }

    $allowedGenders = ["Female", "Male", "Non-binary", "Prefer not to say"];
    $allowedCourses = ["Computer Science", "Information Science", "Electronics", "Mechanical", "Business Administration", "Other"];

    if (!in_array($data["gender"] ?? "", $allowedGenders, true)) {
        $errors[] = "Please select a valid gender.";
    }
    if (!in_array($data["course"] ?? "", $allowedCourses, true)) {
        $errors[] = "Please select a valid course / programme.";
    }
    if (!isset($_POST["declaration"])) {
        $errors[] = "Please accept the declaration before submitting.";
    }

    if (!$errors) {
        $submitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online applicant registration form">
    <title>Online Registration Portal</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php" aria-label="Online Registration home">
        <span class="brand-mark">OR</span>
        <span><strong>Online Registration</strong><small>Applicant Portal</small></span>
    </a>
    <span class="header-tag">APPLICATION FORM</span>
</header>

<main class="container">
<?php if ($submitted): ?>
    <section class="card result-card">
        <div class="success-icon" aria-hidden="true">✓</div>
        <p class="eyebrow">SUBMISSION SUCCESSFUL</p>
        <h1>Registration Details</h1>
        <p class="intro">Your application has been submitted successfully. Please review the details below.</p>
        <div class="details">
            <?php
            $labels = [
                "full_name" => "Full name",
                "email" => "Email address",
                "phone" => "Mobile number",
                "dob" => "Date of birth",
                "gender" => "Gender",
                "course" => "Course / Programme",
                "address" => "Address"
            ];
            foreach ($labels as $key => $label):
            ?>
                <div class="detail-row">
                    <span><?= clean($label) ?></span>
                    <strong><?= nl2br(clean($data[$key] ?? "")) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="actions">
            <button type="button" class="btn btn-secondary" onclick="window.print()">Print details</button>
            <a class="btn btn-primary" href="index.php">New registration <span aria-hidden="true">→</span></a>
        </div>
        <p class="privacy-note">Demo note: submitted details are displayed on this page only and are not stored in a database.</p>
    </section>
<?php else: ?>
    <section class="card form-card">
        <div class="form-heading">
            <p class="eyebrow">WELCOME</p>
            <h1>Applicant Registration</h1>
            <p class="intro">Enter your details carefully. All fields marked with <span class="required">*</span> are compulsory.</p>
        </div>

        <?php if ($errors): ?>
            <div class="error-box" role="alert">
                <strong>Please correct the following:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= clean($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="registrationForm" method="POST" action="index.php" novalidate>
            <div class="form-grid">
                <div class="field">
                    <label for="full_name">Full name <span class="required">*</span></label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" value="<?= clean($data["full_name"] ?? "") ?>" autocomplete="name" required>
                </div>
                <div class="field">
                    <label for="email">Email address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="name@example.com" value="<?= clean($data["email"] ?? "") ?>" autocomplete="email" required>
                </div>
                <div class="field">
                    <label for="phone">Mobile number <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" value="<?= clean($data["phone"] ?? "") ?>" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" autocomplete="tel" required>
                    <small>Enter exactly 10 digits.</small>
                </div>
                <div class="field">
                    <label for="dob">Date of birth <span class="required">*</span></label>
                    <input type="date" id="dob" name="dob" value="<?= clean($data["dob"] ?? "") ?>" required>
                    <small>Applicant must be above 18 years old.</small>
                </div>
                <div class="field">
                    <label for="gender">Gender <span class="required">*</span></label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <?php foreach (["Female", "Male", "Non-binary", "Prefer not to say"] as $option): ?>
                            <option value="<?= clean($option) ?>" <?= (($data["gender"] ?? "") === $option) ? "selected" : "" ?>><?= clean($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="course">Course / Programme <span class="required">*</span></label>
                    <select id="course" name="course" required>
                        <option value="">Select a programme</option>
                        <?php foreach (["Computer Science", "Information Science", "Electronics", "Mechanical", "Business Administration", "Other"] as $option): ?>
                            <option value="<?= clean($option) ?>" <?= (($data["course"] ?? "") === $option) ? "selected" : "" ?>><?= clean($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field full-width">
                    <label for="address">Postal address <span class="required">*</span></label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" autocomplete="street-address" required><?= clean($data["address"] ?? "") ?></textarea>
                </div>
            </div>

            <label class="check-row">
                <input type="checkbox" name="declaration" id="declaration" value="yes" required>
                <span>I confirm that the information provided is correct.</span>
            </label>
            <p class="form-message" id="formMessage" aria-live="polite"></p>
            <button type="submit" class="btn btn-primary submit-btn">Submit Application <span aria-hidden="true">→</span></button>
        </form>
    </section>
<?php endif; ?>
</main>
<footer>Online Registration Portal <span>•</span> Website Project</footer>
</body>
</html>
