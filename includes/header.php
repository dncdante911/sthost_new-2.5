<?php
// header.php
if (!defined('SECURE_ACCESS')) die('Direct access not permitted');

// Для всех переменных из pages (защита от "не определено")
$page = $page ?? '';
$current_lang = $current_lang ?? 'uk';
$page_title = $page_title ?? 'StormHosting UA';
$meta_description = $meta_description ?? 'Надійний хостинг, домени, VDS/VPS, сертифікати, підтримка 24/7 в Україні';
$meta_keywords = $meta_keywords ?? '';
$canonical_url = $canonical_url ?? ($_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
$og_image = $og_image ?? '/assets/images/og-default.jpg';
$body_class = $body_class ?? '';
$available_languages = $available_languages ?? ['uk', 'en'];
$site_email = defined('SITE_EMAIL') ? SITE_EMAIL : 'info@sthost.pro';

//function t($key, $def = '') { return $def ?: $key; } // Тест-заглушка для мультиязычности
//function escapeOutput($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
//function generateCSRFToken() { return $_SESSION['csrf_token'] ?? ''; }

// Массивы для выделения активных разделов
$domain_pages = ['domains', 'register', 'whois', 'dns', 'transfer'];
$hosting_pages = ['hosting', 'shared', 'cloud', 'reseller'];
$vds_pages = ['vds', 'virtual', 'dedicated', 'vds-calc'];
$tools_pages = ['tools', 'site-check', 'http-headers', 'ip-check', 'site-info'];
$info_pages = ['info', 'about', 'quality', 'rules', 'legal', 'faq', 'ssl', 'complaints'];

$is_domains_active = in_array($page, $domain_pages, true);
$is_hosting_active = in_array($page, $hosting_pages, true);
$is_vds_active = in_array($page, $vds_pages, true);
$is_tools_active = in_array($page, $tools_pages, true);
$is_info_active = in_array($page, $info_pages, true);

?>

<?php if (isset($additional_css) && is_array($additional_css)): ?>
    <?php foreach ($additional_css as $css_file): ?>
        <link rel="stylesheet" href="<?php echo $css_file; ?>">
    <?php endforeach; ?>
<?php endif; ?>

<!DOCTYPE html>
<html lang="<?=escapeOutput($current_lang)?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=escapeOutput($page_title)?></title>
    <meta name="description" content="<?=escapeOutput($meta_description)?>">
    <meta name="keywords" content="<?=escapeOutput($meta_keywords)?>">
    <meta name="author" content="StormHosting UA">
    <link rel="canonical" href="<?=escapeOutput($canonical_url)?>">

    <!-- Open Graph & Twitter -->
    <meta property="og:title" content="<?=escapeOutput($page_title)?>">
    <meta property="og:description" content="<?=escapeOutput($meta_description)?>">
    <meta property="og:image" content="<?=escapeOutput($og_image)?>">
    <meta property="og:url" content="<?=escapeOutput($canonical_url)?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="StormHosting UA">
    <meta property="og:locale" content="<?=escapeOutput($current_lang)?>_UA">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?=escapeOutput($page_title)?>">
    <meta name="twitter:description" content="<?=escapeOutput($meta_description)?>">
    <meta name="twitter:image" content="<?=escapeOutput($og_image)?>">

    <!-- Favicon -->
    <link rel="icon" href="/assets/images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/animations.css">
    <link rel="stylesheet" href="/assets/css/header.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="/assets/css/pages/<?=escapeOutput($page_css)?>.css">
    <?php endif; ?>
    <!-- Bootstrap Icons & Bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">

    <!-- Hreflang -->
    <link rel="alternate" hreflang="uk" href="<?=escapeOutput($canonical_url)?>">
    <link rel="alternate" hreflang="en" href="<?=escapeOutput('/en' . $_SERVER['REQUEST_URI'])?>">
    <link rel="alternate" hreflang="x-default" href="<?=escapeOutput($canonical_url)?>">
    
    <!-- Bootstrap Bundle JS (включая Popper.js) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"
        integrity="sha512-4emRmCh8MmnAqROAIoZm1OV7nyYB0ZbGZJNjskMRbTg3b1g7gNf1XUJrq9rsw23ErX8kB29MJKxvlfnBU9Ddhw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</head>
<body class="<?=escapeOutput($current_lang)?> page-<?=escapeOutput($page)?> <?=escapeOutput($body_class)?>">
    <!-- Preloader -->
    <div id="preloader" class="preloader">
        <div class="spinner-border text-primary"></div>
        <div class="preloader-text mt-3 fw-bold">StormHosting UA</div>
    </div>
    <header class="header" id="header">
        <div class="top-bar bg-light py-1">
            <div class="container d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-telephone"></i> <a href="tel:+380XXXXXXXXX">+380 XX XXX XX XX</a>
                    <span class="mx-3"></span>
                    <i class="bi bi-envelope"></i> <a href="mailto:<?=$site_email?>"><?=$site_email?></a>
                    <span class="mx-3"></span>
                    <i class="bi bi-clock"></i> Підтримка 24/7
                </div>
                <div>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="csrf_token" value="<?=generateCSRFToken()?>">
                        <select name="language" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
                            <?php foreach($available_languages as $lang): ?>
                                <option value="<?=$lang?>" <?=$current_lang === $lang ? 'selected' : ''?>><?=strtoupper($lang)?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <a href="/auth/login" class="btn btn-outline-primary btn-sm ms-2"><i class="bi bi-box-arrow-in-right"></i> Вхід</a>
                    <a href="/auth/register" class="btn btn-primary btn-sm ms-1"><i class="bi bi-person-plus"></i> Реєстрація</a>
                </div>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" id="mainNavbar">
            <div class="container">
                <a class="navbar-brand" href="/">
                    <img src="/assets/images/logos/logo.svg" alt="StormHosting UA" height="38">
                    <span class="brand-text ms-2 fw-bold">Storm<span class="text-primary">Hosting</span> <small class="text-muted">UA</small></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link<?=($page === 'home') ? ' active' : ''?>" href="/"><i class="bi bi-house"></i> Головна</a></li>
                        <!-- Домени -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_domains_active?' active':''?>" href="#" data-bs-toggle="dropdown"><i class="bi bi-globe"></i> Домени</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item<?=($page==='register')?' active':''?>" href="/pages/domains/register.php">Зареєструвати домен</a></li>
                                <li><a class="dropdown-item<?=($page==='whois')?' active':''?>" href="/pages/domains/whois.php">WHOIS перевірка</a></li>
                                <li><a class="dropdown-item<?=($page==='dns')?' active':''?>" href="/pages/domains/dns.php">DNS перевірка</a></li>
                                <li><a class="dropdown-item<?=($page==='transfer')?' active':''?>" href="/pages/domains/transfer.php">Трансфер домену</a></li>
                                <li><a class="dropdown-item<?=($page==='domains')?' active':''?>" href="/pages/domains/domains.php">Всі послуги доменів</a></li>
                            </ul>
                        </li>
                        <!-- Хостинг -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_hosting_active?' active':''?>" href="#" data-bs-toggle="dropdown"><i class="bi bi-server"></i> Хостинг</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item<?=($page==='shared')?' active':''?>" href="/pages/hosting/shared.php">Віртуальний хостинг</a></li>
                                <li><a class="dropdown-item<?=($page==='cloud')?' active':''?>" href="/pages/hosting/cloud.php">Хмарний хостинг</a></li>
                                <li><a class="dropdown-item<?=($page==='reseller')?' active':''?>" href="/pages/hosting/reseller.php">Реселер хостинг</a></li>
                                <li><a class="dropdown-item<?=($page==='hosting')?' active':''?>" href="/pages/hosting/hosting.php">Хостинг послуги</a></li>
                                <li><a class="dropdown-item<?=($page==='calculator')?' active':''?>" href="/pages/hosting/calculator.php">Калькулятор вартості хостинга</a></li>
                            </ul>
                        </li>
                        <!-- VDS/VPS -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_vds_active?' active':''?>" href="#" data-bs-toggle="dropdown"><i class="bi bi-cpu"></i> VDS/VPS</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item<?=($page==='virtual')?' active':''?>" href="/pages/vds/virtual.php">Віртуальні сервери</a></li>
                                <li><a class="dropdown-item<?=($page==='dedicated')?' active':''?>" href="/pages/vds/dedicated.php">Виділені сервери</a></li>
                                <li><a class="dropdown-item<?=($page==='vds-calc')?' active':''?>" href="/pages/vds/vds-calc.php">Конфігуратор серверів</a></li>
                            </ul>
                        </li>
                        <!-- Інструменти -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_tools_active?' active':''?>" href="#" data-bs-toggle="dropdown"><i class="bi bi-tools"></i> Інструменти</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item<?=($page==='site-check')?' active':''?>" href="/pages/tools/site-check.php">Перевірка сайту</a></li>
                                <li><a class="dropdown-item<?=($page==='http-headers')?' active':''?>" href="/pages/tools/http-headers.php">HTTP заголовки</a></li>
                                <li><a class="dropdown-item<?=($page==='ip-check')?' active':''?>" href="/pages/tools/ip-check.php">Мій IP адрес</a></li>
                                <li><a class="dropdown-item<?=($page==='site-info')?' active':''?>" href="/pages/tools/site-info.php">Інформація про сайт</a></li>
                            </ul>
                        </li>
                        <!-- Інформація -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_info_active?' active':''?>" href="#" data-bs-toggle="dropdown"><i class="bi bi-info-circle"></i> Інформація</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item<?=($page==='about')?' active':''?>" href="/pages/info/about.php">Про компанію</a></li>
                                <li><a class="dropdown-item<?=($page==='quality')?' active':''?>" href="/pages/info/quality.php">Гарантія якості</a></li>
                                <li><a class="dropdown-item<?=($page==='rules')?' active':''?>" href="/pages/info/rules.php">Правила надання послуг</a></li>
                                <li><a class="dropdown-item<?=($page==='legal')?' active':''?>" href="/pages/info/legal.php">Юридична інформація</a></li>
                                <li><a class="dropdown-item<?=($page==='faq')?' active':''?>" href="/pages/info/faq.php">Часті питання</a></li>
                                <li><a class="dropdown-item<?=($page==='ssl')?' active':''?>" href="/pages/info/ssl.php">SSL сертифікати</a></li>
                                <li><a class="dropdown-item<?=($page==='complaints')?' active':''?>" href="/pages/info/complaints.php">Книга скарг</a></li>
                            </ul>
                        </li>
                        <!-- Контакти -->
                        <li class="nav-item"><a class="nav-link<?=($page==='contacts')?' active':''?>" href="/pages/contacts.php"><i class="bi bi-telephone"></i> Контакти</a></li>
                    </ul>
                    <div class="header-cta ms-lg-4">
                        <a href="/pages/hosting/shared.php" class="btn btn-primary btn-sm"><i class="bi bi-rocket-takeoff"></i> Отримати хостинг</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Flash Messages Container -->
    <div id="flash-messages">
        <?php if (function_exists('getFlashMessage')): ?>
            <?php echo getFlashMessage(); ?>
        <?php endif; ?>
    </div>
    
    <!-- Main Content -->
    <main id="main-content" class="main-content">
        
        <!-- Breadcrumbs для внутренних страниц -->
        <?php if ($page !== 'home' && $page !== ''): ?>
        <nav aria-label="breadcrumb" class="bg-light">
            <div class="container">
                <ol class="breadcrumb py-3 mb-0">
                    <li class="breadcrumb-item">
                        <a href="/" class="text-decoration-none">
                            <i class="bi bi-house"></i>
                            <?php echo t('nav_home', 'Головна'); ?>
                        </a>
                    </li>
                    <?php
                    // Генерируем breadcrumbs в зависимости от страницы
                    if ($is_domains_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/domains/domains.php" class="text-decoration-none">' . t('nav_domains', 'Домени') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'domains') {
                            $page_titles = [
                                'register' => t('domains_register', 'Реєстрація домену'),
                                'whois' => t('domains_whois', 'WHOIS перевірка'),
                                'dns' => t('domains_dns', 'DNS перевірка'),
                                'transfer' => t('domains_transfer', 'Трансфер домену')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($is_hosting_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/hosting/hosting.php" class="text-decoration-none">' . t('nav_hosting', 'Хостинг') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'hosting') {
                            $page_titles = [
                                'shared' => t('hosting_shared', 'Віртуальний хостинг'),
                                'cloud' => t('hosting_cloud', 'Хмарний хостинг'),
                                'reseller' => t('hosting_reseller', 'Реселер хостинг')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($is_vds_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/vds/vds.php" class="text-decoration-none">' . t('nav_vds', 'VDS/VPS') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'vds') {
                            $page_titles = [
                                'virtual' => t('vds_virtual', 'Віртуальні сервери'),
                                'dedicated' => t('vds_dedicated', 'Виділені сервери'),
                                'calculator' => t('vds_calculator', 'Конфігуратор')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($is_tools_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/tools/tools.php" class="text-decoration-none">' . t('nav_tools', 'Інструменти') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'tools') {
                            $page_titles = [
                                'site-check' => t('tools_site_check', 'Перевірка сайту'),
                                'http-headers' => t('tools_http_headers', 'HTTP заголовки'),
                                'ip-check' => t('tools_ip_check', 'Мій IP'),
                                'site-info' => t('tools_site_info', 'Інформація про сайт')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($is_info_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/info/info.php" class="text-decoration-none">' . t('nav_info', 'Інформація') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'info') {
                            $page_titles = [
                                'about' => t('info_about', 'Про компанію'),
                                'quality' => t('info_quality', 'Гарантія якості'),
                                'rules' => t('info_rules', 'Правила надання послуг'),
                                'legal' => t('info_legal', 'Юридична інформація'),
                                'faq' => t('info_faq', 'Часті питання'),
                                'ssl' => t('info_ssl', 'SSL сертифікати'),
                                'complaints' => t('info_complaints', 'Книга скарг'),
                                'contacts' => t('nav_contacts', 'Контакти')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } else {
                        echo '<li class="breadcrumb-item active" aria-current="page">' . escapeOutput($page_title) . '</li>';
                    }
                    ?>
                </ol>
            </div>
        </nav>
        <?php endif; ?>

    <!-- Промо баннер для акций (показывается на внутренних страницах) -->
    <?php if ($page !== 'home' && $page !== '' && !isset($hide_promo_banner)): ?>
    <div class="promo-banner bg-gradient-primary text-white py-2" id="promoBanner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-gift me-2"></i>
                        <strong><?php echo t('promo_text', 'Акція! Безкоштовний домен при замовленні хостингу на рік'); ?></strong>
                    </small>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="/pages/hosting/shared.php" class="btn btn-light btn-sm">
                        <?php echo t('learn_more', 'Дізнатися більше'); ?>
                    </a>
                    <button type="button" class="btn-close btn-close-white ms-2" aria-label="Close" onclick="closeBanner()"></button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script>
        // Конфигурация для всего сайта
        window.siteConfig = {
            lang: '<?php echo $current_lang; ?>',
            csrfToken: '<?php echo generateCSRFToken(); ?>',
            siteUrl: '<?php echo SITE_URL; ?>',
            currentPage: '<?php echo $page; ?>',
            isLoggedIn: <?php echo (function_exists('isLoggedIn') && isLoggedIn()) ? 'true' : 'false'; ?>,
            apiUrl: '/api'
        };

        // Закрытие промо баннера
        function closeBanner() {
            const banner = document.getElementById('promoBanner');
            if (banner) {
                banner.style.display = 'none';
                localStorage.setItem('promoBannerClosed', 'true');
            }
        }

        // Проверяем, был ли закрыт баннер ранее
        document.addEventListener('DOMContentLoaded', function() {
            if (localStorage.getItem('promoBannerClosed') === 'true') {
                const banner = document.getElementById('promoBanner');
                if (banner) {
                    banner.style.display = 'none';
                }
            }
        });

        // Скрываем прелоадер
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.classList.add('hidden');
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }
        });

        // Эффект прокрутки для навбара
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (navbar) {
                if (window.scrollY > 100) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });
        </script>