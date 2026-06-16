<?php 
include_once('dados.php'); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $descricao_pagina; ?>">
    <meta name="keywords" content="<?php echo $keywords_pagina; ?>">
    <title><?php echo $titulo_pagina; ?> | <?php echo $escritorio; ?></title>

    <!-- SEO GERAL -->
    <meta property="og:title" content="<?php echo $titulo_pagina; ?> | <?php echo $escritorio; ?>">
    <meta property="og:description" content="<?php echo $descricao_pagina; ?>">
    <meta property="og:image" content="<?php echo base_url($imagem_pagina); ?>">
    <meta property="og:url" content="<?php echo base_url(); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo $escritorio; ?>">
    <meta property="og:locale" content="pt_BR">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $titulo_pagina; ?>">
    <meta name="twitter:description" content="<?php echo $descricao_pagina; ?>">
    <meta name="twitter:image" content="<?php echo base_url($imagem_pagina); ?>">
    
    <!-- Favicon -->
    <link rel="icon" href="<?php echo base_url('assets/images/icone.png'); ?>" type="image/png">

    <!-- Google Fonts: Playfair Display (Serif) & Inter (Sans-Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Custom Compiled CSS (Bootstrap 5 + Custom Variables) -->
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
    
    <!-- Top Contact Bar -->
    <div class="top-bar bg-dark-navy text-white py-2 d-none d-md-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex gap-4">
                        <span class="d-flex align-items-center gap-2 small">
                            <i class="fa-solid fa-phone text-gold"></i>
                            <a href="<?php echo phone_link($telefone); ?>"><?php echo $telefone; ?></a>
                        </span>
                        <span class="d-flex align-items-center gap-2 small">
                            <i class="fa-solid fa-envelope text-gold"></i>
                            <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex gap-3 justify-content-end">
                        <a href="<?php echo $facebook; ?>" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="<?php echo $instagram; ?>" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="<?php echo $linkedin; ?>" target="_blank" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="<?php echo $twitter; ?>" target="_blank" title="X (Twitter)"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Bar -->
    <?php include('nav.php'); ?>