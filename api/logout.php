<?php
require_once '_auth.php';
csrf();
$_SESSION = [];
session_destroy();
echo json_encode(['success' => true]);
