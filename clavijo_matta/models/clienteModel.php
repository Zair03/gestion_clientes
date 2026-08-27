<?php
require_once __DIR__ . '/../config/conexion.php';

class ClienteModel{
    private $pdo;
    
    public function __construct(){
        $db = new Database();
        $this->pdo = $db->connect();
    }
    
    public function listarClientes(){
        $stmt = $this->pdo->prepare("SELECT * FROM clientes ORDER BY id_cliente ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function guardarCliente($nombre, $apellido, $nro_dni){
        $stmt = $this->pdo->prepare("INSERT INTO clientes(nombre, apellido, nro_dni) VALUES (?, ?, ?)");
        return $stmt->execute([$nombre, $apellido, $nro_dni]);
    }
    
    // NUEVO: Obtener un cliente por ID
    public function obtenerCliente($id){
        $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // NUEVO: Actualizar cliente
    public function actualizarCliente($id, $nombre, $apellido, $nro_dni){
        $stmt = $this->pdo->prepare("UPDATE clientes SET nombre=?, apellido=?, nro_dni=? WHERE id_cliente=?");
        return $stmt->execute([$nombre, $apellido, $nro_dni, $id]);
    }
    
    // NUEVO: Eliminar cliente
    public function eliminarCliente($id){
        $stmt = $this->pdo->prepare("DELETE FROM clientes WHERE id_cliente = ?");
        return $stmt->execute([$id]);
    }
}
?>