<?php
// 9 задание
    session_start();
    $_SESSION['auth'] = null;
    // 10 задание
    header("Location: index.php");
    $_SESSION['logout_message'] = 'Вы вышли из аккаунта';
    die();
?>