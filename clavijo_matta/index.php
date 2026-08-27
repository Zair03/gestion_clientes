<?php
require_once 'controllers/clienteController.php';
//instanciar un objeto nuevo
$controller = new clienteController();
//crear un objeto para obtener el tipo de acción
$action = $_GET['action'] ?? 'index';// if ternario
//validando el tipo de acción
if(method_exists($controller, $action)){
    $controller->$action();
}else{
    $controller->index();
}
?>