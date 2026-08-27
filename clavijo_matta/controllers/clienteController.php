<?php
require_once 'models/clienteModel.php';

class clienteController{
    private $model;
    
    public function __construct(){
        $this->model = new ClienteModel();
    }
    
    public function index(){
        $clientes = $this->model->listarClientes();
        require_once 'views/layout/header.php';
        require_once 'views/clientes/index.php';
        require_once 'views/layout/footer.php';
    }
    
    public function crear(){
        if($_SERVER['REQUEST_METHOD'] === "POST"){
            $this->model->guardarCliente($_POST['nombre'], $_POST['apellido'], $_POST['nro_dni']);
            header('Location: index.php');
            exit;
        }
        require_once 'views/layout/header.php';
        require_once 'views/clientes/crear.php';
        require_once 'views/layout/footer.php';
    }
    
    // NUEVO: Método para editar
    public function editar(){
        if($_SERVER['REQUEST_METHOD'] === "POST"){
            $this->model->actualizarCliente($_POST['id_cliente'], $_POST['nombre'], $_POST['apellido'], $_POST['nro_dni']);
            header('Location: index.php');
            exit;
        }
        
        $cliente = $this->model->obtenerCliente($_GET['id'] ?? null);
        if(!$cliente){
            header('Location: index.php');
            exit;
        }
        
        require_once 'views/layout/header.php';
        require_once 'views/clientes/editar.php';
        require_once 'views/layout/footer.php';
    }
    
    // NUEVO: Método para eliminar
    public function eliminar(){
        if(isset($_GET['id'])){
            $this->model->eliminarCliente($_GET['id']);
        }
        header('Location: index.php');
        exit;
    }
}
?>