<?php 
session_start();
define('APP', 1);
require_once 'lib/dbmanager.php';
require_once 'lib/printable.php';

$option = ucfirst($_GET['option'] ?? 'Home'); // Componente predefinito: Home
$task = $_GET['task'] ?? 'display';

$controller_name = "Controller{$option}";

if (is_file("controllers/{$controller_name}.php")) {
  require "controllers/{$controller_name}.php";
} else {
  die("Controller non trovato: $controller_name");
}

$controller = new $controller_name();

if (method_exists($controller, $task)) {
  $controller->$task();
} else {
  //carica nel template la vista del componente
  $controller->display();
}