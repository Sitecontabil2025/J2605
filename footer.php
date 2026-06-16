    <footer class="bg-dark-navy text-white pt-5 pb-3 mt-auto">
        <div class="container">
            <div class="row gy-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-3">
                        <img src="<?php echo base_url('assets/images/logo.png'); ?>" alt="<?php echo $escritorio; ?>" height="70">
                    </div>
                    <p class="small text-white-50 mb-4">
                        <?php echo $descricao; ?>
                    </p>
                    <div class="d-flex gap-3">
                        <a href="<?php echo $facebook; ?>" target="_blank" class="text-white bg-navy p-2 rounded-circle d-flex align-items-center justify-content-center transition" style="width: 36px; height: 36px;" title="Facebook"><i class="fa-brands fa-facebook-f fs-6"></i></a>
                        <a href="<?php echo $instagram; ?>" target="_blank" class="text-white bg-navy p-2 rounded-circle d-flex align-items-center justify-content-center transition" style="width: 36px; height: 36px;" title="Instagram"><i class="fa-brands fa-instagram fs-6"></i></a>
                        <a href="<?php echo $linkedin; ?>" target="_blank" class="text-white bg-navy p-2 rounded-circle d-flex align-items-center justify-content-center transition" style="width: 36px; height: 36px;" title="LinkedIn"><i class="fa-brands fa-linkedin-in fs-6"></i></a>
                        <a href="<?php echo $twitter; ?>" target="_blank" class="text-white bg-navy p-2 rounded-circle d-flex align-items-center justify-content-center transition" style="width: 36px; height: 36px;" title="X (Twitter)"><i class="fa-brands fa-x-twitter fs-6"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="text-uppercase font-serif text-gold mb-3 small fw-bold">Links Rápidos</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="<?php echo base_url(''); ?>"><i class="fa-solid fa-chevron-right text-gold me-2 small"></i>Início</a></li>
                        <li><a href="<?php echo base_url('sobre'); ?>"><i class="fa-solid fa-chevron-right text-gold me-2 small"></i>Sobre Nós</a></li>
                        <li><a href="<?php echo base_url('ares-de-atuacao'); ?>"><i class="fa-solid fa-chevron-right text-gold me-2 small"></i>Áreas de Atuação</a></li>
                        <li><a href="<?php echo base_url('contato'); ?>"><i class="fa-solid fa-chevron-right text-gold me-2 small"></i>Contato</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase font-serif text-gold mb-3 small fw-bold">Nossa Atuação</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <?php foreach($areas_atuacao as $key => $item_area): ?>
                            <li>
                                <a href="<?php echo base_url($key); ?>">
                                    <i class="fa-solid fa-chevron-right text-gold me-2 small"></i><?php echo $item_area['titulo']; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase font-serif text-gold mb-3 small fw-bold">Fale Conosco</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-3 small text-white-50">
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-location-dot text-gold mt-1"></i>
                            <span><?php echo $endereco; ?><br><?php echo $bairro; ?> - <?php echo $cidade; ?><br><?php echo $cep; ?></span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-phone text-gold"></i>
                            <a href="<?php echo phone_link($telefone); ?>" class="text-white-50 p-0"><?php echo $telefone; ?></a>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-envelope text-gold"></i>
                            <a href="mailto:<?php echo $email; ?>" class="text-white-50 p-0"><?php echo $email; ?></a>
                        </li>
                    </ul>
                    <a href="<?php echo $mapa_link; ?>" target="_blank" class="btn btn-outline-secondary btn-sm text-uppercase font-serif d-inline-flex align-items-center gap-2 py-2 px-3">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Como Chegar</span>
                    </a>
                </div>
            </div>

            <hr class="border-secondary opacity-25 my-4">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <p class="small text-white-50 mb-0">
                        &copy; <?php echo ano_copy(2026); ?> <?php echo $escritorio; ?>. Todos os direitos reservados. &middot; <a href="<?php echo base_url('politica-de-cookies'); ?>" class="text-white-50 text-decoration-none hover-gold">Política de Cookies</a>
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="small text-white-50 mb-0">
                        Desenvolvido por <a href="https://jurisite.com.br/modelos" target="_blank" class="text-gold fw-semibold">Jurisite</a>.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <div id="lgpd-cookie-banner" class="cookie-banner p-4 shadow-lg rounded-3 border border-secondary" style="display: none; position: fixed; bottom: 20px; right: 20px; max-width: 440px; background: rgba(15, 36, 68, 0.95); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); z-index: 1050; color: #fff;">
        <div class="d-flex align-items-start gap-3">
            <div class="text-gold mt-1">
                <i class="fa-solid fa-cookie-bite fs-3"></i>
            </div>
            <div>
                <h5 class="h6 font-serif fw-bold text-gold mb-2">Aviso de Cookies (LGPD)</h5>
                <p class="small text-white-50 mb-3" style="line-height: 1.5; font-size: 0.85rem;">
                    Utilizamos cookies essenciais e tecnologias semelhantes para fornecer uma experiência personalizada e segura de acordo com a nossa <a href="<?php echo base_url('politica-de-cookies'); ?>" class="text-gold text-decoration-underline fw-semibold">Política de Cookies</a> e a Lei Geral de Proteção de Dados (LGPD).
                </p>
                <div class="d-flex gap-2 justify-content-end">
                    <button id="btn-rejeitar-cookie" class="btn btn-outline-light btn-sm text-uppercase font-serif py-1.5 px-3" style="font-size: 0.72rem;">Rejeitar</button>
                    <button id="btn-aceitar-cookie" class="btn btn-secondary btn-sm text-uppercase font-serif py-1.5 px-3 text-dark fw-bold" style="font-size: 0.72rem;">Aceitar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var banner = document.getElementById("lgpd-cookie-banner");
            var btnAceitar = document.getElementById("btn-aceitar-cookie");
            var btnRejeitar = document.getElementById("btn-rejeitar-cookie");

            if (!localStorage.getItem("lgpd_consent")) {
                banner.style.display = "block";
            }

            btnAceitar.addEventListener("click", function() {
                localStorage.setItem("lgpd_consent", "aceito");
                banner.style.transition = "opacity 0.4s ease, transform 0.4s ease";
                banner.style.opacity = "0";
                banner.style.transform = "translateY(20px)";
                setTimeout(function() {
                    banner.style.display = "none";
                }, 400);
            });

            btnRejeitar.addEventListener("click", function() {
                localStorage.setItem("lgpd_consent", "rejeitado");
                banner.style.transition = "opacity 0.4s ease, transform 0.4s ease";
                banner.style.opacity = "0";
                banner.style.transform = "translateY(20px)";
                setTimeout(function() {
                    banner.style.display = "none";
                }, 400);
            });
        });
    </script>

    <a href="<?php echo whatsapp_link($whatsapp, 'Olá, gostaria de falar com um advogado.'); ?>" class="float-whatsapp" target="_blank" title="Fale pelo WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
