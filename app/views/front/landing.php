<?php
// If user is already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: /admin/dashboard");
    } elseif ($_SESSION['user_role'] === 'coach') {
        header("Location: /coach/dashboard");
    } else {
        header("Location: /member/dashboard");
    }
    exit();
} else {
    // Otherwise, redirect to login page
    header("Location: /login");
    exit();
}
?>