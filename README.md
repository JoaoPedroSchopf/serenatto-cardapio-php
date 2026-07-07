# ☕ Serenatto - Cardápio Digital & Painel Admin

Sistema web para gestão de cardápio digital de uma cafeteria, com painel administrativo completo (CRUD de produtos), upload de imagens e geração de catálogo em PDF.

Projeto desenvolvido como prática de **PHP orientado a objetos** e **MySQL**, aplicando conceitos como Repository Pattern, PDO com prepared statements e gerenciamento de dependências via Composer.


📸 

![Cardápio Digital](./docs/screenshot-index.png)
![Painel Admin](./docs/screenshot-admin.png)


---

## 🚀 Funcionalidades

- **Cardápio público**: listagem de produtos separados por categoria (Café / Almoço)
- **Painel administrativo**: CRUD completo de produtos (criar, listar, editar, excluir)
- **Upload de imagens**: envio de foto do produto direto pelo formulário
- **Geração de PDF**: exportação do catálogo completo de produtos em PDF (via [Dompdf](https://github.com/dompdf/dompdf))
- **Conexão segura**: credenciais do banco isoladas em variáveis de ambiente (`.env`)

---

## 🛠️ Tecnologias

- **PHP 8** (orientado a objetos)
- **MySQL** + **PDO** (prepared statements)
- **Composer** (gerenciamento de dependências)
- [**Dompdf**](https://github.com/dompdf/dompdf) — geração de PDF a partir de HTML
- [**phpdotenv**](https://github.com/vlucas/phpdotenv) — variáveis de ambiente
- HTML, CSS e JavaScript puro (front-end)

---

## 🧠 Conceitos praticados

- Repository Pattern (`ProdutoRepositorio`)
- Modelagem de classes e encapsulamento (`Produto`)
- PDO com prepared statements (proteção contra SQL Injection)
- Upload e manipulação de arquivos no servidor
- Geração de PDF a partir de HTML dinâmico
- Gerenciamento de dependências com Composer
- Boas práticas de segurança: variáveis sensíveis fora do versionamento

---

## 📦 Como rodar o projeto localmente

### Pré-requisitos

- PHP 8.x instalado
- MySQL (ou MariaDB)
- [Composer](https://getcomposer.org/)

### 1. Clone o repositório

```bash
git clone https://github.com/JoaoPedroSchopf/serenatto-cardapio-php.git
cd serenatto-cardapio-php
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure as variáveis de ambiente

Copie o arquivo de exemplo e preencha com suas credenciais locais:

```bash
cp .env.example .env
```

Edite o `.env`:

```env
DB_HOST=localhost
DB_NAME=serenatto
DB_USER=root
DB_PASS=
```

### 4. Crie o banco de dados

Crie um banco chamado `serenatto` (ou o nome que você definiu no `.env`) e a tabela `produtos`:

```sql
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255) DEFAULT 'logo-serenatto.png'
);
```

### 5. Prepare a pasta de imagens

O projeto espera uma pasta `img/produtos/` para armazenar as fotos enviadas pelo painel admin (essa pasta não vai versionada no Git). Ela já existe no repositório graças a um arquivo `.gitkeep` — só confirme que está lá.

### 6. Rode o servidor local

**Opção A — Servidor embutido do PHP:**

```bash
php -S localhost:8000
```

Acesse: `http://localhost:8000`

**Opção B — XAMPP / WAMP:**

1. Copie a pasta do projeto para `htdocs` (XAMPP) ou `www` (WAMP)
2. Inicie o Apache e o MySQL pelo painel de controle
3. Acesse: `http://localhost/serenatto-cardapio-php`

---

## 📁 Estrutura do projeto

```
├── src/
│   ├── Modelo/
│   │   └── Produto.php
│   └── Repositorio/
│       └── ProdutoRepositorio.php
├── css/
├── js/
├── img/
│   └── produtos/       # imagens enviadas pelo sistema (não versionadas)
├── conexao-bd.php
├── index.php            # cardápio público
├── admin.php             # painel administrativo
├── cadastrar-produto.php
├── editar-produto.php
├── excluir-produto.php
├── gerador-pdf.php
├── conteudo-pdf.php
├── .env.example
└── composer.json
```

---

## 📄 Licença

Este projeto está sob a licença MIT — veja o arquivo [LICENSE](./LICENSE) para mais detalhes.

---

Feito por **João Pedro Schopf** — projeto de estudo em back-end PHP.
