
<?php

// INTENTIONALLY VULNERABLE - SECURITY TESTING ONLY

// 1. Hardcoded credentials
$db_user = "admin";
$db_pass = "TestPassword123!";

$conn = mysqli_connect("localhost", $db_user, $db_pass, "testdb");

// 2. SQL Injection (CWE-89)
$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id = '$id'";
$result = mysqli_query($conn, $query);

// 2. SQL Injection (CWE-89)
$id = $_GET['des'];
$query = "SELECT * FROM users WHERE id = '$id'";
$result = mysqli_query($conn, $query);

// 3. Cross-Site Scripting (CWE-79)
echo "Welcome " . $_GET['name'];

// 4. OS Command Injection (CWE-78)
$host = $_GET['host'];
system("ping -c 1 " . $host);

// 5. Path Traversal (CWE-22)
$file = $_GET['file'];
echo file_get_contents("/var/www/files/" . $file);

// 6. Weak Cryptography (CWE-328)
$password = $_POST['password'];
$hash = md5($password);

// 7. Insecure Deserialisation (CWE-502)
$data = unserialize($_POST['data']);

// 8. Server-Side Request Forgery (CWE-918)
$url = $_GET['url'];
echo file_get_contents($url);

?>
