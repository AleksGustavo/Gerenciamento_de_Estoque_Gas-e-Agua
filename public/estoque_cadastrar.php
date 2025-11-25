<?php
// public/estoque_cadastrar.php
include '../config/Database.php';
include '../classes/Produto.php';
include '../classes/Estoque.php';

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);
$estoque = new Estoque($db);

$msg = $type = '';

// Lógica de Submissão do Formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Coleta e Validação
    $estoque->produto_id = $_POST['produto_id'];
    $estoque->tipo_movimentacao = $_POST['tipo_movimentacao'];
    $estoque->quantidade = (int)$_POST['quantidade'];

    if (empty($estoque->produto_id) || empty($estoque->tipo_movimentacao) || $estoque->quantidade <= 0) {
        $msg = "Selecione um produto, o tipo de movimento e informe uma quantidade válida.";
        $type = "danger";
    } else {
        if ($estoque->registrarMovimentacao()) {
            header("Location: estoque_listar.php?msg=Movimentação de estoque registrada com sucesso!&type=success");
            exit;
        } else {
            // Se falhar, é erro de BD ou saldo insuficiente (se for SAIDA)
            if ($estoque->tipo_movimentacao === 'SAIDA') {
                $msg = "Erro ao registrar saída. Saldo insuficiente no estoque.";
            } else {
                $msg = "Erro ao registrar a movimentação.";
            }
            $type = "danger";
        }
    }
}

// Carregar lista de produtos ativos para o <select>
$produtos_stmt = $produto->listar();

include 'includes/header.php';
// Exibir mensagem de erro de validação/BD se houver
if (!empty($msg)) {
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>

<h2 class="mb-4"><i class="fas fa-truck-loading"></i> Registrar Movimentação de Estoque</h2>
 <link rel="stylesheet" href="assets/style.css"> 

<form action="estoque_cadastrar.php" method="POST">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="produto_id" class="form-label">Produto</label>
            <select class="form-select" id="produto_id" name="produto_id" required>
                                <option value="">Selecione um Produto</option>
                                <?php while ($row = $produtos_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <?php if ($row['ativo']): // Apenas produtos ativos 
                                        ?>
                                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nome']) ?></option>
                                            <?php endif; ?>
                                    <?php endwhile; ?>
                            </select>
        </div>

        <div class="col-md-3 mb-3">
            <label for="tipo_movimentacao" class="form-label">Tipo de Movimento</label>
            <select class="form-select" id="tipo_movimentacao" name="tipo_movimentacao" required>
                <option value="">Selecione</option>
                <option value="ENTRADA">Entrada (Adicionar)</option>
                <option value="SAIDA">Saída (Retirar)</option>
            </select>
        </div>

        <div class="col-md-3 mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" class="form-control" id="quantidade" name="quantidade" min="1" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-upload"></i> Registrar Movimentação
    </button>
    <a href="estoque_listar.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Visualizar Estoque
    </a>
</form>

<?php include 'includes/footer.php'; ?>