<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../events/EventDispatcher.php';
require_once __DIR__ . '/../events/VentaEvent.php';

class VentaHandler {
    private $conn;
    private $dispatcher;

    public function __construct($dispatcher) {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->dispatcher = $dispatcher;
    }

    public function realizarVenta($dulce_id, $cantidad) {
        $stmt = $this->conn->prepare("INSERT INTO ventas (dulce_id, cantidad) VALUES (:dulce_id, :cantidad)");
        $stmt->bindParam(':dulce_id', $dulce_id);
        $stmt->bindParam(':cantidad', $cantidad);
        if($stmt->execute()) {
            $this->dispatcher->dispatch(VentaEvent::VENTA_REALIZADA, ['dulce_id' => $dulce_id, 'cantidad' => $cantidad]);
        }
    }
}
