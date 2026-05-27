<?php

// Caminho correto partindo de onde o index.php está rodando
require_once '../app/model/UsuarioModel.php';
require_once '../app/view/UsuarioView.php';

class UsuarioController {
    private $modelUsuario;
    private $viewUsuario;

    public function __construct($db) {
        $this->modelUsuario = new UsuarioModel($db);
        $this->viewUsuario = new UsuarioView();
    }

    public function loginUsuario() {
        // Captura os dados JSON enviados pelo aplicativo/front-end (Ex: Fetch ou React Native)
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['email']) && isset($data['senha'])) {
            // Executa a validação no modelo
            $usuario = $this->modelUsuario->loginUser($data['email'], $data['senha']);
            
            if ($usuario) {
                // Sucesso: Retorna os dados mapeados do usuário encontrado
                $this->viewUsuario->sendResponse([
                    'success' => 'success',
                    'message' => 'Login realizado com sucesso!',
                    'user' => $usuario
                ], 200);
            } else {
                // Erro: Credenciais não coincidem com o banco de dados
                $this->viewUsuario->sendResponse([
                    'success' => 'error',
                    'message' => 'E-mail ou senha incorretos.'
                ], 401);
            }
        } else {
            // Erro: Falta de parâmetros obrigatórios na requisição POST
            $this->viewUsuario->sendResponse([
                'success' => 'error',
                'message' => 'Dados incompletos. E-mail e senha são obrigatórios.'
            ], 400);
        }
    }
}

?>