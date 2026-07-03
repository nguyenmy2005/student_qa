<?php
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$errors = [];
$module_name_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;

    if ($action === 'add') {
        $module_name_val = trim($_POST['module_name'] ?? '');
        if (empty($module_name_val)) {
            $errors[] = 'Module name is required.';
        } else {
            addModule($pdo, $module_name_val);
            header('Location: /cw/student_qa/admin/modules.php');
            exit;
        }
    } elseif ($action === 'delete' && $id) {
        deleteModule($pdo, $id);
        header('Location: /cw/student_qa/admin/modules.php');
        exit;
    }
}

$modules = getModules($pdo);
$title = 'Manage Modules';
ob_start();
?>

<h2>Manage Modules</h2>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="modules.php" method="post">
    <input type="hidden" name="action" value="add">
    <label for="module_name">New Module</label>
    <input type="text" name="module_name" id="module_name" value="<?= htmlspecialchars($module_name_val, ENT_QUOTES, 'UTF-8') ?>">
    <input type="submit" value="Add Module">
</form>

<table>
    <thead>
        <tr>
            <th>Module Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($modules as $module): ?>
            <tr>
                <td><?= htmlspecialchars($module['module_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <form action="modules.php" method="post" style="float:none;" onsubmit="return confirm('Delete this module?');">
                        <input type="hidden" name="id" value="<?= $module['id'] ?>">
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