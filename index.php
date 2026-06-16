<?php
// Elegant internal router to support friendly URLs on all server environments
$route = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$scriptDir = trim(str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']), '/');
if ($scriptDir && strpos($route, $scriptDir) === 0) {
    $route = trim(substr($route, strlen($scriptDir)), '/');
}

if (!empty($route)) {
    if ($route === 'sobre') {
        include 'sobre.php';
        exit;
    } elseif ($route === 'contato') {
        include 'contato.php';
        exit;
    } elseif ($route === 'areas-de-atuacao') {
        include 'areas-de-atuacao.php';
        exit;
    } elseif ($route === 'obrigado') {
        include 'obrigado.php';
        exit;
    } elseif ($route === 'direito-civil') {
        include 'direito-civil.php';
        exit;
    } elseif ($route === 'direito-empresarial') {
        include 'direito-empresarial.php';
        exit;
    } elseif ($route === 'direito-familiar') {
        include 'direito-familiar.php';
        exit;
    } elseif ($route === 'direito-penal') {
        include 'direito-penal.php';
        exit;
    } elseif ($route === 'direito-trabalhista') {
        include 'direito-trabalhista.php';
        exit;
    } elseif ($route === 'politica-de-cookies') {
        include 'politica-de-cookies.php';
        exit;
    }
}

$titulo_pagina = "Assessoria Jurídica com foco no resultado!";
$descricao_pagina = "Atuamos no mercado auxiliando pessoas e empresas nas suas questões jurídicas. Especialistas em Direito Civil, Empresarial, de Família, Penal e Trabalhista.";
$keywords_pagina = "jurídico, escritório, serviços, direito civil, direito familiar, direito empresarial, direito penal, direito trabalhista";
$imagem_pagina = "assets/images/imagem-principal.jpg";

include('header.php');
?>

<!-- Hero / Main Banner Section -->
<section class="hero-section d-flex align-items-center" style="background-image: url('<?php echo base_url('assets/images/imagem-principal.jpg'); ?>'); min-height: 550px;">
    <div class="container py-5">
        <span class="badge bg-secondary text-uppercase mb-3 px-3 py-2 text-dark fw-bold font-serif" style="font-size: 0.8rem; letter-spacing: 1px;">Soluções Jurídicas</span>
        <h1 class="display-4 fw-bold mb-3 text-white" style="line-height: 1.2;">
            Advocacia de Alta Performance com <span class="text-gold">Foco em Resultados</span>
        </h1>
        <p class="lead mb-4 text-white-50" style="font-size: 1.15rem;">
            Oferecemos assessoria jurídica de excelência, pautada pela ética, agilidade e inovação. Protegemos os seus direitos e impulsionamos a segurança jurídica do seu negócio.
        </p>
        <div class="d-flex flex-wrap gap-3">
            <a href="<?php echo base_url('contato'); ?>" class="btn btn-secondary text-uppercase py-3 px-4 font-serif">
                <i class="fa-solid fa-calendar-check me-2"></i>Agendar Consulta
            </a>
            <a href="#atuacao" class="btn btn-outline-light text-uppercase py-3 px-4 font-serif transition" style="border-width: 2px;">
                <i class="fa-solid fa-scale-balanced me-2"></i>Nossa Atuação
            </a>
        </div>
    </div>
</section>

<!-- Stats / Institutional Intro Section -->
<section class="py-5 bg-light">
    <div class="container py-3">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Quem Somos</span>
                <h2 class="h1 mb-4 text-primary">Comprometimento com a Justiça e a Solidez das suas Relações</h2>
                <p class="mb-4 text-muted" style="line-height: 1.7;">
                    No <strong><?php echo $escritorio; ?></strong>, acreditamos que a advocacia deve ser proativa, estratégica e próxima do cliente. Buscamos compreender profundamente as dores e objetivos de cada parceiro para entregar defesas robustas e planejamentos preventivos eficientes.
                </p>
                <div class="row gy-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-gold fs-4"></i>
                            <span class="fw-semibold">Atendimento Humanizado</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-gold fs-4"></i>
                            <span class="fw-semibold">Estratégias Sob Medida</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-gold fs-4"></i>
                            <span class="fw-semibold">Transparência Integral</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-gold fs-4"></i>
                            <span class="fw-semibold">Soluções Preventivas</span>
                        </div>
                    </div>
                </div>
                <a href="<?php echo base_url('sobre.php'); ?>" class="btn btn-primary text-uppercase font-serif py-2.5 px-4">
                    Conhecer Nossa História
                </a>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="bg-white p-4 text-center rounded shadow-sm border-bottom border-secondary border-3 h-100 transition hover-translate">
                            <i class="fa-solid fa-briefcase text-primary fs-2 mb-3"></i>
                            <h3 class="display-6 fw-bold text-primary mb-1">15+</h3>
                            <p class="small text-muted mb-0">Anos de Atuação</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white p-4 text-center rounded shadow-sm border-bottom border-secondary border-3 h-100 transition hover-translate">
                            <i class="fa-solid fa-users text-primary fs-2 mb-3"></i>
                            <h3 class="display-6 fw-bold text-primary mb-1">2k+</h3>
                            <p class="small text-muted mb-0">Clientes Atendidos</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white p-4 text-center rounded shadow-sm border-bottom border-secondary border-3 h-100 transition hover-translate">
                            <i class="fa-solid fa-award text-primary fs-2 mb-3"></i>
                            <h3 class="display-6 fw-bold text-primary mb-1">98%</h3>
                            <p class="small text-muted mb-0">Casos de Sucesso</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white p-4 text-center rounded shadow-sm border-bottom border-secondary border-3 h-100 transition hover-translate">
                            <i class="fa-solid fa-gavel text-primary fs-2 mb-3"></i>
                            <h3 class="display-6 fw-bold text-primary mb-1">12</h3>
                            <p class="small text-muted mb-0">Advogados Especialistas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Practice Areas (Áreas de Atuação) Section -->
<section id="atuacao" class="py-5">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Especialidades</span>
            <h2 class="h1 text-primary">Nossas Áreas de Atuação</h2>
            <div class="d-inline-block bg-secondary my-2" style="width: 60px; height: 3px;"></div>
            <p class="text-muted col-md-8 mx-auto">
                Oferecemos soluções jurídicas de alta performance, preventivas e contenciosas, nas principais áreas do direito, protegendo seus direitos corporativos e familiares.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach($areas_atuacao as $key => $area): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-atuacao h-100 shadow-sm border-0 bg-white p-4 rounded-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-light p-3 rounded-circle text-primary">
                                <i class="fa-solid <?php echo $area['icone']; ?> fs-3" style="width: 32px; height: 32px; text-align: center; line-height: 32px;"></i>
                            </div>
                            <span class="text-gold fw-bold font-serif" style="font-size: 1.5rem;">0<?php echo array_search($key, array_keys($areas_atuacao)) + 1; ?></span>
                        </div>
                        <h3 class="h4 mb-3 fw-bold"><?php echo $area['titulo']; ?></h3>
                        <p class="text-muted small mb-4">
                            <?php echo $area['resumo']; ?>
                        </p>
                        <a href="<?php echo base_url($key); ?>" class="text-gold fw-semibold text-uppercase font-serif small mt-auto text-decoration-none d-inline-flex align-items-center gap-2">
                            <span>Ver Detalhes</span>
                            <i class="fa-solid fa-arrow-right transition"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?php echo base_url('ares-de-atuacao'); ?>" class="btn btn-primary text-uppercase font-serif py-3 px-5 shadow">
                Conhecer Todas as Especialidades
            </a>
        </div>
    </div>
</section>

<!-- Call To Action (CTA) Section -->
<section class="py-5 bg-navy text-white text-center position-relative overflow-hidden" style="background-image: linear-gradient(rgba(15, 36, 68, 0.95), rgba(7, 18, 34, 0.95));">
    <div class="container py-4 position-relative" style="z-index: 2;">
        <i class="fa-solid fa-scale-unbalanced-flip text-gold mb-3 display-4 fw-bolder"></i>
        <h2 class="display-5 fw-bold mb-3 font-serif">Precisa de Apoio Jurídico Imediato?</h2>
        <p class="lead text-white-50 col-md-8 mx-auto mb-4" style="font-size: 1.1rem;">
            Seja para uma demanda corporativa complexa, disputas trabalhistas ou planejamento patrimonial familiar, nossa equipe de advogados especialistas está pronta para orientar você.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?php echo whatsapp_link($whatsapp, 'Olá, gostaria de falar com um advogado.'); ?>" target="_blank" class="btn btn-secondary text-uppercase py-3 px-4 font-serif d-inline-flex align-items-center gap-2">
                <i class="fa-brands fa-whatsapp fs-4"></i>
                <span>Falar pelo WhatsApp</span>
            </a>
            <a href="<?php echo base_url('contato'); ?>" class="btn btn-outline-light text-uppercase py-3 px-4 font-serif">
                <i class="fa-solid fa-envelope me-2"></i>Fale Conosco
            </a>
        </div>
    </div>
</section>

<!-- Utilities (Utilitários) Section -->
<section class="py-5 bg-light border-top border-bottom">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Recursos</span>
            <h2 class="h1 text-primary">Serviços e Utilitários Jurídicos</h2>
            <div class="d-inline-block bg-secondary my-2" style="width: 60px; height: 3px;"></div>
            <p class="text-muted col-md-8 mx-auto">
                Consulte sumários consolidados, dicionários técnicos e jurisprudências de forma rápida e prática diretamente da nossa plataforma.
            </p>
        </div>
        
        <!-- Including utilities file dynamically -->
        <?php include('utilitarios.php'); ?>
    </div>
</section>

<!-- Latest News / Noticias Section -->
<section class="py-5">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Informativo</span>
            <h2 class="h1 text-primary">Notícias e Atualizações Jurídicas</h2>
            <div class="d-inline-block bg-secondary my-2" style="width: 60px; height: 3px;"></div>
            <p class="text-muted col-md-8 mx-auto">
                Mantenha-se informado sobre as últimas atualizações legislativas, súmulas de tribunais e artigos de opinião produzidos por nossos advogados.
            </p>
        </div>

        <div class="row g-4">
            <?php 
            $materias = get_materias();
            if (!empty($materias)):
                foreach($materias as $materia):
                    $data = date('d/m/Y', strtotime($materia->pubdate ?? 'now'));
                    ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0 rounded transition hover-translate">
                            <div class="card-body p-4 d-flex flex-column">
                                <span class="badge bg-secondary text-dark text-uppercase small mb-3 align-self-start font-serif py-1.5 px-2.5">Notícias</span>
                                <span class="text-muted small mb-2"><i class="fa-regular fa-calendar text-gold me-2"></i><?php echo $data; ?></span>
                                <h3 class="h5 fw-bold text-primary mb-3 font-serif" style="line-height: 1.4;"><?php echo $materia->title; ?></h3>
                                <p class="text-muted small mb-4"><?php echo $materia->description; ?></p>
                                <a href="<?php echo $materia->link ?? '#'; ?>" target="_blank" class="text-gold fw-semibold small mt-auto text-decoration-none d-inline-flex align-items-center gap-2">
                                    <span>Ler Matéria</span>
                                    <i class="fa-solid fa-arrow-right small"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback elegant cards in case the dynamic API fails or is slow -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 rounded transition">
                        <div class="img-hover-container">
                            <img src="<?php echo base_url('assets/images/direito-empresarial.jpg'); ?>" class="card-img-top" alt="Empresas" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="text-muted small mb-2"><i class="fa-regular fa-calendar text-gold me-2"></i><?php echo date('d/m/Y'); ?></span>
                            <h3 class="h5 fw-bold text-primary mb-3 font-serif" style="line-height: 1.4;">A Importância da Holding Familiar no Planejamento Sucessório</h3>
                            <p class="text-muted small mb-4">Entenda como a estruturação de holdings familiares protege o patrimônio contra litígios e reduz custos tributários de inventários.</p>
                            <a href="#" class="text-gold fw-semibold small mt-auto text-decoration-none d-inline-flex align-items-center gap-2">
                                <span>Ler Artigo</span>
                                <i class="fa-solid fa-arrow-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 rounded transition">
                        <div class="img-hover-container">
                            <img src="<?php echo base_url('assets/images/direito-trabalhista.jpg'); ?>" class="card-img-top" alt="Trabalho" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="text-muted small mb-2"><i class="fa-regular fa-calendar text-gold me-2"></i><?php echo date('d/m/Y', strtotime('-2 days')); ?></span>
                            <h3 class="h5 fw-bold text-primary mb-3 font-serif" style="line-height: 1.4;">Reformas Trabalhistas: Principais Cuidados para sua Empresa</h3>
                            <p class="text-muted small mb-4">Saiba quais são as principais decisões do STF sobre a legislação trabalhista e como evitar multas e passivos jurídicos na contratação de terceiros.</p>
                            <a href="#" class="text-gold fw-semibold small mt-auto text-decoration-none d-inline-flex align-items-center gap-2">
                                <span>Ler Artigo</span>
                                <i class="fa-solid fa-arrow-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 rounded transition">
                        <div class="img-hover-container">
                            <img src="<?php echo base_url('assets/images/direito-civil.jpg'); ?>" class="card-img-top" alt="Contratos" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="text-muted small mb-2"><i class="fa-regular fa-calendar text-gold me-2"></i><?php echo date('d/m/Y', strtotime('-5 days')); ?></span>
                            <h3 class="h5 fw-bold text-primary mb-3 font-serif" style="line-height: 1.4;">Cláusulas Abusivas em Contratos Imobiliários Comerciais</h3>
                            <p class="text-muted small mb-4">Aprenda a identificar armadilhas legais e a assegurar condições comerciais vantajosas e protegidas de rescisões injustificadas.</p>
                            <a href="#" class="text-gold fw-semibold small mt-auto text-decoration-none d-inline-flex align-items-center gap-2">
                                <span>Ler Artigo</span>
                                <i class="fa-solid fa-arrow-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
include('footer.php');
?>