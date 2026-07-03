<?php
include 'includes/DatabaseFunctions.php';

$title = 'Contact Admin';
ob_start();
?>

<h2>Contact Admin</h2>
<p>If you have any questions or issues with the Student Q&amp;A system, feel free to reach out.</p>

<p><strong>Email:</strong> hoangmy@.com</p>
<p><strong>Office Hours:</strong> Monday - Friday, 9:00 AM - 5:00 PM</p>
<p><strong>Location:</strong> University of Greenwich, Room 315</p>

<?php
$output = ob_get_clean();
include 'templates/layout.html.php';