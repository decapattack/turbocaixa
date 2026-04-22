# 📦 Módulos do Sistema

### 1. Autenticação e Segurança
- **Breeze Bootstrap:** Sistema de login adaptado para Bootstrap 5.
- **RBAC (Spatie):** Gestão de papéis e permissões por recurso.
- **Auditoria:** Log completo de alterações em modelos sensíveis (Pedidos, Produtos).

### 2. Clientes
- Cadastro completo de PF/PJ.
- Histórico de compras vinculado.
- Validação de documentos (CPF/CNPJ).

### 3. Estoque e Produtos
- **Categorias Hierárquicas:** Árvore de categorias sem loops.
- **Produtos:** Gestão de SKU, preços e estoque mínimo.
- **Movimentações:** Registro de entrada, saída e ajustes com transações atômicas.

### 4. Pedidos e Vendas (Core)
- **Wizard de Vendas:** Interface em passos para evitar erros.
- **Fluxo de Status:** Orçamento → Aprovação → Faturamento → Entrega.
- **Integração:** Baixa automática de estoque no faturamento.

### 5. Relatórios e BI
- Exportação para PDF e Excel.
- Gráficos de performance de vendas.
- Ranking de produtos e clientes.
