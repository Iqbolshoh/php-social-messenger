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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = strtolower(trim($_POST['username']));
        $password = trim($_POST['password']);

        $result = $query->select('users', '*', "username = ?", [$username], 's');

        if (!empty($result)) {
            $user = $result[0];

            if ($query->verifyPassword($password, $user['password'])) {
                if ($query->needsRehash($user['password'])) {
                    $query->update('users', ['password' => $query->hashPassword($password)], 'id = ?', [$user['id']], 'i');
                }
                session_regenerate_id(true);
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['profile_picture'] = $user['profile_picture'];

                setcookie('username', $username, time() + (86400 * 30), "/", "", true, true);
                setcookie('session_token', session_id(), time() + (86400 * 30), "/", "", true, true);

                $response['status'] = 'success';
                $response['message'] = 'Login successful';
                $response['data'] = [
                    'loggedin' => true,
                    'user_id' => $user['id'],
                    'full_name' => $user['full_name'],
                    'email' => $user['email'],
                    'username' => $user['username'],
                    'profile_picture' => $user['profile_picture']
                ];
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Incorrect username or password';
            }
        } else {
            $response['status'] = 'error';
            $response['message'] = 'No user found with that username';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Please provide both username and password';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
