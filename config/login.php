<?php
session_start();
require "koneksi.php";  // koneksi.php ada di folder yang sama dengan login.php

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $dAkun = $result->fetch_assoc();

    if ($dAkun) {
        $_SESSION['username'] = $dAkun['username'];
        $_SESSION['id'] = $dAkun['id'];

        switch ($dAkun['role']) {
            case 'user':
                header("Location: ../user/dashboarduser.php");
                break;
            case 'admin':
                header("Location: ../admin/dashboardadmin.php");
                break;
            case 'general_manager':
                header("Location: ../approval/general_manager.php");
                break;
            case 'procurement_manager':
                header("Location: ../approval/procurement_manager.php");
                break;
            case 'superior':
                header("Location: ../approval/superior.php");
                break;
            case 'warehouse_supervisor':
                header("Location: ../approval/warehouse_supervisor.php");
                break;
            default:
                echo "<script>alert('Role tidak dikenali!'); window.location='../index.php';</script>";
                exit;
        }
        exit;
    } else {
        echo "<script>alert('Username atau password salah!'); window.location='../index.php';</script>";
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}


?>

