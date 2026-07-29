<?php
// Start the session to store user data
session_start();

// Import the database connection file
require_once 'db.php';

// Define a function to handle user registration
function registerUser($username, $email, $password) {
    // Prepare the SQL query to insert a new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    // Hash the password using password_hash() for secure storage
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Bind the input parameters to the prepared statement
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    
    // Execute the query
    $stmt->execute();
    
    // Return the last inserted ID (user ID)
    return $stmt->insert_id;
}

// Define a function to handle user login
function loginUser($username, $password) {
    // Prepare the SQL query to select a user by username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    
    // Bind the input parameter to the prepared statement
    $stmt->bind_param("s", $username);
    
    // Execute the query
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    
    // Fetch the user data
    $user = $result->fetch_assoc();
    
    // Check if the user exists and the password is correct
    if ($user && password_verify($password, $user['password'])) {
        // Return the user data
        return $user;
    } else {
        // Return false if the user does not exist or the password is incorrect
        return false;
    }
}

// Check if the user is logged in
function checkSession() {
    // Check if the session is set
    if (isset($_SESSION['user_id'])) {
        // Return the user ID
        return $_SESSION['user_id'];
    } else {
        // Return false if the session is not set
        return false;
    }
}

// Handle AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    // Check if the request is a GET request to check session status
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Check if the user is logged in
        $user_id = checkSession();
        
        // Return a JSON response with the user ID
        echo json_encode(['user_id' => $user_id]);
    }
    
    // Check if the request is a POST request to handle login or registration
    elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get the input data
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Check if the action is login
        if ($data['action'] === 'login') {
            // Check if the input fields are set
            if (isset($data['username']) && isset($data['password'])) {
                // Check if the username and password are not empty
                if (!empty($data['username']) && !empty($data['password'])) {
                    // Login the user
                    $user = loginUser($data['username'], $data['password']);
                    
                    // Check if the user is logged in
                    if ($user) {
                        // Set the session user ID
                        $_SESSION['user_id'] = $user['id'];
                        
                        // Return a JSON response with the user ID
                        echo json_encode(['user_id' => $user['id'], 'message' => 'Login successful']);
                    } else {
                        // Return a JSON response with an error message
                        echo json_encode(['error' => 'Invalid username or password']);
                    }
                } else {
                    // Return a JSON response with an error message
                    echo json_encode(['error' => 'Username and password are required']);
                }
            } else {
                // Return a JSON response with an error message
                echo json_encode(['error' => 'Invalid input']);
            }
        }
        
        // Check if the action is register
        elseif ($data['action'] === 'register') {
            // Check if the input fields are set
            if (isset($data['username']) && isset($data['email']) && isset($data['password'])) {
                // Check if the username, email, and password are not empty
                if (!empty($data['username']) && !empty($data['email']) && !empty($data['password'])) {
                    // Register the user
                    $user_id = registerUser($data['username'], $data['email'], $data['password']);
                    
                    // Check if the user is registered
                    if ($user_id) {
                        // Return a JSON response with the user ID
                        echo json_encode(['user_id' => $user_id, 'message' => 'Registration successful']);
                    } else {
                        // Return a JSON response with an error message
                        echo json_encode(['error' => 'Registration failed']);
                    }
                } else {
                    // Return a JSON response with an error message
                    echo json_encode(['error' => 'Username, email, and password are required']);
                }
            } else {
                // Return a JSON response with an error message
                echo json_encode(['error' => 'Invalid input']);
            }
        }
    }
    
    // Handle logout
    elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['logout'])) {
        // Check if the logout parameter is set
        if ($_GET['logout'] === 'true') {
            // Unset the session user ID
            unset($_SESSION['user_id']);
            
            // Return a JSON response with a success message
            echo json_encode(['message' => 'Logout successful']);
        }
    }
}
?>