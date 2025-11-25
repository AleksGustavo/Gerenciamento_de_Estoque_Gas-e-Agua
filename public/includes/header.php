<?php
// public/includes/header.php

// Define o caminho base para links relativos na página (a partir da pasta /public/)
$base_url_path = "/SISTEMA_DE_GAS_E_AGUA/public/"; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? "Depósito Gás & Água" ?></title>
    
    <base href="<?= $base_url_path ?>">
    
<link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<header>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            
            <a class="navbar-brand" href="estoque_listar.php"> 
                <img src="assets/img/logo.png" alt="Depósito Gás & Água Logo" width="160" height="100">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarVendas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-cash-register"></i> Vendas
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarVendas">
                            <li><a class="dropdown-item" href="venda_cadastrar.php">Ponto de Vendas (PDV)</a></li>
                            <li><a class="dropdown-item" href="venda_listar.php">Histórico de Vendas</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarProdutos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-box"></i> Produtos
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarProdutos">
                            <li><a class="dropdown-item" href="produto_cadastrar.php">Cadastrar Produto</a></li>
                            <li><a class="dropdown-item" href="produto_listar.php">Gerenciar Produtos</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarEstoque" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-warehouse"></i> Estoque
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarEstoque">
                            <li><a class="dropdown-item" href="estoque_cadastrar.php">Registrar Movimentação</a></li>
                            <li><a class="dropdown-item" href="estoque_listar.php">Visualizar Estoque</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<div class="container container-custom">
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-<?= ($_GET['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card p-4">
        <main>