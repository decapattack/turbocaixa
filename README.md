# 🚀 TurboCaixa ERP

TurboCaixa é um sistema ERP (Enterprise Resource Planning) completo, robusto e de alta performance, desenvolvido com Laravel 11 e Bootstrap 5. O sistema foi projetado para atender empresas de médio porte com foco em agilidade, auditoria e controle rigoroso de estoque.

## 🛠️ Stack Tecnológica

- **Core:** Laravel 11.x + PHP 8.3+
- **Frontend:** Bootstrap 5.3.3 + jQuery 3.7 + DataTables
- **Banco de Dados:** SQLite (Desenvolvimento) / Preparado para Postgres/MySQL (Produção)
- **Performance:** Laravel Octane (FrankenPHP Ready)
- **Segurança:** Spatie Permissions (RBAC) + Laravel Auditing
- **Testes:** Pest PHP + Laravel Dusk

## 📋 Pré-requisitos (Desenvolvimento Windows)

- PHP 8.3+
- Composer
- Node.js & NPM
- SQLite3

## 🚀 Instalação e Setup

1. **Clonar e instalar dependências:**
   ```powershell
   composer install
   npm install
   ```

2. **Configurar ambiente:**
   ```powershell
   cp .env.example .env
   php artisan key:generate
   ```

3. **Migrações e Dados de Demonstração:**
   ```powershell
   php artisan migrate:fresh --seed
   ```

4. **Rodar Servidor (Windows 11):**
   ```powershell
   php artisan serve
   ```

## ⚡ FrankenPHP / Octane

- Este projeto está preparado para rodar com FrankenPHP em ambiente Linux.
- Em Windows 11, use `php artisan serve` para desenvolvimento local.
- Para iniciar Octane com FrankenPHP (Linux/WSL2):
  ```powershell
  composer octane:frankenphp
  ```

## 🔐 Acesso e Permissões

O sistema utiliza os seguintes usuários padrão para demonstração:

| Perfil | E-mail | Senha |
| :--- | :--- | :--- |
| **Super Admin** | `admin@turbocaixa.com.br` | `password` |
| **Vendedor** | `vendedor@turbocaixa.com.br` | `password` |

### Roles Disponíveis:
- `super_admin`: Acesso total.
- `administrador`: Gestão de usuários e configurações.
- `vendedor`: Pedidos e clientes.
- `financeiro`: Relatórios e fluxo de caixa.
- `estoque`: Gestão de produtos e movimentações.

## 🧪 Testes

Para rodar a suíte de testes automatizados:
```powershell
php artisan test
```

## 📦 Estrutura de Diretórios

- `app/Services`: Lógica de negócio isolada.
- `app/Repositories`: Camada de abstração de dados.
- `resources/views`: Templates Blade com Bootstrap 5 (Zero Tailwind).

---
Desenvolvido por **TurboCaixa Engineering**.
