<?php
//Contains a definition for "$PATH_FROM_ROOT"
include '../includes/credentials/deployment_globals.php';

file_put_contents($_SERVER['DOCUMENT_ROOT'] . $PATH_FROM_ROOT . "/.htaccess", "Deny from " . $_SERVER['REMOTE_ADDR'] . "\n", FILE_APPEND);
http_response_code(404);
//get honeypotted nerd.
?>
