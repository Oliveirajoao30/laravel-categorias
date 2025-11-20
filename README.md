# 📋 Sistema de Categorias - Laravel

Trabalho avaliativo de Backend com PHP, Docker, Laravel e MySQL.

## 🚀 Tecnologias Utilizadas

- Docker & Docker Compose
- PHP 8.2
- Laravel 11
- MySQL 8.0
- Nginx

## 📦 Como Rodar o Projeto

### 1. Clone o repositório
```bash
git clone [seu-repositorio]
cd laravel-categorias
```

### 2. Suba os containers Docker
```bash
docker-compose up -d
```

### 3. Entre no container e configure o Laravel
```bash
docker-compose exec app bash
composer install
php artisan key:generate
php artisan migrate
chmod -R 777 storage bootstrap/cache
exit
```

### 4. Acesse no navegador
```
http://localhost:8080/categorias
```

## ✨ Funcionalidades

- ✅ Criar categoria
- ✅ Listar categorias
- ✅ Visualizar detalhes da categoria
- ✅ Editar categoria
- ✅ Excluir categoria

## 📁 Estrutura do Projeto
```
laravel-categorias/
├── docker-compose.yml
├── Dockerfile
├── nginx/
│   └── default.conf
└── laravel-app/
    ├── app/
    │   ├── Http/Controllers/CategoriaController.php
    │   └── Models/Categoria.php
    ├── database/
    │   └── migrations/[timestamp]_create_categorias_table.php
    ├── resources/
    │   └── views/
    │       └── categorias/
    │           ├── index.blade.php
    │           ├── create.blade.php
    │           ├── edit.blade.php
    │           └── show.blade.php
    └── routes/
        └── web.php
```

## 👨‍💻 Autor

João Victor Oliveira da Silva - 202322005