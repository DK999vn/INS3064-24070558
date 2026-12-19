<?php
// REFERENCE ONLY — DO NOT DEPLOY.
// Deliberately vulnerable starter file from INS3064 Week 14 Exercise C.
// See security_audit.md and secure_version.php for the full remediation.

$db = new mysqli('localhost', 'root', '', 'secure_app');
if ($db->connect_error) {
    die('Connection failed: ' . $db->connect_error);
}

// Search feature (SQLi + XSS)
if (isset($_GET['q'])) {
    $query = $_GET['q'];
    $result = $db->query("SELECT * FROM users WHERE username LIKE '%" . $query . "%'");
    echo '<h2>Search Results for: ' . $query . '</h2>';
    while ($row = $result->fetch_assoc()) {
        echo '<div class="user"><strong>' . $row['username'] . '</strong><p>' . $row['email'] . '</p></div>';
    }
}

// Login feature (SQLi, plaintext password, session fixation, username enumeration)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $result = $db->query("SELECT * FROM users WHERE username = '" . $username . "' AND password = '" . $password . "'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        echo 'Welcome, ' . $user['username'] . '!';
    } else {
        echo 'Wrong password for user: ' . $username;
    }
}

// Profile update (SQLi, CSRF, XSS)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_bio'])) {
    $bio = $_POST['bio'];
    $userId = $_SESSION['user_id'];
    $db->query("UPDATE users SET bio = '" . $bio . "' WHERE id = " . $userId);
    echo 'Bio updated! You wrote: ' . $bio;
}

// File upload (no MIME validation, no size limit, web-root path, XSS)
if (isset($_FILES['avatar'])) {
    $filename = $_FILES['avatar']['name'];
    move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . $filename);
    echo 'Avatar uploaded: ' . $filename;
}
?>
