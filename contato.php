<?php
include_once('dados.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$erro_envio = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $telefone_form = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
    $email_form = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $area_interesse = filter_input(INPUT_POST, 'area_interesse', FILTER_SANITIZE_SPECIAL_CHARS);
    $mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_SPECIAL_CHARS);

    $mail = new PHPMailer(true);

    try {
        // SMTP Server configuration
        $mail->isSMTP();
        $mail->Host       = $smtp_host;
        $mail->SMTPAuth   = $smtp_auth;
        $mail->Username   = $smtp_user;
        $mail->Password   = $smtp_pass;
        $mail->SMTPSecure = $smtp_secure;
        $mail->Port       = $smtp_port;
        $mail->CharSet    = 'UTF-8';

        // Recipients
        $mail->setFrom($smtp_user, $escritorio);
        $mail->addAddress($email, $escritorio); // Send to office email defined in dados.php
        $mail->addReplyTo($email_form, $nome);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Novo Contato pelo Site - ' . $nome;
        
        $body = "
        <h2>Novo Contato Recebido pelo Site</h2>
        <p><strong>Nome:</strong> {$nome}</p>
        <p><strong>Telefone / WhatsApp:</strong> {$telefone_form}</p>
        <p><strong>E-mail:</strong> {$email_form}</p>
        <p><strong>Área de Interesse:</strong> {$area_interesse}</p>
        <p><strong>Mensagem:</strong><br>" . nl2br($mensagem) . "</p>
        ";

        $mail->Body = $body;
        $mail->send();
        
        // Redirect to thank you page
        header("Location: " . base_url('obrigado'));
        exit;
    } catch (Exception $e) {
        $erro_envio = "Não foi possível enviar a mensagem. Erro do Mailer: {$mail->ErrorInfo}";
    }
}

$titulo_pagina = "Fale Conosco - Atendimento e Contato";
$descricao_pagina = "Entre em contato com o escritório. Agende reuniões, esclareça suas dúvidas ou encontre nosso endereço físico.";
$keywords_pagina = "contato, agendar consulta, endereço, telefone, whatsapp, e-mail, escritório de advocacia";
$imagem_pagina = "assets/images/imagem-principal.jpg";

include('header.php');
?>

<!-- Page Header Banner -->
<section class="hero-section" style="background-image: url('<?php echo base_url('assets/images/imagem-principal.jpg'); ?>'); padding: 80px 0;">
    <div class="container text-center py-4">
        <span class="badge bg-secondary text-uppercase mb-2 px-3 py-2 text-dark fw-bold font-serif">Atendimento</span>
        <h1 class="display-4 fw-bold text-white font-serif mb-0">Contato</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url(''); ?>" class="text-white-50 text-decoration-none">Início</a></li>
                <li class="breadcrumb-item text-gold active" aria-current="page">Contato</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Contact Form and Details Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        
        <?php if ($erro_envio): ?>
            <!-- Error Alert -->
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-5 p-4 rounded-3 d-flex align-items-center gap-3" role="alert">
                <i class="fa-solid fa-triangle-exclamation fs-2 text-danger"></i>
                <div>
                    <h4 class="alert-heading fw-bold font-serif mb-1">Erro ao Enviar Mensagem</h4>
                    <p class="mb-0 text-dark small"><?php echo $erro_envio; ?></p>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-5">
            <!-- Left Column: Contact Cards -->
            <div class="col-lg-5 col-md-12">
                <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Fale Direto</span>
                <h2 class="h1 text-primary mb-4">Canais de Atendimento</h2>
                <p class="text-muted mb-4" style="line-height: 1.7;">
                    Estamos disponíveis para atendê-lo presencialmente em nosso escritório ou virtualmente por videoconferência. Escolha o canal mais adequado para sua necessidade.
                </p>
                
                <div class="d-flex flex-column gap-3 mb-4">
                    <!-- Address Card -->
                    <div class="contact-info-card p-3 shadow-sm rounded bg-white">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light p-2.5 rounded-circle text-primary">
                                <i class="fa-solid fa-location-dot fs-4" style="width: 24px; height: 24px; text-align: center; line-height: 24px;"></i>
                            </div>
                            <div>
                                <h4 class="h6 mb-1 text-primary fw-bold">Endereço</h4>
                                <p class="small text-muted mb-0"><?php echo $endereco; ?>, <?php echo $bairro; ?> - <?php echo $cidade; ?></p>
                                <p class="small text-muted mb-0"><?php echo $cep; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Phone Card -->
                    <div class="contact-info-card p-3 shadow-sm rounded bg-white">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light p-2.5 rounded-circle text-primary">
                                <i class="fa-solid fa-phone fs-4" style="width: 24px; height: 24px; text-align: center; line-height: 24px;"></i>
                            </div>
                            <div>
                                <h4 class="h6 mb-1 text-primary fw-bold">Telefone Principal</h4>
                                <p class="small text-muted mb-0"><a href="<?php echo phone_link($telefone); ?>" class="text-decoration-none text-muted"><?php echo $telefone; ?></a></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email Card -->
                    <div class="contact-info-card p-3 shadow-sm rounded bg-white">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light p-2.5 rounded-circle text-primary">
                                <i class="fa-solid fa-envelope fs-4" style="width: 24px; height: 24px; text-align: center; line-height: 24px;"></i>
                            </div>
                            <div>
                                <h4 class="h6 mb-1 text-primary fw-bold">E-mail de Contato</h4>
                                <p class="small text-muted mb-0"><a href="mailto:<?php echo $email; ?>" class="text-decoration-none text-muted"><?php echo $email; ?></a></p>
                            </div>
                        </div>
                    </div>

                    <!-- Hours Card -->
                    <div class="contact-info-card p-3 shadow-sm rounded bg-white">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light p-2.5 rounded-circle text-primary">
                                <i class="fa-solid fa-clock fs-4" style="width: 24px; height: 24px; text-align: center; line-height: 24px;"></i>
                            </div>
                            <div>
                                <h4 class="h6 mb-1 text-primary fw-bold">Horário de Funcionamento</h4>
                                <p class="small text-muted mb-0">Segunda a Sexta-feira: das 09h às 18h</p>
                                <p class="small text-muted mb-0">Atendimento aos sábados mediante agendamento prévio</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-navy text-white p-4 rounded text-center">
                    <h4 class="h5 font-serif mb-2 text-gold">Consulta Emergencial?</h4>
                    <p class="small text-white-50 mb-3">Fale agora mesmo com nosso advogado de plantão pelo WhatsApp para respostas rápidas.</p>
                    <a href="<?php echo whatsapp_link($whatsapp, 'Olá, estou com uma urgência jurídica e preciso falar com o advogado de plantão.'); ?>" target="_blank" class="btn btn-secondary text-uppercase py-2 px-4 font-serif btn-sm d-inline-flex align-items-center gap-2">
                        <i class="fa-brands fa-whatsapp fs-5"></i>
                        <span>WhatsApp Plantão</span>
                    </a>
                </div>
            </div>
            
            <!-- Right Column: Contact Form -->
            <div class="col-lg-7 col-md-12">
                <div class="bg-white p-4 p-md-5 rounded shadow-sm">
                    <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Mensagem</span>
                    <h2 class="h3 text-primary mb-4 font-serif">Agende uma Consulta Virtual</h2>
                    
                    <form action="" method="POST" class="row g-3">
                        <!-- Name Field -->
                        <div class="col-md-6">
                            <label for="form_nome" class="form-label small fw-semibold text-dark">Nome Completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control py-2.5 shadow-none border-light-subtle bg-light" id="form_nome" name="nome" placeholder="Seu nome" required>
                        </div>
                        
                        <!-- Phone Field -->
                        <div class="col-md-6">
                            <label for="form_telefone" class="form-label small fw-semibold text-dark">Celular / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control py-2.5 shadow-none border-light-subtle bg-light" id="form_telefone" name="telefone" placeholder="(00) 00000-0000" required>
                        </div>
                        
                        <!-- Email Field -->
                        <div class="col-md-12">
                            <label for="form_email" class="form-label small fw-semibold text-dark">E-mail de Contato <span class="text-danger">*</span></label>
                            <input type="email" class="form-control py-2.5 shadow-none border-light-subtle bg-light" id="form_email" name="email" placeholder="seuemail@dominio.com" required>
                        </div>
                        
                        <!-- Area of Interest -->
                        <div class="col-md-12">
                            <label for="form_area" class="form-label small fw-semibold text-dark">Área de Interesse / Especialidade <span class="text-danger">*</span></label>
                            <select class="form-select py-2.5 shadow-none border-light-subtle bg-light" id="form_area" name="area_interesse" required>
                                <option value="" disabled selected>Selecione a área de direito...</option>
                                <?php foreach($areas_atuacao as $key => $area): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $area['titulo']; ?></option>
                                <?php endforeach; ?>
                                <option value="outros">Outros Assuntos / Parcerias</option>
                            </select>
                        </div>
                        
                        <!-- Message Field -->
                        <div class="col-md-12">
                            <label for="form_mensagem" class="form-label small fw-semibold text-dark">Mensagem / Resumo do Caso <span class="text-danger">*</span></label>
                            <textarea class="form-control shadow-none border-light-subtle bg-light" id="form_mensagem" name="mensagem" rows="5" placeholder="Descreva brevemente o seu caso ou sua dúvida para analisarmos antes da consulta." required></textarea>
                        </div>
                        
                        <!-- Consent Checkbox -->
                        <div class="col-md-12 my-3">
                            <div class="form-check text-start">
                                <input class="form-check-input" type="checkbox" value="" id="form_privacidade" required checked>
                                <label class="form-check-label text-muted small" for="form_privacidade" style="line-height: 1.4;">
                                    Autorizo o tratamento dos meus dados para fins de agendamento de consultas jurídicas, em conformidade com as diretrizes da LGPD (Lei Geral de Proteção de Dados).
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary text-uppercase font-serif py-3 px-5 w-100 shadow d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Enviar Solicitação</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Location Map Container -->
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Visite Nosso Escritório</span>
            <h2 class="h1 text-primary">Localização Estratégica</h2>
            <div class="d-inline-block bg-secondary my-2" style="width: 60px; height: 3px;"></div>
        </div>
        
        <!-- Interactive Google Map Frame -->
        <div class="shadow-sm border rounded overflow-hidden">
            <?php echo $mapa_iframe; ?>
        </div>
    </div>
</section>

<?php
include('footer.php');
?>
