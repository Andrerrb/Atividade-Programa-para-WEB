<?php
require_once 'conexao.php';

try {
    $conexao = new Conexao();
    $stmt = $conexao->pdo->query("SELECT * FROM produtos ORDER BY codigo");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro na consulta: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .voltar { display: inline-block; margin-top: 20px; padding: 10px; 
                 background: #6c757d; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Produtos Cadastrados</h1>
    
    <?php if (count($produtos) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Produto</th>
                    <th>Data de Validade</th>
                    <th>Preço</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($produto['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($produto['produto']); ?></td>
                    <td><?php echo htmlspecialchars($produto['data_validade']); ?></td>
                    <td>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum produto cadastrado.</p>
    <?php endif; ?>

    <a href="index.php" class="voltar">Voltar ao Menu</a>
</body>
</html>