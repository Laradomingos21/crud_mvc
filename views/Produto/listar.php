<h2>Produtos</h2>

<a href="index.php?action=criarProduto">Novo Produto</a><br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Ações</th>
    </tr>
    <?php foreach ($produtos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['nome'] ?></td>
            <td><?= $p['preco'] ?></td>
            <td>
                <a href="index.php?action=editarProduto&id=<?= $p['id'] ?>">Editar</a> |
                <a href="index.php?action=excluirProduto&id=<?= $p['id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>