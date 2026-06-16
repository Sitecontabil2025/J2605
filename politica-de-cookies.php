<?php
$titulo_pagina = "Política de Cookies - Transparência Jurídica";
$descricao_pagina = "Entenda como nosso escritório utiliza cookies e tecnologias semelhantes para garantir sua segurança e a melhor navegação sob as diretrizes da LGPD.";
$keywords_pagina = "cookies, política de cookies, lgpd, privacidade, proteção de dados, segurança, termos";
$imagem_pagina = "assets/images/imagem-principal.jpg";

include('header.php');
?>

<!-- Page Header Banner -->
<section class="hero-section" style="background-image: url('<?php echo base_url('assets/images/imagem-principal.jpg'); ?>'); padding: 80px 0;">
    <div class="container text-center py-4">
        <span class="badge bg-secondary text-uppercase mb-2 px-3 py-2 text-dark fw-bold font-serif">Conformidade e Ética</span>
        <h1 class="display-4 fw-bold text-white font-serif mb-0">Política de Cookies</h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url(''); ?>" class="text-white-50 text-decoration-none">Início</a></li>
                <li class="breadcrumb-item text-gold active" aria-current="page">Política de Cookies</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Content Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white p-4 p-md-5 rounded shadow-sm">
                    <span class="text-gold text-uppercase fw-bold small letter-spacing-1 font-serif d-block mb-2">Transparência e Conformidade</span>
                    <h2 class="h3 text-primary font-serif mb-4">Uso de Cookies e Proteção de Dados (LGPD)</h2>
                    <div class="d-inline-block bg-secondary mb-4" style="width: 60px; height: 3px;"></div>
                    
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        A presente **Política de Cookies** tem por objetivo fornecer informações claras e precisas sobre o funcionamento dos cookies utilizados no site do escritório **<?php echo $escritorio; ?>**, em total conformidade com a Lei Geral de Proteção de Dados Pessoais (LGPD - Lei nº 13.709/2018).
                    </p>

                    <h4 class="h5 text-primary fw-bold font-serif mt-5 mb-3">1. O que são Cookies?</h4>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Cookies são pequenos arquivos de texto enviados e armazenados no seu computador, smartphone ou qualquer outro dispositivo de navegação à internet ao visitar o nosso site. Eles servem para que o site possa registrar informações sobre a sua visita, preferências de idioma, cliques e personalizações de navegação, facilitando o seu próximo acesso e tornando o site mais útil para você.
                    </p>

                    <h4 class="h5 text-primary fw-bold font-serif mt-5 mb-3">2. Como e por que utilizamos Cookies?</h4>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Utilizamos cookies para melhorar o desempenho de nossas páginas, oferecer um atendimento mais personalizado e seguro aos nossos clientes, além de coletar estatísticas anônimas de acessos. Classificamos nossos cookies nas seguintes categorias:
                    </p>

                    <div class="table-responsive my-4">
                        <table class="table table-bordered align-middle small text-muted">
                            <thead class="bg-light text-primary">
                                <tr>
                                    <th style="width: 25%;">Categoria de Cookie</th>
                                    <th>Finalidade e Funcionamento</th>
                                    <th style="width: 20%;">Tempo de Retenção</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-dark">Essenciais / Técnicos</td>
                                    <td>Estritamente necessários para permitir o funcionamento correto do nosso site, o carregamento de fontes, menus interativos e a navegação em áreas seguras. Não coletam informações pessoais para marketing.</td>
                                    <td>Sessão (excluídos ao fechar)</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-dark">Funcionais</td>
                                    <td>Lembram as suas escolhas e preferências (como o consentimento do aviso de cookies do banner da LGPD para não exibi-lo novamente).</td>
                                    <td>Até 1 ano</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-dark">Analíticos / Estatísticas</td>
                                    <td>Coletam dados anônimos sobre como as páginas são utilizadas (por exemplo, as seções mais visitadas e mensagens de erro), nos ajudando a aprimorar o desempenho geral do site.</td>
                                    <td>Até 2 anos (anônimos)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="h5 text-primary fw-bold font-serif mt-5 mb-3">3. Controle e Gerenciamento de Consentimento</h4>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Você tem o direito absoluto de aceitar, recusar ou personalizar o armazenamento de cookies no seu dispositivo. Ao acessar nosso site pela primeira vez, nosso banner informativo de cookies solicita o seu consentimento ativo. Você pode rejeitar cookies não essenciais a qualquer momento.
                    </p>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Além disso, todos os navegadores modernos permitem gerenciar e excluir cookies diretamente nas suas configurações de privacidade. Para saber como ajustar as preferências de cookies em seu navegador, clique no link correspondente:
                    </p>
                    
                    <ul class="text-muted mb-4 ps-4 d-flex flex-column gap-2" style="line-height: 1.8;">
                        <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" class="text-gold text-decoration-none fw-semibold">Gerenciar cookies no Google Chrome</a></li>
                        <li><a href="https://support.apple.com/pt-br/guide/safari/sfri11471" target="_blank" class="text-gold text-decoration-none fw-semibold">Gerenciar cookies no Apple Safari</a></li>
                        <li><a href="https://support.mozilla.org/pt-BR/kb/gerencie-configuracoes-de-armazenamento-local-de-sites" target="_blank" class="text-gold text-decoration-none fw-semibold">Gerenciar cookies no Mozilla Firefox</a></li>
                        <li><a href="https://support.microsoft.com/pt-br/microsoft-edge/excluir-cookies-no-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" class="text-gold text-decoration-none fw-semibold">Gerenciar cookies no Microsoft Edge</a></li>
                    </ul>

                    <h4 class="h5 text-primary fw-bold font-serif mt-5 mb-3">4. Atualizações desta Política</h4>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Podemos revisar e atualizar esta Política de Cookies periodicamente para refletir mudanças tecnológicas ou regulamentares decorrentes da LGPD. Recomendamos a leitura recorrente desta página para se manter informado.
                    </p>

                    <h4 class="h5 text-primary fw-bold font-serif mt-5 mb-3">5. Contato sobre Privacidade</h4>
                    <p class="text-muted mb-0" style="line-height: 1.8;">
                        Se você tiver qualquer dúvida sobre a privacidade dos seus dados, o uso de cookies ou deseja exercer seus direitos previstos pela LGPD, por favor, entre em contato com nosso Encarregado de Proteção de Dados (DPO) através do e-mail **<?php echo $email; ?>**.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include('footer.php');
?>
