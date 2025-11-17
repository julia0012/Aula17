<?php
require_once "conexao.php";

$mensagem = "";
$produtos = [];

// Se o formulário for enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $preco = $_POST["preco"];
    $quantidade = $_POST["quantidade"];
    $descricao = $_POST["descricao"];

    if (!empty($nome) && !empty($preco) && !empty($quantidade)) {

        $sql = "INSERT INTO produtos (nome, preco, quantidade, descricao)
                VALUES (:nome, :preco, :quantidade, :descricao)";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":preco", $preco);
        $stmt->bindParam(":quantidade", $quantidade);
        $stmt->bindParam(":descricao", $descricao);

        if ($stmt->execute()) {
            $mensagem = "Produto cadastrado com sucesso!";
        } else {
            $mensagem = "Erro ao cadastrar produto.";
        }
    } else {
        $mensagem = "Preencha todos os campos obrigatórios.";
    }
}

// Buscar produtos
$sql = "SELECT * FROM produtos ORDER BY id DESC";
$stmt = $pdo->query($sql);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Produtos</title>

<style>
body { font-family: Arial; padding: 20px; }
.form-container {
    width: 400px; padding: 20px; background: #f5f5f5;
    border-radius: 10px; margin-bottom: 20px;
}
input, textarea {
    width: 100%; padding: 8px; margin-bottom: 10px;
}
button {
    width: 100%; padding: 10px; background: blue;
    color: white; border: none; border-radius: 5px;
}
table {
    width: 100%; border-collapse: collapse; margin-top: 20px;
}
table, th, td {
    border: 1px solid #ccc;
}
th, td {
    padding: 10px; text-align: center;
}
</style>

</head>
<body>

<div class="form-container">
    <h2>Cadastrar Produto</h2>

    <form method="post">

        <label>Nome do Produto:</label>
        <input type="text" name="nome" required>

        <label>Preço (R$):</label>
        <input type="number" step="0.01" name="preco" required>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" required>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea>

        <button type="submit">Cadastrar</button>
    </form>
</div>

<?php if (!empty($mensagem)) : ?>
    <p><b><?= htmlspecialchars($mensagem) ?></b></p>
<?php endif; ?>

<h2>Lista de Produtos</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Descrição</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($produtos as $produto): ?>
            <tr>
                <td><?= $produto['id'] ?></td>
                <td><?= htmlspecialchars($produto['nome']) ?></td>
                <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                <td><?= $produto['quantidade'] ?></td>
                <td><?= htmlspecialchars($produto['descricao']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>

</body>
</html>
