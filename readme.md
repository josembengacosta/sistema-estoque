#  Sistema de Controle de Estoque

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![DataTables](https://img.shields.io/badge/DataTables-1.13.4-2C8EBB?style=for-the-badge&logo=jquery&logoColor=white)

Sistema completo de controle de estoque para gestão inteligente de produtos perecíveis e não perecíveis, com foco na redução de perdas por vencimento e otimização do controle de estoque.

## Funcionalidades Principais

### Dashboard Inteligente
- Visão geral do estoque com métricas em tempo real
- Cards estatísticos animados com hover effects
- Tabela interativa com filtros, ordenação e paginação
- Modal de exclusão unificado e aprimorado
- Sistema de busca em tempo real

### Gestão de Produtos
- **Cadastro avançado** com sistema de passos (wizard form)
- **Edição profissional** com validação em tempo real
- **Exclusão segura** com confirmação detalhada
- **Controle de tipos**: Perecíveis vs Não Perecíveis
- **Cálculo automático** de valor total e dias restantes

### Relatórios Analíticos
- **Produtos Vencidos**: Detecção automática e alertas
- **Estoque Baixo**: Alertas para reposição (≤ 5 unidades)
- **Próximos do Vencimento**: Previsão (≤ 7 dias)
- **Exportação multi-formato**: Excel, PDF, CSV, Imprimir
- **Estatísticas rápidas** por categoria

### Interface Moderna
- Design responsivo com Bootstrap 5
- Animações suaves com AOS.js
- Sistema de cores profissional
- Componentes estilizados com hover effects
- Layout otimizado para todos dispositivos

## Tecnologias Utilizadas

### Backend
- **PHP 7.4+**: Lógica de negócio orientada a objetos
- **MySQLi**: Conexão segura com prepared statements
- **MySQL 5.7+**: Banco de dados relacional

### Frontend
- **Bootstrap 5.3.0**: Framework CSS responsivo
- **DataTables 1.13.4**: Tabelas interativas com exportação
- **Font Awesome 6.4.0**: Ícones visuais
- **jQuery 3.6.0**: Manipulação DOM e interatividade
- **AOS 2.3.4**: Animações on scroll
- **pdfmake**: Geração de PDF no cliente
- **SheetJS**: Exportação para Excel

## Estrutura do Projeto

```
estoque/
├── index.php                    # Router principal
├── home.php                     # Dashboard modernizado
├── cadastrar.php                # Cadastro com wizard
├── editar.php                   # Edição profissional
├── excluir.php                  # Exclusão com modal
├── relatorios.php               # Relatórios analíticos
├──  includes/
│   ├──  conexao.php             # Singleton pattern MySQL
│   └──  funcoes.php             # Lógica de negócio
├──  classes/
│   ├──  Produto.php             # Classe abstrata base
│   ├──  ProdutoPerecivel.php    # Produtos com validade
│   └──  ProdutoNaoPerecivel.php # Produtos sem validade
└──  assets/
    └──  css/
        └──  estoque.css         # CSS global moderno
```

## Banco de Dados

```sql
CREATE DATABASE controle_estoque;
USE controle_estoque;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    tipo ENUM('perecivel', 'nao_perecivel') NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    preco DECIMAL(10,2) NOT NULL,
    data_validade DATE NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tipo (tipo),
    INDEX idx_validade (data_validade)
);

-- Dados de exemplo
INSERT INTO produtos (nome, tipo, quantidade, preco, data_validade) VALUES
('Leite Integral', 'perecivel', 50, 4.90, DATE_ADD(CURDATE(), INTERVAL 15 DAY)),
('Arroz 5kg', 'nao_perecivel', 100, 24.90, NULL);
```

## Instalação

### 1. Requisitos do Sistema
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Apache ou Nginx
- Composer (opcional)

### 2. Configuração do Ambiente
```bash
# Clone ou extraia o projeto para seu servidor web
cd /caminho/do/seu/servidor
git clone [josembengadacosta] estoque

# Configure as permissões
chmod -R 755 estoque/
chmod -R 777 estoque/ (apenas desenvolvimento)

# Importe o banco de dados
mysql -u usuario -p controle_estoque < database.sql
```

### 3. Configuração da Conexão
Edite `/includes/conexao.php`:
```php
private $host = 'localhost';
private $user = 'seu_usuario';
private $pass = 'sua_senha';
private $dbname = 'controle_estoque';
```

### 4. Configuração do .htaccess (Opcional)
Para URLs amigáveis, configure seu servidor para permitir `mod_rewrite`.

## Segurança Implementada

### Proteções Contra Ataques
- **SQL Injection**: Prepared statements em todas as queries
- **XSS Attacks**: `htmlspecialchars()` em todos os outputs
- **Validação**: Cliente e servidor em formulários
- **Sanitização**: Limpeza de todos os inputs
- **Type Casting**: Conversão segura de tipos
- **Session Management**: Controle de sessões PHP

### Configurações de Segurança
- Proteção de diretórios via .htaccess
- Exibição controlada de erros
- Validação em múltiplas camadas
- Escape de todos os dados de saída

## Responsividade

O sistema foi testado em:
- **Desktop**: Chrome, Firefox, Edge, Safari
- **Tablet**: iPad, Android tablets
- **Mobile**: iPhone, Android phones
- **Impressão**: Papel A4, PDF

## Personalização

### Cores do Sistema
```css
:root {
    --cor-primaria: #2c3e50;      /* Azul escuro */
    --cor-secundaria: #3498db;    /* Azul principal */
    --cor-sucesso: #27ae60;       /* Verde */
    --cor-perigo: #e74c3c;        /* Vermelho */
    --cor-alerta: #f39c12;        /* Amarelo */
    --cor-laranja: #e67e22;       /* Laranja */
}
```

### Logo e Identidade
- Substitua os ícones Font Awesome conforme necessidade
- Modifique o nome da empresa no header
- Ajuste cores no arquivo `assets/css/estoque.css`

## Exportação de Dados

### Formatos Suportados
- **Excel (.xlsx)**: Formatação profissional com fórmulas
- **PDF (.pdf)**: Layout otimizado para impressão
- **CSV (.csv)**: Dados estruturados para importação
- **Impressão**: CSS específico para papel A4
- **Cópia**: Para área de transferência

### Configuração de Exportação
```javascript
// Personalize cabeçalhos e rodapés em relatorios.php
const empresaNome = "Sua Empresa Ltda";
const dataAtual = "<?php echo date('d/m/Y H:i:s'); ?>";
```

## Manutenção e Suporte

### Backup do Banco de Dados
```bash
# Backup diário automático (cron job)
mysqldump -u usuario -p controle_estoque > backup_$(date +%Y%m%d).sql

# Restauração
mysql -u usuario -p controle_estoque < backup_file.sql
```

### Logs do Sistema
- Ative logs de erro no PHP (`error_log`)
- Monitore logs do Apache/nginx
- Implemente logs de auditoria no banco (sugestão)

## Deployment em Produção

### Recomendações para Produção
1. **Habilitar HTTPS**: Certificado SSL obrigatório
2. **Configurar Backups**: Automáticos e periódicos
3. **Monitorar Performance**: Logs e métricas
4. **Implementar Cache**: OpCode e query cache
5. **Configurar Firewall**: Regras de segurança

### Otimizações
- Minificar CSS e JavaScript
- Habilitar GZIP compression
- Configurar cache de navegador
- Otimizar imagens e assets

## Documentação Adicional

### Classes PHP
- **Produto**: Classe abstrata base
- **ProdutoPerecivel**: Produtos com data de validade
- **ProdutoNaoPerecivel**: Produtos sem validade
- **Conexao**: Singleton pattern para MySQL
- **FuncoesEstoque**: Lógica de negócio principal

### Padrões de Design
- **Singleton**: Conexão com banco de dados
- **Factory Method**: Criação de produtos
- **Strategy**: Validação por tipo de produto
- **Template Method**: Processos comuns de produtos

## Contribuição

1. Fork o projeto
2. Crie uma branch (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -m 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

## Licença

Este projeto está licenciado sob a Licença MIT - veja o arquivo [LICENSE](LICENSE) para detalhes.

## Suporte

Para suporte, dúvidas ou sugestões:
1. Verifique a [documentação completa](DOCUMENTATION.md)
2. Revise os [issues abertos](https://github.com/josembengadacosta/sistema-estoque/issues)
3. Crie um novo issue com detalhes do problema

## Créditos

Desenvolvido com por Leonel Da Silva

**Versão**: 2.0.0  
**Última Atualização**: 29/12/2025 - 21:42 
**Status**: **Estável e Pronto para Produção**

---

 **Se este projeto te ajudou, deixe uma estrela no repositório!** 