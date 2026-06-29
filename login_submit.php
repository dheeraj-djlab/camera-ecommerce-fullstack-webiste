<?php
require("common.php"); // Includes session_start()

if (!isset($_POST['e-mail'], $_POST['password'])) {
    header('location: login.php?error=Email and password are required.');
    exit();
}

$email_input = trim($_POST['e-mail']);
$password_input = $_POST['password']; // Do not trim password, whitespace might be intentional

if (empty($email_input) || empty($password_input)) {
    header('location: login.php?error=Email and password cannot be empty.');
    exit();
}

// Sanitize email for query, though prepared statement handles this better
$email_sanitized = mysqli_real_escape_string($con, $email_input);

// Step 1: Check if the email exists
$query_user = "SELECT id, email, password, is_admin FROM users WHERE email = ?";
$stmt_user = mysqli_prepare($con, $query_user);

if (!$stmt_user) {
    // Handle error, e.g., log it and show a generic message
    header('location: login.php?error=Database error. Please try again later.');
    exit();
}

mysqli_stmt_bind_param($stmt_user, "s", $email_sanitized);
mysqli_stmt_execute($stmt_user);
$result_user = mysqli_stmt_get_result($stmt_user);

if (mysqli_num_rows($result_user) == 0) {
    // Email not found
    mysqli_stmt_close($stmt_user);
    header('location: login.php?error=Email not registered. Please check your email or sign up.');
    exit();
} else {
    // Email found, now check password
    $user_data = mysqli_fetch_assoc($result_user);
    mysqli_stmt_close($stmt_user);

    // IMPORTANT: Using MD5 for password comparison as per existing setup.
    // This is INSECURE and should be upgraded to password_hash() and password_verify().
    $hashed_password_input = MD5($password_input); // Hash the input password

    if ($hashed_password_input == $user_data['password']) {
        // Password matches: Login successful
        $_SESSION['email'] = $user_data['email'];
        $_SESSION['user_id'] = $user_data['id'];
        $_SESSION['is_admin'] = $user_data['is_admin']; // Store admin status
        
        // Regenerate session ID upon successful login to prevent session fixation
        session_regenerate_id(true);

        // Redirect to products page or admin dashboard if admin
        if ($user_data['is_admin'] == 1) {
            // Potentially redirect admins to a different page, e.g., admin dashboard
            // For now, keeping it consistent with existing logic if products.php is the main landing for all users
            // header('location: admin/index.php'); 
        }
        header('location: products.php');
        exit();
    } else {
        // Password does not match
        //header('location: login.php?error=Invalid password. Please enter the correct password.');
        //exit();
      header('location: login.php?error=invalid_password');
exit();
 


    }
}
?>