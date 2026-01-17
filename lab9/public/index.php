<?php
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH.'/core/database.php';
require BASE_PATH.'/core/BaseController.php';
require BASE_PATH.'/controllers/StudentController.php';

$c = $_GET['c'] ?? 'student';
$a = $_GET['a'] ?? 'index';

$controller = ucfirst($c).'Controller';
(new $controller)->$a();
