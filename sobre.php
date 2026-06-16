<?php
$titulo_pagina = "Sobre Nós - Nossa História e Valores";
$descricao_pagina = "Conheça a história, os sócios e os valores que movem o escritório Antigravidade Advogados Associados. Ética, transparência e alta performance jurídica.";
$keywords_pagina = "sobre nós, história, valores, missão, escritório advocacia, sócios advogados";
$imagem_pagina = "assets/images/imagem-principal.jpg";

include('header.php');
?>

<!-- Page Header Banner -->
<section class="hero-section" style="background-image: url('<?php echo base_url('assets/images/imagem-principal.jpg'); ?>'); padding: 80px 0;">
    <div class="container text-center py-4">
        <span class="badge bg-secondary text-uppercase mb-2 px-3 py-2 text-dark fw-bold font-serif">Nossa Trajetória</span>
        <h1 class="display-4 fw-bold text-white font-serif mb-0">Sobre Nós</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url(''); ?>" class="text-white-50 text-decoration-none">Início</a></li>
                <li class="breadcrumb-item text-gold active" aria-current="page">Sobre Nós</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Detailed Bio Section -->
<section class="py-5">
    <div class="container py-4">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="img-hover-container shadow-lg rounded-3">
                    <img src="<?php echo base_url('assets/images/imagem-principal.jpg'); ?>" alt="Nosso Escritório" class="img-fluid w-100" style="max-height: 480px; object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Fundação e Legado</span>
                <h2 class="h1 text-primary mb-4">Construindo Caminhos Seguros para a Justiça</h2>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    Fundado com o propósito de oferecer uma advocacia diferenciada, moderna e com foco no atendimento de alta performance, o <strong><?php echo $escritorio; ?></strong> se estabeleceu como referência em assessoria jurídica especializada e estratégica.
                </p>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    Nossa equipe é formada por especialistas altamente capacitados nas áreas de Direito Civil, Empresarial, de Família, Penal e Trabalhista. Atuamos de forma integrada, o que nos permite oferecer soluções completas e interdisciplinares para cada caso, seja ele uma questão corporativa de alta complexidade ou uma demanda de cunho familiar.
                </p>
                <div class="p-4 bg-light border-start border-secondary border-4 rounded-end">
                    <p class="font-serif italic mb-0 text-dark fw-semibold" style="font-size: 1.05rem;">
                        "Nossa missão é exercer a advocacia com dedicação irrestrita, integridade e inovação tecnológica, proporcionando segurança aos nossos clientes e gerando resultados sustentáveis para suas vidas e negócios."
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision & Values Section -->
<section class="py-5 bg-light border-top border-bottom">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 p-4 shadow-sm text-center bg-white transition hover-translate">
                    <div class="bg-navy p-3 rounded-circle text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-bullseye fs-3 text-gold"></i>
                    </div>
                    <h3 class="h4 text-primary mb-3">Missão</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Entregar soluções jurídicas inovadoras, personalizadas e de alto impacto prático. Promover a pacificação social e a viabilização de negócios corporativos robustos, sempre pautados pela ética e pelo máximo zelo técnico.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 p-4 shadow-sm text-center bg-white transition hover-translate">
                    <div class="bg-navy p-3 rounded-circle text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-eye fs-3 text-gold"></i>
                    </div>
                    <h3 class="h4 text-primary mb-3">Visão</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Ser reconhecido como um escritório de advocacia referência nacional em integridade corporativa, satisfação dos clientes e inteligência estratégica, mantendo nossa estrutura moderna e atendimento sob medida.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 p-4 shadow-sm text-center bg-white transition hover-translate">
                    <div class="bg-navy p-3 rounded-circle text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-handshake-angle fs-3 text-gold"></i>
                    </div>
                    <h3 class="h4 text-primary mb-3">Valores</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Nossos pilares indestrutíveis são a ética profissional irrepreensível, a transparência e lealdade absolutas ao cliente, a busca obstinada pela excelência técnica, a responsabilidade socioambiental e o espírito inovador.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Principles Section -->
<section class="py-5">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Diferenciais</span>
            <h2 class="h1 text-primary">Nossos Princípios Fundamentais</h2>
            <div class="d-inline-block bg-secondary my-2" style="width: 60px; height: 3px;"></div>
        </div>

        <div class="row g-4 text-center">
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 border border-light shadow-sm rounded bg-white h-100 transition hover-translate">
                    <i class="fa-solid fa-scale-balanced text-gold fs-1 mb-3"></i>
                    <h4 class="h5 text-primary fw-bold mb-2">Justiça Íntegra</h4>
                    <p class="small text-muted mb-0">Trabalhamos estritamente dentro da lei, zelando pelo bom nome de nossos clientes e do escritório.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 border border-light shadow-sm rounded bg-white h-100 transition hover-translate">
                    <i class="fa-solid fa-shield-halved text-gold fs-1 mb-3"></i>
                    <h4 class="h5 text-primary fw-bold mb-2">Sigilo Absoluto</h4>
                    <p class="small text-muted mb-0">Garantia total de sigilo de dados e informações compartilhadas no curso de cada assessoria jurídica.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 border border-light shadow-sm rounded bg-white h-100 transition hover-translate">
                    <i class="fa-solid fa-laptop-code text-gold fs-1 mb-3"></i>
                    <h4 class="h5 text-primary fw-bold mb-2">Tecnologia Aplicada</h4>
                    <p class="small text-muted mb-0">Uso de softwares jurídicos modernos e inteligência analítica para acelerar a resolução dos processos.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 border border-light shadow-sm rounded bg-white h-100 transition hover-translate">
                    <i class="fa-solid fa-user-check text-gold fs-1 mb-3"></i>
                    <h4 class="h5 text-primary fw-bold mb-2">Foco no Cliente</h4>
                    <p class="small text-muted mb-0">Estudo individualizado e relatórios recorrentes sobre o andamento de cada processo jurídico em curso.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Simple CTA banner -->
<section class="py-5 bg-navy text-white text-center">
    <div class="container">
        <h3 class="h2 font-serif mb-3">Pronto para dar o próximo passo com segurança jurídica?</h3>
        <p class="text-white-50 col-md-8 mx-auto mb-4">Entre em contato agora mesmo com nossos especialistas para agendarmos uma consulta presencial ou virtual.</p>
        <a href="<?php echo base_url('contato'); ?>" class="btn btn-secondary text-uppercase font-serif py-3 px-5">Agendar Reunião</a>
    </div>
</section>

<?php
include('footer.php');
?>
