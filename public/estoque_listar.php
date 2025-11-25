<?php
// public/estoque_listar.php
include '../config/Database.php';
include '../classes/Estoque.php';

$database = new Database();
$db = $database->getConnection();
$estoque = new Estoque($db);

// Lógica de Listagem (READ)
$stmt = $estoque->listarEstoqueAtual();
$num = $stmt->rowCount();

include 'includes/header.php';
// Exibir mensagens de retorno (CRUD)
if (isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
    $type = htmlspecialchars($_GET['type'] ?? 'info');
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>

<h2 class="mb-4"><i class="fas fa-warehouse"></i> Estoque Atual</h2>
<p class="text-muted">Visualização em tempo real do saldo de cada produto.</p>
<a href="estoque_cadastrar.php" class="btn btn-primary mb-3">
 <link rel="stylesheet" href="assets/style.css"> 
    <i class="fas fa-truck-loading"></i> Registrar Movimentação
</a>

<?php if ($num > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID Produto</th>
                    <th>Nome do Produto</th>
                    <th>Preço de Venda</th>
                    <th>Saldo Atual</th>
                    <th>Valor Total Estimado</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                    $saldo = (int)$row['saldo_atual'];
                    $preco = (float)$row['preco_venda'];
                    $valor_total = $saldo * $preco;
                    // Define a cor da linha com base no saldo
                    $row_class = $saldo <= 5 ? 'table-danger' : ''; // Estoque baixo em vermelho
                ?>
                    <tr class="<?= $row_class ?>">
                        <td><?= htmlspecialchars($row['produto_id']) ?></td>
                        <td><?= htmlspecialchars($row['produto_nome']) ?></td>
                        <td>R$ <?= htmlspecialchars(number_format($preco, 2, ',', '.')) ?></td>
                        <td>
                            <span class="badge bg-<?= $saldo > 10 ? 'success' : ($saldo > 5 ? 'warning' : 'danger') ?>">
                                <?= $saldo ?> Unidades
                            </span>
                        </td>
                        <td>R$ <?= htmlspecialchars(number_format($valor_total, 2, ',', '.')) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-warning">Nenhum produto com movimentação de estoque. Cadastre um produto primeiro.</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>