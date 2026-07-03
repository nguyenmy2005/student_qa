<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Student Q&A - Admin') ?></title>
    <link rel="stylesheet" href="/cw/student_qa/style.css">
</head>
<body>

<header>
    <h1>Student Q&amp;A - Admin Area</h1>
</header>
<nav>
    <ul>
        <li><a href="/cw/student_qa/addpost.php">Add a new question</a></li>
        <li><a href="/cw/student_qa/admin/posts.php">Manage Posts</a></li>
        <li><a href="/cw/student_qa/admin/users.php">Manage Users</a></li>
        <li><a href="/cw/student_qa/admin/modules.php">Manage Modules</a></li>
        <li><a href="/cw/student_qa/index.php">Back to public site</a></li>
    </ul>
</nav>

<main>