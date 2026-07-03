<?php
require_once __DIR__ . '/includes/auth.php';
session_destroy();
header('Location: /cw/student_qa/index.php');
exit;