<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json, charset = utf-8');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// CAMINHOS ATUALIZADOS: Sobem da pasta 'public' para a raiz da 'api' e entram nas pastas corretas
require_once '../config/db.php';
require_once '../app/controller/UsuarioController.php';

$database = new Database();
$db = $database->getConnection();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$route = basename($path);
$method = $_SERVER['REQUEST_METHOD'];

// Tratamento dinâmico de parâmetros numéricos nas URLs (Ex: /relatorio/1)
if (is_numeric($route)) {
    $parts = explode('/', trim($path, '/'));
    $route = $parts[count($parts) - 2] ?? $route;
}

try {
    switch ($route) {
        case 'health':
            http_response_code(200);
            echo json_encode([
                'status' => 'ok - Sistema EPI CHECK online',
            ]);
            break;

        case 'login':
            if ($method === 'POST') {
                $usuarioController = new UsuarioController($db);
                $usuarioController->loginUsuario();
                exit;
            }
            http_response_code(405);
            echo json_encode(['error' => 'Metodo nao permitido']);
            break;

        // Rota para expor a lista de EPIs disponíveis no sistema
        case 'epi':
        case 'epis':
            if ($method === 'GET') {
                $stmt = $db->query("SELECT id_epi, nome_epi FROM epis");
                $epis = $stmt->fetchAll(PDO::FETCH_ASSOC);
                http_response_code(200);
                echo json_encode($epis);
                exit;
            }
            http_response_code(405);
            echo json_encode(['error' => 'Metodo nao permitido']);
            break;

        // Rota para renderizar a View dos Relatórios do Administrador
        case 'relatorio':
        case 'relatorios':
            if ($method === 'GET') {
                $stmt = $db->query("SELECT * FROM vw_relatorio_administrador");
                $relatorio = $stmt->fetchAll(PDO::FETCH_ASSOC);
                http_response_code(200);
                echo json_encode($relatorio);
                exit;
            }
            http_response_code(405);
            echo json_encode(['error' => 'Metodo nao permitido']);
            break;
        
        default:
            http_response_code(404);
            echo json_encode([
                'error' => 'Rota inexistente no sistema EPI CHECK'
            ]);
            break;
    } 
    
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Erro interno do servidor',
        'details' => $e->getMessage()
    ]);
}
?>