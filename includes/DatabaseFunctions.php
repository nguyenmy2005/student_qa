<?php
// includes/DatabaseFunctions.php
require_once __DIR__ . '/DatabaseConnection.php';

function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function getUsers($pdo) {
    return query($pdo, 'SELECT id, username FROM users ORDER BY username')->fetchAll();
}

function getModules($pdo) {
    return query($pdo, 'SELECT id, module_name FROM modules ORDER BY module_name')->fetchAll();
}

function getAllPosts($pdo) {
    $sql = 'SELECT posts.id, posts.title, posts.body, posts.image_path, posts.created_at,
                   users.username, modules.module_name
            FROM posts
            JOIN users ON posts.user_id = users.id
            JOIN modules ON posts.module_id = modules.id
            ORDER BY posts.created_at DESC';
    return query($pdo, $sql)->fetchAll();
}

function getPost($pdo, $id) {
    return query($pdo, 'SELECT * FROM posts WHERE id = :id', [':id' => $id])->fetch();
}

function addPost($pdo, $title, $body, $image_path, $user_id, $module_id) {
    $sql = 'INSERT INTO posts (title, body, image_path, user_id, module_id)
            VALUES (:title, :body, :image_path, :user_id, :module_id)';
    query($pdo, $sql, [
        ':title' => $title, ':body' => $body, ':image_path' => $image_path,
        ':user_id' => $user_id, ':module_id' => $module_id,
    ]);
}

function updatePost($pdo, $id, $title, $body, $image_path, $user_id, $module_id) {
    $sql = 'UPDATE posts SET title = :title, body = :body, image_path = :image_path,
            user_id = :user_id, module_id = :module_id WHERE id = :id';
    query($pdo, $sql, [
        ':title' => $title, ':body' => $body, ':image_path' => $image_path,
        ':user_id' => $user_id, ':module_id' => $module_id, ':id' => $id,
    ]);
}

function deletePost($pdo, $id) {
    query($pdo, 'DELETE FROM posts WHERE id = :id', [':id' => $id]);
}

function getUserByUsername($pdo, $username) {
    return query($pdo, 'SELECT * FROM users WHERE username = :username', [':username' => $username])->fetch();
}

function findUserByUsernameOrEmail($pdo, $username, $email) {
    return query($pdo, 'SELECT id FROM users WHERE username = :username OR email = :email',
        [':username' => $username, ':email' => $email])->fetch();
}

function createUser($pdo, $username, $email, $password_hash) {
    $sql = "INSERT INTO users (username, email, password_hash, role)
            VALUES (:username, :email, :password_hash, 'student')";
    query($pdo, $sql, [
        ':username' => $username, ':email' => $email, ':password_hash' => $password_hash,
    ]);
}

// ─── USERS (admin) ─────────────────────────────────────────
function getAllUsers($pdo) {
    return query($pdo, 'SELECT id, username, email, role FROM users ORDER BY username')->fetchAll();
}

function getUserById($pdo, $id) {
    return query($pdo, 'SELECT * FROM users WHERE id = :id', [':id' => $id])->fetch();
}

function updateUserRole($pdo, $id, $role) {
    query($pdo, 'UPDATE users SET role = :role WHERE id = :id', [':role' => $role, ':id' => $id]);
}

function deleteUser($pdo, $id) {
    query($pdo, 'DELETE FROM users WHERE id = :id', [':id' => $id]);
}

// ─── MODULES (admin) ────────────────────────────────────────
function addModule($pdo, $module_name) {
    query($pdo, 'INSERT INTO modules (module_name) VALUES (:name)', [':name' => $module_name]);
}

function getModuleById($pdo, $id) {
    return query($pdo, 'SELECT * FROM modules WHERE id = :id', [':id' => $id])->fetch();
}

function updateModule($pdo, $id, $module_name) {
    query($pdo, 'UPDATE modules SET module_name = :name WHERE id = :id', [':name' => $module_name, ':id' => $id]);
}

function deleteModule($pdo, $id) {
    query($pdo, 'DELETE FROM modules WHERE id = :id', [':id' => $id]);
}