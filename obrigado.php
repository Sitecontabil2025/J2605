<?php
$titulo_pagina = "Mensagem Recebida - Obrigado";
$descricao_pagina = "Sua mensagem foi recebida com sucesso pela nossa equipe de advogados.";
$keywords_pagina = "obrigado, contato, recebido, sucesso";
$imagem_pagina = "assets/images/imagem-principal.jpg";

include('header.php');
?>

<!-- Thank You Banner / Message Section -->
<section class="py-5 bg-light min-vh-75 d-flex align-items-center">
    <div class="container py-5 text-center">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="bg-white p-5 rounded-4 shadow-sm border border-light-subtle">
                    <!-- Icon Badge -->
                    <div class="d-inline-flex bg-success-subtle p-4 rounded-circle mb-4 text-success animate__animated animate__zoomIn">
                        <i class="fa-solid fa-circle-check display-3"></i>
                    </div>
                    
                    <!-- Main Thank You Text -->
                    <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Solicitação Recebida</span>
                    <h1 class="display-5 fw-bold text-primary font-serif mb-3">Obrigado pelo seu Contato!</h1>
                    <div class="d-inline-block bg-secondary mb-4" style="width: 60px; height: 3px;"></div>
                    
                    <p class="text-muted mb-4 fs-5" style="line-height: 1.7;">
                        Sua mensagem foi transmitida com sucesso aos nossos advogados especialistas. Analisaremos as informações enviadas e entraremos em contato por e-mail ou WhatsApp em menos de <strong>24 horas úteis</strong>.
                    </p>
                    
                    <div class="bg-light p-3.5 rounded-3 border-start border-secondary border-4 text-start mb-4">
                        <h4 class="h6 text-primary mb-1 fw-bold"><i class="fa-solid fa-bell me-2 text-gold"></i>Próximos Passos:</h4>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Nossa equipe jurídica analisará os detalhes do seu caso.</li>
                            <li>Entraremos em contato para agendar uma videoconferência ou reunião presencial.</li>
                            <li>Se houver documentos urgentes, por favor, tenha-os em mãos.</li>
                        </ul>
                    </div>
                    
                    <!-- Navigation Buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="<?php echo base_url(); ?>" class="btn btn-primary text-uppercase font-serif py-3 px-4 d-flex align-items-center justify-content-center gap-2 shadow">
                            <i class="fa-solid fa-house"></i>
                            <span>Voltar para o Início</span>
                        </a>
                        <a href="<?php echo whatsapp_link($whatsapp, 'Olá, acabei de enviar uma mensagem pelo formulário do site e gostaria de agilizar o meu atendimento.'); ?>" target="_blank" class="btn btn-outline-success text-uppercase font-serif py-3 px-4 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>Falar no WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include('footer.php');
?>
