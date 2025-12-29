<?php
session_start();
require_once './includes/funcoes.php';

// Verificar se há mensagem de sucesso
$mensagem = '';
$tipoMensagem = 'success';
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    $tipoMensagem = $_SESSION['tipo_mensagem'] ?? 'success';
    unset($_SESSION['mensagem']);
    unset($_SESSION['tipo_mensagem']);
}

// Buscar dados
$produtos = $estoque->listarProdutos();
$totalProdutos = $estoque->totalProdutos();
$valorTotal = $estoque->valorTotalEstoque();
$vencidos = $estoque->produtosVencidos();
$baixos = $estoque->produtosEstoqueBaixo(5);
$proximos = $estoque->produtosProximosVencer(7);

// Estatísticas
$totalVencidos = count($vencidos);
$totalBaixos = count($baixos);
$totalProximos = count($proximos);
$valorVencidos = 0;
foreach ($vencidos as $produto) {
    $valorVencidos += $produto['quantidade'] * $produto['preco'];
}

// Data atual formatada
$dataAtual = date('d/m/Y');
$horaAtual = date('H:i');
?>
<!DOCTYPE html>
<html lang="pt-AO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Controle de Estoque</title>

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
    <link rel="stylesheet" href="assets/css/home.css">
</head>

<body>
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-2"><i class="fas fa-boxes me-2"></i>Controle de Estoque</h1>
                    <p class="mb-0">Gerencie seu estoque de forma inteligente e eficiente</p>
                </div>
                <div class="date-time-display d-none d-md-block">
                    <div class="text-center">
                        <div class="fw-bold"><?php echo $dataAtual; ?></div>
                        <small class="opacity-75"><?php echo $horaAtual; ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div class="container">
        <!-- Mensagens -->
        <?php if ($mensagem): ?>
        <div class="alert alert-<?php echo $tipoMensagem; ?> alert-dismissible fade show" role="alert"
            data-aos="fade-down">
            <div class="d-flex align-items-center">
                <i
                    class="fas fa-<?php echo $tipoMensagem == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2 fs-4"></i>
                <div><?php echo $mensagem; ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Welcome Card -->
        <div class="welcome-card" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="fw-bold mb-2"><i class="fas fa-hand-spock" aria-hidden="true"></i>Bem-vindo ao Sistema
                        de Estoque!</h4>
                    <p class="text-muted mb-0">
                        Gerencie produtos, monitore validades e evite prejuízos com nosso sistema inteligente.
                        <?php if ($totalVencidos > 0): ?>
                        <span class="text-danger fw-bold"><i class="fas fa-exclamation-circle m-2"></i> Atenção:
                            <?php echo $totalVencidos; ?> produto(s)
                            vencido(s) encontrado(s)!</span>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="cadastrar" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus-circle me-2"></i>Novo Produto
                    </a>
                </div>
            </div>
        </div>

        <!-- Alertas Críticos -->
        <?php if ($totalVencidos > 0): ?>
        <div class="alert alert-danger alert-banner" data-aos="fade-up" data-aos-delay="100">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-3 fs-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">ALERTA CRÍTICO!</h5>
                    <p class="mb-0">
                        Existem <strong><?php echo $totalVencidos; ?> produto(s) vencido(s)</strong> no estoque,
                        totalizando <strong>Kz <?php echo number_format($valorVencidos, 2, ',', '.'); ?></strong> em
                        valor.
                        <a href="relatorios" class="alert-link">Ver relatório completo →</a>
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Estatísticas -->
        <div class="row mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body text-center">
                        <div class="stats-icon primary">
                            <i class="fas fa-box"></i>
                        </div>
                        <h2 class="stats-value text-primary"><?php echo $totalProdutos; ?></h2>
                        <h6 class="card-subtitle mb-2 text-muted">Total de Produtos</h6>
                        <p class="card-text small text-muted">
                            <i class="fas fa-arrow-up text-success me-1"></i>
                            <?php echo round($totalProdutos / max($totalProdutos, 1) * 100); ?>% do estoque total
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body text-center">
                        <div class="stats-icon success">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h2 class="stats-value text-success">Kz <?php echo number_format($valorTotal, 0, ',', '.'); ?>
                        </h2>
                        <h6 class="card-subtitle mb-2 text-muted">Valor Total em Estoque</h6>
                        <p class="card-text small text-muted">
                            <i class="fas fa-chart-line text-success me-1"></i>
                            Valor total armazenado
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body text-center">
                        <div class="stats-icon warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h2 class="stats-value text-warning"><?php echo $totalBaixos; ?></h2>
                        <h6 class="card-subtitle mb-2 text-muted">Estoque Baixo</h6>
                        <p class="card-text small text-muted">
                            <i class="fas fa-shopping-cart text-warning me-1"></i>
                            Precisa de reposição urgente
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body text-center">
                        <div class="stats-icon danger">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h2 class="stats-value text-danger"><?php echo $totalProximos; ?></h2>
                        <h6 class="card-subtitle mb-2 text-muted">Próximos do Vencimento</h6>
                        <p class="card-text small text-muted">
                            <i class="fas fa-hourglass-end text-danger me-1"></i>
                            Vencem em ≤ 7 dias
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações Rápidas -->
        <div class="quick-actions" data-aos="fade-up" data-aos-delay="300">
            <h5 class="fw-bold mb-3"><i class="fas fa-bolt me-2"></i>Ações Rápidas</h5>
            <div class="row g-3">
                <div class="col-md-3 col-sm-6">
                    <a href="cadastrar" class="action-btn text-decoration-none d-block">
                        <i class="fas fa-plus-circle"></i>
                        <div class="fw-bold">Cadastrar Produto</div>
                        <small class="text-muted">Adicionar novo item</small>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <a href="relatorios" class="action-btn text-decoration-none d-block">
                        <i class="fas fa-chart-bar"></i>
                        <div class="fw-bold">Ver Relatórios</div>
                        <small class="text-muted">Análises completas</small>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6">
                    <button onclick="exportarEstoqueCompleto()"
                        class="action-btn text-decoration-none d-block w-100 border-0">
                        <i class="fas fa-file-export"></i>
                        <div class="fw-bold">Exportar Dados</div>
                        <small class="text-muted">Excel, PDF, CSV</small>
                    </button>
                </div>
                <div class="col-md-3 col-sm-6">
                    <button onclick="window.print()" class="action-btn text-decoration-none d-block w-100 border-0">
                        <i class="fas fa-print"></i>
                        <div class="fw-bold">Imprimir</div>
                        <small class="text-muted">Relatório atual</small>
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabela de Produtos -->
        <div class="data-table-wrapper" data-aos="fade-up" data-aos-delay="400">
            <div
                class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div class="mb-2 mb-md-0">
                    <h5 class="mb-0 text-white"><i class="fas fa-list me-2"></i>Lista de Produtos</h5>
                    <small class="text-white-50">Gerencie todos os produtos do estoque</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control form-control-sm" id="searchInput"
                            placeholder="Pesquisar produto...">
                    </div>
                    <div class="export-btn-group">
                        <button class="btn btn-success btn-sm" onclick="exportarExcel()">
                            <i class="fas fa-file-excel"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="exportarPDF()">
                            <i class="fas fa-file-pdf"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabelaProdutos" class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">ID</th>
                                <th>Produto</th>
                                <th width="100">Tipo</th>
                                <th width="100">Quantidade</th>
                                <th width="120">Preço (Kz)</th>
                                <th width="120">Validade</th>
                                <th width="120">Status</th>
                                <th width="140">Valor Total</th>
                                <th width="100">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produtos as $produto):
                                $isPerecivel = $produto instanceof ProdutoPerecivel;
                                $status = '';
                                $badgeClass = 'bg-success';
                                $icon = 'fas fa-check-circle';
                                $diasVencido = 0;
                                $diasRestantes = 0;

                                if ($produto->estoqueBaixo(5)) {
                                    $status = 'Estoque Baixo';
                                    $badgeClass = 'bg-warning text-dark';
                                    $icon = 'fas fa-exclamation-triangle';
                                }

                                if ($isPerecivel) {
                                    if (!$produto->verificarValidade()) {
                                        $status = 'Vencido';
                                        $badgeClass = 'bg-danger';
                                        $icon = 'fas fa-skull-crossbones';
                                        $diasVencido = $produto->diasParaVencer() * -1;
                                    } elseif ($produto->estaProximoVencer(7)) {
                                        $status = 'Próximo Vencer';
                                        $badgeClass = 'bg-orange';
                                        $icon = 'fas fa-clock';
                                        $diasRestantes = $produto->diasParaVencer();
                                    } else {
                                        $status = 'Normal';
                                        $badgeClass = 'bg-success';
                                        $icon = 'fas fa-check-circle';
                                        $diasRestantes = $produto->diasParaVencer();
                                    }
                                } else {
                                    $status = 'Normal';
                                    $badgeClass = 'bg-success';
                                    $icon = 'fas fa-check-circle';
                                }
                            ?>
                            <tr class="product-row">
                                <td>
                                    <span
                                        class="badge bg-secondary">#<?php echo str_pad($produto->getId(), 3, '0', STR_PAD_LEFT); ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($produto->getNome()); ?></div>
                                    <small class="text-muted">ID: <?php echo $produto->getId(); ?></small>
                                </td>
                                <td>
                                    <?php if ($isPerecivel): ?>
                                    <span class="badge bg-info">
                                        <i class="fas fa-clock me-1"></i>Perecível
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-shield-alt me-1"></i>Não Perecível
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span
                                            class="fw-bold <?php echo $produto->estoqueBaixo(5) ? 'text-warning' : 'text-dark'; ?>">
                                            <?php echo $produto->getQuantidade(); ?>
                                        </span>
                                        <?php if ($produto->estoqueBaixo(5)): ?>
                                        <i class="fas fa-arrow-down text-warning ms-2"></i>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold">Kz
                                        <?php echo number_format($produto->getPreco(), 2, ',', '.'); ?></span>
                                </td>
                                <td>
                                    <?php if ($isPerecivel):
                                            $dataValidade = date('d/m/Y', strtotime($produto->getDataValidade()));
                                            $hoje = new DateTime();
                                            $validade = new DateTime($produto->getDataValidade());
                                            $diferenca = $hoje->diff($validade);
                                        ?>
                                    <div
                                        class="text-<?php echo !$produto->verificarValidade() ? 'danger' : ($produto->estaProximoVencer(7) ? 'warning' : 'success'); ?>">
                                        <div class="fw-bold"><?php echo $dataValidade; ?></div>
                                        <small>
                                            <?php if (!$produto->verificarValidade()): ?>
                                            <i class="fas fa-exclamation-circle"></i> Vencido há
                                            <?php echo $diasVencido; ?> dias
                                            <?php elseif ($produto->estaProximoVencer(7)): ?>
                                            <i class="fas fa-clock"></i> <?php echo $diasRestantes; ?> dias
                                            <?php else: ?>
                                            <i class="fas fa-check"></i> <?php echo $diasRestantes; ?> dias
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge status-badge <?php echo $badgeClass; ?>">
                                        <i class="<?php echo $icon; ?> me-1"></i><?php echo $status; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">
                                        Kz <?php echo number_format($produto->calcularValorTotal(), 2, ',', '.'); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="editar.php?id=<?php echo $produto->getId(); ?>"
                                            class="btn btn-outline-primary btn-sm" title="Editar Produto"
                                            data-bs-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-excluir"
                                            data-bs-toggle="modal" data-bs-target="#modalExcluir"
                                            data-id="<?php echo $produto->getId(); ?>"
                                            data-nome="<?php echo htmlspecialchars($produto->getNome()); ?>"
                                            data-tipo="<?php echo $isPerecivel ? 'Perecível' : 'Não Perecível'; ?>"
                                            data-quantidade="<?php echo $produto->getQuantidade(); ?>"
                                            data-preco="<?php echo $produto->getPreco(); ?>"
                                            data-validade="<?php echo $isPerecivel ? date('d/m/Y', strtotime($produto->getDataValidade())) : 'N/A'; ?>"
                                            title="Excluir Produto" data-bs-toggle="tooltip">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Rodapé Informativo -->
        <div class="mt-4 text-center text-muted" data-aos="fade-up">
            <p class="small mb-1">
                <i class="fas fa-info-circle me-1"></i>
                Sistema atualizado em <?php echo $dataAtual; ?> às <?php echo $horaAtual; ?>
            </p>
            <p class="small mb-0">
                Total de <?php echo $totalProdutos; ?> produtos registrados •
                <?php echo count(array_filter($produtos, fn($p) => $p instanceof ProdutoPerecivel)); ?> perecíveis •
                <?php echo count(array_filter($produtos, fn($p) => !($p instanceof ProdutoPerecivel))); ?> não
                perecíveis
            </p>
        </div>
    </div>

    <!-- Modal de Exclusão Aprimorado -->
    <div class="modal fade modal-excluir" id="modalExcluir" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirmar Exclusão
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-radiation-alt me-3 fs-3"></i>
                            <div>
                                <h6 class="alert-heading mb-1">Atenção!</h6>
                                <p class="mb-0">Esta ação é irreversível e removerá permanentemente o produto do
                                    sistema.</p>
                            </div>
                        </div>
                    </div>

                    <div class="product-details">
                        <h6>Produto Selecionado:</h6>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted d-block">Nome:</small>
                                <strong id="modalNomeProduto" class="text-danger"></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Tipo:</small>
                                <span id="modalTipoProduto"></span>
                            </div>
                            <div class="col-6 mt-2">
                                <small class="text-muted d-block">Quantidade:</small>
                                <span id="modalQuantidadeProduto"></span>
                            </div>
                            <div class="col-6 mt-2">
                                <small class="text-muted d-block">Preço Unitário:</small>
                                <span id="modalPrecoProduto"></span>
                            </div>
                            <div class="col-12 mt-2">
                                <small class="text-muted d-block">Validade:</small>
                                <span id="modalValidadeProduto"></span>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-lightbulb me-3"></i>
                            <div class="small">
                                <strong>Dica:</strong> Considere editar o produto ou ajustar a quantidade em vez de
                                excluí-lo.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancelar
                    </button>
                    <a href="#" class="btn btn-danger" id="btnConfirmarExcluir">
                        <i class="fas fa-trash me-1"></i>Sim, Excluir Produto
                    </a>
                </div>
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
        once: true,
        offset: 100
    });

    // Inicializar tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    $(document).ready(function() {
        // Configurar DataTables
        const table = $('#tabelaProdutos').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/pt-BR.json',
                buttons: {
                    copyTitle: 'Copiado!',
                    copySuccess: {
                        _: '%d linhas copiadas',
                        1: '1 linha copiada'
                    }
                }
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
            stateSave: true,
            autoWidth: false,
            columnDefs: [{
                orderable: false,
                targets: [8]
            }],
            buttons: [{
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm',
                title: 'Estoque_Completo_' + new Date().toLocaleDateString('pt-BR').replace(
                    /\//g, '-'),
                exportOptions: {
                    columns: ':visible'
                },
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    $('row:first c', sheet).attr('s', '2');
                }
            }, {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn btn-danger btn-sm',
                title: 'Estoque Completo',
                messageTop: 'Relatório de Estoque Completo\nGerado em: <?php echo date("d/m/Y H:i:s"); ?>\n',
                exportOptions: {
                    columns: ':visible'
                },
                customize: function(doc) {
                    doc.defaultStyle.fontSize = 9;
                    doc.styles.tableHeader.fontSize = 10;
                    doc.styles.title.fontSize = 14;
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length)
                        .fill('*');
                }
            }, {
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
                    $(win.document.body).find('h1').css('text-align', 'center');

                    $(win.document.body).prepend(
                        '<h2>Relatório de Estoque Completo</h2>' +
                        '<p>Gerado em: <?php echo date("d/m/Y H:i:s"); ?></p>' +
                        '<p>Sistema de Controle de Estoque</p><hr>'
                    );
                }
            }]
        });

        // Configurar pesquisa personalizada
        $('#searchInput').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Configurar modal de exclusão aprimorado
        $('.btn-excluir').on('click', function() {
            const id = $(this).data('id');
            const nome = $(this).data('nome');
            const tipo = $(this).data('tipo');
            const quantidade = $(this).data('quantidade');
            const preco = $(this).data('preco');
            const validade = $(this).data('validade');

            // Atualizar conteúdo do modal
            $('#modalNomeProduto').text(nome);
            $('#modalTipoProduto').text(tipo);
            $('#modalQuantidadeProduto').text(quantidade + ' unidades');
            $('#modalPrecoProduto').text('Kz ' + parseFloat(preco).toFixed(2).replace('.', ','));
            $('#modalValidadeProduto').text(validade);
            $('#btnConfirmarExcluir').attr('href', 'excluir.php?id=' + id);
        });

        // Limpar modal quando fechar
        $('#modalExcluir').on('hidden.bs.modal', function() {
            $('#modalNomeProduto').text('');
            $('#modalTipoProduto').text('');
            $('#modalQuantidadeProduto').text('');
            $('#modalPrecoProduto').text('');
            $('#modalValidadeProduto').text('');
            $('#btnConfirmarExcluir').attr('href', '#');
        });
    });

    // Funções de exportação
    function exportarExcel() {
        $('#tabelaProdutos').DataTable().button('.buttons-excel').trigger();
    }

    function exportarPDF() {
        $('#tabelaProdutos').DataTable().button('.buttons-pdf').trigger();
    }

    function exportarEstoqueCompleto() {
        const dataAtual = '<?php echo date("Y-m-d_H-i"); ?>';
        const nomeArquivo = 'Estoque_Completo_' + dataAtual;

        // Primeiro exporta como Excel
        $('#tabelaProdutos').DataTable().button('.buttons-excel').trigger();

        // Depois mostra opção para PDF
        setTimeout(() => {
            if (confirm('Deseja também exportar como PDF?')) {
                $('#tabelaProdutos').DataTable().button('.buttons-pdf').trigger();
            }
        }, 1000);
    }

    // Atualizar hora a cada minuto
    function atualizarHora() {
        const agora = new Date();
        const hora = agora.getHours().toString().padStart(2, '0');
        const minutos = agora.getMinutes().toString().padStart(2, '0');
        const elementosHora = document.querySelectorAll('.hora-atual');
        elementosHora.forEach(el => {
            el.textContent = `${hora}:${minutos}`;
        });
    }

    // Iniciar atualização de hora
    setInterval(atualizarHora, 60000);
    </script>
</body>

</html>