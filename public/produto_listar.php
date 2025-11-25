<?php
// public/produto_listar.php
include '../config/Database.php';
include '../classes/Produto.php';

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);

$msg = $type = '';

// Lógica de Exclusão (DELETE)
if (isset($_GET['action']) && $_GET['action'] == 'excluir' && isset($_GET['id'])) {
    $produto->id = (int)$_GET['id'];
    if ($produto->excluir()) {
        $msg = "Produto excluído com sucesso (e todas as movimentações de estoque relacionadas)!";
        $type = "success";
    } else {
        $msg = "Erro ao excluir o produto. Verifique se ele está sendo usado em outros lugares.";
        $type = "danger";
    }
}

// Lógica de Listagem (READ)
$stmt = $produto->listar();
$num = $stmt->rowCount();

include 'includes/header.php';
// Exibir mensagens de retorno (CRUD)
if (isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
    $type = htmlspecialchars($_GET['type'] ?? 'info');
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
// Exibe mensagem da lógica de exclusão
if (!empty($msg)) {
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>

<h2 class="mb-4"><i class="fas fa-list"></i> Gerenciar Produtos</h2>
<a href="produto_cadastrar.php" class="btn btn-primary mb-3">
 <link rel="stylesheet" href="assets/style.css"> 
    <i class="fas fa-plus"></i> Novo Produto
</a>

<?php if ($num > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Preço de Venda</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nome']) ?></td>
                        <td>R$ <?= htmlspecialchars(number_format($row['preco_venda'], 2, ',', '.')) ?></td>
                        <td>
                            <span class="badge bg-<?= $row['ativo'] ? 'success' : 'danger' ?>">
                                <?= $row['ativo'] ? 'Ativo' : 'Inativo' ?>
                            </span>
                        </td>
                        <td>
                            <a href="produto_cadastrar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="produto_listar.php?action=excluir&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" title="Excluir" 
                                onclick="return confirm('Tem certeza que deseja excluir o produto <?= htmlspecialchars($row['nome']) ?>? Esta ação é irreversível.');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">Nenhum produto cadastrado.</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>