<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../events/EventDispatcher.php';
require_once __DIR__ . '/../events/DulceEvent.php';

class DulceHandler {
    private $conn;
    private $dispatcher;

    public function __construct($dispatcher) {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->dispatcher = $dispatcher;
    }

    public function listar() {
        $stmt = $this->conn->prepare("
            SELECT d.*, c.nombre as categoria_nombre, c.color as categoria_color, c.icono as categoria_icono 
            FROM dulces d 
            LEFT JOIN categorias c ON d.categoria_id = c.id 
            ORDER BY d.id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar($nombre, $precio, $categoria_id = 1) {
        $stmt = $this->conn->prepare("INSERT INTO dulces (nombre, precio, categoria_id) VALUES (:nombre, :precio, :categoria_id)");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':categoria_id', $categoria_id);
        if($stmt->execute()) {
            $this->dispatcher->dispatch(DulceEvent::DULCE_AGREGADO, ['nombre' => $nombre]);
            return true;
        }
        return false;
    }

    public function editar($id, $nombre, $precio, $categoria_id = null) {
        if ($categoria_id !== null) {
            $stmt = $this->conn->prepare("UPDATE dulces SET nombre=:nombre, precio=:precio, categoria_id=:categoria_id WHERE id=:id");
            $stmt->bindParam(':categoria_id', $categoria_id);
        } else {
            $stmt = $this->conn->prepare("UPDATE dulces SET nombre=:nombre, precio=:precio WHERE id=:id");
        }
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) {
            $this->dispatcher->dispatch(DulceEvent::DULCE_EDITADO, ['id' => $id, 'nombre' => $nombre]);
            return true;
        }
        return false;
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("
            SELECT d.*, c.nombre as categoria_nombre, c.color as categoria_color, c.icono as categoria_icono 
            FROM dulces d 
            LEFT JOIN categorias c ON d.categoria_id = c.id 
            WHERE d.id = :id
        ");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM dulces WHERE id=:id");
        $stmt->bindParam(':id', $id);
        $success = $stmt->execute();
        if($success && $stmt->rowCount() > 0) {
            $this->dispatcher->dispatch(DulceEvent::DULCE_ELIMINADO, ['id' => $id]);
            return true;
        }
        return false;
    }
}
