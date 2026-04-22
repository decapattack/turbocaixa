# 📑 Documentação da API (Web Endpoints)

### Pedidos
| Rota | Método | Parâmetros | Descrição |
| :--- | :--- | :--- | :--- |
| `/pedidos` | GET | `busca`, `status`, `data_inicio`, `data_fim` | Listagem filtrada. |
| `/pedidos` | POST | `cliente_id`, `itens[]`, `data_entrega` | Criar novo pedido. |
| `/pedidos/{id}/status` | PATCH | `status` | Alterar status (orcamento, aprovado, etc). |

### Produtos e Estoque
| Rota | Método | Parâmetros | Descrição |
| :--- | :--- | :--- | :--- |
| `/produtos` | GET | `busca`, `categoria_id` | Listagem de produtos. |
| `/produtos/{id}/movimentar` | POST | `tipo` (entrada/saida), `quantidade`, `motivo` | Movimentação manual. |

### Relatórios
| Rota | Método | Parâmetros | Descrição |
| :--- | :--- | :--- | :--- |
| `/relatorios/vendas` | GET | `data_inicio`, `data_fim`, `export` (pdf/excel) | Relatório de vendas. |
| `/relatorios/estoque` | GET | `categoria_id`, `export` (pdf/excel) | Posição de estoque. |
