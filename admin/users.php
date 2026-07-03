<?php
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $action = $_POST['action'] ?? '';

    if ($action === 'delete' && $id) {
        deleteUser($pdo, $id);
    } elseif ($action === 'update_role' && $id) {
        $role = $_POST['role'] ?? 'student';
        updateUserRole($pdo, $id, $role);
    }
    header('Location: /cw/student_qa/admin/users.php');
    exit;
}

$users = getAllUsers($pdo);
$title = 'Manage Users';
ob_start();
?>

<h2>Manage Users</h2>

<table>
    <thead>
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <form action="users.php" method="post" style="float:none;">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <input type="hidden" name="action" value="update_role">
                        <select name="role" style="float:none;width:auto;" onchange="this.form.submit()">
                            <option value="student" <?= $user['role'] === 'student' ? 'selected' : '' ?>>student</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                        </select>
                    </form>
                </td>
                <td>
                    <form action="users.php" method="post" style="float:none;" onsubmit="return confirm('Delete this user?');">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="submit" value="Delete">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$output = ob_get_clean();
include __DIR__ . '/includes/admin_header.php';
echo $output;
include __DIR__ . '/includes/admin_footer.php';