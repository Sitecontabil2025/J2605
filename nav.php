<?php
$pagina_atual = current_page();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm py-3">
    <div class="container">
        <!-- Brand/Logo -->
        <a class="navbar-brand" href="<?php echo base_url(''); ?>">
            <img src="<?php echo base_url('assets/images/logo.png'); ?>" alt="<?php echo $escritorio; ?>" height="70" class="d-inline-block align-top">
        </a>

        <!-- Toggler for Mobile -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-1 gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($pagina_atual == '') ? 'active' : ''; ?>" href="<?php echo base_url(''); ?>">
                        <i class="fa-solid fa-house d-lg-none me-2"></i>Início
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($pagina_atual == 'sobre') ? 'active' : ''; ?>" href="<?php echo base_url('sobre'); ?>">
                        <i class="fa-solid fa-building-columns d-lg-none me-2"></i>Sobre Nós
                    </a>
                </li>
                <!-- Dropdown for Areas of Expertise -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo ($pagina_atual == 'ares-de-atuacao' || $pagina_atual == 'areas-de-atuacao' || in_array($pagina_atual, ['direito-civil', 'direito-empresarial', 'direito-familiar', 'direito-penal', 'direito-trabalhista'])) ? 'active' : ''; ?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-scale-balanced d-lg-none me-2"></i>Áreas de Atuação
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark border-0 shadow bg-navy py-2" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item py-2" href="<?php echo base_url('ares-de-atuacao'); ?>"><strong class="text-gold">Ver Todas as Áreas</strong></a></li>
                        <li><hr class="dropdown-divider border-secondary opacity-25"></li>
                        <?php foreach($areas_atuacao as $key => $item_area): ?>
                            <li>
                                <a class="dropdown-item py-2" href="<?php echo base_url($key); ?>">
                                    <i class="fa-solid <?php echo $item_area['icone']; ?> text-gold me-2" style="width: 20px;"></i><?php echo $item_area['titulo']; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($pagina_atual == 'contato') ? 'active' : ''; ?>" href="<?php echo base_url('contato'); ?>">
                        <i class="fa-solid fa-envelope d-lg-none me-2"></i>Contato
                    </a>
                </li>
            </ul>
            <div class="ms-lg-4 mt-3 mt-lg-0">
                <a href="<?php echo whatsapp_link($whatsapp, 'Olá, gostaria de agendar uma consulta jurídica.'); ?>" target="_blank" class="btn btn-secondary btn-sm px-3 py-2 text-uppercase font-serif d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-brands fa-whatsapp fs-5"></i>
                    <span>Consulta Online</span>
                </a>
            </div>
        </div>
    </div>
</nav>
