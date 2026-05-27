<?php

require_once "db.php";

try {
    $database = new Database();
    $db = $database->getConnection();
    if ($db) {
        echo "Sucesso: A ponte com o Banco de dados do EPI CHECK funcionou! <br><br>";
    }

} catch (PDOException $e) {
    echo "Erro: Algo deu errado na tentativa de conexão.";
}

$result = $db->query("SELECT id_usuario, nome, email, senha FROM usuarios");

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo "ID Usuário: " . $row['id_usuario'] . ".<br>";
    echo "Nome: " . $row['nome'] . ".<br>";
    echo "E-mail: " . $row['email'] . ".<br>";
    echo "Senha (Texto Limpo): " . $row['senha'] . ".<br><br>";
    echo "<hr>";
}

?>