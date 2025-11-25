<?php
// public/produto_cadastrar.php
include '../config/Database.php';
include '../classes/Produto.php';

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);

$is_update = isset($_GET['id']) && is_numeric($_GET['id']);
$page_title = $is_update ? "Editar Produto" : "Cadastrar Novo Produto";
$id_produto = $is_update ? (int)$_GET['id'] : null;
$msg = $type = '';

// Se for edição, carrega os dados
if ($is_update) {
    $produto->id = $id_produto;
    if (!$produto->buscarPorId()) {
        header('Location: produto_listar.php?msg=Produto não encontrado&type=danger');
        exit;
    }
}

// Lógica de Submissão do Formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Coleta e Validação (Simples)
    $produto->nome = $_POST['nome'];
    $produto->unidade_medida = $_POST['unidade_medida'] ?? ''; 
    $produto->descricao = $_POST['descricao'];
    $produto->preco_venda = str_replace(',', '.', $_POST['preco_venda']); // Ajusta o formato
    $produto->ativo = isset($_POST['ativo']) ? 1 : 0; 
    
    // Validação
    if (empty($produto->nome) || empty($produto->preco_venda) || !is_numeric($produto->preco_venda) || empty($produto->unidade_medida)) {
        $msg = "Preencha o nome, a unidade de medida e o preço de venda corretamente.";
        $type = "danger";
    } else {
        $result = false;
        if ($is_update) {
            $produto->id = $id_produto;
            $result = $produto->atualizar();
            $action = "atualizado";
        } else {
            // Garante que um novo produto seja ativo por padrão
            $produto->ativo = 1; 
            $result = $produto->cadastrar();
            $action = "cadastrado";
        }

        // 💥 CORREÇÃO: Tratamento do erro de nome duplicado 💥
        if ($result === "duplicate_name") {
            $msg = "Erro ao {$action} o produto. Já existe um produto com o nome '{$produto->nome}'. Escolha um nome diferente.";
            $type = "danger";
        } elseif ($result) {
            header("Location: produto_listar.php?msg=Produto {$action} com sucesso!&type=success");
            exit;
        } else {
            $msg = "Erro desconhecido ao {$action} o produto.";
            $type = "danger";
        }
    }
}

include 'includes/header.php';
// Exibir mensagem de erro de validação/BD se houver
if (!empty($msg)) {
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>

<h2 class="mb-4"><i class="fas fa-plus-circle"></i> <?= $page_title ?></h2>

<form action="produto_cadastrar.php<?= $is_update ? '?id=' . $id_produto : '' ?>" method="POST">
    <div class="row">
        <div class="col-md-5 mb-3">
            <label for="nome" class="form-label">Nome do Produto</label>
            <input type="text" class="form-control" id="nome" name="nome" required 
                   value="<?= htmlspecialchars($is_update ? $produto->nome : '') ?>">
        </div>
        
        <div class="col-md-3 mb-3">
            <label for="unidade_medida" class="form-label">Unidade de Medida</label>
            <input type="text" class="form-control" id="unidade_medida" name="unidade_medida" required 
                   value="<?= htmlspecialchars($is_update ? $produto->unidade_medida : '') ?>" 
                   placeholder="Ex: KG, Litros, Un">
        </div>
        <div class="col-md-4 mb-3">
            <label for="preco_venda" class="form-label">Preço de Venda (R$)</label>
            <input type="text" class="form-control" id="preco_venda" name="preco_venda" required 
                   value="<?= htmlspecialchars($is_update ? number_format((float)$produto->preco_venda, 2, ',', '.') : '') ?>">
        </div>
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea class="form-control" id="descricao" name="descricao" rows="3"><?= htmlspecialchars($is_update ? $produto->descricao : '') ?></textarea>
    </div>

    <?php if ($is_update): ?>
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" value="1" id="ativo" name="ativo" 
               <?= ($is_update && $produto->ativo) ? 'checked' : '' ?>>
        <label class="form-check-label" for="ativo">
            Produto Ativo (Pode ser usado no estoque)
        </label>
    </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> <?= $is_update ? 'Salvar Alterações' : 'Cadastrar' ?>
    </button>
    <a href="produto_listar.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</form>

<?php include 'includes/footer.php'; ?>