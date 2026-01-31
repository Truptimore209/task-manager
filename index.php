<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

switch ($_SESSION['role']) {
    case 'manager':
        header("Location: manager/dashboard.php");
        break;

    case 'lead':
        header("Location: lead/dashboard.php");
        break;

    case 'member':
        header("Location: member/dashboard.php");
        break;

    default:
        echo "Invalid role";
}
exit();