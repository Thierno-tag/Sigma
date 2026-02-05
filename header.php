<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php bloginfo('name'); ?></title>
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/image/favicon.png" type="image/png" sizes="16x16">
    <link rel="stylesheet" type="text/css" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/vendor.bundle.css">
    <link id="style-css" rel="stylesheet" type="text/css" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/style.css">
    <link rel="stylesheet" type="text/css" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/custom.css">
    <?php wp_head(); ?>
</head>
<body <?php body_class('site-body style-v1'); ?>>
    <!-- Header --> 
    <header class="site-header header-s1 is-transparent is-sticky">
        <!-- Topbar -->
        <?php 
        $topbar = get_field('header_topbar', 'option');
        $topbar_enable = isset($topbar['enable']) ? $topbar['enable'] : true;
        if ($topbar_enable) : 
            $topbar_email = isset($topbar['email']) ? $topbar['email'] : 'info@example.com';
            $topbar_phone = isset($topbar['phone']) ? $topbar['phone'] : '+012-345-6789';
        ?>
        <div class="topbar">
            <div class="container">
                <div class="row">
                    <div class="top-aside top-right clearfix">
                        <ul class="top-contact clearfix">
                            <?php if ($topbar_email) : ?>
                            <li class="t-email t-email1">
                                <em class="fa fa-envelope-o" aria-hidden="true"></em>
                                <span><a href="mailto:<?php echo esc_attr($topbar_email); ?>"><?php echo esc_html($topbar_email); ?></a></span>
                            </li>
                            <?php endif; ?>
                            <?php if ($topbar_phone) : ?>
                            <li class="t-phone t-phone1">
                                <em class="fa fa-phone" aria-hidden="true"></em>
                                <span><?php echo esc_html($topbar_phone); ?></span>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <!-- #end Topbar -->
        <!-- Navbar -->
        <div class="navbar navbar-primary">
            <div class="container">
                <!-- Logo -->
                <?php 
                $logo = get_field('header_logo', 'option');
                $logo_dark = get_field('header_logo_dark', 'option');
                $logo_url = $logo ? $logo['url'] : get_template_directory_uri() . '/image/logo.png';
                $logo_dark_url = $logo_dark ? $logo_dark['url'] : get_template_directory_uri() . '/image/logo-light.png';
                $site_name = get_bloginfo('name');
                ?>
                <a class="navbar-brand" href="<?php echo esc_url( home_url('/') ); ?>">
                    <img class="logo logo-dark" alt="<?php echo esc_attr($site_name); ?>" src="<?php echo esc_url($logo_url); ?>">
                    <img class="logo logo-light" alt="<?php echo esc_attr($site_name); ?>" src="<?php echo esc_url($logo_dark_url); ?>">
                </a>
                <!-- #end Logo -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainnav" aria-expanded="false">
                        <span class="sr-only">Menu</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <!-- Q-Button for Mobile -->
                    <?php 
                    $header_cta = get_field('header_cta', 'option');
                    $cta_enable = isset($header_cta['enable']) ? $header_cta['enable'] : true;
                    $cta_text = isset($header_cta['text']) ? $header_cta['text'] : 'Planifier';
                    $cta_link = isset($header_cta['link']) ? $header_cta['link'] : home_url('/rendez-vous');
                    if ($cta_enable) : 
                    ?>
                    <div class="quote-btn"><a class="btn" href="<?php echo esc_url($cta_link); ?>"><?php echo esc_html($cta_text); ?></a></div>
                    <?php endif; ?>
                </div>
                <!-- MainNav -->
                <nav class="navbar-collapse collapse" id="mainnav">
                    <?php
                    // Vérifier si un menu est assigné
                    if (has_nav_menu('primary')) {
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'container' => false,
                            'menu_class' => 'nav navbar-nav',
                            'fallback_cb' => false,
                        ));
                    } else {
                        // Menu par défaut si aucun menu n'est assigné
                        ?>
                        <ul class="nav navbar-nav">
                            <li><a href="<?php echo esc_url( home_url('/') ); ?>">Accueil</a></li>
                            <li><a href="<?php echo esc_url( home_url('/?page_id=12') ); ?>">À propos</a></li>
                            <li class="dropdown">
                                <a href="<?php echo esc_url( home_url('/?page_id=16') ); ?>" class="dropdown-toggle">Services <b class="caret"></b></a>
                                <ul class="dropdown-menu">
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=16') ); ?>">Stratégies financières intégrées</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=26') ); ?>">Investissements valeurs mobilières</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=24') ); ?>">Assurances de personnes</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=22') ); ?>">Assurances et rentes collectives</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=18') ); ?>">Comptes banques & planification successorale</a></li>
                                </ul>
                            </li>
                            <li><a href="<?php echo esc_url( home_url('/?page_id=20') ); ?>">Ressources/Blog</a></li>
                            <li><a href="<?php echo esc_url( home_url('/?page_id=30') ); ?>">Rendez-vous</a></li>
                            <li><a href="<?php echo esc_url( home_url('/?page_id=28') ); ?>">Mentions légales</a></li>
                            <li class="quote-btn"><a class="btn" href="<?php echo esc_url( home_url('/?page_id=14') ); ?>">Contact</a></li>
                        </ul>
                        <?php
                    }
                    ?>
                </nav>     
                <!-- #end MainNav -->
            </div>
        </div>
        <!-- #end Navbar -->
    </header>
    <!-- End Header -->
