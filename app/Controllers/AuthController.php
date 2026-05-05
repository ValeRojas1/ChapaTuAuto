<?php
session_start();

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario_id = $_POST['usuario_id'] ?? null;
            
            if ($usuario_id) {
                $usuario = $this->usuarioModel->obtenerPorId($usuario_id);
                if ($usuario) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['rol'] = $usuario['rol'] ?? 'trabajador';
                    header('Location: /ChapaTuAuto/public/index.php?url=solicitudes');
                    exit;
                }
            }
            $_SESSION['flash_error'] = 'Seleccione un usuario válido.';
        }

        $usuarios = $this->usuarioModel->obtenerTodos();
        
        ob_start();
        require '../app/Views/auth/login.php';
        $content = ob_get_clean();
        require '../app/Views/layouts/main.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /ChapaTuAuto/public/index.php?url=auth/login');
        exit;
    }
}
