<?php
session_start();
include 'config.php';
if (!isset($_SESSION['id'])) {
    header('location:login.php');
    exit;
}
$newId = (int) ($_GET['newId'] ?? 0);
$query = "delete from students where id=$newId";
mysqli_query($connection, $query);
if ($newId == $_SESSION['id']) {
 session_destroy();
 header('location:login.php');
 exit;
}
header('location:all-users.php');?>