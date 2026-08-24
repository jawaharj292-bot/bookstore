<?php
$database = "bookstore";
$filename = "backup_" . date("Y-m-d") . ".sql";

exec("mysqldump -u root $database > C:/db_backup/$filename");
?>