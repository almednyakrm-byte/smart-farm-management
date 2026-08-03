<?php
// Start the session to store user data
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is trying to register
    if ($action == 'register') {
        // Check if the required fields are set
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Check if the username and email are valid
            if (preg_match('/^[a-zA-Z0-9_]+$/', $username) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                // Prepare the SQL statement to insert the user data
                $stmt = $mysqli->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $username, $email, password_hash($password, PASSWORD_DEFAULT));

                // Execute the SQL statement
                if ($stmt->execute()) {
                    // If the user is registered successfully, return a JSON response
                    $response = array(
                        'status' => 'registered',
                        'message' => 'User registered successfully'
                    );
                    echo json_encode($response);
                } else {
                    // If there is an error, return a JSON response with the error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Error registering user'
                    );
                    echo json_encode($response);
                }
            } else {
                // If the username or email is invalid, return a JSON response with the error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid username or email'
                );
                echo json_encode($response);
            }
        } else {
            // If the required fields are not set, return a JSON response with the error message
            $response = array(
                'status' => 'error',
                'message' => 'Please fill in all fields'
            );
            echo json_encode($response);
        }
    }

    // Check if the user is trying to login
    elseif ($action == 'login') {
        // Check if the required fields are set
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Prepare the SQL statement to select the user data
            $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);

            // Execute the SQL statement
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if the user exists
            if ($result->num_rows == 1) {
                // Get the user data
                $user_data = $result->fetch_assoc();

                // Check if the password is correct
                if (password_verify($password, $user_data['password'])) {
                    // If the password is correct, start a session and store the user data
                    $_SESSION['user_id'] = $user_data['id'];
                    $_SESSION['username'] = $user_data['username'];

                    // Return a JSON response with the user details
                    $response = array(
                        'status' => 'logged_in',
                        'user_id' => $_SESSION['user_id'],
                        'username' => $_SESSION['username']
                    );
                    echo json_encode($response);
                } else {
                    // If the password is incorrect, return a JSON response with the error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Incorrect password'
                    );
                    echo json_encode($response);
                }
            } else {
                // If the user does not exist, return a JSON response with the error message
                $response = array(
                    'status' => 'error',
                    'message' => 'User not found'
                );
                echo json_encode($response);
            }
        } else {
            // If the required fields are not set, return a JSON response with the error message
            $response = array(
                'status' => 'error',
                'message' => 'Please fill in all fields'
            );
            echo json_encode($response);
        }
    }

    // Check if the user is trying to logout
    elseif ($action == 'logout') {
        // End the session
        session_unset();
        session_destroy();

        // Return a JSON response with the logout message
        $response = array(
            'status' => 'logged_out',
            'message' => 'User logged out'
        );
        echo json_encode($response);
    }
}

// Close the database connection
$mysqli->close();
?>