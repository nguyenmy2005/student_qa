<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Q&A</title>
    <link rel="stylesheet" href="/cw/student_qa/style.css">
</head>
<body>
<header>
    <h1>Student Q&amp;A</h1>
</header>
<nav>
    <ul>
        <li><a href="/cw/student_qa/index.php">Home</a></li>
        <li><a href="/cw/student_qa/viewpost.php">Posts</a></li>
        <?php if (isLoggedIn()): ?>
          <li><a href="/cw/student_qa/addpost.php">New Post</a></li>
          <?php if (isAdmin()): ?>
            <li><a href="/cw/student_qa/admin/posts.php">Manage Posts</a></li>
            <li><a href="/cw/student_qa/admin/users.php">Manage Users</a></li>
            <li><a href="/cw/student_qa/admin/modules.php">Manage Modules</a></li>
          <?php endif; ?>
          <li><a href="/cw/student_qa/logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
        <?php else: ?>
          <li><a href="/cw/student_qa/login.php">Login</a></li>
          <li><a href="/cw/student_qa/register.php">Register</a></li>
        <?php endif; ?>
        <li><a href="/cw/student_qa/contact.php">Contact Admin</a></li>
    </ul>
</nav>
<main>