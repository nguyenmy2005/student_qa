<?php
include 'includes/DatabaseFunctions.php';

$errors = [];
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: viewpost.php');
    exit;
}

// Load existing post
$post = getPost($pdo, $id);

if (!$post) {
    header('Location: viewpost.php');
    exit;
}

// Load dropdowns
$users   = getUsers($pdo);
$modules = getModules($pdo);

// Pre-fill values
$title_val     = $post['title'];
$body_val      = $post['body'];
$user_id_val   = $post['user_id'];
$module_id_val = $post['module_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title_val     = trim($_POST['title'] ?? '');
    $body_val      = trim($_POST['body'] ?? '');
    $user_id_val   = $_POST['user_id'] ?? '';
    $module_id_val = $_POST['module_id'] ?? '';

    if (empty($title_val))     $errors[] = 'Title is required.';
    if (empty($body_val))      $errors[] = 'Question body is required.';
    if (empty($user_id_val))   $errors[] = 'Please select a user.';
    if (empty($module_id_val)) $errors[] = 'Please select a module.';

    // Handle image upload
    $image_path = $post['image_path'];
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['image']['type'], $allowed)) {
            $errors[] = 'Only JPG, PNG, GIF images allowed.';
        } else {
            $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('img_', true) . '.' . $ext;
            $dest     = 'uploads/' . $filename;
            move_uploaded_file($_FILES['image']['tmp_name'], $dest);
            $image_path = $dest;
        }
    }

    if (empty($errors)) {
        updatePost($pdo, $id, $title_val, $body_val, $image_path, $user_id_val, $module_id_val);
        header('Location: viewpost.php');
        exit;
    }
}

$title = 'Edit Question';
ob_start();
include 'templates/editpost.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';

$post = getPost($pdo, $id);
// ...
$users   = getUsers($pdo);
$modules = getModules($pdo);
// ...
if (empty($errors)) {
    updatePost($pdo, $id, $title_val, $body_val, $image_path, $user_id_val, $module_id_val);
    header('Location: viewpost.php');
    exit;
}