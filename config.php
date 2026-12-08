<?php
$db_host = 'localhost';
$db_name = 'student_management';
$db_user = 'root';
$db_password = '';
$connection = mysqli_connect($db_host, $db_user, $db_password, $db_name);
if(!$connection){
    echo "Connection failed</br>";
    return;
}