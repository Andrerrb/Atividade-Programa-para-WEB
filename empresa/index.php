<?php
session_start();
if (isset($_SESSION['mensagem'])) {
    echo "<p style='color:green;'>" . $_SESSION['mensagem'] . "</p>";
    unset($_SESSION['mensagem']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .menu { display: flex; gap: 20px; }
        .btn { padding: 15px 30px; background: #007bff; color: white; 
               text-decoration: none; border-radius: 5px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Sistema de Gerenciamento de Produtos</h1>
    
    <div class="menu">
        <a href="cadastro.php" class="btn">Cadastrar Produto</a>
        <a href="consulta.php" class="btn">Consultar Produtos</a>
    </div>
</body>
</html>