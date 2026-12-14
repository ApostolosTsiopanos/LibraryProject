<?php
// -- Include Libraries -- //
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db_connector.php';

// Redirect on empty data
if (!isset($_POST['email'], $_POST['password'])) 
{
    header('Location: ' . HOME_URL);
    exit();
}

// Query preparations for user login
$loginQuery = "SELECT Users.id, Users.username, Users.password, Users.role_id, Roles.name AS role_name
               FROM Users
               INNER JOIN Roles ON Users.role_id = Roles.id
               WHERE Users.email = ?";
$result = null;

// User provided credentials
$email = trim($_POST['email']);
$password = $_POST['password'];

// Execute Query in order to check for matching credentials
$userStmt = $conn->prepare($loginQuery);
$userStmt->bind_param('s', $email);
$userStmt->execute();
$result = $userStmt->get_result();

// On success -> Create user session
if ($result != null && $result->num_rows === 1) 
{ 
    try 
    {
        $user = $result->fetch_assoc();
        
        $verifiedPass = password_verify($password, $user['password']);

        if ($verifiedPass) 
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];
            $_SESSION['username'] = $user['username'];

            header('Location: ' . DASHBOARD_URL); // TODO: add role on redirect??
            exit();
        }
        else 
        {
            header('Location: ' . LOGIN_URL);
            exit();
        }
    }
    catch (mysqli_sql_exception $ex) 
    {
        //todo: unused exception, how can I use it in php?
        header('Location: ' . LOGIN_URL);
        exit();
    }
}

header('Location: ' . LOGIN_URL);
exit();