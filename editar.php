<?php
session_start();
require_once './includes/funcoes.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: home');
    exit();
}

$id = (int)$_GET['id'];
$produto = $estoque->buscarPorId($id);

if (!$produto) {
    header('Location: home');
    exit();
}

// Buscar histórico de alterações (opcional)
$dataCadastro = date('d/m/Y H:i', strtotime('2024-01-01')); // Exemplo - você pode adicionar este campo ao banco
$dataUltimaAtualizacao = date('d/m/Y H:i');

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $quantidade = $_POST['quantidade'] ?? 0;
    $preco = $_POST['preco'] ?? 0;
    $data_validade = $_POST['data_validade'] ?? null;

    // Validações
    if (empty($nome) || $quantidade < 0 || $preco <= 0) {
        $erro = ' Por favor, preencha todos os campos corretamente!';
    } else {
        try {
            $produto->setNome($nome);
            $produto->setQuantidade($quantidade);
            $produto->setPreco($preco);

            if ($produto instanceof ProdutoPerecivel) {
                // Validar data se for perecível
                if (empty($data_validade)) {
                    $erro = ' Para produtos perecíveis, informe a data de validade!';
                } else {
                    $dataValidade = new DateTime($data_validade);
                    $hoje = new DateTime();
                    if ($dataValidade < $hoje) {
                        $erro = ' A data de validade não pode ser no passado!';
                    } else {
                        $produto->setDataValidade($data_validade);
                    }
                }
            }

            if (empty($erro) && $estoque->atualizarProduto($produto)) {
                $_SESSION['mensagem'] = ' Produto atualizado com sucesso!';
                $_SESSION['tipo_mensagem'] = 'success';
                header('Location: home');
                exit();
            } else {
                $erro = ' Erro ao atualizar produto. Tente novamente.';
            }
        } catch (Exception $e) {
            $erro = ' Erro: ' . $e->getMessage();
        }
    }
}

// Verificar status atual
$isPerecivel = $produto instanceof ProdutoPerecivel;
$status = 'Normal';
$statusClass = 'success';
$statusIcon = 'fa-check-circle';

if ($produto->estoqueBaixo(5)) {
    $status = 'Estoque Baixo';
    $statusClass = 'warning';
    $statusIcon = 'fa-exclamation-triangle';
}

if ($isPerecivel) {
    if (!$produto->verificarValidade()) {
        $status = 'Vencido';
        $statusClass = 'danger';
        $statusIcon = 'fa-skull-crossbones';
    } elseif ($produto->estaProximoVencer(7)) {
        $status = 'Próximo Vencer';
        $statusClass = 'orange';
        $statusIcon = 'fa-clock';
    }
}

// Calcular dias restantes se for perecível
$diasRestantes = null;
if ($isPerecivel) {
    $diasRestantes = $produto->diasParaVencer();
}

// Data mínima para campo de data (amanhã)
$dataMinima = date('Y-m-d', strtotime('+1 day'));
?>
<!DOCTYPE html>
<html lang="pt-AO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - Sistema de Estoque</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="assets/css/estoque.css">
    <link rel="stylesheet" href="assets/css/editar.css">
</head>

<body>

    <!-- Edit Container -->
    <div class="container edit-container" data-aos="fade-up">
        <!-- Edit Header -->
        <div class="edit-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-2">
                        <i class="fas fa-edit me-2"></i>Editar Produto
                    </h3>
                    <p class="mb-0 opacity-75">
                        Atualize as informações do produto
                        <strong><?php echo htmlspecialchars($produto->getNome()); ?></strong>
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="home" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Voltar ao Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Edit Card -->
        <div class="edit-card">
            <div class="edit-body">
                <!-- Informações Atuais do Produto -->
                <div class="product-info-card" data-aos="fade-right">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-info-circle me-2"></i>Informações Atuais
                        </h5>
                        <span class="status-badge-large bg-<?php echo $statusClass; ?>">
                            <i class="fas <?php echo $statusIcon; ?>"></i>
                            <?php echo $status; ?>
                        </span>
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Código do Produto</div>
                            <div class="info-value">#<?php echo str_pad($produto->getId(), 3, '0', STR_PAD_LEFT); ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Tipo</div>
                            <div class="info-value">
                                <?php if ($isPerecivel): ?>
                                    <span class="product-type-display perecivel">
                                        <i class="fas fa-clock"></i> Perecível
                                    </span>
                                <?php else: ?>
                                    <span class="product-type-display nao-perecivel">
                                        <i class="fas fa-shield-alt"></i> Não Perecível
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Valor Total em Estoque</div>
                            <div class="info-value text-success">
                                Kz <?php echo number_format($produto->calcularValorTotal(), 2, ',', '.'); ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Data de Cadastro</div>
                            <div class="info-value"><?php echo $dataCadastro; ?></div>
                        </div>
                    </div>

                    <?php if ($isPerecivel && $diasRestantes !== null): ?>
                        <div class="days-counter <?php echo $statusClass; ?>">
                            <div class="number">
                                <?php
                                if ($diasRestantes < 0) {
                                    echo abs($diasRestantes) . ' dias';
                                } else {
                                    echo $diasRestantes . ' dias';
                                }
                                ?>
                            </div>
                            <div class="label">
                                <?php
                                if ($diasRestantes < 0) {
                                    echo 'Vencido há';
                                } elseif ($diasRestantes == 0) {
                                    echo 'Vence hoje';
                                } elseif ($diasRestantes <= 7) {
                                    echo 'Dias restantes para vencer';
                                } else {
                                    echo 'Dias restantes para vencer';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Mensagens de Erro/Sucesso -->
                <?php if ($erro): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                            <div><?php echo $erro; ?></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Formulário de Edição -->
                <form method="POST" action="" id="formEdicao" novalidate>
                    <!-- Seção: Informações Básicas -->
                    <div class="form-section" data-aos="fade-up">
                        <h5 class="form-section-title">
                            <i class="fas fa-tag"></i> Informações Básicas
                        </h5>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nome" class="form-label">
                                    <i class="fas fa-box"></i> Nome do Produto
                                </label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="nome" name="nome"
                                        value="<?php echo htmlspecialchars($produto->getNome()); ?>"
                                        placeholder="Digite o nome do produto" required>
                                    <div class="validation-feedback valid" id="nomeValidation" style="display: none;">
                                        <i class="fas fa-check-circle"></i> Nome válido
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-tag"></i> Tipo do Produto
                                </label>
                                <div class="form-control bg-light">
                                    <?php echo $isPerecivel ? 'Perecível' : 'Não Perecível'; ?>
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    <i class="fas fa-info-circle"></i> O tipo do produto não pode ser alterado
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Seção: Quantidade e Preço -->
                    <div class="form-section" data-aos="fade-up" data-aos-delay="100">
                        <h5 class="form-section-title">
                            <i class="fas fa-chart-bar"></i> Quantidade e Preço
                        </h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantidade" class="form-label">
                                    <i class="fas fa-boxes"></i> Quantidade em Estoque
                                </label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="quantidade" name="quantidade"
                                        value="<?php echo $produto->getQuantidade(); ?>" min="0" step="1"
                                        placeholder="0" required>
                                    <span class="input-group-text">unidades</span>
                                </div>
                                <div class="validation-feedback" id="quantidadeValidation">
                                    <?php if ($produto->estoqueBaixo(5)): ?>
                                        <i class="fas fa-exclamation-triangle text-warning"></i>
                                        <span class="text-warning">Estoque baixo! Considere repor.</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="preco" class="form-label">
                                    <i class="fas fa-money-bill-wave"></i> Preço Unitário
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Kz</span>
                                    <input type="number" class="form-control" id="preco" name="preco"
                                        value="<?php echo $produto->getPreco(); ?>" min="0.01" step="0.01"
                                        placeholder="0.00" required>
                                </div>
                                <div class="validation-feedback valid" id="precoValidation" style="display: none;">
                                    <i class="fas fa-check-circle"></i> Preço válido
                                </div>
                            </div>
                        </div>

                        <!-- Valor Total Calculado -->
                        <div class="alert alert-info mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-calculator me-2"></i>
                                    <strong>Valor Total em Estoque:</strong>
                                </div>
                                <div class="h5 mb-0">
                                    <span id="valorTotalCalculado" class="text-success">
                                        Kz <?php echo number_format($produto->calcularValorTotal(), 2, ',', '.'); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Seção: Validade (se perecível) -->
                    <?php if ($isPerecivel): ?>
                        <div class="form-section" data-aos="fade-up" data-aos-delay="200">
                            <h5 class="form-section-title">
                                <i class="fas fa-calendar-alt"></i> Validade do Produto
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="data_validade" class="form-label">
                                        <i class="fas fa-calendar-day"></i> Data de Validade
                                    </label>
                                    <input type="date" class="form-control" id="data_validade" name="data_validade"
                                        value="<?php echo $produto->getDataValidade(); ?>" min="<?php echo $dataMinima; ?>"
                                        required>
                                    <div class="validation-feedback" id="validadeValidation">
                                        <?php if ($diasRestantes < 0): ?>
                                            <i class="fas fa-exclamation-triangle text-danger"></i>
                                            <span class="text-danger">Produto vencido! Selecione uma data futura.</span>
                                        <?php elseif ($diasRestantes <= 7): ?>
                                            <i class="fas fa-exclamation-triangle text-warning"></i>
                                            <span class="text-warning">Produto próximo do vencimento!</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div
                                        class="days-counter <?php echo $statusClass; ?> h-100 d-flex flex-column justify-content-center">
                                        <div class="number" id="diasRestantesDisplay">
                                            <?php
                                            if ($diasRestantes < 0) {
                                                echo abs($diasRestantes) . ' dias';
                                            } else {
                                                echo $diasRestantes . ' dias';
                                            }
                                            ?>
                                        </div>
                                        <div class="label" id="diasLabelDisplay">
                                            <?php
                                            if ($diasRestantes < 0) {
                                                echo 'Vencido há';
                                            } elseif ($diasRestantes == 0) {
                                                echo 'Vence hoje';
                                            } elseif ($diasRestantes <= 7) {
                                                echo 'Dias restantes para vencer';
                                            } else {
                                                echo 'Dias restantes para vencer';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($diasRestantes <= 7): ?>
                                <div class="alert alert-warning">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                                        <div>
                                            <strong>Atenção!</strong> Este produto está próximo do vencimento.
                                            Considere ajustar a data de validade ou gerenciar o estoque.
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Botões de Ação -->
                    <div
                        class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4 pt-4 border-top">
                        <div class="order-2 order-md-1">
                            <a href="home" class="btn btn-outline-secondary btn-edit">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                        </div>

                        <div class="order-1 order-md-2 text-center mb-3 mb-md-0">
                            <div class="alert alert-light d-inline-block mb-0">
                                <i class="fas fa-lightbulb text-warning me-1"></i>
                                <small>Verifique todas as informações antes de salvar</small>
                            </div>
                        </div>

                        <div class="order-3 order-md-3">
                            <button type="submit" class="btn btn-success btn-edit">
                                <i class="fas fa-save me-1"></i> Salvar Alterações
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Histórico (Exemplo) -->
                <div class="history-card" data-aos="fade-up" data-aos-delay="300">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-history me-2"></i> Últimas Atualizações
                    </h6>

                    <div class="history-item">
                        <div class="history-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="history-content">
                            <div class="history-title">Produto Cadastrado</div>
                            <div class="history-date"><?php echo $dataCadastro; ?></div>
                        </div>
                    </div>

                    <div class="history-item">
                        <div class="history-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="history-content">
                            <div class="history-title">Última Atualização</div>
                            <div class="history-date"><?php echo $dataUltimaAtualizacao; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <script>
        // Inicializar animações
        AOS.init({
            duration: 800,
            once: true
        });

        // Elementos do DOM
        const nomeInput = document.getElementById('nome');
        const quantidadeInput = document.getElementById('quantidade');
        const precoInput = document.getElementById('preco');
        const dataValidadeInput = document.getElementById('data_validade');
        const valorTotalElement = document.getElementById('valorTotalCalculado');
        const diasRestantesDisplay = document.getElementById('diasRestantesDisplay');
        const diasLabelDisplay = document.getElementById('diasLabelDisplay');

        // Calcular valor total em tempo real
        function calcularValorTotal() {
            const quantidade = parseInt(quantidadeInput.value) || 0;
            const preco = parseFloat(precoInput.value) || 0;
            const valorTotal = quantidade * preco;

            valorTotalElement.textContent = 'Kz ' + valorTotal.toLocaleString('pt-AO', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            // Atualizar validação de quantidade
            const quantidadeValidation = document.getElementById('quantidadeValidation');
            if (quantidade <= 5) {
                quantidadeValidation.innerHTML = '<i class="fas fa-exclamation-triangle text-warning"></i>' +
                    '<span class="text-warning"> Estoque baixo! Considere repor.</span>';
            } else {
                quantidadeValidation.innerHTML = '<i class="fas fa-check-circle text-success"></i>' +
                    '<span class="text-success"> Quantidade adequada</span>';
            }

            // Atualizar validação de preço
            const precoValidation = document.getElementById('precoValidation');
            if (preco > 0) {
                precoValidation.style.display = 'flex';
            } else {
                precoValidation.style.display = 'none';
            }
        }

        // Calcular dias restantes
        function calcularDiasRestantes() {
            if (!dataValidadeInput) return;

            const dataValidade = new Date(dataValidadeInput.value);
            const hoje = new Date();

            // Resetar horas para comparar apenas datas
            hoje.setHours(0, 0, 0, 0);
            dataValidade.setHours(0, 0, 0, 0);

            const diffTime = dataValidade - hoje;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            // Atualizar display
            if (diffDays < 0) {
                diasRestantesDisplay.textContent = Math.abs(diffDays) + ' dias';
                diasLabelDisplay.textContent = 'Vencido há';
                diasRestantesDisplay.parentElement.className = 'days-counter danger';
            } else if (diffDays === 0) {
                diasRestantesDisplay.textContent = 'Hoje';
                diasLabelDisplay.textContent = 'Vence hoje';
                diasRestantesDisplay.parentElement.className = 'days-counter warning';
            } else if (diffDays <= 7) {
                diasRestantesDisplay.textContent = diffDays + ' dias';
                diasLabelDisplay.textContent = 'Dias restantes para vencer';
                diasRestantesDisplay.parentElement.className = 'days-counter warning';
            } else {
                diasRestantesDisplay.textContent = diffDays + ' dias';
                diasLabelDisplay.textContent = 'Dias restantes para vencer';
                diasRestantesDisplay.parentElement.className = 'days-counter success';
            }

            // Atualizar validação
            const validadeValidation = document.getElementById('validadeValidation');
            if (diffDays < 0) {
                validadeValidation.innerHTML = '<i class="fas fa-exclamation-triangle text-danger"></i>' +
                    '<span class="text-danger"> Data no passado! Selecione uma data futura.</span>';
            } else if (diffDays <= 7) {
                validadeValidation.innerHTML = '<i class="fas fa-exclamation-triangle text-warning"></i>' +
                    '<span class="text-warning"> Produto próximo do vencimento!</span>';
            } else {
                validadeValidation.innerHTML = '<i class="fas fa-check-circle text-success"></i>' +
                    '<span class="text-success"> Data de validade adequada</span>';
            }
        }

        // Validar nome em tempo real
        function validarNome() {
            const nome = nomeInput.value.trim();
            const nomeValidation = document.getElementById('nomeValidation');

            if (nome.length >= 3) {
                nomeValidation.style.display = 'flex';
            } else {
                nomeValidation.style.display = 'none';
            }
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Calcular valores iniciais
            calcularValorTotal();
            <?php if ($isPerecivel): ?>calcularDiasRestantes();
        <?php endif; ?>

        // Adicionar listeners
        nomeInput.addEventListener('input', validarNome);
        quantidadeInput.addEventListener('input', calcularValorTotal);
        precoInput.addEventListener('input', calcularValorTotal);
        <?php if ($isPerecivel): ?>
            dataValidadeInput.addEventListener('change', calcularDiasRestantes);
        <?php endif; ?>

        // Validar formulário antes de enviar
        document.getElementById('formEdicao').addEventListener('submit', function(e) {
            // Validar nome
            if (nomeInput.value.trim().length < 3) {
                e.preventDefault();
                alert('Por favor, insira um nome válido (mínimo 3 caracteres).');
                nomeInput.focus();
                return;
            }

            // Validar quantidade
            if (quantidadeInput.value < 0) {
                e.preventDefault();
                alert('A quantidade não pode ser negativa.');
                quantidadeInput.focus();
                return;
            }

            // Validar preço
            if (precoInput.value <= 0) {
                e.preventDefault();
                alert('O preço deve ser maior que zero.');
                precoInput.focus();
                return;
            }

            <?php if ($isPerecivel): ?>
                // Validar data de validade
                if (!dataValidadeInput.value) {
                    e.preventDefault();
                    alert('Para produtos perecíveis, é necessário informar a data de validade.');
                    dataValidadeInput.focus();
                    return;
                }

                const dataValidade = new Date(dataValidadeInput.value);
                const hoje = new Date();
                hoje.setHours(0, 0, 0, 0);

                if (dataValidade < hoje) {
                    e.preventDefault();
                    alert('A data de validade não pode ser no passado.');
                    dataValidadeInput.focus();
                    return;
                }
            <?php endif; ?>

            // Mostrar loading
            const submitBtn = document.querySelector('#formEdicao button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Salvando...';
            submitBtn.disabled = true;
        });
        });

        // Atualizar data mínima diariamente
        function atualizarDataMinima() {
            if (!dataValidadeInput) return;

            const hoje = new Date();
            const amanha = new Date(hoje);
            amanha.setDate(hoje.getDate() + 1);
            const dataMinima = amanha.toISOString().split('T')[0];

            dataValidadeInput.min = dataMinima;

            // Se a data atual for anterior à data mínima, atualizar
            if (dataValidadeInput.value && new Date(dataValidadeInput.value) < amanha) {
                dataValidadeInput.value = dataMinima;
                calcularDiasRestantes();
            }
        }

        <?php if ($isPerecivel): ?>
            // Atualizar data mínima ao carregar
            atualizarDataMinima();

            // Atualizar a cada hora (opcional)
            setInterval(atualizarDataMinima, 3600000);
        <?php endif; ?>
    </script>
</body>

</html>