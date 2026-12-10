<?php
session_start();
include 'config.php';
$action = $_POST['action'] ?? '';
if (($action == 'edit' || $action == 'delete') && !isset($_SESSION['id'])) {
    header('location:login.php');
    exit;
}
if ($action == 'reg') {
    $name = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['pass'] ?? '';
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $query = "insert into students(name, email,password) values ('$name','$email', '$hashed')";
    mysqli_query($connection, $query);
    $status = "Registration successful";
    header("location:register.php?info={$status}");
    exit;
} else if ($action == 'lgn') {
    $email = $_POST['email'] ?? "";
    $pass  = $_POST['pass'] ?? "";
    if ($email != "" && $pass != "") {
        $query     = "select * from students where email='$email' ";
        $result    = mysqli_query($connection, $query);
        $total_row = mysqli_num_rows($result);
        if ($total_row > 0) {
            $data = mysqli_fetch_assoc($result);
            if (password_verify($pass, $data['password'])) {
    $_SESSION['fullname'] = $data['name'];
    $_SESSION['id'] = $data['id'];
    $_SESSION['role'] = $data['role'] ?? '';
    header("location:all-users.php");
    exit;
            } else {
                echo "Incorrect email and password";
            }
        } else {
            echo "No user is registered in this email";
        }
    } else {
        echo "Email or password is empty";
    }
}
else if ($action == 'edit') {
    $uname  = $_POST['username'] ?? '';
    $email  = $_POST['email'] ?? '';
    $userId = $_POST['user-id'] ?? '';
    $query = "update students set name='$uname', email='$email' where id = $userId";
    $response = mysqli_query($connection, $query);
    if ($userId == $_SESSION['id']) {
        $_SESSION['fullname'] = $uname;
    }
    if ($response) {
        header("location:all-users.php");
        exit;
    }
}
else if ($action == 'delete') {
    $userId = $_POST['user-id'] ?? '';
    $query = "delete from students where id = $userId";
    $response = mysqli_query($connection, $query);
    if ($userId == $_SESSION['id']) {
        session_destroy();
        header("location:login.php");
        exit;
    }
    if ($response) {
        header("location:all-users.php");
        exit;
    }
}
//  else if ($action == 'forget_password') {
//     $email = $_POST['email'] ?? "";
//     $pass  = $_POST['pass'] ?? "";
//     if ($email != "" && $pass != "") {
//         $query     = "select * from students where email='$email' ";
//         $result    = mysqli_query($connection, $query);
//         $total_row = mysqli_num_rows($result);
//         if ($total_row > 0) {
//             $data = mysqli_fetch_assoc($result);
//             if (password_verify($pass, $data['password']))
        
//     $_SESSION['id'] = $data['id'] ?? '';
//     header("location:all-users.php");
//     exit;}}}
else if ($action == 'forget_password') {
    $email   = $_POST['email'] ?? "";
    $newPass = $_POST['pass'] ?? "";
    if ($email != "" && $newPass != "") {
        $query  = "select * from students where email='$email' ";
        $result = mysqli_query($connection, $query);
        if (mysqli_num_rows($result) > 0) {
            $hashed = password_hash($newPass, PASSWORD_BCRYPT);
            $query  = "update students set password='$hashed' where email='$email'";
            mysqli_query($connection, $query);
            header("location:login.php");
            exit;
        } else {
            echo "No user is registered in this email";
        }
    } else {
        echo "Email or new password is empty";
    }
}
