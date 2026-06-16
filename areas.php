<?php
$titulo_pagina = "Áreas de Atuação - Nossas Especialidades Jurídicas";
$descricao_pagina = "Explore as áreas de atuação do escritório Antigravidade Advogados. Especialistas de alta performance em Direito Civil, Empresarial, de Família, Penal e Trabalhista.";
$keywords_pagina = "áreas de atuação, especialidades, direito civil, direito empresarial, direito familiar, direito penal, direito trabalhista";
$imagem_pagina = "assets/images/imagem-principal.jpg";

include('header.php');
?>

<!-- Page Header Banner -->
<section class="hero-section" style="background-image: url('<?php echo base_url('assets/images/imagem-principal.jpg'); ?>'); padding: 80px 0;">
    <div class="container text-center py-4">
        <span class="badge bg-secondary text-uppercase mb-2 px-3 py-2 text-dark fw-bold font-serif">Nossa Expertise</span>
        <h1 class="display-4 fw-bold text-white font-serif mb-0">Áreas de Atuação</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url(''); ?>" class="text-white-50 text-decoration-none">Início</a></li>
                <li class="breadcrumb-item text-gold active" aria-current="page">Áreas de Atuação</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Practice Areas Listing -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Serviços Especializados</span>
            <h2 class="h1 text-primary">Como Podemos Ajudar Você e Sua Empresa</h2>
            <div class="d-inline-block bg-secondary my-2" style="width: 60px; height: 3px;"></div>
            <p class="text-muted col-md-8 mx-auto">
                Oferecemos soluções jurídicas focadas em resultados rápidos e sólidos. Conheça detalhadamente cada uma das nossas frentes de especialidade técnica.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach($areas_atuacao as $key => $area): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 rounded overflow-hidden bg-white d-flex flex-column transition hover-translate" style="border-bottom: 4px solid var(--bs-primary) !important;">
                        <!-- Image Container with Zoom -->
                        <div class="img-hover-container" style="height: 220px; position: relative;">
                            <img src="<?php echo base_url($area['imagem']); ?>" alt="<?php echo $area['titulo']; ?>" class="w-100 h-100" style="object-fit: cover;">
                            <div class="position-absolute top-0 start-0 bg-navy text-white p-3 rounded-bottom-end shadow-sm">
                                <i class="fa-solid <?php echo $area['icone']; ?> fs-4" style="width: 32px; height: 32px; text-align: center; line-height: 32px;"></i>
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <h3 class="h4 text-primary fw-bold mb-3 font-serif"><?php echo $area['titulo']; ?></h3>
                            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
                                <?php echo $area['resumo']; ?>
                            </p>
                            <div class="mt-auto pt-3 border-top border-light d-flex justify-content-between align-items-center">
                                <a href="<?php echo base_url('area/' . $key); ?>" class="btn btn-primary btn-sm text-uppercase font-serif py-2 px-3 small">
                                    Saber Mais <i class="fa-solid fa-arrow-right ms-2 small"></i>
                                </a>
                                <a href="<?php echo whatsapp_link($whatsapp, 'Olá, gostaria de agendar uma consulta sobre ' . $area['titulo']); ?>" target="_blank" class="text-success" title="Consulta via WhatsApp">
                                    <i class="fa-brands fa-whatsapp fs-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us / Values banner -->
<section class="py-5 bg-navy text-white text-center">
    <div class="container py-3">
        <h3 class="h2 font-serif mb-4">Procura por uma consultoria preventiva ou defesas eficientes?</h3>
        <p class="text-white-50 col-md-8 mx-auto mb-4">Contamos com advogados especialistas prontos para analisar e desenvolver pareceres técnicos precisos sobre a sua situação particular.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="<?php echo base_url('contato'); ?>" class="btn btn-secondary text-uppercase py-3 px-4 font-serif">Agendar Avaliação Inicial</a>
        </div>
    </div>
</section>

<?php
include('footer.php');
?>
