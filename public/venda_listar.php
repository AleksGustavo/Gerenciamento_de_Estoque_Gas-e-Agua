<?php
// public/venda_listar.php
include '../config/Database.php';
include '../classes/Venda.php';

$database = new Database();
$db = $database->getConnection();
$venda = new Venda($db);

// Lógica de Listagem (READ)
$stmt = $venda->listarVendas();
$num = $stmt->rowCount();

include 'includes/header.php';

// Exibir mensagens de retorno
if (isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
    $type = htmlspecialchars($_GET['type'] ?? 'info');
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>

<h2 class="mb-4"><i class="fas fa-receipt"></i> Histórico de Vendas</h2>
<p class="text-muted">Lista todas as transações de venda realizadas no sistema.</p>
<a href="venda_cadastrar.php" class="btn btn-primary mb-3">
 <link rel="stylesheet" href="assets/style.css"> 
    <i class="fas fa-cash-register"></i> Nova Venda (PDV)
</a>

<?php if ($num > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID Venda</th>
                    <th>Data da Venda</th>
                    <th>Valor Total</th>
                    <th style="width: 15%;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_geral = 0;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                    $total_geral += $row['valor_total'];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['data_venda'])) ?></td>
                        <td class="fw-bold">R$ <?= htmlspecialchars(number_format($row['valor_total'], 2, ',', '.')) ?></td>
                        <td>
                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#itensModal<?= $row['id'] ?>">
                                <i class="fas fa-eye"></i> Detalhes
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="table-success">
                    <td colspan="2" class="text-end fw-bold">TOTAL GERAL VENDIDO:</td>
                    <td class="fw-bold">R$ <?= number_format($total_geral, 2, ',', '.') ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">Nenhuma venda foi registrada ainda.</div>
<?php endif; ?>

<?php 
// É preciso re-executar a listagem para ter os dados para os modais, 
// ou armazená-los em um array. Vou re-executar de forma simples para o exemplo.
$stmt_modais = $venda->listarVendas();
while ($venda_data = $stmt_modais->fetch(PDO::FETCH_ASSOC)): 
    $itens_stmt = $venda->getItensVenda($venda_data['id']);
?>
<div class="modal fade" id="itensModal<?= $venda_data['id'] ?>" tabindex="-1" aria-labelledby="itensModalLabel<?= $venda_data['id'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="itensModalLabel<?= $venda_data['id'] ?>">Itens da Venda #<?= $venda_data['id'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Data: **<?= date('d/m/Y H:i', strtotime($venda_data['data_venda'])) ?>** | Total: **R$ <?= number_format($venda_data['valor_total'], 2, ',', '.') ?>**</p>
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Preço Unitário</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $itens_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['produto_nome']) ?></td>
                            <td><?= htmlspecialchars($item['quantidade']) ?></td>
                            <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                            <td>R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>

<?php include 'includes/footer.php'; ?>