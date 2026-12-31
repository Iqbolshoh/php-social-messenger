<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Content-Type: application/json');
session_start();

include '../../config.php';
$query = new Database();

$response = [
    'status' => '',
    'message' => '',
    'data' => []
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (['full_name', 'email', 'username', 'password'] as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            $response['status'] = 'error';
            $response['message'] = 'Please fill in all fields.';
            echo json_encode($response);
            exit;
        }
    }

    // Stored as plain text: every page escapes on output, so HTML-encoding here would double-encode names.
    $full_name = trim($_POST['full_name']);
    $email = strtolower(trim($_POST['email']));
    $username = strtolower(trim($_POST['username']));

    $error = '';
    if (mb_strlen($full_name) > 30) {
        $error = 'Full name must be at most 30 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[a-z0-9_]{3,30}$/', $username)) {
        $error = 'Username must be 3-30 characters: letters, numbers and underscores.';
    } elseif (strlen($_POST['password']) < 6) {
        $error = 'Password must be at least 6 characters.';
    }
    if ($error !== '') {
        $response['status'] = 'error';
        $response['message'] = $error;
        echo json_encode($response);
        exit;
    }

    $password = $query->hashPassword($_POST['password']);

    $data = [
        'full_name' => $full_name,
        'email' => $email,
        'username' => $username,
        'password' => $password,
        'profile_picture' => 'default.png'
    ];

    $result = $query->insert('users', $data);

    // insert() returns the new id, or an error string (e.g. a duplicate email/username)
    if (is_int($result) && $result > 0) {
        $user_id = $result;
        session_regenerate_id(true);

        $_SESSION['loggedin'] = true;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email'] = $email;
        $_SESSION['username'] = $username;
        $_SESSION['profile_picture'] = 'default.png';

        setcookie('username', $username, time() + (86400 * 30), "/", "", true, true);
        setcookie('session_token', session_id(), time() + (86400 * 30), "/", "", true, true);

        $response['status'] = 'success';
        $response['message'] = 'Registration successful';
        $response['data'] = [
            'loggedin' => true,
            'user_id' => $user_id,
            'full_name' => $full_name,
            'email' => $email,
            'username' => $username,
            'profile_picture' => 'default.png'
        ];
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Registration failed. Please try again later.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
