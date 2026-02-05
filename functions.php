<?php
/**
 * Sigma Theme Functions
 */

// Enqueue scripts and styles
function sigma_enqueue_scripts() {
    // Deregister WordPress jQuery (we're using our own bundle)
    wp_deregister_script('jquery');
    
    // Enqueue our custom scripts
    wp_enqueue_script('jquery-bundle', get_template_directory_uri() . '/js/jquery.bundle.js', array(), '1.0.0', true);
    wp_enqueue_script('sigma-script', get_template_directory_uri() . '/js/script.js', array('jquery-bundle'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'sigma_enqueue_scripts');

// Theme setup
function sigma_theme_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'sigma'),
        'services-menu' => __('Menu Services (Footer)', 'sigma'),
    ));
    
    // Switch default core markup for search form, comment form, and comments
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'sigma_theme_setup');

// ============================================
// ACF - Front Page Fields (Structure à tabs)
// ============================================
function register_front_page_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_front_page',
            'title' => '🏠 Front Page',
            'fields' => array(
                // Tab 1: Slider
                array(
                    'key' => 'field_front_tab_slider',
                    'label' => '🎬 Slider',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_front_slider',
                    'label' => 'Configuration du slider',
                    'name' => 'front_slider',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_slider_slides',
                            'label' => 'Slides',
                            'name' => 'slides',
                            'type' => 'repeater',
                            'min' => 1,
                            'max' => 5,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un slide',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_slide_image',
                                    'label' => 'Image de fond',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'large',
                                ),
                                array(
                                    'key' => 'field_slide_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_slide_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_slide_button1_text',
                                    'label' => 'Bouton 1 - Texte',
                                    'name' => 'button1_text',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_slide_button1_link',
                                    'label' => 'Bouton 1 - Lien',
                                    'name' => 'button1_link',
                                    'type' => 'page_link',
                                ),
                                array(
                                    'key' => 'field_slide_button2_text',
                                    'label' => 'Bouton 2 - Texte',
                                    'name' => 'button2_text',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_slide_button2_link',
                                    'label' => 'Bouton 2 - Lien',
                                    'name' => 'button2_link',
                                    'type' => 'page_link',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 2: 5 Piliers
                array(
                    'key' => 'field_front_tab_pillars',
                    'label' => '🏛️ 5 Piliers',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_front_pillars',
                    'label' => 'Les 5 Piliers de Services',
                    'name' => 'front_pillars',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_pillars_title',
                            'label' => 'Titre de la section',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Nos 5 piliers de services',
                        ),
                        array(
                            'key' => 'field_pillars_subtitle',
                            'label' => 'Sous-titre',
                            'name' => 'subtitle',
                            'type' => 'text',
                            'default_value' => 'Une approche intégrée pour protéger et faire croître votre patrimoine.',
                        ),
                        array(
                            'key' => 'field_pillars_items',
                            'label' => 'Piliers',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 5,
                            'max' => 5,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un pilier',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_pillar_image',
                                    'label' => 'Image',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                ),
                                array(
                                    'key' => 'field_pillar_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_pillar_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_pillar_link',
                                    'label' => 'Lien',
                                    'name' => 'link',
                                    'type' => 'page_link',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 3: Contenu
                array(
                    'key' => 'field_front_tab_content',
                    'label' => '📄 Contenu',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_front_about',
                    'label' => 'Section À Propos',
                    'name' => 'front_about',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_about_small_title',
                            'label' => 'Petit titre',
                            'name' => 'small_title',
                            'type' => 'text',
                            'default_value' => 'À propos',
                        ),
                        array(
                            'key' => 'field_about_title',
                            'label' => 'Titre principal',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Qui nous sommes',
                        ),
                        array(
                            'key' => 'field_about_content',
                            'label' => 'Contenu',
                            'name' => 'content',
                            'type' => 'wysiwyg',
                            'tabs' => 'all',
                            'toolbar' => 'basic',
                            'media_upload' => 0,
                        ),
                        array(
                            'key' => 'field_about_image',
                            'label' => 'Image',
                            'name' => 'image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                        ),
                    ),
                ),
                array(
                    'key' => 'field_front_services',
                    'label' => 'Section Services',
                    'name' => 'front_services',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_services_small_title',
                            'label' => 'Petit titre',
                            'name' => 'small_title',
                            'type' => 'text',
                            'default_value' => 'Nos services',
                        ),
                        array(
                            'key' => 'field_services_title',
                            'label' => 'Titre principal',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Ce que nous faisons',
                        ),
                        array(
                            'key' => 'field_services_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                        array(
                            'key' => 'field_services_items',
                            'label' => 'Services',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 4,
                            'max' => 4,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un service',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_service_icon',
                                    'label' => 'Icône (Font Awesome)',
                                    'name' => 'icon',
                                    'type' => 'text',
                                    'default_value' => 'fa-bar-chart-o',
                                ),
                                array(
                                    'key' => 'field_service_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_service_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 2,
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 4: Témoignages & Équipe
                array(
                    'key' => 'field_front_tab_testimonials',
                    'label' => '⭐ Témoignages & Équipe',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_front_testimonials',
                    'label' => 'Témoignages',
                    'name' => 'front_testimonials',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_testimonials_small_title',
                            'label' => 'Petit titre',
                            'name' => 'small_title',
                            'type' => 'text',
                            'default_value' => 'Ce que disent nos clients',
                        ),
                        array(
                            'key' => 'field_testimonials_title',
                            'label' => 'Titre principal',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Témoignages',
                        ),
                        array(
                            'key' => 'field_testimonials_items',
                            'label' => 'Témoignages',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un témoignage',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_testimonial_text',
                                    'label' => 'Témoignage',
                                    'name' => 'text',
                                    'type' => 'textarea',
                                    'rows' => 4,
                                ),
                                array(
                                    'key' => 'field_testimonial_image',
                                    'label' => 'Photo du client',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'thumbnail',
                                ),
                                array(
                                    'key' => 'field_testimonial_name',
                                    'label' => 'Nom',
                                    'name' => 'name',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_testimonial_position',
                                    'label' => 'Poste/Profession',
                                    'name' => 'position',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_front_team_values',
                    'label' => 'Section Équipe - Valeurs',
                    'name' => 'front_team_values',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_team_values_title',
                            'label' => 'Titre principal',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Notre équipe offre des conseils indépendants fondés sur des méthodes éprouvées.',
                        ),
                        array(
                            'key' => 'field_team_values_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                        array(
                            'key' => 'field_team_values_items',
                            'label' => 'Valeurs',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 4,
                            'max' => 4,
                            'layout' => 'block',
                            'button_label' => 'Ajouter une valeur',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_value_icon',
                                    'label' => 'Icône (Font Awesome)',
                                    'name' => 'icon',
                                    'type' => 'text',
                                    'default_value' => 'fa-bar-chart-o',
                                ),
                                array(
                                    'key' => 'field_value_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_value_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 2,
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_front_team',
                    'label' => 'Membres de l\'équipe',
                    'name' => 'front_team',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_team_small_title',
                            'label' => 'Petit titre',
                            'name' => 'small_title',
                            'type' => 'text',
                            'default_value' => 'L\'équipe',
                        ),
                        array(
                            'key' => 'field_team_title',
                            'label' => 'Titre principal',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Nos conseillers',
                        ),
                        array(
                            'key' => 'field_team_members',
                            'label' => 'Conseillers',
                            'name' => 'members',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un conseiller',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_member_photo',
                                    'label' => 'Photo',
                                    'name' => 'photo',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                ),
                                array(
                                    'key' => 'field_member_name',
                                    'label' => 'Nom',
                                    'name' => 'name',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_member_position',
                                    'label' => 'Poste',
                                    'name' => 'position',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 5: Actualités & CTA
                array(
                    'key' => 'field_front_tab_news',
                    'label' => '📰 Actualités & CTA',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_front_news',
                    'label' => 'Section Actualités',
                    'name' => 'front_news',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_news_small_title',
                            'label' => 'Petit titre',
                            'name' => 'small_title',
                            'type' => 'text',
                            'default_value' => 'Actualités',
                        ),
                        array(
                            'key' => 'field_news_title',
                            'label' => 'Titre principal',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Nos mises à jour financières',
                        ),
                        array(
                            'key' => 'field_news_items',
                            'label' => 'Articles',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 1,
                            'max' => 3,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un article',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_news_image',
                                    'label' => 'Image',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                ),
                                array(
                                    'key' => 'field_news_date',
                                    'label' => 'Date',
                                    'name' => 'date',
                                    'type' => 'date_picker',
                                    'display_format' => 'd M Y',
                                    'return_format' => 'd M Y',
                                ),
                                array(
                                    'key' => 'field_news_article_title',
                                    'label' => 'Titre de l\'article',
                                    'name' => 'article_title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_news_excerpt',
                                    'label' => 'Extrait',
                                    'name' => 'excerpt',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_news_link',
                                    'label' => 'Lien',
                                    'name' => 'link',
                                    'type' => 'url',
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_front_cta',
                    'label' => 'Call to Action',
                    'name' => 'front_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_cta_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Des questions ?',
                        ),
                        array(
                            'key' => 'field_cta_text',
                            'label' => 'Texte',
                            'name' => 'text',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Nous sommes là pour vous aider.',
                        ),
                        array(
                            'key' => 'field_cta_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                        ),
                        array(
                            'key' => 'field_cta_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'button_link',
                            'type' => 'page_link',
                        ),
                        array(
                            'key' => 'field_cta_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_type',
                        'operator' => '==',
                        'value' => 'front_page',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_front_page_fields');

// ============================================
// 🎨 ABOUT US PAGE - ACF PRO Optimized
// ============================================

// Register ACF Fields for About Us Page
function register_about_page_fields() {
    if(function_exists('acf_add_local_field_group')) {
       
        acf_add_local_field_group(array(
            'key' => 'group_about_page',
            'title' => '📖 About Us Page Content',
            'fields' => array(
               
                // TAB 1: BREADCRUMB / BANNER
                array(
                    'key' => 'field_about_tab_breadcrumb',
                    'label' => '🏠 Breadcrumb / Banner',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_about_breadcrumb',
                    'label' => 'Breadcrumb & Banner',
                    'name' => 'about_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_about_breadcrumb_title',
                            'label' => 'Page Title',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'À propos de Finance Corp',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_breadcrumb_subtitle',
                            'label' => 'Subtitle',
                            'name' => 'subtitle',
                            'type' => 'textarea',
                            'default_value' => 'Nous accompagnons nos clients avec clarté, stratégie et accompagnement personnalisé.',
                            'rows' => 2,
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_breadcrumb_home',
                            'label' => 'Home Text',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                            'wrapper' => array('width' => '33'),
                        ),
                        array(
                            'key' => 'field_about_breadcrumb_active',
                            'label' => 'Active Page',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'À propos',
                            'wrapper' => array('width' => '33'),
                        ),
                        array(
                            'key' => 'field_about_breadcrumb_bg_image',
                            'label' => 'Background Image',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                            'instructions' => 'Upload background image for banner section',
                            'wrapper' => array('width' => '34'),
                        ),
                    ),
                ),
               
                // TAB 2: MAIN CONTENT
                array(
                    'key' => 'field_about_tab_content',
                    'label' => '📝 Main Content',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_about_main_content',
                    'label' => 'Main Content Section',
                    'name' => 'about_main_content',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_about_main_title',
                            'label' => 'Main Title',
                            'name' => 'main_title',
                            'type' => 'text',
                            'default_value' => 'À propos',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_side_image',
                            'label' => 'Side Image',
                            'name' => 'side_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_section1_title',
                            'label' => 'Section 1 Title',
                            'name' => 'section1_title',
                            'type' => 'text',
                            'default_value' => 'Présentation de Sigma Stratégies Financières',
                        ),
                        array(
                            'key' => 'field_about_section1_text',
                            'label' => 'Section 1 Text',
                            'name' => 'section1_text',
                            'type' => 'wysiwyg',
                            'tabs' => 'visual',
                            'toolbar' => 'basic',
                            'media_upload' => 0,
                        ),
                        array(
                            'key' => 'field_about_section2_title',
                            'label' => 'Section 2 Title',
                            'name' => 'section2_title',
                            'type' => 'text',
                            'default_value' => 'Biographie professionnelle de Francis Paquin',
                        ),
                        array(
                            'key' => 'field_about_section2_text',
                            'label' => 'Section 2 Text',
                            'name' => 'section2_text',
                            'type' => 'wysiwyg',
                            'tabs' => 'visual',
                            'toolbar' => 'basic',
                            'media_upload' => 0,
                        ),
                        array(
                            'key' => 'field_about_section3_title',
                            'label' => 'Section 3 Title',
                            'name' => 'section3_title',
                            'type' => 'text',
                            'default_value' => 'Vision et approche client',
                        ),
                        array(
                            'key' => 'field_about_section3_text',
                            'label' => 'Section 3 Text',
                            'name' => 'section3_text',
                            'type' => 'wysiwyg',
                            'tabs' => 'visual',
                            'toolbar' => 'basic',
                            'media_upload' => 0,
                        ),
                    ),
                ),
               
                // TAB 3: VALUES
                array(
                    'key' => 'field_about_tab_values',
                    'label' => '⭐ Company Values',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_about_values',
                    'label' => 'Company Values Section',
                    'name' => 'about_values',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_about_values_title',
                            'label' => 'Section Title',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Valeurs de la firme',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_values_bg',
                            'label' => 'Background Image',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_values_list',
                            'label' => 'Values List',
                            'name' => 'values_list',
                            'type' => 'repeater',
                            'layout' => 'table',
                            'button_label' => 'Ajouter une valeur',
                            'min' => 0,
                            'max' => 4,
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_value_icon',
                                    'label' => 'Icon',
                                    'name' => 'icon',
                                    'type' => 'text',
                                    'instructions' => 'FontAwesome class (ex: fa-lightbulb-o)',
                                    'default_value' => 'fa-lightbulb-o',
                                    'wrapper' => array('width' => '25'),
                                ),
                                array(
                                    'key' => 'field_value_title',
                                    'label' => 'Title',
                                    'name' => 'title',
                                    'type' => 'text',
                                    'wrapper' => array('width' => '25'),
                                ),
                                array(
                                    'key' => 'field_value_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 2,
                                    'wrapper' => array('width' => '50'),
                                ),
                            ),
                        ),
                    ),
                ),
               
                // TAB 4: TESTIMONIALS
                array(
                    'key' => 'field_about_tab_testimonials',
                    'label' => '💬 Testimonials',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_about_testimonials',
                    'label' => 'Testimonials Section',
                    'name' => 'about_testimonials',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_about_testimonials_title',
                            'label' => 'Section Title',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Témoignages',
                        ),
                        array(
                            'key' => 'field_about_testimonials_list',
                            'label' => 'Testimonials List',
                            'name' => 'testimonials_list',
                            'type' => 'repeater',
                            'layout' => 'block',
                            'button_label' => 'Ajouter un témoignage',
                            'min' => 0,
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_about_testimonial_text',
                                    'label' => 'Testimonial Text',
                                    'name' => 'text',
                                    'type' => 'textarea',
                                    'rows' => 4,
                                ),
                                array(
                                    'key' => 'field_about_testimonial_name',
                                    'label' => 'Client Name',
                                    'name' => 'name',
                                    'type' => 'text',
                                    'wrapper' => array('width' => '33'),
                                ),
                                array(
                                    'key' => 'field_about_testimonial_position',
                                    'label' => 'Position/Title',
                                    'name' => 'position',
                                    'type' => 'text',
                                    'wrapper' => array('width' => '33'),
                                ),
                                array(
                                    'key' => 'field_about_testimonial_image',
                                    'label' => 'Photo',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'thumbnail',
                                    'wrapper' => array('width' => '34'),
                                ),
                            ),
                        ),
                    ),
                ),
               
                // TAB 5: TEAM
                array(
                    'key' => 'field_about_tab_team',
                    'label' => '👥 Team Members',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_about_team',
                    'label' => 'Team Section',
                    'name' => 'about_team',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_about_team_title',
                            'label' => 'Section Title',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Notre équipe de direction',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_team_subtitle',
                            'label' => 'Subtitle',
                            'name' => 'subtitle',
                            'type' => 'textarea',
                            'default_value' => 'Une équipe expérimentée et complémentaire dédiée à la protection et à la croissance durable de votre patrimoine.',
                            'rows' => 2,
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_team_members',
                            'label' => 'Team Members',
                            'name' => 'team_members',
                            'type' => 'repeater',
                            'layout' => 'block',
                            'button_label' => 'Ajouter un membre',
                            'min' => 0,
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_team_member_name',
                                    'label' => 'Name',
                                    'name' => 'name',
                                    'type' => 'text',
                                    'wrapper' => array('width' => '50'),
                                ),
                                array(
                                    'key' => 'field_team_member_position',
                                    'label' => 'Position',
                                    'name' => 'position',
                                    'type' => 'text',
                                    'wrapper' => array('width' => '50'),
                                ),
                                array(
                                    'key' => 'field_team_member_photo',
                                    'label' => 'Photo',
                                    'name' => 'photo',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                ),
                            ),
                        ),
                    ),
                ),
               
                // TAB 6: CALL TO ACTION
                array(
                    'key' => 'field_about_tab_cta',
                    'label' => '📢 Call to Action',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_about_cta',
                    'label' => 'Call to Action Section',
                    'name' => 'about_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_about_cta_title',
                            'label' => 'Title',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Des questions ?',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_cta_button_text',
                            'label' => 'Button Text',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_cta_text',
                            'label' => 'Description',
                            'name' => 'text',
                            'type' => 'textarea',
                            'default_value' => 'Nous sommes là pour vous aider. Écrivez-nous ou appelez le +1 (123) 456-7890. Contactez nos experts en toute simplicité.',
                            'rows' => 2,
                        ),
                        array(
                            'key' => 'field_about_cta_button_link',
                            'label' => 'Button Link',
                            'name' => 'button_link',
                            'type' => 'page_link',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_about_cta_bg',
                            'label' => 'Background Image',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                            'wrapper' => array('width' => '50'),
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'about-us.php',
                    ),
                ),
            ),
            'style' => 'seamless',
            'label_placement' => 'top',
        ));
    }
}
 
add_action('acf/init', 'register_about_page_fields');

// ============================================
// 🎨 BANK ACCOUNT PAGE - ACF PRO Optimized
// ============================================

// Register ACF Fields for Bank Account Page
function register_bank_account_page_fields() {
    if(function_exists('acf_add_local_field_group')) {
       
        acf_add_local_field_group(array(
            'key' => 'group_bank_page',
            'title' => '🏦 Bank Account Page Content',
            'fields' => array(
               
                // TAB 1: BREADCRUMB / BANNER
                array(
                    'key' => 'field_bank_tab_breadcrumb',
                    'label' => '🏠 Breadcrumb / Banner',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_bank_breadcrumb',
                    'label' => 'Breadcrumb & Banner',
                    'name' => 'bank_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_bank_breadcrumb_title',
                            'label' => 'Page Title',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Comptes banques & planification successorale',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_bank_breadcrumb_subtitle',
                            'label' => 'Subtitle',
                            'name' => 'subtitle',
                            'type' => 'textarea',
                            'default_value' => 'Nous vous accompagnons pour optimiser vos comptes bancaires et structurer votre planification successorale, simplement et efficacement.',
                            'rows' => 2,
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_bank_breadcrumb_home',
                            'label' => 'Home Text',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                            'wrapper' => array('width' => '33'),
                        ),
                        array(
                            'key' => 'field_bank_breadcrumb_active',
                            'label' => 'Active Page',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'Nos services',
                            'wrapper' => array('width' => '33'),
                        ),
                        array(
                            'key' => 'field_bank_breadcrumb_bg_image',
                            'label' => 'Background Image',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                            'instructions' => 'Upload background image for banner section',
                            'wrapper' => array('width' => '34'),
                        ),
                    ),
                ),
               
                // TAB 2: SERVICES
                array(
                    'key' => 'field_bank_tab_services',
                    'label' => '💼 Services',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_bank_services',
                    'label' => 'Services Section',
                    'name' => 'bank_services',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_bank_services_list',
                            'label' => 'Services List',
                            'name' => 'services_list',
                            'type' => 'repeater',
                            'layout' => 'block',
                            'button_label' => 'Ajouter un service',
                            'min' => 0,
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_bank_service_title',
                                    'label' => 'Title',
                                    'name' => 'title',
                                    'type' => 'text',
                                    'wrapper' => array('width' => '50'),
                                ),
                                array(
                                    'key' => 'field_bank_service_lead',
                                    'label' => 'Lead Text',
                                    'name' => 'lead',
                                    'type' => 'textarea',
                                    'rows' => 2,
                                    'wrapper' => array('width' => '50'),
                                ),
                                array(
                                    'key' => 'field_bank_service_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_bank_service_image',
                                    'label' => 'Image',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                    'wrapper' => array('width' => '33'),
                                ),
                                array(
                                    'key' => 'field_bank_service_button_text',
                                    'label' => 'Button Text',
                                    'name' => 'button_text',
                                    'type' => 'text',
                                    'default_value' => 'En savoir plus sur les services',
                                    'wrapper' => array('width' => '33'),
                                ),
                                array(
                                    'key' => 'field_bank_service_button_link',
                                    'label' => 'Button Link',
                                    'name' => 'button_link',
                                    'type' => 'page_link',
                                    'wrapper' => array('width' => '34'),
                                ),
                                array(
                                    'key' => 'field_bank_service_bg_color',
                                    'label' => 'Background Color',
                                    'name' => 'bg_color',
                                    'type' => 'select',
                                    'choices' => array(
                                        'bg-light' => 'Light Background',
                                        'bg-white' => 'White Background',
                                    ),
                                    'default_value' => 'bg-light',
                                    'wrapper' => array('width' => '50'),
                                ),
                                array(
                                    'key' => 'field_bank_service_image_position',
                                    'label' => 'Image Position',
                                    'name' => 'image_position',
                                    'type' => 'select',
                                    'choices' => array(
                                        'left' => 'Left',
                                        'right' => 'Right',
                                    ),
                                    'default_value' => 'left',
                                    'wrapper' => array('width' => '50'),
                                ),
                            ),
                        ),
                    ),
                ),
               
                // TAB 3: CALL TO ACTION
                array(
                    'key' => 'field_bank_tab_cta',
                    'label' => '📢 Call to Action',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_bank_cta',
                    'label' => 'Call to Action Section',
                    'name' => 'bank_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_bank_cta_title',
                            'label' => 'Title',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Une question ?',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_bank_cta_button_text',
                            'label' => 'Button Text',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_bank_cta_text',
                            'label' => 'Description',
                            'name' => 'text',
                            'type' => 'textarea',
                            'default_value' => 'Nous sommes là pour vous aider. Envoyez-nous un e-mail ou appelez-nous au +012-345-6789. N\'hésitez pas à contacter notre expert.',
                            'rows' => 2,
                        ),
                        array(
                            'key' => 'field_bank_cta_button_link',
                            'label' => 'Button Link',
                            'name' => 'button_link',
                            'type' => 'page_link',
                            'wrapper' => array('width' => '50'),
                        ),
                        array(
                            'key' => 'field_bank_cta_bg',
                            'label' => 'Background Image',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                            'wrapper' => array('width' => '50'),
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'bank_account.php',
                    ),
                ),
            ),
            'style' => 'seamless',
            'label_placement' => 'top',
        ));
    }
}
 
add_action('acf/init', 'register_bank_account_page_fields');

// ============================================
// ACF - Blog Page Fields
// ============================================
function register_blog_page_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_blog_page',
            'title' => '📰 Blog Page',
            'fields' => array(
                // Tab 1: Breadcrumb
                array(
                    'key' => 'field_blog_tab_breadcrumb',
                    'label' => '🔖 Breadcrumb',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_blog_breadcrumb',
                    'label' => 'Configuration du breadcrumb',
                    'name' => 'blog_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_blog_breadcrumb_title',
                            'label' => 'Titre de la page',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Ressources / Blogue (Éducation clientèle)',
                        ),
                        array(
                            'key' => 'field_blog_breadcrumb_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 2,
                            'default_value' => 'Aligné avec l\'objectif de contenu éducatif et professionnel.',
                        ),
                        array(
                            'key' => 'field_blog_breadcrumb_home',
                            'label' => 'Texte Accueil',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                        ),
                        array(
                            'key' => 'field_blog_breadcrumb_parent',
                            'label' => 'Texte Parent',
                            'name' => 'parent',
                            'type' => 'text',
                            'default_value' => 'À propos',
                        ),
                        array(
                            'key' => 'field_blog_breadcrumb_active',
                            'label' => 'Texte actif',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'Blogue',
                        ),
                        array(
                            'key' => 'field_blog_breadcrumb_bg',
                            'label' => 'Image de fond',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),

                // Tab 2: Articles
                array(
                    'key' => 'field_blog_tab_articles',
                    'label' => '📄 Articles',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_blog_articles',
                    'label' => 'Articles de Blog',
                    'name' => 'blog_articles',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_blog_articles_items',
                            'label' => 'Articles',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un article',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_blog_article_image',
                                    'label' => 'Image',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                ),
                                array(
                                    'key' => 'field_blog_article_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_blog_article_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_blog_article_link',
                                    'label' => 'Lien',
                                    'name' => 'link',
                                    'type' => 'url',
                                ),
                                array(
                                    'key' => 'field_blog_article_anchor',
                                    'label' => 'Ancre (ID)',
                                    'name' => 'anchor',
                                    'type' => 'text',
                                    'instructions' => 'Ex: articles, conseils, demystification',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 3: Témoignages
                array(
                    'key' => 'field_blog_tab_testimonials',
                    'label' => '⭐ Témoignages',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_blog_testimonials',
                    'label' => 'Témoignages',
                    'name' => 'blog_testimonials',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_blog_testimonials_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Témoignages clients (confiance sociale)',
                        ),
                        array(
                            'key' => 'field_blog_testimonials_items',
                            'label' => 'Témoignages',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un témoignage',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_blog_testimonial_text',
                                    'label' => 'Témoignage',
                                    'name' => 'text',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_blog_testimonial_name',
                                    'label' => 'Nom',
                                    'name' => 'name',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_blog_testimonial_position',
                                    'label' => 'Poste/Profession',
                                    'name' => 'position',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 4: Sidebar & CTA
                array(
                    'key' => 'field_blog_tab_sidebar',
                    'label' => '🗂️ Sidebar & CTA',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_blog_sidebar',
                    'label' => 'Sidebar',
                    'name' => 'blog_sidebar',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_blog_sidebar_form_title',
                            'label' => 'Titre du formulaire',
                            'name' => 'form_title',
                            'type' => 'text',
                            'default_value' => 'Formulaire client — Proximité du site',
                        ),
                        array(
                            'key' => 'field_blog_sidebar_form_text',
                            'label' => 'Texte du formulaire',
                            'name' => 'form_text',
                            'type' => 'textarea',
                            'rows' => 2,
                            'default_value' => 'Partagez vos besoins et objectifs via notre formulaire pour être recontacté rapidement par un conseiller.',
                        ),
                        array(
                            'key' => 'field_blog_sidebar_form_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'form_button_text',
                            'type' => 'text',
                            'default_value' => 'Remplir le formulaire',
                        ),
                        array(
                            'key' => 'field_blog_sidebar_form_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'form_button_link',
                            'type' => 'page_link',
                        ),
                        array(
                            'key' => 'field_blog_sidebar_menu_title',
                            'label' => 'Titre du sommaire',
                            'name' => 'menu_title',
                            'type' => 'text',
                            'default_value' => 'Sommaire',
                        ),
                    ),
                ),
                array(
                    'key' => 'field_blog_cta',
                    'label' => 'Call to Action',
                    'name' => 'blog_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_blog_cta_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Une question ?',
                        ),
                        array(
                            'key' => 'field_blog_cta_text',
                            'label' => 'Texte',
                            'name' => 'text',
                            'type' => 'textarea',
                            'rows' => 2,
                            'default_value' => 'Nous sommes là pour vous aider.',
                        ),
                        array(
                            'key' => 'field_blog_cta_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                        ),
                        array(
                            'key' => 'field_blog_cta_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'button_link',
                            'type' => 'page_link',
                        ),
                        array(
                            'key' => 'field_blog_cta_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'blog.php',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_blog_page_fields');

// ============================================
// ACF - Contact Page Fields
// ============================================

function register_contact_page_fields() {
    acf_add_local_field_group(array(
        'key' => 'group_contact_page',
        'title' => '📞 Contact Page',
        'fields' => array(
            // Tab 1: Breadcrumb
            array(
                'key' => 'field_contact_tab_breadcrumb',
                'label' => '🔖 Breadcrumb',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_contact_breadcrumb',
                'label' => 'Breadcrumb',
                'name' => 'contact_breadcrumb',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_contact_breadcrumb_title',
                        'label' => 'Titre de la page',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Contacter FinanceCorp',
                    ),
                    array(
                        'key' => 'field_contact_breadcrumb_subtitle',
                        'label' => 'Sous-titre',
                        'name' => 'subtitle',
                        'type' => 'textarea',
                        'rows' => 2,
                        'default_value' => 'Souhaitez-vous passer nous dire bonjour ?',
                    ),
                    array(
                        'key' => 'field_contact_breadcrumb_home',
                        'label' => 'Texte accueil',
                        'name' => 'home',
                        'type' => 'text',
                        'default_value' => 'Accueil',
                    ),
                    array(
                        'key' => 'field_contact_breadcrumb_active',
                        'label' => 'Texte actif',
                        'name' => 'active',
                        'type' => 'text',
                        'default_value' => 'Nous contacter',
                    ),
                    array(
                        'key' => 'field_contact_breadcrumb_bg',
                        'label' => 'Image de fond',
                        'name' => 'background_image',
                        'type' => 'image',
                        'return_format' => 'url',
                        'preview_size' => 'large',
                    ),
                ),
            ),
            // Tab 2: Main Content
            array(
                'key' => 'field_contact_tab_content',
                'label' => '📄 Contenu Principal',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_contact_main_content',
                'label' => 'Contenu principal',
                'name' => 'contact_main_content',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_contact_section_title',
                        'label' => 'Titre de la section',
                        'name' => 'section_title',
                        'type' => 'text',
                        'default_value' => 'Nous contacter',
                    ),
                    array(
                        'key' => 'field_contact_intro_text',
                        'label' => 'Texte d\'introduction',
                        'name' => 'intro_text',
                        'type' => 'textarea',
                        'rows' => 3,
                        'default_value' => 'Vous souhaitez collaborer avec nous ou obtenir plus de détails ? Laissez-nous un message et nous vous répondrons rapidement.',
                    ),
                ),
            ),
            // Tab 3: Contact Details
            array(
                'key' => 'field_contact_tab_details',
                'label' => '📍 Coordonnées',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_contact_details',
                'label' => 'Coordonnées',
                'name' => 'contact_details',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_contact_address',
                        'label' => 'Adresse',
                        'name' => 'address',
                        'type' => 'text',
                        'default_value' => 'Mirabel, QC (Canada)',
                    ),
                    array(
                        'key' => 'field_contact_phone',
                        'label' => 'Téléphone',
                        'name' => 'phone',
                        'type' => 'text',
                        'default_value' => '450-543-4082',
                    ),
                    array(
                        'key' => 'field_contact_email',
                        'label' => 'Email',
                        'name' => 'email',
                        'type' => 'email',
                        'default_value' => 'info@sitename.com',
                    ),
                    array(
                        'key' => 'field_contact_hours',
                        'label' => 'Heures d\'ouverture',
                        'name' => 'hours',
                        'type' => 'text',
                        'default_value' => 'Sam - Jeu : 8 h - 19 h',
                    ),
                ),
            ),
            // Tab 4: Form Options
            array(
                'key' => 'field_contact_tab_form',
                'label' => '📝 Formulaire',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_contact_form',
                'label' => 'Options du formulaire',
                'name' => 'contact_form',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_contact_form_services_title',
                        'label' => 'Titre section services',
                        'name' => 'services_title',
                        'type' => 'text',
                        'default_value' => 'Services qui vous intéressent',
                    ),
                    array(
                        'key' => 'field_contact_form_services',
                        'label' => 'Services (checkboxes)',
                        'name' => 'services_list',
                        'type' => 'repeater',
                        'min' => 1,
                        'layout' => 'table',
                        'button_label' => 'Ajouter un service',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_contact_service_label',
                                'label' => 'Libellé',
                                'name' => 'service_label',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_contact_service_value',
                                'label' => 'Valeur',
                                'name' => 'service_value',
                                'type' => 'text',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_contact_form_reach_label',
                        'label' => 'Label "Meilleur moment"',
                        'name' => 'reach_label',
                        'type' => 'text',
                        'default_value' => 'Meilleur moment pour vous joindre',
                    ),
                    array(
                        'key' => 'field_contact_form_hear_label',
                        'label' => 'Label "Comment nous avez-vous connu"',
                        'name' => 'hear_label',
                        'type' => 'text',
                        'default_value' => 'Comment nous avez-vous connu',
                    ),
                ),
            ),
            // Tab 5: Google Maps
            array(
                'key' => 'field_contact_tab_map',
                'label' => '🗺️ Carte',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_contact_map',
                'label' => 'Carte Google Maps',
                'name' => 'contact_map',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_contact_map_enabled',
                        'label' => 'Activer la carte',
                        'name' => 'enabled',
                        'type' => 'true_false',
                        'default_value' => 1,
                        'ui' => 1,
                    ),
                    array(
                        'key' => 'field_contact_map_api_key',
                        'label' => 'Clé API Google Maps',
                        'name' => 'api_key',
                        'type' => 'text',
                        'instructions' => 'Clé API pour Google Maps',
                    ),
                    array(
                        'key' => 'field_contact_map_latitude',
                        'label' => 'Latitude',
                        'name' => 'latitude',
                        'type' => 'text',
                        'instructions' => 'Coordonnées GPS - Latitude',
                    ),
                    array(
                        'key' => 'field_contact_map_longitude',
                        'label' => 'Longitude',
                        'name' => 'longitude',
                        'type' => 'text',
                        'instructions' => 'Coordonnées GPS - Longitude',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'contact.php',
                ),
            ),
        ),
    ));
}
add_action('acf/init', 'register_contact_page_fields');

// ============================================
// ACF - FAQs Page Fields
// ============================================

// Groupe 1: Banner FAQs
acf_add_local_field_group(array(
    'key' => 'group_faqs_banner',
    'title' => 'Bannière FAQs',
    'fields' => array(
        array(
            'key' => 'field_faqs_banner_title',
            'label' => 'Titre de la page',
            'name' => 'faqs_banner_title',
            'type' => 'text',
            'default_value' => 'Frequently Ask Questions',
        ),
        array(
            'key' => 'field_faqs_banner_description',
            'label' => 'Description',
            'name' => 'faqs_banner_description',
            'type' => 'textarea',
            'rows' => 2,
            'default_value' => 'To ventore veritatis et quasi architecto beatae vitae dicta et quasi architecto beatae vitae dicta.',
        ),
        array(
            'key' => 'field_faqs_banner_image',
            'label' => 'Image de fond',
            'name' => 'faqs_banner_image',
            'type' => 'image',
            'return_format' => 'url',
            'preview_size' => 'large',
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'page_template',
                'operator' => '==',
                'value' => 'faqs.php',
            ),
        ),
    ),
));

// Groupe 2: Section Questions Générales
acf_add_local_field_group(array(
    'key' => 'group_faqs_general',
    'title' => 'Section Questions Générales',
    'fields' => array(
        array(
            'key' => 'field_faqs_general_title',
            'label' => 'Titre de la section',
            'name' => 'faqs_general_title',
            'type' => 'text',
            'default_value' => 'General Questions',
        ),
        array(
            'key' => 'field_faqs_general_description',
            'label' => 'Description',
            'name' => 'faqs_general_description',
            'type' => 'textarea',
            'rows' => 2,
            'default_value' => 'All you need to know about our support and how to do it.',
        ),
        array(
            'key' => 'field_faqs_general_repeater',
            'label' => 'Questions',
            'name' => 'faqs_general_items',
            'type' => 'repeater',
            'min' => 1,
            'layout' => 'block',
            'button_label' => 'Ajouter une question',
            'sub_fields' => array(
                array(
                    'key' => 'field_faqs_general_question',
                    'label' => 'Question',
                    'name' => 'question',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_faqs_general_answer',
                    'label' => 'Réponse',
                    'name' => 'answer',
                    'type' => 'textarea',
                    'rows' => 3,
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'page_template',
                'operator' => '==',
                'value' => 'faqs.php',
            ),
        ),
    ),
));

// Groupe 3: Section Autres Questions
acf_add_local_field_group(array(
    'key' => 'group_faqs_other',
    'title' => 'Section Autres Questions',
    'fields' => array(
        array(
            'key' => 'field_faqs_other_title',
            'label' => 'Titre de la section',
            'name' => 'faqs_other_title',
            'type' => 'text',
            'default_value' => 'Other Questions',
        ),
        array(
            'key' => 'field_faqs_other_description',
            'label' => 'Description',
            'name' => 'faqs_other_description',
            'type' => 'textarea',
            'rows' => 2,
            'default_value' => 'The answers on most common questions are described bellow.',
        ),
        array(
            'key' => 'field_faqs_other_repeater',
            'label' => 'Questions',
            'name' => 'faqs_other_items',
            'type' => 'repeater',
            'min' => 1,
            'layout' => 'block',
            'button_label' => 'Ajouter une question',
            'sub_fields' => array(
                array(
                    'key' => 'field_faqs_other_question',
                    'label' => 'Question',
                    'name' => 'question',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_faqs_other_answer',
                    'label' => 'Réponse',
                    'name' => 'answer',
                    'type' => 'textarea',
                    'rows' => 3,
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'page_template',
                'operator' => '==',
                'value' => 'faqs.php',
            ),
        ),
    ),
));

// Groupe 4: Section Accordéon
acf_add_local_field_group(array(
    'key' => 'group_faqs_accordion',
    'title' => 'Section Accordéon FAQ',
    'fields' => array(
        array(
            'key' => 'field_faqs_accordion_title',
            'label' => 'Titre de la section',
            'name' => 'faqs_accordion_title',
            'type' => 'text',
            'default_value' => 'Frequently Answers & Questions',
        ),
        array(
            'key' => 'field_faqs_accordion_description',
            'label' => 'Description',
            'name' => 'faqs_accordion_description',
            'type' => 'textarea',
            'rows' => 2,
            'default_value' => 'These are just some of the most common questions we get asked. For anything else, please contact us.',
        ),
        array(
            'key' => 'field_faqs_accordion_repeater',
            'label' => 'Questions Accordéon',
            'name' => 'faqs_accordion_items',
            'type' => 'repeater',
            'min' => 1,
            'layout' => 'block',
            'button_label' => 'Ajouter une question',
            'sub_fields' => array(
                array(
                    'key' => 'field_faqs_accordion_question',
                    'label' => 'Question',
                    'name' => 'question',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_faqs_accordion_answer',
                    'label' => 'Réponse',
                    'name' => 'answer',
                    'type' => 'wysiwyg',
                    'tabs' => 'all',
                    'toolbar' => 'basic',
                    'media_upload' => 0,
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'page_template',
                'operator' => '==',
                'value' => 'faqs.php',
            ),
        ),
    ),
));

// Groupe 5: Call to Action FAQs
acf_add_local_field_group(array(
    'key' => 'group_faqs_cta',
    'title' => 'Call to Action',
    'fields' => array(
        array(
            'key' => 'field_faqs_cta_title',
            'label' => 'Titre',
            'name' => 'faqs_cta_title',
            'type' => 'text',
            'default_value' => 'Have any Question?',
        ),
        array(
            'key' => 'field_faqs_cta_text',
            'label' => 'Texte',
            'name' => 'faqs_cta_text',
            'type' => 'textarea',
            'rows' => 2,
            'default_value' => 'We\'re here to help. Send us an email or call us at +012-345-6789. Please feel free to contact our expert.',
        ),
        array(
            'key' => 'field_faqs_cta_button_text',
            'label' => 'Texte du bouton',
            'name' => 'faqs_cta_button_text',
            'type' => 'text',
            'default_value' => 'Contact Us',
        ),
        array(
            'key' => 'field_faqs_cta_button_link',
            'label' => 'Lien du bouton',
            'name' => 'faqs_cta_button_link',
            'type' => 'page_link',
        ),
        array(
            'key' => 'field_faqs_cta_bg_image',
            'label' => 'Image de fond',
            'name' => 'faqs_cta_bg_image',
            'type' => 'image',
            'return_format' => 'url',
            'preview_size' => 'large',
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'page_template',
                'operator' => '==',
                'value' => 'faqs.php',
            ),
        ),
    ),
));

// ============================================
// ACF - Financial Strategies Page Fields
// ============================================

function register_financial_page_fields() {
    acf_add_local_field_group(array(
        'key' => 'group_financial_page',
        'title' => '📊 Stratégies Financières Page',
        'fields' => array(
            // Tab 1: Breadcrumb
            array(
                'key' => 'field_financial_tab_breadcrumb',
                'label' => '🔖 Breadcrumb',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_financial_breadcrumb',
                'label' => 'Breadcrumb',
                'name' => 'financial_breadcrumb',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_financial_breadcrumb_title',
                        'label' => 'Titre de la page',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Stratégies financières intégrées',
                    ),
                    array(
                        'key' => 'field_financial_breadcrumb_subtitle',
                        'label' => 'Sous-titre',
                        'name' => 'subtitle',
                        'type' => 'textarea',
                        'rows' => 2,
                        'default_value' => 'Diagnostic & planification, vision à long terme et gestion structurée.',
                    ),
                    array(
                        'key' => 'field_financial_breadcrumb_home',
                        'label' => 'Texte accueil',
                        'name' => 'home',
                        'type' => 'text',
                        'default_value' => 'Accueil',
                    ),
                    array(
                        'key' => 'field_financial_breadcrumb_active',
                        'label' => 'Texte actif',
                        'name' => 'active',
                        'type' => 'text',
                        'default_value' => 'Services',
                    ),
                    array(
                        'key' => 'field_financial_breadcrumb_bg',
                        'label' => 'Image de fond',
                        'name' => 'background_image',
                        'type' => 'image',
                        'return_format' => 'url',
                        'preview_size' => 'large',
                    ),
                ),
            ),
            // Tab 2: Services
            array(
                'key' => 'field_financial_tab_services',
                'label' => '🛠️ Services',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_financial_services',
                'label' => 'Section Services',
                'name' => 'financial_services',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_financial_section_title',
                        'label' => 'Titre de la section',
                        'name' => 'section_title',
                        'type' => 'text',
                        'default_value' => 'Stratégies financières intégrées',
                    ),
                    array(
                        'key' => 'field_financial_section_subtitle',
                        'label' => 'Sous-titre',
                        'name' => 'section_subtitle',
                        'type' => 'text',
                        'default_value' => 'Diagnostic & planification • Vision à long terme • Gestion de patrimoine structurée.',
                    ),
                    array(
                        'key' => 'field_financial_services_repeater',
                        'label' => 'Services',
                        'name' => 'services_list',
                        'type' => 'repeater',
                        'min' => 1,
                        'layout' => 'block',
                        'button_label' => 'Ajouter un service',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_financial_service_image',
                                'label' => 'Image',
                                'name' => 'image',
                                'type' => 'image',
                                'return_format' => 'url',
                                'preview_size' => 'medium',
                            ),
                            array(
                                'key' => 'field_financial_service_title',
                                'label' => 'Titre',
                                'name' => 'title',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_financial_service_description',
                                'label' => 'Description',
                                'name' => 'description',
                                'type' => 'textarea',
                                'rows' => 2,
                            ),
                            array(
                                'key' => 'field_financial_service_link',
                                'label' => 'Lien',
                                'name' => 'link',
                                'type' => 'page_link',
                            ),
                        ),
                    ),
                ),
            ),
            // Tab 3: CTA
            array(
                'key' => 'field_financial_tab_cta',
                'label' => '📣 Call to Action',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            array(
                'key' => 'field_financial_cta',
                'label' => 'Call to Action',
                'name' => 'financial_cta',
                'type' => 'group',
                'layout' => 'block',
                'sub_fields' => array(
                    array(
                        'key' => 'field_financial_cta_title',
                        'label' => 'Titre',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Des questions ?',
                    ),
                    array(
                        'key' => 'field_financial_cta_text',
                        'label' => 'Texte',
                        'name' => 'text',
                        'type' => 'textarea',
                        'rows' => 2,
                        'default_value' => 'Nous sommes là pour vous aider. Écrivez-nous ou appelez le +1 (123) 456-7890. Contactez nos experts en toute simplicité.',
                    ),
                    array(
                        'key' => 'field_financial_cta_button_text',
                        'label' => 'Texte du bouton',
                        'name' => 'button_text',
                        'type' => 'text',
                        'default_value' => 'Nous contacter',
                    ),
                    array(
                        'key' => 'field_financial_cta_button_link',
                        'label' => 'Lien du bouton',
                        'name' => 'button_link',
                        'type' => 'page_link',
                    ),
                    array(
                        'key' => 'field_financial_cta_bg_image',
                        'label' => 'Image de fond',
                        'name' => 'background_image',
                        'type' => 'image',
                        'return_format' => 'url',
                        'preview_size' => 'large',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'financial_strategies.php',
                ),
            ),
        ),
    ));
}
add_action('acf/init', 'register_financial_page_fields');

// ============================================
// ACF - Group Insurance Page Fields
// ============================================
function register_group_insurance_page_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_insurance_page',
            'title' => '🏛️ Assurances Collectives Page',
            'fields' => array(
                // Tab 1: Breadcrumb
                array(
                    'key' => 'field_insurance_tab_breadcrumb',
                    'label' => '🔖 Breadcrumb',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_insurance_breadcrumb',
                    'label' => 'Configuration du breadcrumb',
                    'name' => 'insurance_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_insurance_breadcrumb_title',
                            'label' => 'Titre de la bannière',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Assurances et rentes collectives',
                        ),
                        array(
                            'key' => 'field_insurance_breadcrumb_subtitle',
                            'label' => 'Sous-titre',
                            'name' => 'subtitle',
                            'type' => 'textarea',
                            'rows' => 2,
                            'default_value' => 'Solutions pour entreprises, avantages employés et optimisation fiscale.',
                        ),
                        array(
                            'key' => 'field_insurance_breadcrumb_home',
                            'label' => 'Texte Accueil',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                        ),
                        array(
                            'key' => 'field_insurance_breadcrumb_parent',
                            'label' => 'Texte Parent',
                            'name' => 'parent',
                            'type' => 'text',
                            'default_value' => 'Services',
                        ),
                        array(
                            'key' => 'field_insurance_breadcrumb_active',
                            'label' => 'Texte actif',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'Collectifs',
                        ),
                        array(
                            'key' => 'field_insurance_breadcrumb_bg',
                            'label' => 'Image de fond',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),

                // Tab 2: Contenu Principal
                array(
                    'key' => 'field_insurance_tab_content',
                    'label' => '📄 Contenu Principal',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_insurance_content',
                    'label' => 'Contenu de la page',
                    'name' => 'insurance_content',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_insurance_content_main_title',
                            'label' => 'Titre principal',
                            'name' => 'main_title',
                            'type' => 'text',
                            'default_value' => 'Assurances et rentes collectives',
                        ),
                        array(
                            'key' => 'field_insurance_content_lead',
                            'label' => 'Texte principal (lead)',
                            'name' => 'lead',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Des régimes collectifs performants pour attirer et fidéliser vos talents tout en maîtrisant les coûts.',
                        ),
                        array(
                            'key' => 'field_insurance_content_sections',
                            'label' => 'Sections de contenu',
                            'name' => 'sections',
                            'type' => 'repeater',
                            'min' => 1,
                            'max' => 4,
                            'layout' => 'block',
                            'button_label' => 'Ajouter une section',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_insurance_section_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_insurance_section_content',
                                    'label' => 'Contenu',
                                    'name' => 'content',
                                    'type' => 'wysiwyg',
                                    'tabs' => 'all',
                                    'toolbar' => 'basic',
                                    'media_upload' => 0,
                                ),
                                array(
                                    'key' => 'field_insurance_section_title_color',
                                    'label' => 'Couleur du titre',
                                    'name' => 'title_color',
                                    'type' => 'select',
                                    'choices' => array(
                                        '' => 'Normal',
                                        'color-primary' => 'Couleur primaire',
                                        'color-secondary' => 'Couleur secondaire',
                                    ),
                                    'default_value' => '',
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_insurance_content_accordion',
                            'label' => 'Éléments accordéon',
                            'name' => 'accordion_items',
                            'type' => 'repeater',
                            'min' => 0,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un élément accordéon',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_insurance_accordion_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_insurance_accordion_content',
                                    'label' => 'Contenu',
                                    'name' => 'content',
                                    'type' => 'wysiwyg',
                                    'tabs' => 'all',
                                    'toolbar' => 'basic',
                                    'media_upload' => 0,
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_insurance_content_image',
                            'label' => 'Image dans le contenu',
                            'name' => 'content_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                        ),
                    ),
                ),

                // Tab 3: Sidebar
                array(
                    'key' => 'field_insurance_tab_sidebar',
                    'label' => '🗂️ Sidebar',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_insurance_sidebar',
                    'label' => 'Configuration de la sidebar',
                    'name' => 'insurance_sidebar',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_insurance_sidebar_menu_title',
                            'label' => 'Titre du menu',
                            'name' => 'menu_title',
                            'type' => 'text',
                            'default_value' => 'Nos solutions et services',
                        ),
                        array(
                            'key' => 'field_insurance_sidebar_menu_items',
                            'label' => 'Éléments du menu',
                            'name' => 'menu_items',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'table',
                            'button_label' => 'Ajouter un élément',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_insurance_menu_item_text',
                                    'label' => 'Texte',
                                    'name' => 'text',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_insurance_menu_item_link',
                                    'label' => 'Lien',
                                    'name' => 'link',
                                    'type' => 'page_link',
                                ),
                                array(
                                    'key' => 'field_insurance_menu_item_active',
                                    'label' => 'Actif',
                                    'name' => 'active',
                                    'type' => 'true_false',
                                    'default_value' => 0,
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_insurance_sidebar_widgets',
                            'label' => 'Widgets de la sidebar',
                            'name' => 'widgets',
                            'type' => 'repeater',
                            'min' => 0,
                            'max' => 3,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un widget',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_insurance_widget_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_insurance_widget_content',
                                    'label' => 'Contenu',
                                    'name' => 'content',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_insurance_widget_button_text',
                                    'label' => 'Texte du bouton',
                                    'name' => 'button_text',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_insurance_widget_button_link',
                                    'label' => 'Lien du bouton',
                                    'name' => 'button_link',
                                    'type' => 'page_link',
                                ),
                                array(
                                    'key' => 'field_insurance_widget_bg_image',
                                    'label' => 'Image de fond',
                                    'name' => 'bg_image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                ),
                                array(
                                    'key' => 'field_insurance_widget_style',
                                    'label' => 'Style du widget',
                                    'name' => 'style',
                                    'type' => 'select',
                                    'choices' => array(
                                        'light' => 'Light (avec image)',
                                        'secondary' => 'Secondaire (couleur unie)',
                                        'primary' => 'Primaire (couleur unie)',
                                    ),
                                    'default_value' => 'light',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 4: CTA
                array(
                    'key' => 'field_insurance_tab_cta',
                    'label' => '📣 Call to Action',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_insurance_cta',
                    'label' => 'Configuration du CTA',
                    'name' => 'insurance_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_insurance_cta_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Des questions ?',
                        ),
                        array(
                            'key' => 'field_insurance_cta_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Nous sommes là pour vous aider. Écrivez-nous ou appelez-nous. Notre équipe se fera un plaisir de vous répondre.',
                        ),
                        array(
                            'key' => 'field_insurance_cta_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                        ),
                        array(
                            'key' => 'field_insurance_cta_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'button_link',
                            'type' => 'page_link',
                        ),
                        array(
                            'key' => 'field_insurance_cta_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'group_insurance.php',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_group_insurance_page_fields');

// ============================================
// ACF - Insurance Page Fields (Assurances de personnes)
// ============================================
function register_insurance_page_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_insurance_persons_page',
            'title' => '🏥 Assurances de Personnes Page',
            'fields' => array(
                // Tab 1: Breadcrumb
                array(
                    'key' => 'field_insurance_persons_tab_breadcrumb',
                    'label' => '🔖 Breadcrumb',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_insurance_persons_breadcrumb',
                    'label' => 'Configuration du breadcrumb',
                    'name' => 'insurance_persons_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_insurance_persons_breadcrumb_title',
                            'label' => 'Titre de la bannière',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Assurances de personnes',
                        ),
                        array(
                            'key' => 'field_insurance_persons_breadcrumb_subtitle',
                            'label' => 'Sous-titre',
                            'name' => 'subtitle',
                            'type' => 'text',
                            'default_value' => 'Vie, Invalidité, Tombes de maladies.',
                        ),
                        array(
                            'key' => 'field_insurance_persons_breadcrumb_home',
                            'label' => 'Texte Accueil',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                        ),
                        array(
                            'key' => 'field_insurance_persons_breadcrumb_active',
                            'label' => 'Texte actif',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'Services',
                        ),
                        array(
                            'key' => 'field_insurance_persons_breadcrumb_bg',
                            'label' => 'Image de fond',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),

                // Tab 2: Services
                array(
                    'key' => 'field_insurance_persons_tab_services',
                    'label' => '📄 Services',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_insurance_persons_services',
                    'label' => 'Sections de Services',
                    'name' => 'insurance_persons_services',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_insurance_persons_services_items',
                            'label' => 'Services',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'block',
                            'button_label' => 'Ajouter un service',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_insurance_service_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_insurance_service_lead',
                                    'label' => 'Texte principal (lead)',
                                    'name' => 'lead',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_insurance_service_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_insurance_service_button_text',
                                    'label' => 'Texte du bouton',
                                    'name' => 'button_text',
                                    'type' => 'text',
                                    'default_value' => 'En savoir plus',
                                ),
                                array(
                                    'key' => 'field_insurance_service_button_link',
                                    'label' => 'Lien du bouton',
                                    'name' => 'button_link',
                                    'type' => 'page_link',
                                ),
                                array(
                                    'key' => 'field_insurance_service_image',
                                    'label' => 'Image',
                                    'name' => 'image',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'medium',
                                ),
                                array(
                                    'key' => 'field_insurance_service_layout',
                                    'label' => 'Position de l\'image',
                                    'name' => 'layout',
                                    'type' => 'select',
                                    'choices' => array(
                                        'left' => 'Gauche',
                                        'right' => 'Droite',
                                    ),
                                    'default_value' => 'left',
                                ),
                                array(
                                    'key' => 'field_insurance_service_bg_color',
                                    'label' => 'Couleur de fond',
                                    'name' => 'bg_color',
                                    'type' => 'select',
                                    'choices' => array(
                                        'light' => 'Clair',
                                        'white' => 'Blanc',
                                    ),
                                    'default_value' => 'light',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 3: CTA
                array(
                    'key' => 'field_insurance_persons_tab_cta',
                    'label' => '📣 Call to Action',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_insurance_persons_cta',
                    'label' => 'Configuration du CTA',
                    'name' => 'insurance_persons_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_insurance_persons_cta_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Des questions ?',
                        ),
                        array(
                            'key' => 'field_insurance_persons_cta_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Nous sommes là pour vous aider.',
                        ),
                        array(
                            'key' => 'field_insurance_persons_cta_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                        ),
                        array(
                            'key' => 'field_insurance_persons_cta_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'button_link',
                            'type' => 'page_link',
                        ),
                        array(
                            'key' => 'field_insurance_persons_cta_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'insurance.php',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_insurance_page_fields');

// ============================================
// ACF - Investments Page Fields
// ============================================
function register_investments_page_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_investments_page',
            'title' => '💼 Investissements Page',
            'fields' => array(
                // Tab 1: Breadcrumb
                array(
                    'key' => 'field_investments_tab_breadcrumb',
                    'label' => '🔖 Breadcrumb',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_investments_breadcrumb',
                    'label' => 'Configuration du breadcrumb',
                    'name' => 'investments_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_investments_breadcrumb_title',
                            'label' => 'Titre de la bannière',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Investissements et valeurs mobilières',
                        ),
                        array(
                            'key' => 'field_investments_breadcrumb_subtitle',
                            'label' => 'Sous-titre',
                            'name' => 'subtitle',
                            'type' => 'text',
                            'default_value' => 'Portefeuilles diversifiés, profil de risque et aide à la décision.',
                        ),
                        array(
                            'key' => 'field_investments_breadcrumb_home',
                            'label' => 'Texte Accueil',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                        ),
                        array(
                            'key' => 'field_investments_breadcrumb_parent',
                            'label' => 'Texte Parent',
                            'name' => 'parent',
                            'type' => 'text',
                            'default_value' => 'Services',
                        ),
                        array(
                            'key' => 'field_investments_breadcrumb_active',
                            'label' => 'Texte actif',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'Investissements et valeurs mobilières',
                        ),
                        array(
                            'key' => 'field_investments_breadcrumb_bg',
                            'label' => 'Image de fond',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),

                // Tab 2: Contenu Principal
                array(
                    'key' => 'field_investments_tab_content',
                    'label' => '📄 Contenu Principal',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_investments_intro',
                    'label' => 'Section Introduction',
                    'name' => 'investments_intro',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_investments_intro_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Investissements et valeurs mobilières',
                        ),
                        array(
                            'key' => 'field_investments_intro_image',
                            'label' => 'Image',
                            'name' => 'image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                        ),
                        array(
                            'key' => 'field_investments_intro_content',
                            'label' => 'Contenu',
                            'name' => 'content',
                            'type' => 'wysiwyg',
                            'tabs' => 'all',
                            'toolbar' => 'basic',
                            'media_upload' => 0,
                        ),
                    ),
                ),
                array(
                    'key' => 'field_investments_boxes',
                    'label' => 'Section Boxes (3 Avantages)',
                    'name' => 'investments_boxes',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_investments_boxes_items',
                            'label' => 'Boxes',
                            'name' => 'items',
                            'type' => 'repeater',
                            'min' => 3,
                            'max' => 3,
                            'layout' => 'block',
                            'button_label' => 'Ajouter une box',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_investments_box_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_investments_box_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_investments_box_icon',
                                    'label' => 'Icône graphique',
                                    'name' => 'icon',
                                    'type' => 'image',
                                    'return_format' => 'url',
                                    'preview_size' => 'thumbnail',
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_investments_cta_mid',
                    'label' => 'Call to Action Intermédiaire',
                    'name' => 'investments_cta_mid',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_investments_cta_mid_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Besoin d\'un accompagnement professionnel pour vos investissements ?',
                        ),
                        array(
                            'key' => 'field_investments_cta_mid_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                        ),
                        array(
                            'key' => 'field_investments_cta_mid_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'button_link',
                            'type' => 'page_link',
                        ),
                    ),
                ),

                // Tab 3: Services
                array(
                    'key' => 'field_investments_tab_services',
                    'label' => '🛠️ Services',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_investments_service',
                    'label' => 'Section Service Client',
                    'name' => 'investments_service',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_investments_service_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Un service client d\'exception',
                        ),
                        array(
                            'key' => 'field_investments_service_image',
                            'label' => 'Image',
                            'name' => 'image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'medium',
                        ),
                        array(
                            'key' => 'field_investments_service_content',
                            'label' => 'Contenu',
                            'name' => 'content',
                            'type' => 'wysiwyg',
                            'tabs' => 'all',
                            'toolbar' => 'basic',
                            'media_upload' => 0,
                        ),
                        array(
                            'key' => 'field_investments_features_items',
                            'label' => 'Features (3 icônes)',
                            'name' => 'features',
                            'type' => 'repeater',
                            'min' => 3,
                            'max' => 3,
                            'layout' => 'table',
                            'button_label' => 'Ajouter une feature',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_investments_feature_icon',
                                    'label' => 'Icône FontAwesome',
                                    'name' => 'icon',
                                    'type' => 'text',
                                    'instructions' => 'Ex: fa-bar-chart-o',
                                ),
                                array(
                                    'key' => 'field_investments_feature_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_investments_feature_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 2,
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_investments_details',
                    'label' => 'Section Services Détaillés',
                    'name' => 'investments_details',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_investments_details_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Nos services d\'investissement comprennent :',
                        ),
                        array(
                            'key' => 'field_investments_details_intro',
                            'label' => 'Texte d\'introduction',
                            'name' => 'intro',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Notre équipe met en œuvre une méthodologie éprouvée alliant recherche, discipline et transparence afin de protéger et développer votre patrimoine.',
                        ),
                        array(
                            'key' => 'field_investments_details_list_1',
                            'label' => 'Liste 1',
                            'name' => 'list_1',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'table',
                            'button_label' => 'Ajouter un élément',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_investments_list_1_item',
                                    'label' => 'Élément',
                                    'name' => 'item',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_investments_details_list_2',
                            'label' => 'Liste 2',
                            'name' => 'list_2',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'table',
                            'button_label' => 'Ajouter un élément',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_investments_list_2_item',
                                    'label' => 'Élément',
                                    'name' => 'item',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_investments_details_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),

                // Tab 4: CTA
                array(
                    'key' => 'field_investments_tab_cta',
                    'label' => '📣 Call to Action',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_investments_cta',
                    'label' => 'Call to Action Final',
                    'name' => 'investments_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_investments_cta_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Des questions ?',
                        ),
                        array(
                            'key' => 'field_investments_cta_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Nous sommes là pour vous aider.',
                        ),
                        array(
                            'key' => 'field_investments_cta_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                        ),
                        array(
                            'key' => 'field_investments_cta_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'button_link',
                            'type' => 'page_link',
                        ),
                        array(
                            'key' => 'field_investments_cta_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'invenstments.php',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_investments_page_fields');

// ============================================
// ACF - Legal Notice Page Fields
// ============================================
function register_legal_notice_page_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_legal_notice_page',
            'title' => '⚖️ Legal Notice Page',
            'fields' => array(
                // Tab 1: Breadcrumb
                array(
                    'key' => 'field_legal_tab_breadcrumb',
                    'label' => '🔖 Breadcrumb',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_legal_breadcrumb',
                    'label' => 'Configuration du breadcrumb',
                    'name' => 'legal_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_legal_breadcrumb_title',
                            'label' => 'Titre de la bannière',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Mentions légales / Confidentialité',
                        ),
                        array(
                            'key' => 'field_legal_breadcrumb_subtitle',
                            'label' => 'Sous-titre',
                            'name' => 'subtitle',
                            'type' => 'text',
                            'default_value' => 'Obligatoire pour la conformité (finances = secteur réglementé)',
                        ),
                        array(
                            'key' => 'field_legal_breadcrumb_home',
                            'label' => 'Texte Accueil',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                        ),
                        array(
                            'key' => 'field_legal_breadcrumb_parent',
                            'label' => 'Texte Parent',
                            'name' => 'parent',
                            'type' => 'text',
                            'default_value' => 'Pages',
                        ),
                        array(
                            'key' => 'field_legal_breadcrumb_active',
                            'label' => 'Texte actif',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'Mentions légales',
                        ),
                        array(
                            'key' => 'field_legal_breadcrumb_bg',
                            'label' => 'Image de fond',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),

                // Tab 2: Contenu Principal
                array(
                    'key' => 'field_legal_tab_content',
                    'label' => '📄 Contenu Principal',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_legal_content',
                    'label' => 'Section Contenu',
                    'name' => 'legal_content',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_legal_main_title',
                            'label' => 'Titre principal',
                            'name' => 'main_title',
                            'type' => 'text',
                            'default_value' => 'Mentions légales et informations réglementaires',
                        ),
                        array(
                            'key' => 'field_legal_update_date',
                            'label' => 'Date de mise à jour',
                            'name' => 'update_date',
                            'type' => 'text',
                            'default_value' => 'Dernière mise à jour : 17 décembre 2025',
                        ),
                        array(
                            'key' => 'field_legal_sections_repeater',
                            'label' => 'Sections de contenu',
                            'name' => 'sections',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'block',
                            'button_label' => 'Ajouter une section',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_legal_section_title',
                                    'label' => 'Titre de la section',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_legal_section_content',
                                    'label' => 'Contenu',
                                    'name' => 'content',
                                    'type' => 'wysiwyg',
                                    'tabs' => 'all',
                                    'toolbar' => 'full',
                                    'media_upload' => 0,
                                ),
                            ),
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'legal_notice.php',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_legal_notice_page_fields');

// ============================================
// ACF - Appointment Page Fields
// ============================================
function register_appointment_page_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_appointment_page',
            'title' => '📅 Appointment Page',
            'fields' => array(
                // Tab 1: Breadcrumb
                array(
                    'key' => 'field_appointment_tab_breadcrumb',
                    'label' => '🔖 Breadcrumb',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_appointment_breadcrumb',
                    'label' => 'Configuration du breadcrumb',
                    'name' => 'appointment_breadcrumb',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_appointment_breadcrumb_title',
                            'label' => 'Titre de la bannière',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Prendre rendez-vous',
                        ),
                        array(
                            'key' => 'field_appointment_breadcrumb_subtitle',
                            'label' => 'Sous-titre',
                            'name' => 'subtitle',
                            'type' => 'text',
                            'default_value' => 'Planifiez une consultation avec nos experts financiers',
                        ),
                        array(
                            'key' => 'field_appointment_breadcrumb_home',
                            'label' => 'Texte Accueil',
                            'name' => 'home',
                            'type' => 'text',
                            'default_value' => 'Accueil',
                        ),
                        array(
                            'key' => 'field_appointment_breadcrumb_parent',
                            'label' => 'Texte Parent',
                            'name' => 'parent',
                            'type' => 'text',
                            'default_value' => 'Pages',
                        ),
                        array(
                            'key' => 'field_appointment_breadcrumb_active',
                            'label' => 'Texte actif',
                            'name' => 'active',
                            'type' => 'text',
                            'default_value' => 'Rendez-vous',
                        ),
                        array(
                            'key' => 'field_appointment_breadcrumb_bg',
                            'label' => 'Image de fond',
                            'name' => 'background_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),

                // Tab 2: Formulaire
                array(
                    'key' => 'field_appointment_tab_form',
                    'label' => '📝 Formulaire',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_appointment_form',
                    'label' => 'Section Formulaire',
                    'name' => 'appointment_form',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_appointment_form_title',
                            'label' => 'Titre principal',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Prendre rendez-vous',
                        ),
                        array(
                            'key' => 'field_appointment_form_heading',
                            'label' => 'Titre du formulaire',
                            'name' => 'heading',
                            'type' => 'text',
                            'default_value' => 'Formulaire guidé sur les besoins',
                        ),
                        array(
                            'key' => 'field_appointment_form_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 2,
                            'default_value' => 'Parlez-nous de vos besoins et objectifs financiers. Nous vous aiderons à trouver la solution adéquate.',
                        ),
                        array(
                            'key' => 'field_appointment_consultation_types',
                            'label' => 'Types de consultation',
                            'name' => 'consultation_types',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'table',
                            'button_label' => 'Ajouter un type',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_appointment_type_value',
                                    'label' => 'Valeur',
                                    'name' => 'value',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_appointment_type_label',
                                    'label' => 'Libellé',
                                    'name' => 'label',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_appointment_interests',
                            'label' => 'Domaines d\'intérêt',
                            'name' => 'interests',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'table',
                            'button_label' => 'Ajouter un domaine',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_appointment_interest_value',
                                    'label' => 'Valeur',
                                    'name' => 'value',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_appointment_interest_label',
                                    'label' => 'Libellé',
                                    'name' => 'label',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_appointment_time_slots',
                            'label' => 'Créneaux horaires',
                            'name' => 'time_slots',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'table',
                            'button_label' => 'Ajouter un créneau',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_appointment_slot_value',
                                    'label' => 'Valeur',
                                    'name' => 'value',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_appointment_slot_label',
                                    'label' => 'Libellé',
                                    'name' => 'label',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_appointment_formats',
                            'label' => 'Formats de rencontre',
                            'name' => 'formats',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'table',
                            'button_label' => 'Ajouter un format',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_appointment_format_value',
                                    'label' => 'Valeur',
                                    'name' => 'value',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_appointment_format_label',
                                    'label' => 'Libellé',
                                    'name' => 'label',
                                    'type' => 'text',
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 3: Sidebar
                array(
                    'key' => 'field_appointment_tab_sidebar',
                    'label' => '🛠️ Sidebar Options',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_appointment_sidebar',
                    'label' => 'Sidebar Options',
                    'name' => 'appointment_sidebar',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_appointment_sidebar_title',
                            'label' => 'Titre de la sidebar',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Options de planification rapide',
                        ),
                        array(
                            'key' => 'field_appointment_options_repeater',
                            'label' => 'Options de planification',
                            'name' => 'options',
                            'type' => 'repeater',
                            'min' => 1,
                            'layout' => 'block',
                            'button_label' => 'Ajouter une option',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_appointment_option_icon',
                                    'label' => 'Icône FontAwesome',
                                    'name' => 'icon',
                                    'type' => 'text',
                                    'instructions' => 'Ex: fa-calendar',
                                ),
                                array(
                                    'key' => 'field_appointment_option_title',
                                    'label' => 'Titre',
                                    'name' => 'title',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_appointment_option_description',
                                    'label' => 'Description',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'rows' => 3,
                                ),
                                array(
                                    'key' => 'field_appointment_option_button_text',
                                    'label' => 'Texte du bouton',
                                    'name' => 'button_text',
                                    'type' => 'text',
                                ),
                                array(
                                    'key' => 'field_appointment_option_button_link',
                                    'label' => 'Lien du bouton',
                                    'name' => 'button_link',
                                    'type' => 'url',
                                ),
                                array(
                                    'key' => 'field_appointment_option_extra_info',
                                    'label' => 'Information supplémentaire',
                                    'name' => 'extra_info',
                                    'type' => 'textarea',
                                    'rows' => 2,
                                ),
                            ),
                        ),
                    ),
                ),

                // Tab 4: Contact
                array(
                    'key' => 'field_appointment_tab_contact',
                    'label' => '📞 Contact',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_appointment_contact',
                    'label' => 'Informations de Contact',
                    'name' => 'appointment_contact',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_appointment_hours_title',
                            'label' => 'Titre heures d\'ouverture',
                            'name' => 'hours_title',
                            'type' => 'text',
                            'default_value' => 'Heures d\'ouverture :',
                        ),
                        array(
                            'key' => 'field_appointment_hours_text',
                            'label' => 'Heures d\'ouverture',
                            'name' => 'hours_text',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Lun - Ven : 9 h - 18 h<br>Soir : sur rendez-vous',
                        ),
                        array(
                            'key' => 'field_appointment_phone_direct',
                            'label' => 'Ligne directe',
                            'name' => 'phone_direct',
                            'type' => 'text',
                            'default_value' => '(123) 1234 5678',
                        ),
                        array(
                            'key' => 'field_appointment_phone_toll_free',
                            'label' => 'Numéro gratuit',
                            'name' => 'phone_toll_free',
                            'type' => 'text',
                            'default_value' => '(123) 4567 8910',
                        ),
                        array(
                            'key' => 'field_appointment_email',
                            'label' => 'Courriel',
                            'name' => 'email',
                            'type' => 'email',
                            'default_value' => 'appointments@financecorp.com',
                        ),
                    ),
                ),

                // Tab 5: CTA
                array(
                    'key' => 'field_appointment_tab_cta',
                    'label' => '📣 Call to Action',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_appointment_cta',
                    'label' => 'Call to Action',
                    'name' => 'appointment_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_appointment_cta_title',
                            'label' => 'Titre',
                            'name' => 'title',
                            'type' => 'text',
                            'default_value' => 'Vous préférez parler maintenant ?',
                        ),
                        array(
                            'key' => 'field_appointment_cta_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Notre équipe est disponible pour répondre à vos questions. Appelez-nous au +012-345-6789 ou envoyez-nous un message.',
                        ),
                        array(
                            'key' => 'field_appointment_cta_button_text',
                            'label' => 'Texte du bouton',
                            'name' => 'button_text',
                            'type' => 'text',
                            'default_value' => 'Nous contacter',
                        ),
                        array(
                            'key' => 'field_appointment_cta_button_link',
                            'label' => 'Lien du bouton',
                            'name' => 'button_link',
                            'type' => 'page_link',
                        ),
                        array(
                            'key' => 'field_appointment_cta_bg_image',
                            'label' => 'Image de fond',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'large',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'rendez-vous.php',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_appointment_page_fields');

// ============================================
// ACF - Header & Footer Options
// ============================================
function register_header_footer_options() {
    if (function_exists('acf_add_options_page')) {
        // Add options page
        acf_add_options_page(array(
            'page_title'    => 'Header & Footer Settings',
            'menu_title'    => 'Header & Footer',
            'menu_slug'     => 'header-footer-settings',
            'capability'    => 'edit_posts',
            'icon_url'      => 'dashicons-admin-generic',
            'position'      => 60,
        ));
    }
    
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_header_footer',
            'title' => 'Header & Footer Configuration',
            'fields' => array(
                // ============ HEADER TAB ============
                array(
                    'key' => 'field_header_tab',
                    'label' => '📱 Header',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                
                // Logo
                array(
                    'key' => 'field_header_logo',
                    'label' => 'Logo',
                    'name' => 'header_logo',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                    'instructions' => 'Téléchargez le logo du site (recommandé : 200x50px)',
                ),
                
                // Logo Dark
                array(
                    'key' => 'field_header_logo_dark',
                    'label' => 'Logo (version sombre)',
                    'name' => 'header_logo_dark',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                    'instructions' => 'Logo pour le mode sombre (optionnel)',
                ),
                
                // Top Bar
                array(
                    'key' => 'field_header_topbar',
                    'label' => 'Barre supérieure',
                    'name' => 'header_topbar',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_header_topbar_enable',
                            'label' => 'Activer la barre supérieure',
                            'name' => 'enable',
                            'type' => 'true_false',
                            'default_value' => 1,
                        ),
                        array(
                            'key' => 'field_header_topbar_phone',
                            'label' => 'Téléphone',
                            'name' => 'phone',
                            'type' => 'text',
                            'default_value' => '+012-345-6789',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_header_topbar_enable',
                                        'operator' => '==',
                                        'value' => '1',
                                    ),
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_header_topbar_email',
                            'label' => 'Email',
                            'name' => 'email',
                            'type' => 'email',
                            'default_value' => 'info@example.com',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_header_topbar_enable',
                                        'operator' => '==',
                                        'value' => '1',
                                    ),
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_header_topbar_address',
                            'label' => 'Adresse',
                            'name' => 'address',
                            'type' => 'text',
                            'default_value' => '123 Street Name, City',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_header_topbar_enable',
                                        'operator' => '==',
                                        'value' => '1',
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
                
                // Header CTA Button
                array(
                    'key' => 'field_header_cta',
                    'label' => 'Bouton d\'action',
                    'name' => 'header_cta',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_header_cta_enable',
                            'label' => 'Activer le bouton',
                            'name' => 'enable',
                            'type' => 'true_false',
                            'default_value' => 1,
                        ),
                        array(
                            'key' => 'field_header_cta_text',
                            'label' => 'Texte du bouton',
                            'name' => 'text',
                            'type' => 'text',
                            'default_value' => 'Prendre rendez-vous',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_header_cta_enable',
                                        'operator' => '==',
                                        'value' => '1',
                                    ),
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_header_cta_link',
                            'label' => 'Lien du bouton',
                            'name' => 'link',
                            'type' => 'page_link',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_header_cta_enable',
                                        'operator' => '==',
                                        'value' => '1',
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
                
                // ============ FOOTER TAB ============
                array(
                    'key' => 'field_footer_tab',
                    'label' => '👣 Footer',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                
                // Footer About
                array(
                    'key' => 'field_footer_about',
                    'label' => 'Section "À propos"',
                    'name' => 'footer_about',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_footer_about_logo',
                            'label' => 'Logo',
                            'name' => 'logo',
                            'type' => 'image',
                            'return_format' => 'array',
                            'preview_size' => 'medium',
                        ),
                        array(
                            'key' => 'field_footer_about_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 4,
                            'default_value' => 'Votre partenaire de confiance pour tous vos besoins financiers et d\'assurance.',
                        ),
                    ),
                ),
                
                // Footer Contact
                array(
                    'key' => 'field_footer_contact',
                    'label' => 'Informations de contact',
                    'name' => 'footer_contact',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_footer_contact_phone',
                            'label' => 'Téléphone',
                            'name' => 'phone',
                            'type' => 'text',
                            'default_value' => '+012-345-6789',
                        ),
                        array(
                            'key' => 'field_footer_contact_email',
                            'label' => 'Email',
                            'name' => 'email',
                            'type' => 'email',
                            'default_value' => 'info@example.com',
                        ),
                        array(
                            'key' => 'field_footer_contact_address',
                            'label' => 'Adresse',
                            'name' => 'address',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => '123 Street Name, City, Country',
                        ),
                        array(
                            'key' => 'field_footer_contact_hours',
                            'label' => 'Heures d\'ouverture',
                            'name' => 'hours',
                            'type' => 'textarea',
                            'rows' => 3,
                            'default_value' => 'Lun - Ven: 9h00 - 18h00',
                        ),
                    ),
                ),
                
                // Social Media
                array(
                    'key' => 'field_footer_social',
                    'label' => 'Réseaux sociaux',
                    'name' => 'footer_social',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_footer_social_facebook',
                            'label' => 'Facebook',
                            'name' => 'facebook',
                            'type' => 'url',
                            'placeholder' => 'https://facebook.com/yourpage',
                        ),
                        array(
                            'key' => 'field_footer_social_twitter',
                            'label' => 'Twitter/X',
                            'name' => 'twitter',
                            'type' => 'url',
                            'placeholder' => 'https://twitter.com/yourhandle',
                        ),
                        array(
                            'key' => 'field_footer_social_linkedin',
                            'label' => 'LinkedIn',
                            'name' => 'linkedin',
                            'type' => 'url',
                            'placeholder' => 'https://linkedin.com/company/yourcompany',
                        ),
                        array(
                            'key' => 'field_footer_social_instagram',
                            'label' => 'Instagram',
                            'name' => 'instagram',
                            'type' => 'url',
                            'placeholder' => 'https://instagram.com/yourhandle',
                        ),
                        array(
                            'key' => 'field_footer_social_youtube',
                            'label' => 'YouTube',
                            'name' => 'youtube',
                            'type' => 'url',
                            'placeholder' => 'https://youtube.com/yourchannel',
                        ),
                    ),
                ),
                
                // Footer Copyright
                array(
                    'key' => 'field_footer_copyright',
                    'label' => 'Texte de copyright',
                    'name' => 'footer_copyright',
                    'type' => 'textarea',
                    'rows' => 2,
                    'default_value' => '© 2024 Sigma. Tous droits réservés.',
                ),
                
                // Footer Menu
                array(
                    'key' => 'field_footer_menu',
                    'label' => 'Liens rapides',
                    'name' => 'footer_menu',
                    'type' => 'repeater',
                    'min' => 0,
                    'max' => 10,
                    'layout' => 'table',
                    'button_label' => 'Ajouter un lien',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_footer_menu_text',
                            'label' => 'Texte',
                            'name' => 'text',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_footer_menu_link',
                            'label' => 'Lien',
                            'name' => 'link',
                            'type' => 'page_link',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'header-footer-settings',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'register_header_footer_options');
