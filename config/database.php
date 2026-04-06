<?php
session_start();

date_default_timezone_set('Asia/Kolkata');





$host = "localhost";
$db_name = "anku_ankur_db";
$username = "root";
$password = "";
define('BASE_URL', 'http://localhost/__work/ankurropvatika/app/');
// define('BASE_URL', 'https://93.127.167.22:8090/preview/ankurropvatika.com/app/');
define("DIR_URL", $_SERVER['DOCUMENT_ROOT'] . '/');

// $host = "localhost";
// $db_name = "ankur_db";
// $username = "root";
// $password = "";
// define('BASE_URL', '/ankurropvatika/');
// define("DIR_URL", $_SERVER['DOCUMENT_ROOT'] . '/');
$conn = mysqli_connect($host, $username, $password, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
else {
// echo "We Are Connected!";
}


function MyDateFormat($date_str)
{
    // Create a DateTime object from the input date string
    $date_obj = DateTime::createFromFormat('Y-m-d', $date_str);

    // Check if the date string is valid
    if (!$date_obj) {
        return "Invalid date format";
    }

    // Format the date to the desired format
    return $date_obj->format('d-M-Y');
}