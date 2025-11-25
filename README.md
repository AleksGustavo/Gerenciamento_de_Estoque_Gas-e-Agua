# 📑 Sistema de Gestão de Depósito de Gás e Água

Olá! Bem-vindo ao repositório do **Sistema de Gestão de Depósito de Gás e Água (`gaseagua_db`)**.

Este Sistema pertence ao **Aleksander Gustavo Assis** e ao **Marcos Firmino**

Este sistema é uma aplicação web desenvolvida em **PHP** e **MySQL (MariaDB)** focada na gestão de **estoque**, **vendas** e **produtos**, ideal para depósitos de gás, água e itens relacionados.

---

## ✨ Funcionalidades Principais

O sistema oferece um conjunto robusto de módulos para o controle completo do ciclo de vida dos produtos:

| Módulo | Descrição | Arquivos Relacionados |
| :--- | :--- | :--- |
| **Cadastro de Produtos** | Permite registrar novos itens (**Gás 13kg**, **Água 20L**, etc.), definindo nome, unidade de medida, e preço de venda. | `produto_cadastrar.php`, `produto_listar.php` |
| **Gestão de Estoque** | Controla as movimentações (**entradas** e **saídas**) do estoque. O sistema calcula automaticamente o saldo atual de cada produto. | `estoque_cadastrar.php`, `estoque_listar.php`, `Estoque.php` |
| **Vendas e PDV** | Registra vendas de múltiplos itens de forma rápida. O **PDV (Ponto de Venda)** é a interface de venda, que calcula o total e registra a baixa automática do estoque. | `venda_cadastrar.php`, `venda_listar.php` |

---

## 📂 Estrutura de Pastas

```bash
Abaixo está a organização dos arquivos e pastas do projeto:
📁 Sistema_de_gas_e_agua
├── 📁 classes/
│   ├── Estoque.php             # Lógica para movimentação e cálculo de saldo do estoque.
│   ├── Produto.php             # Lógica para cadastro e gerenciamento de produtos.
│   └── Venda.php               # Lógica para registro de vendas e itens de venda.
├── 📁 config/
│   └── Database.php            # Configurações de conexão com o banco de dados (PDO).
├── 📁 public/
│   ├── 📁 assets/
│   │   └── style.css           # Arquivos de estilo (CSS).
│   ├── 📁 includes/
│   │   ├── footer.php          # Rodapé padrão das páginas.
│   │   └── header.php          # Cabeçalho padrão (inclui navegação).
│   ├── estoque_cadastrar.php   # Formulário para registrar entrada/saída de estoque.
│   ├── estoque_listar.php      # Tela de listagem do saldo atual do estoque.
│   ├── produto_cadastrar.php   # Formulário para cadastrar um novo produto.
│   ├── produto_listar.php      # Tela de listagem dos produtos cadastrados.
│   ├── venda_cadastrar.php     # Formulário/PDV para registrar uma nova venda.
│   ├── venda_listar.php        # Tela de histórico de vendas.
│   ├── gaseagua_db.sql         # Dump do banco de dados MySQL/MariaDB.
│   └── index.php               # Página inicial e Dashboard.
└── README.md
```

---

## 🛠️ Configuração e Instalação

### 1. Requisitos

* Servidor Web (Apache/Nginx)
* PHP (Recomendado versão **8.0** ou superior)
* MySQL ou MariaDB (via XAMPP, WAMP, etc.)

### 2. Banco de Dados

1.  Certifique-se de que o MySQL/MariaDB está rodando.
2.  Acesse o **phpMyAdmin** (`http://localhost/phpmyadmin`).
3.  Crie o banco de dados chamado **`gaseagua_db`**.
4.  Importe o arquivo **`public/gaseagua_db.sql`** para popular o banco com todas as tabelas e a **View** `saldo_estoque_atual`.

### 3. Configuração da Conexão

* Abra o arquivo **`config/Database.php`** e atualize as credenciais de acesso ao seu banco de dados (usuário, senha, nome do banco) para corresponder ao seu ambiente XAMPP.

### 4. Execução

* Coloque todos os arquivos na pasta raiz do seu servidor web (ex: `htdocs` no XAMPP).
* Acesse a aplicação no seu navegador: `http://localhost/Sistema_de_Gas_e_Agua/public/index.php`.

---

## 📚 Visão Geral das Classes de Negócio

### `classes/Estoque.php`

Esta classe contém a lógica central para o controle de inventário:

* **`registrarMovimentacao()`**: Adiciona uma **ENTRADA** ou **SAÍDA**.
    * **Regra de Segurança:** Verifica se há saldo suficiente no estoque antes de registrar qualquer **SAÍDA** (`tipo_movimentacao = 'SAIDA'`).
* **`calcularSaldoAtual($produto_id)`**: Retorna a quantidade total atual de um produto.
* **`listarEstoqueAtual()`**: Retorna a lista completa do saldo atual de todos os produtos ativos.

### `classes/Venda.php`

Gerencia o registro de transações:

* Responsável por criar o registro principal na tabela `vendas`.
* Responsável por inserir cada item comprado na tabela `itens_venda`.
* **Integração:** Após o registro de cada item em `itens_venda`, deve ser chamada a função `registrarMovimentacao()` na classe `Estoque` para realizar a **baixa automática** do produto.