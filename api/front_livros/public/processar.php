<?php
// Se for envio de formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = $_POST['epi_nome'] ?? 'Não informado';
    echo "<h1>Pedido de $item enviado com sucesso!</h1>";
    echo "<a href='index.html'>Voltar</a>";
    exit;
}

// Se for o JavaScript pedindo dados para a lista
header('Content-Type: application/json');
$dados = file_get_contents("https://jsonplaceholder.typicode.com/users");
echo $dados;