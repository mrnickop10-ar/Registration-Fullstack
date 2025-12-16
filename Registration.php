<?php
// Error messages will be stored here
$errors = [];

// Success message
$success = "";

// Variables to keep form values
$name = "";
$email = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    /* -------- FORM VALIDATION -------- */

    // Check name
    if ($name == "") {
        $errors["name"] = "Name is required";
    }

    // Check email
    if ($email == "") {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address";
    }

    // Check password
    if ($password == "") {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    // Confirm password
    if ($password != $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match";
    }

    /* -------- SAVE DATA -------- */

    if (empty($errors)) {

        $filename = "users.json";

        // Read existing users
        $data = file_get_contents($filename);
        $users = json_decode($data, true);

        if (!is_array($users)) {
            $users = [];
        }

        // Hash password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // New user array
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Add user
        $users[] = $newUser;

        // Save back to JSON file
        if (file_put_contents($filename, json_encode($users, JSON_PRETTY_PRINT))) {
            $success = "Registration successful!";
            $name = "";
            $email = "";
        } else {
            $errors["file"] = "Error saving data";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .box { width: 350px; margin: 40px auto; background: white; padding: 20px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 8px; }
        .error { color: red; font-size: 14px; }
        .success { color: green; }
        button { margin-top: 15px; width: 100%; padding: 10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>User Registration</h2>

    <?php if ($success != "") { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <form method="post">

        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <div class="error"><?php echo $errors["name"] ?? ""; ?></div>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <div class="error"><?php echo $errors["email"] ?? ""; ?></div>

        <label>Password</label>
        <input type="password" name="password">
        <div class="error"><?php echo $errors["password"] ?? ""; ?></div>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password">
        <div class="error"><?php echo $errors["confirm_password"] ?? ""; ?></div>

        <div class="error"><?php echo $errors["file"] ?? ""; ?></div>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
