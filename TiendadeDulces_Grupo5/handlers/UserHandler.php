<?php
require_once __DIR__ . "/../db.php"; // <-- Esto apunta a la raíz
require_once __DIR__ . "/../events/EventDispatcher.php";
require_once __DIR__ . "/../events/UserEvent.php";

class UserHandler {
    private $conn;
    private $dispatcher;

    public function __construct($dispatcher) {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->dispatcher = $dispatcher;
    }

    public function registrar($nombre, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hash);
        if ($stmt->execute()) {
            $this->dispatcher->dispatch(UserEvent::USUARIO_REGISTRADO, ['nombre' => $nombre, 'email' => $email]);
        }
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE email=:email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $this->dispatcher->dispatch(UserEvent::USUARIO_LOGUEADO, ['nombre' => $usuario['nombre'], 'email' => $email]);
            return $usuario;
        }
        return false;
    }
}
