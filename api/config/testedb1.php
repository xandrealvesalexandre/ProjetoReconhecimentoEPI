<?php

require_once "db.php";

header('Content-Type: application/json');

$dados = [
    "success" => "",
    "message" => "",
    "data"    => []
];

try {
    $database = new Database();
    $db = $database->getConnection();

    if ($db) {
        $result = $db->query("SELECT id_usuario, nome, email, senha FROM usuarios");

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $dados["data"][] = $row;
        }

        $dados["success"] = "success";
        $dados["message"] = "Conexão realizada com sucesso!";
    }

} catch (PDOException $e) {
    $dados["success"] = "error";
    $dados["message"] = "Erro na conexão: " . $e->getMessage();
}

echo json_encode($dados);

?>