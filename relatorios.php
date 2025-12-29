<?php
session_start();
require_once './includes/funcoes.php';

// Buscar dados para os relatórios
$vencidos = $estoque->produtosVencidos();
$estoqueBaixo = $estoque->produtosEstoqueBaixo(5);
$proximosVencer = $estoque->produtosProximosVencer(7);

// Estatísticas
$totalProdutos = $estoque->totalProdutos();
$valorTotal = $estoque->valorTotalEstoque();

// Calcular totais
$valorTotalVencidos = 0;
foreach ($vencidos as $produto) {
    $valorTotalVencidos += $produto['quantidade'] * $produto['preco'];
}

$valorTotalBaixo = 0;
foreach ($estoqueBaixo as $produto) {
    $valorTotalBaixo += $produto['quantidade'] * $produto['preco'];
}

$valorTotalProximos = 0;
foreach ($proximosVencer as $produto) {
    $valorTotalProximos += $produto['quantidade'] * $produto['preco'];
}

// Data atual para os relatórios
$dataAtual = date('d/m/Y');
$horaAtual = date('H:i');
$timestamp = date('Y-m-d_H-i');

// Informações para exportação
$empresaNome = "Sistema de Controle de Estoque";
?>
<!DOCTYPE html>
<html lang="pt-AO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios Analíticos - Sistema de Estoque</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="assets/css/estoque.css">
    <style>
        :root {
            --cor-primaria: #2c3e50;
            --cor-secundaria: #3498db;
            --cor-sucesso: #27ae60;
            --cor-perigo: #e74c3c;
            --cor-alerta: #f39c12;
            --cor-info: #17a2b8;
            --cor-laranja: #e67e22;
            --cor-roxo: #9b59b6;
        }

        .reports-header {
            background: linear-gradient(135deg, var(--cor-primaria) 0%, #1a2530 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
        }

        .reports-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .report-summary {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border-left: 5px solid var(--cor-info);
        }

        .report-card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .report-card .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .report-card .card-header.bg-danger {
            background: linear-gradient(135deg, var(--cor-perigo) 0%, #c0392b 100%) !important;
        }

        .report-card .card-header.bg-warning {
            background: linear-gradient(135deg, var(--cor-alerta) 0%, #e67e22 100%) !important;
        }

        .report-card .card-header.bg-orange {
            background: linear-gradient(135deg, var(--cor-laranja) 0%, #d35400 100%) !important;
        }

        .report-card .card-header h5 {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .report-card .card-header h5 i {
            font-size: 1.25rem;
        }

        .report-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .report-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .export-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.3s ease;
            color: white;
        }

        .export-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .export-btn.excel {
            background: var(--cor-sucesso);
        }

        .export-btn.pdf {
            background: var(--cor-perigo);
        }

        .export-btn.print {
            background: var(--cor-laranja);
        }

        .report-stat {
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            background: #f8f9fa;
        }

        .report-stat i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .report-stat .number {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .report-stat .label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .report-alert {
            border-radius: 10px;
            padding: 1.25rem;
            margin: 1.5rem 0;
            border: none;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(231, 76, 60, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(231, 76, 60, 0);
            }
        }

        .table-report {
            margin: 0;
        }

        .table-report thead th {
            background: rgba(0, 0, 0, 0.03);
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: var(--cor-primaria);
            white-space: nowrap;
        }

        .table-report tbody tr {
            transition: all 0.2s ease;
        }

        .table-report tbody tr:hover {
            background: rgba(52, 152, 219, 0.05) !important;
        }

        .table-report tfoot td {
            background: rgba(0, 0, 0, 0.03);
            border-top: 2px solid #dee2e6;
            font-weight: 700;
            color: var(--cor-primaria);
        }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .status-indicator.danger {
            background: rgba(231, 76, 60, 0.1);
            color: var(--cor-perigo);
        }

        .status-indicator.warning {
            background: rgba(243, 156, 18, 0.1);
            color: var(--cor-alerta);
        }

        .status-indicator.orange {
            background: rgba(230, 126, 34, 0.1);
            color: var(--cor-laranja);
        }

        .quick-export-panel {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            border-top: 4px solid var(--cor-secundaria);
        }

        .export-option {
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            height: 100%;
        }

        .export-option:hover {
            border-color: var(--cor-secundaria);
            background: white;
            transform: translateY(-5px);
        }

        .export-option i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--cor-secundaria);
        }

        .date-time-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
        }

        .no-data-card {
            text-align: center;
            padding: 3rem 2rem;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }

        .no-data-card i {
            font-size: 4rem;
            color: #6c757d;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .dataTables_wrapper {
            padding: 0 !important;
        }

        .dt-buttons {
            margin-bottom: 1rem !important;
        }

        .dt-buttons .btn {
            border-radius: 25px !important;
            padding: 0.5rem 1.25rem !important;
            margin: 0 0.25rem 0.5rem 0 !important;
        }

        @media (max-width: 768px) {
            .report-card .card-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .report-actions {
                justify-content: center;
            }

            .report-stat {
                padding: 1rem;
            }

            .report-stat .number {
                font-size: 2rem;
            }

            .table-report {
                font-size: 0.85rem;
            }
        }

        .report-tabs {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .report-tab {
            padding: 1rem 1.5rem;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            font-weight: 600;
            color: #6c757d;
        }

        .report-tab:hover {
            background: #f8f9fa;
            color: var(--cor-primaria);
        }

        .report-tab.active {
            color: var(--cor-secundaria);
            border-bottom-color: var(--cor-secundaria);
            background: rgba(52, 152, 219, 0.05);
        }

        .report-content {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .report-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Reports Header -->
    <div class="reports-header">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div class="mb-3 mb-md-0">
                    <h1 class="h2 mb-2"><i class="fas fa-chart-pie me-2"></i>Relatórios Analíticos</h1>
                    <p class="mb-0 opacity-75">Análises detalhadas e exportações do seu estoque</p>
                </div>
                <div class="date-time-badge text-center">
                    <div class="fw-bold"><?php echo $dataAtual; ?></div>
                    <small class="opacity-75"><?php echo $horaAtual; ?></small>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Container -->
    <div class="container reports-container">
        <!-- Resumo Geral -->
        <div class="report-summary" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="fw-bold mb-2"><i class="fas fa-chart-pie me-2"></i> Resumo Geral dos Relatórios</h4>
                    <p class="text-muted mb-0">
                        Análise completa do estoque com foco em prevenção de perdas e otimização
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-success" onclick="exportarTodosFormatos()">
                        <i class="fas fa-file-export me-2"></i>Exportar Tudo
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabs de Relatórios -->
        <div class="report-tabs" data-aos="fade-up">
            <div class="d-flex flex-wrap">
                <div class="report-tab active" onclick="showReport('vencidos')">
                    <i class="fas fa-exclamation-triangle me-2"></i>Vencidos
                    <span class="badge bg-danger ms-2"><?php echo count($vencidos); ?></span>
                </div>
                <div class="report-tab" onclick="showReport('baixo')">
                    <i class="fas fa-exclamation-circle me-2"></i>Estoque Baixo
                    <span class="badge bg-warning ms-2"><?php echo count($estoqueBaixo); ?></span>
                </div>
                <div class="report-tab" onclick="showReport('proximos')">
                    <i class="fas fa-clock me-2"></i>Próximos do Vencimento
                    <span class="badge bg-orange ms-2"><?php echo count($proximosVencer); ?></span>
                </div>
            </div>
        </div>

        <!-- Painel de Exportação Rápida -->
        <div class="quick-export-panel" data-aos="fade-up" data-aos-delay="100">
            <h5 class="fw-bold mb-3"><i class="fas fa-download me-2"></i>Exportação Rápida</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="export-option" onclick="exportarRelatorioAtual('excel')">
                        <i class="fas fa-file-excel"></i>
                        <h6 class="fw-bold">Excel Completo</h6>
                        <small class="text-muted">Todos os dados formatados</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="export-option" onclick="exportarRelatorioAtual('pdf')">
                        <i class="fas fa-file-pdf"></i>
                        <h6 class="fw-bold">PDF Profissional</h6>
                        <small class="text-muted">Relatório para impressão</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="export-option" onclick="window.print()">
                        <i class="fas fa-print"></i>
                        <h6 class="fw-bold">Impressão Direta</h6>
                        <small class="text-muted">Layout otimizado</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Relatório: Produtos Vencidos -->
        <div class="report-content active" id="report-vencidos" data-aos="fade-up">
            <div class="report-card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Produtos Vencidos
                        <span class="report-badge bg-light text-danger ms-2">
                            <?php echo count($vencidos); ?> itens
                        </span>
                    </h5>
                    <div class="report-actions">
                        <button class="export-btn excel" onclick="exportarTabela('tabelaVencidos', 'excel')"
                            title="Exportar para Excel">
                            <i class="fas fa-file-excel"></i>
                        </button>
                        <button class="export-btn pdf" onclick="exportarTabela('tabelaVencidos', 'pdf')"
                            title="Exportar para PDF">
                            <i class="fas fa-file-pdf"></i>
                        </button>
                        <button class="export-btn print" onclick="imprimirTabela('tabelaVencidos')" title="Imprimir">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($vencidos)): ?>
                        <div class="no-data-card">
                            <i class="fas fa-check-circle"></i>
                            <h4 class="fw-bold mb-2"> Excelente!</h4>
                            <p class="text-muted mb-0">Nenhum produto vencido encontrado no estoque.</p>
                        </div>
                    <?php else: ?>
                        <!-- Alertas -->
                        <div class="alert alert-danger report-alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-radiation-alt me-3 fs-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-1">ALERTA CRÍTICO DE VENCIMENTO!</h5>
                                    <p class="mb-0">
                                        Existem <strong><?php echo count($vencidos); ?> produtos vencidos</strong>
                                        totalizando <strong>Kz
                                            <?php echo number_format($valorTotalVencidos, 2, ',', '.'); ?></strong>
                                        em prejuízo potencial. Ação imediata necessária!
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Estatísticas Rápidas -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="report-stat">
                                    <i class="fas fa-box text-danger"></i>
                                    <div class="number text-danger"><?php echo count($vencidos); ?></div>
                                    <div class="label">Produtos Vencidos</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="report-stat">
                                    <i class="fas fa-money-bill-wave text-danger"></i>
                                    <div class="number text-danger">
                                        Kz <?php echo number_format($valorTotalVencidos, 0, ',', '.'); ?>
                                    </div>
                                    <div class="label">Valor Total Vencido</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="report-stat">
                                    <i class="fas fa-calendar-times text-danger"></i>
                                    <div class="number text-danger">
                                        <?php
                                        $maisAntigo = 0;
                                        foreach ($vencidos as $produto) {
                                            $dias = floor((time() - strtotime($produto['data_validade'])) / (60 * 60 * 24));
                                            if ($dias > $maisAntigo) $maisAntigo = $dias;
                                        }
                                        echo $maisAntigo;
                                        ?>
                                    </div>
                                    <div class="label">Dias do Mais Antigo</div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabela -->
                        <div class="table-responsive">
                            <table id="tabelaVencidos" class="table table-report">
                                <thead>
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Produto</th>
                                        <th width="100">Tipo</th>
                                        <th width="100">Quantidade</th>
                                        <th width="120">Preço Unit. (Kz)</th>
                                        <th width="120">Data Validade</th>
                                        <th width="120">Status</th>
                                        <th width="140">Valor Total (Kz)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vencidos as $produto):
                                        $dias = floor((time() - strtotime($produto['data_validade'])) / (60 * 60 * 24));
                                        $valorTotal = $produto['quantidade'] * $produto['preco'];
                                    ?>
                                        <tr>
                                            <td>
                                                <span
                                                    class="badge bg-secondary">#<?php echo str_pad($produto['id'], 3, '0', STR_PAD_LEFT); ?></span>
                                            </td>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($produto['nome']); ?></div>
                                                <small class="text-muted">ID: <?php echo $produto['id']; ?></small>
                                            </td>
                                            <td>
                                                <?php echo $produto['tipo'] == 'perecivel' ?
                                                    '<span class="badge bg-info">Perecível</span>' :
                                                    '<span class="badge bg-secondary">Não Perecível</span>'; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger"><?php echo $produto['quantidade']; ?></span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">Kz
                                                    <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <div class="text-danger">
                                                    <div class="fw-bold">
                                                        <?php echo date('d/m/Y', strtotime($produto['data_validade'])); ?></div>
                                                    <small>
                                                        <i class="fas fa-calendar-times"></i>
                                                        Vencido há <?php echo $dias; ?> dias
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="status-indicator danger">
                                                    <i class="fas fa-skull-crossbones"></i> Vencido
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-danger">
                                                    Kz <?php echo number_format($valorTotal, 2, ',', '.'); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="7" class="text-end fw-bold">TOTAL GERAL VENCIDO:</td>
                                        <td class="fw-bold text-danger">
                                            Kz <?php echo number_format($valorTotalVencidos, 2, ',', '.'); ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Relatório: Estoque Baixo -->
        <div class="report-content" id="report-baixo" data-aos="fade-up">
            <div class="report-card">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-circle"></i> Estoque Baixo (≤ 5 unidades)
                        <span class="report-badge bg-light text-dark ms-2">
                            <?php echo count($estoqueBaixo); ?> itens
                        </span>
                    </h5>
                    <div class="report-actions">
                        <button class="export-btn excel" onclick="exportarTabela('tabelaBaixo', 'excel')"
                            title="Exportar para Excel">
                            <i class="fas fa-file-excel"></i>
                        </button>
                        <button class="export-btn pdf" onclick="exportarTabela('tabelaBaixo', 'pdf')"
                            title="Exportar para PDF">
                            <i class="fas fa-file-pdf"></i>
                        </button>
                        <button class="export-btn print" onclick="imprimirTabela('tabelaBaixo')" title="Imprimir">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($estoqueBaixo)): ?>
                        <div class="no-data-card">
                            <i class="fas fa-check-circle"></i>
                            <h4 class="fw-bold mb-2">Estoque Adequado!</h4>
                            <p class="text-muted mb-0">Nenhum produto com estoque baixo encontrado.</p>
                        </div>
                    <?php else: ?>
                        <!-- Alertas -->
                        <div class="alert alert-warning">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-3 fs-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-1">ATENÇÃO: ESTOQUE BAIXO DETECTADO</h5>
                                    <p class="mb-0">
                                        <strong><?php echo count($estoqueBaixo); ?> produtos</strong> estão com estoque
                                        crítico
                                        (≤ 5 unidades). Valor total em risco:
                                        <strong>Kz <?php echo number_format($valorTotalBaixo, 2, ',', '.'); ?></strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Estatísticas Rápidas -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="report-stat">
                                    <i class="fas fa-boxes text-warning"></i>
                                    <div class="number text-warning"><?php echo count($estoqueBaixo); ?></div>
                                    <div class="label">Produtos Críticos</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="report-stat">
                                    <i class="fas fa-money-bill-wave text-warning"></i>
                                    <div class="number text-warning">
                                        Kz <?php echo number_format($valorTotalBaixo, 0, ',', '.'); ?>
                                    </div>
                                    <div class="label">Valor em Risco</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="report-stat">
                                    <i class="fas fa-shopping-cart text-warning"></i>
                                    <div class="number text-warning">
                                        <?php
                                        $quantidadeTotal = 0;
                                        foreach ($estoqueBaixo as $produto) {
                                            $quantidadeTotal += $produto['quantidade'];
                                        }
                                        echo $quantidadeTotal;
                                        ?>
                                    </div>
                                    <div class="label">Unidades Totais</div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabela -->
                        <div class="table-responsive">
                            <table id="tabelaBaixo" class="table table-report">
                                <thead>
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Produto</th>
                                        <th width="100">Tipo</th>
                                        <th width="100">Quantidade</th>
                                        <th width="120">Preço Unit. (Kz)</th>
                                        <th width="140">Valor Total (Kz)</th>
                                        <th width="120">Ações Sugeridas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($estoqueBaixo as $produto):
                                        $valorTotal = $produto['quantidade'] * $produto['preco'];
                                    ?>
                                        <tr>
                                            <td>
                                                <span
                                                    class="badge bg-secondary">#<?php echo str_pad($produto['id'], 3, '0', STR_PAD_LEFT); ?></span>
                                            </td>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($produto['nome']); ?></div>
                                                <small class="text-muted">ID: <?php echo $produto['id']; ?></small>
                                            </td>
                                            <td>
                                                <?php echo $produto['tipo'] == 'perecivel' ?
                                                    '<span class="badge bg-info">Perecível</span>' :
                                                    '<span class="badge bg-secondary">Não Perecível</span>'; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-warning text-dark">
                                                    <?php echo $produto['quantidade']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">Kz
                                                    <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-warning">
                                                    Kz <?php echo number_format($valorTotal, 2, ',', '.'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <button class="btn btn-outline-primary btn-sm"
                                                    onclick="sugerirReposicao(<?php echo $produto['id']; ?>, '<?php echo htmlspecialchars($produto['nome']); ?>')">
                                                    <i class="fas fa-cart-plus"></i> Repor
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-end fw-bold">TOTAL EM RISCO:</td>
                                        <td class="fw-bold text-warning">
                                            Kz <?php echo number_format($valorTotalBaixo, 2, ',', '.'); ?>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Relatório: Próximos do Vencimento -->
        <div class="report-content" id="report-proximos" data-aos="fade-up">
            <div class="report-card">
                <div class="card-header bg-orange text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock"></i> Próximos do Vencimento (≤ 7 dias)
                        <span class="report-badge bg-light text-dark ms-2">
                            <?php echo count($proximosVencer); ?> itens
                        </span>
                    </h5>
                    <div class="report-actions">
                        <button class="export-btn excel" onclick="exportarTabela('tabelaProximos', 'excel')"
                            title="Exportar para Excel">
                            <i class="fas fa-file-excel"></i>
                        </button>
                        <button class="export-btn pdf" onclick="exportarTabela('tabelaProximos', 'pdf')"
                            title="Exportar para PDF">
                            <i class="fas fa-file-pdf"></i>
                        </button>
                        <button class="export-btn print" onclick="imprimirTabela('tabelaProximos')" title="Imprimir">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($proximosVencer)): ?>
                        <div class="no-data-card">
                            <i class="fas fa-check-circle"></i>
                            <h4 class="fw-bold mb-2"> Tudo Sob Controle!</h4>
                            <p class="text-muted mb-0">Nenhum produto próximo do vencimento encontrado.</p>
                        </div>
                    <?php else: ?>
                        <!-- Alertas -->
                        <div class="alert alert-orange" style="background: #fff3cd; border-color: #fd7e14; color: #856404;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock me-3 fs-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-1">PREVISÃO DE VENCIMENTO</h5>
                                    <p class="mb-0">
                                        <strong><?php echo count($proximosVencer); ?> produtos</strong> vencerão nos
                                        próximos 7 dias.
                                        Valor total próximo do vencimento:
                                        <strong>Kz <?php echo number_format($valorTotalProximos, 2, ',', '.'); ?></strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Estatísticas Rápidas -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="report-stat">
                                    <i class="fas fa-hourglass-end text-orange"></i>
                                    <div class="number text-orange"><?php echo count($proximosVencer); ?></div>
                                    <div class="label">Produtos</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="report-stat">
                                    <i class="fas fa-money-bill-wave text-orange"></i>
                                    <div class="number text-orange">
                                        Kz <?php echo number_format($valorTotalProximos, 0, ',', '.'); ?>
                                    </div>
                                    <div class="label">Valor Total</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="report-stat">
                                    <i class="fas fa-calendar-day text-orange"></i>
                                    <?php
                                    $proximoVencimento = null;
                                    foreach ($proximosVencer as $produto) {
                                        $data = strtotime($produto['data_validade']);
                                        if ($proximoVencimento === null || $data < $proximoVencimento) {
                                            $proximoVencimento = $data;
                                        }
                                    }
                                    ?>
                                    <div class="number text-orange">
                                        <?php echo date('d/m', $proximoVencimento); ?>
                                    </div>
                                    <div class="label">Próximo Vencimento</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="report-stat">
                                    <i class="fas fa-exclamation text-orange"></i>
                                    <?php
                                    $criticos = 0;
                                    foreach ($proximosVencer as $produto) {
                                        $dias = floor((strtotime($produto['data_validade']) - time()) / (60 * 60 * 24));
                                        if ($dias <= 3) $criticos++;
                                    }
                                    ?>
                                    <div class="number text-orange"><?php echo $criticos; ?></div>
                                    <div class="label">Críticos (≤ 3 dias)</div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabela -->
                        <div class="table-responsive">
                            <table id="tabelaProximos" class="table table-report">
                                <thead>
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Produto</th>
                                        <th width="100">Quantidade</th>
                                        <th width="120">Preço Unit. (Kz)</th>
                                        <th width="120">Data Validade</th>
                                        <th width="120">Dias Restantes</th>
                                        <th width="140">Valor Total (Kz)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($proximosVencer as $produto):
                                        $dias = floor((strtotime($produto['data_validade']) - time()) / (60 * 60 * 24));
                                        $valorTotal = $produto['quantidade'] * $produto['preco'];
                                    ?>
                                        <tr>
                                            <td>
                                                <span
                                                    class="badge bg-secondary">#<?php echo str_pad($produto['id'], 3, '0', STR_PAD_LEFT); ?></span>
                                            </td>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($produto['nome']); ?></div>
                                                <small class="text-muted">ID: <?php echo $produto['id']; ?></small>
                                            </td>
                                            <td><?php echo $produto['quantidade']; ?></td>
                                            <td>
                                                <span class="fw-bold">Kz
                                                    <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <div class="<?php echo $dias <= 3 ? 'text-danger' : 'text-warning'; ?>">
                                                    <div class="fw-bold">
                                                        <?php echo date('d/m/Y', strtotime($produto['data_validade'])); ?></div>
                                                    <small>
                                                        <i class="fas fa-calendar-alt"></i>
                                                        <?php echo $dias <= 3 ? 'Crítico' : 'Atenção'; ?>
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="status-indicator <?php echo $dias <= 3 ? 'danger' : 'orange'; ?>">
                                                    <i class="fas fa-clock"></i>
                                                    <?php echo $dias; ?> dias
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-bold <?php echo $dias <= 3 ? 'text-danger' : 'text-warning'; ?>">
                                                    Kz <?php echo number_format($valorTotal, 2, ',', '.'); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="text-end fw-bold">TOTAL PRÓXIMO VENCIMENTO:</td>
                                        <td class="fw-bold text-warning">
                                            Kz <?php echo number_format($valorTotalProximos, 2, ',', '.'); ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Rodapé de Exportação -->
        <div class="text-center mt-5 mb-5" data-aos="fade-up">
            <div class="btn-group btn-group-lg" role="group">
                <button type="button" class="btn btn-success" onclick="exportarTodosFormatos()">
                    <i class="fas fa-file-export me-2"></i>Exportar Tudo
                </button>
                <button type="button" class="btn btn-info" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>Imprimir Tudo
                </button>
                <a href="home" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <script>
        // Inicializar animações
        AOS.init({
            duration: 800,
            once: true
        });

        // Variáveis globais
        let currentReport = 'vencidos';
        const dataAtual = '<?php echo $dataAtual; ?>';
        const horaAtual = '<?php echo $horaAtual; ?>';
        const timestamp = '<?php echo $timestamp; ?>';
        const empresaNome = '<?php echo $empresaNome; ?>';

        // Mostrar relatório específico
        function showReport(reportId) {
            // Esconder todos os relatórios
            document.querySelectorAll('.report-content').forEach(el => {
                el.classList.remove('active');
            });

            // Remover active de todas as tabs
            document.querySelectorAll('.report-tab').forEach(tab => {
                tab.classList.remove('active');
            });

            // Mostrar relatório selecionado
            document.getElementById('report-' + reportId).classList.add('active');

            // Ativar tab correspondente
            document.querySelectorAll('.report-tab').forEach(tab => {
                if (tab.textContent.includes(getReportName(reportId))) {
                    tab.classList.add('active');
                }
            });

            currentReport = reportId;

            // Scroll para o topo do relatório
            document.getElementById('report-' + reportId).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        // Obter nome do relatório
        function getReportName(reportId) {
            const names = {
                'vencidos': 'Vencidos',
                'baixo': 'Estoque Baixo',
                'proximos': 'Próximos do Vencimento'
            };
            return names[reportId] || reportId;
        }

        // Inicializar DataTables para cada tabela
        $(document).ready(function() {
            // Configurações comuns
            const configComum = {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/pt-BR.json'
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                pageLength: 10,
                responsive: true,
                order: [
                    [0, 'asc']
                ],
                lengthMenu: [
                    [5, 10, 25, 50, -1],
                    [5, 10, 25, 50, "Todos"]
                ],
                stateSave: false,
                autoWidth: false,
                buttons: []
            };

            // Inicializar cada tabela se existir dados
            const tabelas = ['tabelaVencidos', 'tabelaBaixo', 'tabelaProximos'];

            tabelas.forEach(tabelaId => {
                if ($('#' + tabelaId).find('tbody tr').length > 0) {
                    const table = $('#' + tabelaId).DataTable(configComum);

                    // Adicionar botões de exportação
                    new $.fn.dataTable.Buttons(table, {
                        buttons: getExportButtons(tabelaId)
                    });

                    table.buttons().container().appendTo('#' + tabelaId + '_wrapper .col-md-6:eq(0)');
                }
            });
        });

        // Obter configuração de botões de exportação
        function getExportButtons(tabelaId) {
            const reportNames = {
                'tabelaVencidos': 'Produtos_Vencidos',
                'tabelaBaixo': 'Estoque_Baixo',
                'tabelaProximos': 'Proximos_Vencer'
            };

            const reportTitles = {
                'tabelaVencidos': 'RELATÓRIO DE PRODUTOS VENCIDOS',
                'tabelaBaixo': 'RELATÓRIO DE ESTOQUE BAIXO',
                'tabelaProximos': 'RELATÓRIO DE PRODUTOS PRÓXIMOS DO VENCIMENTO'
            };

            const fileName = reportNames[tabelaId] + '_' + timestamp;
            const title = reportTitles[tabelaId];

            return [{
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-success btn-sm',
                    title: fileName,
                    filename: fileName,
                    exportOptions: {
                        columns: ':visible',
                        format: {
                            body: function(data, row, column, node) {
                                return data;
                            }
                        }
                    },
                    customize: function(xlsx) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];

                        // Adicionar cabeçalho personalizado
                        $('row c', sheet).each(function() {
                            if ($(this).parent().index() == 0) {
                                $(this).attr('s', '25');
                            }
                        });
                    }
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    className: 'btn btn-danger btn-sm',
                    title: title,
                    filename: fileName,
                    messageTop: title + '\n\n' +
                        'Empresa: ' + empresaNome + '\n' +
                        'Data de Geração: ' + dataAtual + ' às ' + horaAtual + '\n' +
                        '========================================\n',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function(doc) {
                        doc.defaultStyle.fontSize = 9;
                        doc.styles.tableHeader.fontSize = 10;
                        doc.styles.title.fontSize = 14;
                        doc.pageMargins = [40, 80, 40, 60];

                        // Adicionar rodapé
                        doc.footer = function(currentPage, pageCount) {
                            return {
                                text: 'Página ' + currentPage.toString() + ' de ' + pageCount +
                                    ' • Gerado em: ' + dataAtual + ' às ' + horaAtual,
                                alignment: 'center',
                                margin: [0, 10, 0, 0],
                                fontSize: 8
                            };
                        };
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Imprimir',
                    className: 'btn btn-orange btn-sm',
                    title: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function(win) {
                        $(win.document.body).find('table')
                            .addClass('display')
                            .css('font-size', '11px');

                        $(win.document.body).prepend(
                            '<h2>' + title + '</h2>' +
                            '<p><strong>Empresa:</strong> ' + empresaNome + '</p>' +
                            '<p><strong>Data de Geração:</strong> ' + dataAtual + ' às ' + horaAtual + '</p>' +
                            '<hr>'
                        );

                        $(win.document.body).append(
                            '<hr><div style="text-align:center; font-size:10px; margin-top:20px;">' +
                            'Sistema de Controle de Estoque • Relatório gerado automaticamente</div>'
                        );
                    }
                }
            ];
        }

        // Funções de exportação
        function exportarTabela(tabelaId, formato) {
            const table = $('#' + tabelaId).DataTable();

            switch (formato) {
                case 'excel':
                    table.button('.buttons-excel').trigger();
                    break;
                case 'pdf':
                    table.button('.buttons-pdf').trigger();
                    break;
                default:
                    table.button('.buttons-excel').trigger();
            }
        }

        function imprimirTabela(tabelaId) {
            const table = $('#' + tabelaId).DataTable();
            table.button('.buttons-print').trigger();
        }

        function exportarRelatorioAtual(formato) {
            const tabelaId = 'tabela' + currentReport.charAt(0).toUpperCase() + currentReport.slice(1);
            exportarTabela(tabelaId, formato);
        }

        function exportarTodosFormatos() {
            if (confirm('Deseja exportar todos os relatórios em formato Excel?')) {
                const tabelas = ['tabelaVencidos', 'tabelaBaixo', 'tabelaProximos'];

                tabelas.forEach((tabelaId, index) => {
                    if ($('#' + tabelaId).find('tbody tr').length > 0) {
                        setTimeout(() => {
                            exportarTabela(tabelaId, 'excel');
                        }, index * 1000);
                    }
                });

                alert('Os relatórios serão exportados sequencialmente. Verifique seus downloads.');
            }
        }

        // Sugerir reposição
        function sugerirReposicao(id, nome) {
            const quantidade = prompt('Quantas unidades deseja repor do produto "' + nome + '"?', '10');

            if (quantidade !== null && !isNaN(quantidade) && quantidade > 0) {
                alert(' Sugestão registrada: Repor ' + quantidade + ' unidades de "' + nome + '".\n\n' +
                    'ID do Produto: #' + id + '\n' +
                    'Ação: Registrar pedido de reposição.');

                // Aqui você poderia implementar uma chamada AJAX para registrar a sugestão
                console.log('Sugestão de reposição:', {
                    id: id,
                    nome: nome,
                    quantidade: quantidade,
                    data: new Date().toLocaleString()
                });
            }
        }

        // Atualizar hora
        function atualizarHora() {
            const agora = new Date();
            const hora = agora.getHours().toString().padStart(2, '0');
            const minutos = agora.getMinutes().toString().padStart(2, '0');
            document.querySelector('.date-time-badge small').textContent = hora + ':' + minutos;
        }

        // Iniciar atualização de hora
        setInterval(atualizarHora, 60000);
    </script>
</body>

</html>