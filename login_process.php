<?php
require 'config/database.php';

$response = array(); // Initialize a response array

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['status'] = 'error';
            $response['message'] = 'Invalid email format.';
            echo json_encode($response);
            exit();
        }

        // Validate password length (e.g., minimum 6 characters)
        if (strlen($password) < 6) {
            $response['status'] = 'error';
            $response['message'] = 'Password must be at least 6 characters long.';
            echo json_encode($response);
            exit();
        }

        // Use a prepared statement to retrieve the user's information
        $stmt = $conn->prepare("SELECT user_id, password, status, user_type, avatar, unit FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        // Verify the password using password_hash or any other secure method
        if ($user &&  $user['password'] == $password && $user['status'] == 'Active') {
            // Password is correct and account is active
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['avatar'] = $user['avatar'];
            $_SESSION['unit'] = $user['unit'];


            // Add login logs
            addLoginLog($user['user_id'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']);





            // Check if "Remember Me" is checked
            if (isset($_POST['remember_me']) && $_POST['remember_me'] == '1') {
                // Generate a unique token for the user
                $token = bin2hex(random_bytes(32));

                // Store the token in the database
                $stmt = $conn->prepare("UPDATE users SET auth_token = ? WHERE user_id = ?");
                $stmt->bind_param("si", $token, $user['user_id']);
                if ($stmt->execute()) {
                    // Set the token as a cookie with secure and HttpOnly flags
                    if (setcookie('remember_user', $token, time() + 3600 * 24 * 30, '/', '', true, true)) {
                        $response['status'] = 'success';
                        $response['redirectUrl'] = determineRedirectURL($user['user_type']);
                    } else {
                        $response['status'] = 'error';
                        $response['message'] = 'Cookie could not be set.';
                    }
                } else {
                    $response['status'] = 'error';
                    $response['message'] = 'Failed to update auth_token in the database: ' . $stmt->error;
                }
                $stmt->close();
            } else {
                $response['status'] = 'success';
                $response['redirectUrl'] = determineRedirectURL($user['user_type']);
            }
        } else {
            // Set the login status to error
            $response['status'] = 'error';
            $response['message'] = 'Invalid email or password or account is not active.';
        }

        // Return the response as JSON
        echo json_encode($response);
        exit();
    }
}


// If someone tries to access this script directly, redirect to login page
header('Location: login.php');
exit();

function addLoginLog($user_id, $ip_address, $user_agent)
{
    global $conn;

    $action = "Login";
    $kolkataTimezone = new DateTimeZone('Asia/Kolkata');

    // Get the current timestamp in Kolkata timezone
    $timestamp = new DateTime('now', $kolkataTimezone);
    $formattedTimestamp = $timestamp->format('Y-m-d H:i:s');

    $sql = "INSERT INTO login_logs (user_id, action, ip_address, user_agent, login_time) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $user_id, $action, $ip_address, $user_agent, $formattedTimestamp);

    if (!$stmt->execute()) {
        // Handle the error or log it
    }
    $stmt->close();
}





// 'BillingOfficer','DDOfficer','SupervisorGCS','SupervisorSG','SaleOfficer','Admin','StoreOfficer'	
function determineRedirectURL($userType)
{
    $dashboardUrls = [
        'Admin' => 'admin/index.php',
        'SuperAdmin' => 'super_admin/index.php',
		'BillingOfficer' => 'billing_officer/index.php',
        'DDOfficer' => 'dd_officer/index.php',
        'SupervisorGCS' => 'supervisor_gcs/index.php',
        'SupervisorSG' => 'supervisor_sg/index.php',
        'SaleOfficer' => 'sale_officer/index.php',
        'StoreOfficer' => 'store_officer/index.php'
    ];

    return isset($dashboardUrls[$userType]) ? $dashboardUrls[$userType] : 'default.php';
}
