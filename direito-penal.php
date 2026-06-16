<?php
include_once('dados.php');

$id_area = 'direito-penal';
$area = $areas_atuacao[$id_area];

$titulo_pagina = "Direito Penal - Especialistas em Advocacia";
$descricao_pagina = "Representação e defesa criminal altamente especializada e estratégica. Acompanhamento de inquéritos, processos e tribunais.";
$keywords_pagina = "direito, direito penal, criminal, inquerito, defesa, stj, stf, compliance, advocacia";
$imagem_pagina = "assets/images/direito-penal.jpg";

include('header.php');

$servicos = [
    "Acompanhamento Especializado de Inquéritos Policiais e Investigações Criminais",
    "Defesa Criminal Estratégica em Ações Penais e Processos Judiciais de Todas as Fases",
    "Interposição de Recursos, Impetração de Habeas Corpus e Atuação nos Tribunais Superiores (STJ e STF)",
    "Defesa em Crimes de Trânsito, Crimes Contra a Honra, Ambientais e Crimes Cibernéticos",
    "Assessoria e Compliance em Direito Penal Econômico e Empresarial"
];
?>

<!-- Page Header Banner -->
<section class="hero-section" style="background-image: url('<?php echo base_url('assets/images/direito-penal.jpg'); ?>'); padding: 80px 0;">
    <div class="container text-center py-4">
        <span class="badge bg-secondary text-uppercase mb-2 px-3 py-2 text-dark fw-bold font-serif">Área de Atuação</span>
        <h1 class="display-4 fw-bold text-white font-serif mb-0">Direito Penal</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url(''); ?>" class="text-white-50 text-decoration-none">Início</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('areas-de-atuacao'); ?>" class="text-white-50 text-decoration-none">Áreas de Atuação</a></li>
                <li class="breadcrumb-item text-gold active" aria-current="page">Direito Penal</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Detail Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row g-5">
            <!-- Left Column: Detailed Content -->
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded shadow-sm">
                    <!-- Image -->
                    <div class="img-hover-container mb-4 shadow-sm rounded">
                        <img src="<?php echo base_url('assets/images/direito-penal.jpg'); ?>" alt="Direito Penal" class="img-fluid w-100 rounded" style="max-height: 400px; object-fit: cover;">
                    </div>
                    
                    <!-- Content -->
                    <h2 class="h2 text-primary font-serif mb-4">Sobre o Direito Penal</h2>
                    <p class="text-muted mb-4" style="line-height: 1.8; font-size: 1.05rem;">
                        Oferecemos representação e defesa criminal altamente especializada e estratégica, pautada pela estrita observância das garantias constitucionais. Atuamos em todas as fases do processo penal, desde o acompanhamento de inquéritos policiais, investigações ministeriais até sustentações orais nos tribunais superiores (STJ e STF). Nossa atuação compreende a defesa em crimes de trânsito, crimes contra a honra, crimes cibernéticos, bem como no âmbito do Direito Penal Econômico (crimes tributários, lavagem de dinheiro e crimes ambientais).
                    </p>
                    
                    <h3 class="h4 text-primary font-serif mt-5 mb-4">Frentes Principais de Atuação</h3>
                    <p class="text-muted mb-4">
                        Nossa assessoria atua de forma customizada e ágil em demandas específicas relacionadas a esta área, tais como:
                    </p>
                    
                    <!-- Sub-services checklist -->
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-5">
                        <?php foreach($servicos as $servico): ?>
                            <li class="d-flex align-items-start gap-3">
                                <div class="bg-light p-1.5 rounded-circle text-gold mt-1">
                                    <i class="fa-solid fa-check fs-6" style="width: 16px; height: 16px; text-align: center; line-height: 16px;"></i>
                                </div>
                                <span class="fw-medium text-dark"><?php echo $servico; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <div class="bg-light p-4 rounded-3 border-start border-secondary border-4">
                        <h4 class="h5 text-primary mb-2">Comprometimento com seu Resultado</h4>
                        <p class="small text-muted mb-0" style="line-height: 1.6;">
                            Cada caso em nosso escritório passa por uma minuciosa análise colegiada de especialistas para traçarmos a melhor tese jurídica, visando o êxito contencioso ou a economia financeira preventiva da operação.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Sidebar -->
            <div class="col-lg-4">
                <!-- Navigation menu of Other Areas -->
                <div class="bg-white p-4 rounded shadow-sm mb-4">
                    <h4 class="h5 text-primary font-serif mb-3 pb-2 border-bottom border-light">Outras Áreas</h4>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <?php foreach($areas_atuacao as $key => $atuacao): ?>
                            <li>
                                <a href="<?php echo base_url($key); ?>" class="d-flex align-items-center justify-content-between p-2 rounded text-decoration-none transition <?php echo ($key == $id_area) ? 'bg-navy text-white fw-bold' : 'text-dark bg-light hover-bg'; ?>">
                                    <span><i class="fa-solid <?php echo $atuacao['icone']; ?> me-2 <?php echo ($key == $id_area) ? 'text-gold' : 'text-primary'; ?>"></i><?php echo $atuacao['titulo']; ?></span>
                                    <i class="fa-solid fa-chevron-right small"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Contact card for this Area -->
                <div class="bg-navy text-white p-4 rounded shadow-sm text-center position-relative overflow-hidden">
                    <i class="fa-solid <?php echo $area['icone']; ?> text-gold mb-3 display-4"></i>
                    <h4 class="h4 font-serif mb-3">Falar com Especialista</h4>
                    <p class="small text-white-50 mb-4" style="line-height: 1.6;">
                        Tire suas dúvidas ou agende uma reunião confidencial sobre <strong>Direito Penal</strong> diretamente com nossa equipe técnica.
                    </p>
                    <div class="d-flex flex-column gap-2">
                        <a href="<?php echo whatsapp_link($whatsapp, 'Olá, gostaria de falar com um advogado especialista em Direito Penal'); ?>" target="_blank" class="btn btn-secondary text-uppercase py-2.5 font-serif d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-brands fa-whatsapp fs-5"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="<?php echo base_url('contato'); ?>" class="btn btn-outline-light text-uppercase py-2.5 font-serif">
                            <span>Formulário</span>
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
