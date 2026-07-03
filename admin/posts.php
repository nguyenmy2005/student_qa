<?php
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $action = $_POST['action'] ?? '';

    if ($action === 'delete' && $id) {
        deletePost($pdo, $id);
    }
    header('Location: /cw/student_qa/admin/posts.php');
    exit;
}

$posts = getAllPosts($pdo);
$title = 'Manage Posts';
ob_start();
?>

<h2>Manage Posts</h2>
<p><a href="/cw/student_qa/addpost.php">+ Add a new question</a></p>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Posted by</th>
            <th>Module</th>
            <th>Date</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($posts as $post): ?>
            <tr>
                <td width="250px">
                    <?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?><br>
                    <a href="/cw/student_qa/editpost.php?id=<?= $post['id'] ?>">Edit</a>
                </td>
                <td width="120px"><?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></td>
                <td width="120px"><?= htmlspecialchars($post['module_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td width="150px">
                    <?php $display_date = date('D d M Y', strtotime($post['created_at'])); ?>
                    <?= htmlspecialchars($display_date, ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td width="120px">
                    <?php if (!empty($post['image_path'])): ?>
                        <img height="80px" src="/cw/student_qa/<?= htmlspecialchars($post['image_path'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>
                </td>
                <td width="120px">
                    <form action="posts.php" method="post" style="float:none;" onsubmit="return confirm('Delete this post?');">
                        <input type="hidden" name="id" value="<?= $post['id'] ?>">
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