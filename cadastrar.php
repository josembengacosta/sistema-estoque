<?php
session_start();
require_once './includes/funcoes.php';

$erro = '';
$sucesso = '';
$dadosForm = [
    'nome' => $_POST['nome'] ?? '',
    'tipo' => $_POST['tipo'] ?? '',
    'quantidade' => $_POST['quantidade'] ?? 0,
    'preco' => $_POST['preco'] ?? 0,
    'data_validade' => $_POST['data_validade'] ?? ''
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $quantidade = $_POST['quantidade'] ?? 0;
    $preco = $_POST['preco'] ?? 0;
    $data_validade = $_POST['data_validade'] ?? null;

    // Validações básicas
    if (empty($nome) || empty($tipo) || $quantidade < 0 || $preco <= 0) {
        $erro = 'Por favor, preencha todos os campos obrigatórios corretamente!';
    } else {
        try {
            if ($tipo == 'perecivel') {
                if (empty($data_validade)) {
                    $erro = 'Para produtos perecíveis, informe a data de validade!';
                } else {
                    $produto = new ProdutoPerecivel(null, $nome, $quantidade, $preco, $data_validade);
                }
            } else {
                $produto = new ProdutoNaoPerecivel(null, $nome, $quantidade, $preco);
            }

            if (empty($erro) && $estoque->cadastrarProduto($produto)) {
                $_SESSION['mensagem'] = ' Produto cadastrado com sucesso!';
                $_SESSION['tipo_mensagem'] = 'success';
                header('Location: home');
                exit();
            } else {
                $erro = ' Erro ao cadastrar produto. Tente novamente.';
            }
        } catch (Exception $e) {
            $erro = ' Erro: ' . $e->getMessage();
        }
    }
}

// Data mínima para campo de data (amanhã)
$dataMinima = date('Y-m-d', strtotime('+1 day'));
?>
<!DOCTYPE html>
<html lang="pt-AO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto - Sistema de Estoque</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="assets/css/estoque.css">
    <link rel="stylesheet" href="assets/css/cadastrar.css">
</head>

<body>


    <!-- Form Container -->
    <div class="container form-container" data-aos="fade-up">
        <!-- Form Header -->
        <div class="form-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-2">
                        <i class="fas fa-plus-circle me-2"></i>Cadastrar Novo Produto
                    </h3>
                    <p class="mb-0 opacity-75">
                        Preencha os campos abaixo para adicionar um novo produto ao estoque
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="home" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Voltar ao Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <div class="form-body">
                <!-- Progress Steps -->
                <div class="progress-steps">
                    <div class="step active" id="step1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Informações Básicas</div>
                    </div>
                    <div class="step" id="step2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Detalhes do Produto</div>
                    </div>
                    <div class="step" id="step3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Validade</div>
                    </div>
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

                <?php if ($sucesso): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle me-3 fs-4"></i>
                            <div><?php echo $sucesso; ?></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="formCadastro" novalidate>
                    <!-- Passo 1: Tipo do Produto -->
                    <div class="form-step" id="formStep1">
                        <h5><i class="fas fa-tag"></i> Tipo do Produto</h5>
                        <p class="text-muted mb-3">Selecione o tipo de produto que deseja cadastrar:</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="product-type-card <?php echo ($dadosForm['tipo'] == 'perecivel') ? 'selected' : ''; ?>"
                                    onclick="selectProductType('perecivel')">
                                    <i class="fas fa-clock"></i>
                                    <h6>Perecível</h6>
                                    <p>Produtos com data de validade (alimentos, medicamentos, etc.)</p>
                                    <input type="radio" name="tipo" value="perecivel"
                                        <?php echo ($dadosForm['tipo'] == 'perecivel') ? 'checked' : ''; ?>
                                        style="display: none;" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="product-type-card <?php echo ($dadosForm['tipo'] == 'nao_perecivel') ? 'selected' : ''; ?>"
                                    onclick="selectProductType('nao_perecivel')">
                                    <i class="fas fa-shield-alt"></i>
                                    <h6>Não Perecível</h6>
                                    <p>Produtos sem data de validade (eletrônicos, utensílios, etc.)</p>
                                    <input type="radio" name="tipo" value="nao_perecivel"
                                        <?php echo ($dadosForm['tipo'] == 'nao_perecivel') ? 'checked' : ''; ?>
                                        style="display: none;" required>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                Próximo <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Passo 2: Informações do Produto -->
                    <div class="form-step" id="formStep2" style="display: none;">
                        <h5><i class="fas fa-info-circle"></i> Informações do Produto</h5>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="nome" class="form-label required">
                                    <i class="fas fa-box"></i> Nome do Produto
                                </label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="nome" name="nome"
                                        value="<?php echo htmlspecialchars($dadosForm['nome']); ?>"
                                        placeholder="Ex: Arroz Integral 5kg" required>
                                    <i class="fas fa-check validation-icon" id="nomeValidation"></i>
                                </div>
                                <div class="form-hint">
                                    <i class="fas fa-lightbulb"></i> Digite o nome completo e descritivo do produto
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantidade" class="form-label required">
                                    <i class="fas fa-boxes"></i> Quantidade em Estoque
                                </label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="quantidade" name="quantidade"
                                        value="<?php echo $dadosForm['quantidade']; ?>" min="0" step="1" placeholder="0"
                                        required>
                                    <span class="input-group-text">unidades</span>
                                </div>
                                <div class="form-hint">
                                    <i class="fas fa-lightbulb"></i> Quantidade atual disponível em estoque
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="preco" class="form-label required">
                                    <i class="fas fa-money-bill-wave"></i> Preço Unitário
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Kz</span>
                                    <input type="number" class="form-control" id="preco" name="preco"
                                        value="<?php echo $dadosForm['preco']; ?>" min="0.01" step="0.01"
                                        placeholder="0.00" required>
                                </div>
                                <div class="form-hint">
                                    <i class="fas fa-lightbulb"></i> Preço de custo por unidade do produto
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(1)">
                                <i class="fas fa-arrow-left me-1"></i> Voltar
                            </button>
                            <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                Próximo <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Passo 3: Validade (Condicional) -->
                    <div class="form-step" id="formStep3" style="display: none;">
                        <h5><i class="fas fa-calendar-alt"></i> Validade do Produto</h5>

                        <div id="validadeSection" style="display: none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="data_validade" class="form-label required">
                                        <i class="fas fa-calendar-day"></i> Data de Validade
                                    </label>
                                    <input type="date" class="form-control" id="data_validade" name="data_validade"
                                        value="<?php echo $dadosForm['data_validade']; ?>"
                                        min="<?php echo $dataMinima; ?>">
                                    <div class="form-hint">
                                        <i class="fas fa-lightbulb"></i> Selecione a data de validade do produto
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-clock"></i> Dias Restantes
                                    </label>
                                    <div class="date-preview" id="datePreview">
                                        <div class="text-center">
                                            <div class="h4 mb-1" id="daysRemaining">--</div>
                                            <small class="text-muted">dias para vencer</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-circle me-3 fs-4"></i>
                                    <div>
                                        <strong>Atenção:</strong> Produtos perecíveis exigem controle rigoroso de
                                        validade.
                                        Verifique a data antes de confirmar o cadastro.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="naoPerecivelSection" style="display: none;">
                            <div class="alert alert-success">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 fs-4"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Produto Não Perecível</h6>
                                        <p class="mb-0">
                                            Produtos não perecíveis não possuem data de validade.
                                            Você pode prosseguir com o cadastro.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(2)">
                                <i class="fas fa-arrow-left me-1"></i> Voltar
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Cadastrar Produto
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informações de Apoio -->
        <div class="mt-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-lightbulb text-warning fa-2x mb-3"></i>
                            <h6 class="card-title">Dica Importante</h6>
                            <p class="card-text small text-muted">
                                Certifique-se de que todas as informações estão corretas antes de salvar.
                                Produtos perecíveis exigem atenção especial à validade.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-shield-alt text-primary fa-2x mb-3"></i>
                            <h6 class="card-title">Controle de Qualidade</h6>
                            <p class="card-text small text-muted">
                                Nosso sistema irá monitorar automaticamente a validade e enviar alertas
                                quando necessário.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-history text-success fa-2x mb-3"></i>
                            <h6 class="card-title">Edição Posterior</h6>
                            <p class="card-text small text-muted">
                                Você pode editar todas as informações do produto a qualquer momento
                                através da lista de produtos.
                            </p>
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

        // Variáveis globais
        let currentStep = 1;
        const totalSteps = 3;

        // Selecionar tipo de produto
        function selectProductType(tipo) {
            // Remover seleção anterior
            document.querySelectorAll('.product-type-card').forEach(card => {
                card.classList.remove('selected');
            });

            // Adicionar seleção atual
            event.currentTarget.classList.add('selected');

            // Marcar radio button
            document.querySelector(`input[value="${tipo}"]`).checked = true;

            // Validar seleção
            validateStep1();

            // Atualizar preview do passo 3
            updateStep3Preview(tipo);
        }

        // Validar passo 1
        function validateStep1() {
            const tipoSelecionado = document.querySelector('input[name="tipo"]:checked');
            const nextButton = document.querySelector('#formStep1 .btn-primary');

            if (tipoSelecionado) {
                nextButton.disabled = false;
                nextButton.classList.remove('disabled');
            } else {
                nextButton.disabled = true;
                nextButton.classList.add('disabled');
            }
        }

        // Validar passo 2
        function validateStep2() {
            const nome = document.getElementById('nome').value.trim();
            const quantidade = document.getElementById('quantidade').value;
            const preco = document.getElementById('preco').value;
            const nextButton = document.querySelector('#formStep2 .btn-primary');
            const nomeValidation = document.getElementById('nomeValidation');

            // Validar nome
            if (nome.length >= 3) {
                nomeValidation.classList.add('show');
            } else {
                nomeValidation.classList.remove('show');
            }

            // Habilitar/desabilitar botão
            if (nome.length >= 3 && quantidade >= 0 && preco > 0) {
                nextButton.disabled = false;
                nextButton.classList.remove('disabled');
            } else {
                nextButton.disabled = true;
                nextButton.classList.add('disabled');
            }
        }

        // Atualizar preview do passo 3
        function updateStep3Preview(tipo) {
            const validadeSection = document.getElementById('validadeSection');
            const naoPerecivelSection = document.getElementById('naoPerecivelSection');

            if (tipo === 'perecivel') {
                validadeSection.style.display = 'block';
                naoPerecivelSection.style.display = 'none';

                // Configurar data mínima
                const hoje = new Date();
                const amanha = new Date(hoje);
                amanha.setDate(hoje.getDate() + 1);
                const dataMinima = amanha.toISOString().split('T')[0];
                document.getElementById('data_validade').min = dataMinima;

                // Atualizar preview
                updateDatePreview();
            } else {
                validadeSection.style.display = 'none';
                naoPerecivelSection.style.display = 'block';
            }
        }

        // Atualizar preview da data
        function updateDatePreview() {
            const dataInput = document.getElementById('data_validade');
            const preview = document.getElementById('datePreview');
            const daysElement = document.getElementById('daysRemaining');

            if (dataInput.value) {
                const dataValidade = new Date(dataInput.value);
                const hoje = new Date();
                const diffTime = dataValidade - hoje;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                daysElement.textContent = diffDays;

                // Colorir baseado nos dias
                if (diffDays < 0) {
                    daysElement.className = 'h4 mb-1 text-danger';
                    daysElement.textContent = 'Vencido';
                } else if (diffDays <= 7) {
                    daysElement.className = 'h4 mb-1 text-warning';
                } else if (diffDays <= 30) {
                    daysElement.className = 'h4 mb-1 text-info';
                } else {
                    daysElement.className = 'h4 mb-1 text-success';
                }

                preview.classList.add('show');
            } else {
                preview.classList.remove('show');
            }
        }

        // Navegar entre passos
        function nextStep(step) {
            // Validar passo atual
            if (currentStep === 1 && !document.querySelector('input[name="tipo"]:checked')) {
                alert('Por favor, selecione o tipo do produto.');
                return;
            }

            if (currentStep === 2) {
                const nome = document.getElementById('nome').value.trim();
                const quantidade = document.getElementById('quantidade').value;
                const preco = document.getElementById('preco').value;

                if (nome.length < 3) {
                    alert('Por favor, insira um nome válido (mínimo 3 caracteres).');
                    document.getElementById('nome').focus();
                    return;
                }

                if (quantidade < 0) {
                    alert('A quantidade não pode ser negativa.');
                    document.getElementById('quantidade').focus();
                    return;
                }

                if (preco <= 0) {
                    alert('O preço deve ser maior que zero.');
                    document.getElementById('preco').focus();
                    return;
                }
            }

            // Esconder passo atual
            document.getElementById(`formStep${currentStep}`).style.display = 'none';
            document.getElementById(`step${currentStep}`).classList.remove('active');

            // Mostrar próximo passo
            document.getElementById(`formStep${step}`).style.display = 'block';
            document.getElementById(`step${step}`).classList.add('active');

            // Atualizar passo atual
            currentStep = step;

            // Scroll para topo do formulário
            document.querySelector('.form-body').scrollIntoView({
                behavior: 'smooth'
            });
        }

        function prevStep(step) {
            // Esconder passo atual
            document.getElementById(`formStep${currentStep}`).style.display = 'none';
            document.getElementById(`step${currentStep}`).classList.remove('active');

            // Mostrar passo anterior
            document.getElementById(`formStep${step}`).style.display = 'block';
            document.getElementById(`step${step}`).classList.add('active');

            // Atualizar passo atual
            currentStep = step;

            // Scroll para topo do formulário
            document.querySelector('.form-body').scrollIntoView({
                behavior: 'smooth'
            });
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Validar seleção inicial
            const tipoInicial = document.querySelector('input[name="tipo"]:checked');
            if (tipoInicial) {
                updateStep3Preview(tipoInicial.value);
            }

            // Validar campos em tempo real
            document.getElementById('nome').addEventListener('input', validateStep2);
            document.getElementById('quantidade').addEventListener('input', validateStep2);
            document.getElementById('preco').addEventListener('input', validateStep2);
            document.getElementById('data_validade').addEventListener('change', updateDatePreview);

            // Validar formulário antes de enviar
            document.getElementById('formCadastro').addEventListener('submit', function(e) {
                const tipo = document.querySelector('input[name="tipo"]:checked');

                if (!tipo) {
                    e.preventDefault();
                    alert('Por favor, selecione o tipo do produto.');
                    return;
                }

                if (tipo.value === 'perecivel') {
                    const dataValidade = document.getElementById('data_validade').value;
                    if (!dataValidade) {
                        e.preventDefault();
                        alert('Para produtos perecíveis, é necessário informar a data de validade.');
                        return;
                    }

                    // Verificar se a data não é passada
                    const dataSelecionada = new Date(dataValidade);
                    const hoje = new Date();
                    hoje.setHours(0, 0, 0, 0);

                    if (dataSelecionada < hoje) {
                        e.preventDefault();
                        alert('A data de validade não pode ser no passado.');
                        return;
                    }
                }

                // Mostrar loading
                const submitBtn = document.querySelector('#formStep3 button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Cadastrando...';
                submitBtn.disabled = true;
            });
        });

        // Função para calcular valor total
        function calcularValorTotal() {
            const quantidade = parseInt(document.getElementById('quantidade').value) || 0;
            const preco = parseFloat(document.getElementById('preco').value) || 0;
            const valorTotal = quantidade * preco;

            if (valorTotal > 0) {
                // Você pode mostrar isso em algum lugar se quiser
                console.log('Valor total: Kz ' + valorTotal.toFixed(2));
            }
        }

        // Adicionar listeners para cálculo automático
        document.getElementById('quantidade').addEventListener('input', calcularValorTotal);
        document.getElementById('preco').addEventListener('input', calcularValorTotal);
    </script>
</body>

</html>