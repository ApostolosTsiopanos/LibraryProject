<?php
// -- Include Libraries -- //
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db_connector.php';

// registration requirements
$availableRoles = ['Librarian', 'Member'];
$availableCodes = ['LIBR2026', 'MEMB2026'];

// user registration credentials
$email = trim($_POST['email']);
$username = trim($_POST['username']);
$password = $_POST['password'];

// user requested role 
$regRole = trim($_POST['registrationRole']);
$regCode = strtoupper( trim($_POST['registrationCode']) );

// Prepared Queries
$userQuery = "INSERT INTO Users (role_id, email, username, password) VALUES (?, ?, ?, ?)";
$roleQuery = "SELECT id FROM Roles WHERE name = ? AND registration_key = ?";

// Filter through user input before attempting database interactions
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
{
    die('Invalid email provided..');
}

if (strlen($username) < 3) 
{
    die('Invalid username, please provide a username with 3 or more characters!');
}

if (strlen($password) < 8) 
{
    die('Invalid password, please provide a password with 8 or more characters!');
}

// Ensure correct registration code & role are provided by checking them against the predetermined requirements
if (!in_array($regRole, $availableRoles, true) || !in_array($regCode, $availableCodes, true)) 
{
    die('Invalid role or registration code, please enter a valid one to continue.');
}

$roleStmt = $conn->prepare($roleQuery);
$roleStmt->bind_param('ss', $regRole, $regCode);
$roleStmt->execute();
$resultObject = $roleStmt->get_result()->fetch_assoc();

if (!$resultObject) 
{
    die('Incorrect registration code given for the selected role!!');
}

// Encrypt the password so it is not exposed in the database & get RoleId in order to assign it to the user
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$roleId = $resultObject['id'];

$userStmt = $conn->prepare($userQuery);
$userStmt->bind_param('isss', $roleId, $email, $username, $hashedPassword);

try
{
    $userStmt->execute();
    header('Location: ' . LOGIN_URL);
}
catch (mysqli_sql_exception $ex) 
{
    echo "error: " . $ex;
    header('Location: ' . REGISTER_URL);
}
exit();