<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Read a text field safely
function field($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// Escape output before displaying it
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$name = field("fullname");
$email = field("email");
$phone = field("phone");
$dob = field("dob");
$gender = field("gender");
$address = field("address");
$course = field("course");
$password = $_POST["password"] ?? "";
$password = is_string($password) ? $password : "";
$hobbies = $_POST["hobbies"] ?? [];

$errors = [];

if ($name === "" || strlen($name) > 80) {
    $errors[] = "Please enter a valid name.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
    $errors[] = "Please enter a valid email.";
}
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must contain 10 digits.";
}

$date = DateTime::createFromFormat("Y-m-d", $dob);
if (!$date || $date->format("Y-m-d") !== $dob) {
    $errors[] = "Please enter a valid date of birth.";
} elseif ($date > new DateTime()) {
    $errors[] = "Date of birth cannot be in the future.";
}

if (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors[] = "Please select a valid gender.";
}
if ($address === "" || strlen($address) > 300) {
    $errors[] = "Please enter a valid address.";
}

$allowedCourses = [
    "Computer Science Engineering",
    "Information Science",
    "Electronics and Communication",
    "Mechanical Engineering"
];
if (!in_array($course, $allowedCourses, true)) {
    $errors[] = "Please select a valid course.";
}

$hobbies = is_array($hobbies)
    ? array_values(array_intersect(["Reading", "Drawing", "Sports", "Music"], $hobbies))
    : [];

if (strlen($password) < 8 || strlen($password) > 72) {
    $errors[] = "Password must contain 8 to 72 characters.";
}

$details = [
    "Full Name" => $name,
    "Email" => $email,
    "Phone" => $phone,
    "Date of Birth" => $dob,
    "Gender" => $gender,
    "Address" => $address,
    "Course" => $course,
    "Hobbies" => $hobbies ? implode(", ", $hobbies) : "Not specified"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="result-container">
<?php if ($errors): ?>

    <h1>Registration Failed</h1>
    <div class="error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= safe($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <a href="index.html" class="back-btn">Go Back to Form</a>

<?php else: ?>

    <h1>Registration Successful!</h1>
    <p class="success-message">Your registration details have been submitted successfully.</p>
    <table class="result-table">
        <?php foreach ($details as $label => $value): ?>
            <tr>
                <th><?= safe($label) ?></th>
                <td><?= safe($value) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="index.html" class="back-btn">Back to Registration Form</a>

<?php endif; ?>
</main>

</body>
</html>
