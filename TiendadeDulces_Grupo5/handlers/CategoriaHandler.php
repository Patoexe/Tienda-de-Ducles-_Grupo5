<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../events/EventDispatcher.php';
require_once __DIR__ . '/../events/CategoriaEvent.php';

class CategoriaHandler {
    private $conn;
    private $dispatcher;

    public function __construct($dispatcher) {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->dispatcher = $dispatcher;
        $this->createTable();
    }

    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS categorias (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(100) NOT NULL UNIQUE,
            descripcion TEXT,
            color VARCHAR(7) DEFAULT '#7c3aed',
            icono VARCHAR(50) DEFAULT 'bi-tag',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $this->conn->exec($sql);
        
        // Agregar categorías por defecto si no existen
        $this->insertDefaultCategories();
        
        // Agregar columna categoria_id a la tabla dulces si no existe
        $this->addCategoriaColumnToDulces();
    }
    
    private function insertDefaultCategories() {
        $categoriesExist = $this->conn->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
        if ($categoriesExist == 0) {
            $defaultCategories = [
                ['nombre' => 'Chocolates', 'descripcion' => 'Dulces de chocolate y cacao', 'color' => '#8B4513', 'icono' => 'bi-cup-hot'],
                ['nombre' => 'Caramelos', 'descripcion' => 'Caramelos duros y blandos', 'color' => '#FF6B6B', 'icono' => 'bi-heart'],
                ['nombre' => 'Gomas', 'descripcion' => 'Gomitas y dulces masticables', 'color' => '#4ECDC4', 'icono' => 'bi-circle'],
                ['nombre' => 'Paletas', 'descripcion' => 'Paletas y chupetines', 'color' => '#45B7D1', 'icono' => 'bi-balloon'],
                ['nombre' => 'Chicles', 'descripcion' => 'Chicles y gomas de mascar', 'color' => '#96CEB4', 'icono' => 'bi-balloon-heart']
            ];
            
            foreach ($defaultCategories as $cat) {
                $stmt = $this->conn->prepare("INSERT INTO categorias (nombre, descripcion, color, icono) VALUES (:nombre, :descripcion, :color, :icono)");
                $stmt->execute($cat);
            }
        }
    }
    
    private function addCategoriaColumnToDulces() {
        try {
            // Verificar si la columna existe
            $result = $this->conn->query("SHOW COLUMNS FROM dulces LIKE 'categoria_id'");
            if ($result->rowCount() == 0) {
                $this->conn->exec("ALTER TABLE dulces ADD COLUMN categoria_id INT(11) DEFAULT 1");
                $this->conn->exec("ALTER TABLE dulces ADD FOREIGN KEY (categoria_id) REFERENCES categorias(id)");
            }
        } catch (Exception $e) {
            // Si hay error, probablemente la columna ya existe
        }
    }

    public function listar() {
        $stmt = $this->conn->prepare("SELECT * FROM categorias ORDER BY nombre");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM categorias WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function agregar($nombre, $descripcion, $color = '#7c3aed', $icono = 'bi-tag') {
        $stmt = $this->conn->prepare("INSERT INTO categorias (nombre, descripcion, color, icono) VALUES (:nombre, :descripcion, :color, :icono)");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':color', $color);
        $stmt->bindParam(':icono', $icono);
        if($stmt->execute()) {
            $this->dispatcher->dispatch(CategoriaEvent::CATEGORIA_AGREGADA, ['nombre' => $nombre]);
            return true;
        }
        return false;
    }

    public function editar($id, $nombre, $descripcion, $color, $icono) {
        $stmt = $this->conn->prepare("UPDATE categorias SET nombre=:nombre, descripcion=:descripcion, color=:color, icono=:icono WHERE id=:id");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':color', $color);
        $stmt->bindParam(':icono', $icono);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) {
            $this->dispatcher->dispatch(CategoriaEvent::CATEGORIA_EDITADA, ['id' => $id, 'nombre' => $nombre]);
            return true;
        }
        return false;
    }

    public function eliminar($id) {
        // Verificar si hay dulces usando esta categoría
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM dulces WHERE categoria_id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $dulcesCount = $stmt->fetchColumn();
        
        if ($dulcesCount > 0) {
            return false; // No se puede eliminar si tiene dulces asociados
        }
        
        $stmt = $this->conn->prepare("DELETE FROM categorias WHERE id=:id");
        $stmt->bindParam(':id', $id);
        $success = $stmt->execute();
        if($success && $stmt->rowCount() > 0) {
            $this->dispatcher->dispatch(CategoriaEvent::CATEGORIA_ELIMINADA, ['id' => $id]);
            return true;
        }
        return false;
    }
    
    public function contarDulcesPorCategoria($categoria_id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM dulces WHERE categoria_id = :categoria_id");
        $stmt->bindParam(':categoria_id', $categoria_id);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}