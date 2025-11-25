<?php
// public/venda_cadastrar.php
include '../config/Database.php';
include '../classes/Produto.php';
include '../classes/Estoque.php'; // Necessário para checar saldo
include '../classes/Venda.php';

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);
$venda = new Venda($db);
$estoque = new Estoque($db);

$msg = $type = '';

// Lógica de Submissão do Formulário
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['total_venda']) && isset($_POST['produto_id'])) {
    
    $total_venda = (float)str_replace(',', '.', $_POST['total_venda']);
    $produtos_ids = $_POST['produto_id'];
    $quantidades = $_POST['quantidade'];
    $precos = $_POST['preco_unitario'];

    $itens_venda = [];
    $total_calculado = 0;
    $pode_vender = true;

    // 1. Monta a lista de itens e valida o estoque ANTES de tentar salvar
    foreach ($produtos_ids as $key => $produto_id) {
        $quantidade = (int)$quantidades[$key];
        $preco_unitario = (float)str_replace(',', '.', $precos[$key]);

        if ($quantidade <= 0) continue; // Ignora itens com quantidade zero

        // 🚨 VALIDAÇÃO DE ESTOQUE (CHAMADA À CLASSE ESTOQUE)
        $saldo_atual = $estoque->calcularSaldoAtual($produto_id);
        if ($saldo_atual < $quantidade) {
            $msg = "SALDO INSUFICIENTE para o Produto ID {$produto_id}. Saldo atual: {$saldo_atual}.";
            $type = "danger";
            $pode_vender = false;
            break; 
        }

        $subtotal = $quantidade * $preco_unitario;
        $total_calculado += $subtotal;

        $itens_venda[] = [
            'produto_id' => $produto_id,
            'quantidade' => $quantidade,
            'preco_unitario' => $preco_unitario,
        ];
    }
    
    // 2. Processa a Venda (se a validação passou)
    if ($pode_vender && !empty($itens_venda)) {
        // Garante que o total enviado bate com o total calculado (segurança)
        if (abs($total_calculado - $total_venda) > 0.01) {
             $msg = "Erro de validação: O total calculado não corresponde ao total enviado.";
             $type = "danger";
        } else {
            $venda->valor_total = $total_calculado;
            $venda->itens = $itens_venda;

            if ($venda->registrarVenda()) {
                header("Location: venda_listar.php?msg=Venda registrada e estoque baixado com sucesso!&type=success");
                exit;
            } else {
                $msg = "Erro ao registrar a venda. Pode ter ocorrido um erro de transação no banco de dados.";
                $type = "danger";
            }
        }
    } else if (empty($itens_venda)) {
        $msg = "Nenhum item válido para registrar na venda.";
        $type = "danger";
    }
}

// Lista de produtos ativos para o dropdown
$produtos_stmt = $produto->listar(); 

include 'includes/header.php';
?>

<h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Ponto de Vendas (PDV)</h2>

<?php 
// Exibir mensagem de erro de validação/BD se houver
if (!empty($msg)) {
    echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>

<form method="POST" action="venda_cadastrar.php" onsubmit="return validateForm()">
 <link rel="stylesheet" href="assets/style.css"> 
    
    <div class="row mb-3">
        <div class="col-md-12">
            <h3>Itens da Venda</h3>
            <table class="table table-bordered align-middle" id="tabela-itens">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50%;">Produto</th>
                        <th style="width: 15%;">Preço Unit.</th>
                        <th style="width: 15%;">Quantidade</th>
                        <th style="width: 15%;">Subtotal</th>
                        <th style="width: 5%;"></th>
                    </tr>
                </thead>
                <tbody>
                    </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">TOTAL DA VENDA:</td>
                        <td>
                            <input type="text" id="total-display" class="form-control fw-bold" value="0,00" readonly>
                            <input type="hidden" name="total_venda" id="total-venda-hidden">
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
            
            <button type="button" class="btn btn-outline-success btn-sm" onclick="adicionarItem()">
                <i class="fas fa-plus"></i> Adicionar Item
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg mt-4">
        <i class="fas fa-cash-register"></i> Finalizar Venda
    </button>
    <a href="estoque_listar.php" class="btn btn-secondary btn-lg mt-4">
        <i class="fas fa-arrow-left"></i> Cancelar
    </a>
</form>

<script>
    let produtoPrecos = {};
    let produtosSelect = `
        <select class="form-select produto-select" name="produto_id[]" required onchange="updateItemPrice(this)">
            <option value="">Selecione o Produto</option>
            <?php 
            // Loop para popular os produtos e o mapa de preços para JS
            while ($row = $produtos_stmt->fetch(PDO::FETCH_ASSOC)): 
                if ($row['ativo']):
            ?>
                <option value="<?= $row['id'] ?>" data-preco="<?= $row['preco_venda'] ?>">
                    <?= htmlspecialchars($row['nome']) ?> (R$ <?= number_format($row['preco_venda'], 2, ',', '.') ?>)
                </option>
            <?php 
                
                echo "produtoPrecos[{$row['id']}] = " . $row['preco_venda'] . ";";
                endif; 
            endwhile; 
            ?>
        </select>
    `;

    function adicionarItem() {
        const tableBody = document.querySelector('#tabela-itens tbody');
        const newRow = tableBody.insertRow();
        newRow.innerHTML = `
            <td>${produtosSelect}</td>
            <td>
                <input type="text" class="form-control preco-unitario" name="preco_unitario[]" value="" readonly>
            </td>
            <td>
                <input type="number" class="form-control quantidade" name="quantidade[]" value="1" min="1" required onchange="calcularTotal()">
            </td>
            <td>
                <input type="text" class="form-control subtotal-display" value="0,00" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="removerItem(this)"><i class="fas fa-trash-alt"></i></button>
            </td>
        `;
        calcularTotal(); // Recalcula o total inicial
    }

    function removerItem(button) {
        const row = button.parentNode.parentNode;
        row.remove();
        calcularTotal();
    }

    function updateItemPrice(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const preco = parseFloat(selectedOption.getAttribute('data-preco'));
        
        const row = selectElement.closest('tr');
        const precoInput = row.querySelector('.preco-unitario');
        
        if (preco) {
            precoInput.value = preco.toFixed(2).replace('.', ',');
        } else {
            precoInput.value = '';
        }

        calcularTotal();
    }

    function calcularTotal() {
        let total = 0;
        const rows = document.querySelectorAll('#tabela-itens tbody tr');

        rows.forEach(row => {
            const select = row.querySelector('.produto-select');
            const quantidadeInput = row.querySelector('.quantidade');
            const precoInput = row.querySelector('.preco-unitario');
            const subtotalDisplay = row.querySelector('.subtotal-display');

            const quantidade = parseInt(quantidadeInput.value) || 0;
            const precoStr = precoInput.value.replace(',', '.');
            const preco = parseFloat(precoStr) || 0;

            const subtotal = quantidade * preco;
            total += subtotal;

            subtotalDisplay.value = subtotal.toFixed(2).replace('.', ',');
        });

        document.getElementById('total-display').value = total.toFixed(2).replace('.', ',');
        document.getElementById('total-venda-hidden').value = total.toFixed(2).replace(',', '.'); // Valor para o PHP
    }

    // Validação final do formulário
    function validateForm() {
        const total = parseFloat(document.getElementById('total-venda-hidden').value);
        if (total <= 0) {
            alert('Adicione pelo menos um item válido à venda.');
            return false;
        }
        return true;
    }

    // Adiciona uma linha inicial ao carregar a página
    window.onload = adicionarItem;
</script>

<?php include 'includes/footer.php'; ?>