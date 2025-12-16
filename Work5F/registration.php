<?php
// Initialize variables
$errors = [];
$success = "";
$name = $email = "";

// Path to JSON file
$jsonFile = "users.json";

// Ensure JSON file exists
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode([]));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get and sanitize inputs
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Validation
    if (empty($name)) {
        $errors["name"] = "Name is required.";
    }

    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 8 || !preg_match("/[!@#$%^&*]/", $password)) {
        $errors["password"] = "Password must be at least 8 characters and include a special character.";
    }

    if ($password !== $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // If no validation errors
    if (empty($errors)) {
        // Read existing users
        $jsonData = file_get_contents($jsonFile);
        if ($jsonData === false) {
            $errors["file"] = "Error reading users file.";
        } else {
            $users = json_decode($jsonData, true);
            if (!is_array($users)) {
                $users = [];
            }

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // New user data
            $newUser = [
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword
            ];

            // Add user to array
            $users[] = $newUser;

            // Write back to JSON file
            if (file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT)) === false) {
                $errors["file"] = "Error writing to users file.";
            } else {
                $success = "Registration successful!";
                $name = $email = ""; // Clear form
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .error { color: red; font-size: 14px; }
        .success { color: green; margin-bottom: 10px; }
        form { width: 300px; }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    <div class="error"><?php echo $errors["name"] ?? ""; ?></div>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <div class="error"><?php echo $errors["email"] ?? ""; ?></div>

    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?php echo $errors["password"] ?? ""; ?></div>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?php echo $errors["confirm_password"] ?? ""; ?></div>

    <br><br>
    <button type="submit">Register</button>

    <div class="error"><?php echo $errors["file"] ?? ""; ?></div>
</form>

</body>
</html>
