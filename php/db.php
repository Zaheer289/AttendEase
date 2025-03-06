<?php
require_once 'classes/Database.php';
// set up local variables to store the host, database name, username
// and user password.

$port          = "3306";

//$database_host = "dbhost.cs.man.ac.uk";
//$database_user = "r49769hf";
//$database_pass = "tkfITnXLCnAYhx+SRNE0QzbTmCueqpMh0ecayVJPWvw";
//$database_name = "2024_comp10120_z10";

//$database_host = "localhost";
//$database_user = "root";
//$database_pass = "password";

$database_host = "dbhost.cs.man.ac.uk";
$database_user = "r49769hf";
$database_pass = "tkfITnXLCnAYhx+SRNE0QzbTmCueqpMh0ecayVJPWvw";
$database_name = "2024_comp10120_z10";

//$database_host = "localhost";
//$database_user = "root";
//$database_pass = "new_password";
//$database_name = "AttendEase";

//$database_host = "sql213.infinityfree.com";
//$database_user = "if0_38217980";
//$database_pass = "Ue60E5xYXO6";
//$database_name = "if0_38217980_attend_ease";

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
