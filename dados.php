<?php
$descricao = "Atuamos no mercado auxiliando as pessoas e empresas nas suas questões jurídicas. Especialistas em Direito Civil, Empresarial, de Família, Penal e Trabalhista.";
$keywords = "jurídico, escritório de advocacia, assessoria jurídica, direito civil, direito empresarial, direito de família, direito penal, direito trabalhista";

$mapa_link = "https://maps.app.goo.gl/5gF94fPtCJJj9DR68";
$mapa_iframe = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3675.4995075802503!2d-49.6248452891247!3d-22.89493983736129!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94c06a39daf95555%3A0x4243758b396d07a2!2sSitecontabil!5e0!3m2!1spt-BR!2sbr!4v1728559990162!5m2!1spt-BR!2sbr" width="100%" height="450" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
$email = "contato@dominio.com.br";
$telefone = "(00) 0000-0000";
$whatsapp = "(00) 9.0000-0000";

// CONFIGURAÇÕES DE SMTP PARA O PHPMAILER
$smtp_host = "smtp.dominio.com.br";
$smtp_auth = true;
$smtp_user = "contato@dominio.com.br";
$smtp_pass = "sua_senha_smtp";
$smtp_secure = "tls"; // 'tls' ou 'ssl'
$smtp_port = 587; // 587 para tls ou 465 para ssl

$areas_atuacao = [
    "direito-civil" => [
        "titulo" => "Direito Civil",
        "slug" => "direito-civil",
        "icone" => "fa-scale-balanced",
        "resumo" => "Resolução de conflitos cotidianos, contratos, posse, propriedade e responsabilidade civil.",
        "descricao" => "O Direito Civil é a espinha dorsal de nossas relações cotidianas. Nossa equipe oferece assessoria jurídica preventiva e contenciosa de alta qualidade para garantir a segurança dos seus negócios, contratos e patrimônio. Atuamos fortemente na elaboração e análise de contratos civis complexos, cobranças de créditos, indenizações por danos materiais e morais (responsabilidade civil), disputas de posse e propriedade, além de assessoria em negócios imobiliários.",
        "imagem" => "assets/images/direito-civil.jpg"
    ],
    "direito-empresarial" => [
        "titulo" => "Direito Empresarial",
        "slug" => "direito-empresarial",
        "icone" => "fa-briefcase",
        "resumo" => "Constituição de empresas, contratos comerciais, fusões e aquisições, e compliance.",
        "descricao" => "Auxiliamos empresas a navegar com segurança no complexo ambiente de negócios brasileiro. Oferecemos soluções corporativas integradas, desde a escolha e constituição do tipo societário mais adequado até o planejamento tributário estratégico, fusões e aquisições (M&A), governança corporativa e compliance. Elaboramos e revisamos contratos comerciais nacionais e internacionais para mitigar riscos operacionais, protegendo o crescimento e os ativos intangíveis da sua empresa.",
        "imagem" => "assets/images/direito-empresarial.jpg"
    ],
    "direito-familiar" => [
        "titulo" => "Direito de Família",
        "slug" => "direito-familiar",
        "icone" => "fa-users",
        "resumo" => "Atuação sensível e personalizada em divórcios, partilha de bens, guarda e planejamento sucessório.",
        "descricao" => "Tratamos das questões de família e sucessões com a máxima sensibilidade, respeito e confidencialidade que esses temas exigem. Nossa assessoria abrange divórcios consensuais e litigiosos, fixação de guarda, visitas e pensão alimentícia de menores, reconhecimento de união estável, partilha de bens e elaboração de pactos antenupciais. No âmbito sucessório, atuamos na condução ágil de inventários, testamentos, doações e estruturação de holdings familiares para preservação patrimonial intergeracional.",
        "imagem" => "assets/images/direito-familiar.jpg"
    ],
    "direito-penal" => [
        "titulo" => "Direito Penal",
        "slug" => "direito-penal",
        "icone" => "fa-gavel",
        "resumo" => "Defesa estratégica criminal em inquéritos, processos judiciais e compliance penal.",
        "descricao" => "Oferecemos representação e defesa criminal altamente especializada e estratégica, pautada pela estrita observância das garantias constitucionais. Atuamos em todas as fases do processo penal, desde o acompanhamento de inquéritos policiais, investigações ministeriais até sustentações orais nos tribunais superiores (STJ e STF). Nossa atuação compreende a defesa em crimes de trânsito, crimes contra a honra, crimes cibernéticos, bem como no âmbito do Direito Penal Econômico (crimes tributários, lavagem de dinheiro e crimes ambientais).",
        "imagem" => "assets/images/direito-penal.jpg"
    ],
    "direito-trabalhista" => [
        "titulo" => "Direito Trabalhista",
        "slug" => "direito-trabalhista",
        "icone" => "fa-user-tie",
        "resumo" => "Consultoria para redução de passivos trabalhistas e representação em contencioso judicial.",
        "descricao" => "Oferecemos assessoria jurídica de excelência tanto para colaboradores quanto para empresas. Para empregadores, atuamos na consultoria preventiva, auditoria trabalhista e elaboração de acordos para redução de passivos judiciais. Para empregados, buscamos o reconhecimento e a reparação de direitos violados, tais como verbas rescisórias não pagas, horas extras, adicionais de periculosidade ou insalubridade, assédio moral ou sexual, equiparação salarial e acidentes de trabalho.",
        "imagem" => "assets/images/direito-trabalhista.jpg"
    ]
];

$escritorio = "Escritório Jurídico";
$endereco = "Nome da Rua, nº 00";
$bairro = "Bairro";
$cidade = "Cidade/UF";
$cep = "CEP. 00000-000";


function whatsapp_link($num, $texto = null){
    $whats = preg_replace("/[^0-9]/", '', $num);
    $link = 'https://wa.me/55';

    if (!empty($texto)):
        return $link . $whats . '?text=' . $texto;
    else:
        return $link . $whats;
    endif;
}

function phone_link($phone){
    $url = 'tel:';
    $phone = preg_replace("/[^0-9]/", '', $phone);
    $retorno = $url . $phone;
    return $retorno;
}

// LINKS DAS REDES SOCIAIS
$facebook = "https://www.facebook.com/";
$instagram = "https://www.instagram.com/";
$linkedin = "https://www.linkedin.com/";
$twitter = "https://www.x.com/";

// ANO DESENVOLVIMENTO DO SITE
function ano_copy($ano = 2025){
    if ($ano < date('Y')):
        return $ano . ' - ' . date('Y');
    else:
        return $ano;
    endif;
}

// VERIFICANDO SE EXISTE TÍTULO E DESCRIÇÃO DE PÁGINA
if (!isset($titulo_pagina)):
    $titulo_pagina = "Assessoria Jurídica com foco no resultado!";
endif;

if (!isset($descricao_pagina)):
    $descricao_pagina = $descricao;
endif;

if (!isset($imagem_pagina)):
    $imagem_pagina = 'assets/images/imagem-principal.jpg';
endif;

// FUNÇÃO PARA CRIAR RESUMO DE TEXTO
function limitar_texto($texto, $limite = 250){
    $contador = strlen($texto);
    if ($contador >= $limite) :
        $texto = substr($texto, 0, strrpos(substr($texto, 0, $limite), " ")) . "...";
        return trim($texto);
    else :
        return trim($texto);
    endif;
}

// FUNÇÃO PARA CRIAR CARREGAR NOTÍCIAS JSON
function get_json($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    $result = curl_exec($ch);
    curl_close($ch);

    if ($result) return $result;
    else return null;
}

// FUNÇÃO PARA PEGAR MATÉRIAS
function get_materias($url = "https://jurisite.com.br/noticias_juridicas/json?limite=3"){
    return json_decode(get_json($url));
}

function base_url($link = null){
    $scheme = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http');
    $base = $scheme . '://' . $_SERVER['HTTP_HOST'] . str_replace( basename( $_SERVER['SCRIPT_NAME'] ) , '', $_SERVER['SCRIPT_NAME'] );
    
    if (!empty($link)):
        return $base . $link;
    else:
        return $base;
    endif;
}

function is_home() {
    $uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $scriptDir = trim(str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']), '/');

    if ($scriptDir && strpos($uri, $scriptDir) === 0) {
        $uri = trim(substr($uri, strlen($scriptDir)), '/');
    }

    return $uri === '';
}

function current_page(){
    $uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $scriptDir = trim(str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']), '/');

    if ($scriptDir && strpos($uri, $scriptDir) === 0) {
        $uri = trim(substr($uri, strlen($scriptDir)), '/');
    }

    return $uri;
}