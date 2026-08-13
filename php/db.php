<?php
require_once 'classes/Database.php';
// set up local variables to store the host, database name, username
// and user password.

$database_host = getenv('DB_HOST') ?: "localhost";
$port          = getenv('DB_PORT') ?: "3306";
$database_user = getenv('DB_USER') ?: "root";
$database_pass = getenv('DB_PASS') ?: "";
$database_name = getenv('DB_NAME') ?: "AttendEase";




// try to create a mysql database connection using a new PDO object
// by specifying the database type, host, dbname - then username and pw.
try
{
    $db = new Database($database_host, $port, $database_name, $database_user, $database_pass);
}
// catch any pdo exceptions, display the error to and terminate.
catch (Exception $e)
{
    echo "error" . $e->getMessage();
} 

?>
