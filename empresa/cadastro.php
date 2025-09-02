<?php
session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = $_POST['codigo'];
    $produto = $_POST['produto'];
    $data_validade = $_POST['data_validade'];
    $preco = $_POST['preco'];

    try {
        $conexao = new Conexao();
        $stmt = $conexao->pdo->prepare(
            "INSERT INTO produtos (codigo, produto, data_validade, preco) 
             VALUES (:codigo, :produto, :data_validade, :preco)"
        );
        
        $stmt->execute([
            ':codigo' => $codigo,
            ':produto' => $produto,
            ':data_validade' => $data_validade,
            ':preco' => $preco
        ]);

        $_SESSION['mensagem'] = "Produto cadastrado com sucesso!";
        header("Location: index.php");
        exit();

    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        form { max-width: 400px; }
        input, button { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .voltar { display: inline-block; margin-top: 20px; padding: 10px; 
                 background: #6c757d; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Cadastrar Novo Produto</h1>
    
    <form method="POST">
        <input type="text" name="codigo" placeholder="Código do produto" required>
        <input type="text" name="produto" placeholder="Nome do produto" required>
        <input type="date" name="data_validade" placeholder="Data de validade" required>
        <input type="number" step="0.01" name="preco" placeholder="Preço" required>
        <button type="submit">Cadastrar</button>
    </form>

    <a href="index.php" class="voltar">Voltar ao Menu</a>
</body>
</html>