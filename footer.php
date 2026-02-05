    <!-- Footer Widget-->
    <div class="footer-widget style-v2 section-pad-md">
        <div class="container">
            <div class="row">

                <div class="widget-row row">
                    <div class="footer-col col-md-3 col-sm-6 res-m-bttm">
                        <!-- Each Widget -->
                        <div class="wgs wgs-footer wgs-text">
                            <div class="wgs-content">
                                <p><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo.png" srcset="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo2x.png 2x" alt="" style="max-width: 100px;"></p>
                            </div>
                        </div>
                        <!-- End Widget -->
                    </div>
                    <div class="footer-col col-md-3 col-sm-6 col-md-offset-1 res-m-bttm">
                        <!-- Each Widget -->
                        <div class="wgs wgs-footer wgs-menu">
                            <h5 class="wgs-title">Nos services</h5>
                            <div class="wgs-content">
                                <?php
                                wp_nav_menu(array(
                                    'theme_location' => 'services-menu',
                                    'container' => false,
                                    'menu_class' => 'menu',
                                    'fallback_cb' => function() {
                                        echo '<ul class="menu">';
                                        echo '<li><a href="' . esc_url(home_url('/?page_id=16')) . '">Stratégies financières</a></li>';
                                        echo '<li><a href="' . esc_url(home_url('/?page_id=26')) . '">Investissements</a></li>';
                                        echo '<li><a href="' . esc_url(home_url('/?page_id=24')) . '">Assurances de personnes</a></li>';
                                        echo '<li><a href="' . esc_url(home_url('/?page_id=22')) . '">Assurances collectives</a></li>';
                                        echo '<li><a href="' . esc_url(home_url('/?page_id=18')) . '">Comptes & succession</a></li>';
                                        echo '</ul>';
                                    },
                                ));
                                ?>
                            </div>
                        </div>
                        <!-- End Widget -->
                    </div>
                    <div class="footer-col col-md-2 col-sm-6 res-m-bttm">
                        <!-- Each Widget -->
                        <div class="wgs wgs-footer wgs-menu">
                            <h5 class="wgs-title">Liens utiles</h5>
                            <div class="wgs-content">
                                <?php
                                $footer_menu = get_field('footer_menu', 'option');
                                if ($footer_menu && is_array($footer_menu)) :
                                ?>
                                <ul class="menu">
                                    <?php foreach ($footer_menu as $menu_item) : 
                                        if (isset($menu_item['text']) && isset($menu_item['link'])) :
                                    ?>
                                    <li><a href="<?php echo esc_url($menu_item['link']); ?>"><?php echo esc_html($menu_item['text']); ?></a></li>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </ul>
                                <?php else : ?>
                                <ul class="menu">
                                    <li><a href="<?php echo esc_url( home_url('/') ); ?>">Accueil</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=12') ); ?>">À propos</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=20') ); ?>">Témoignages</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=30') ); ?>">Experts</a></li>
                                    <li><a href="<?php echo esc_url( home_url('/?page_id=14') ); ?>">Nous contacter</a></li>
                                </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- End Widget -->
                    </div>

                    <div class="footer-col col-md-3 col-sm-6">
                        <!-- Each Widget -->
                        <div class="wgs wgs-footer">
                            <h5 class="wgs-title">Nous contacter</h5>
                            <div class="wgs-content">
                                <?php 
                                $footer_contact = get_field('footer_contact', 'option');
                                $contact_address = isset($footer_contact['address']) ? $footer_contact['address'] : '';
                                $contact_phone = isset($footer_contact['phone']) ? $footer_contact['phone'] : '';
                                $contact_email = isset($footer_contact['email']) ? $footer_contact['email'] : '';
                                ?>
                                <?php if ($contact_address) : ?>
                                <p><?php echo nl2br(esc_html($contact_address)); ?></p>
                                <?php endif; ?>
                                <?php if ($contact_phone || $contact_email) : ?>
                                <p>
                                    <?php if ($contact_phone) : ?>
                                    <span>Téléphone</span>: <?php echo esc_html($contact_phone); ?><br>
                                    <?php endif; ?>
                                    <?php if ($contact_email) : ?>
                                    <span>Email</span>: <a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a>
                                    <?php endif; ?>
                                </p>
                                <?php endif; ?>
                                <?php 
                                $footer_social = get_field('footer_social', 'option');
                                if ($footer_social && (isset($footer_social['facebook']) || isset($footer_social['twitter']) || isset($footer_social['linkedin']) || isset($footer_social['instagram']))) :
                                ?>
                                <ul class="social">
                                    <?php if (!empty($footer_social['facebook'])) : ?>
                                    <li><a href="<?php echo esc_url($footer_social['facebook']); ?>" target="_blank" rel="noopener"><em class="fa fa-facebook" aria-hidden="true"></em></a></li>
                                    <?php endif; ?>
                                    <?php if (!empty($footer_social['twitter'])) : ?>
                                    <li><a href="<?php echo esc_url($footer_social['twitter']); ?>" target="_blank" rel="noopener"><em class="fa fa-twitter" aria-hidden="true"></em></a></li>
                                    <?php endif; ?>
                                    <?php if (!empty($footer_social['linkedin'])) : ?>
                                    <li><a href="<?php echo esc_url($footer_social['linkedin']); ?>" target="_blank" rel="noopener"><em class="fa fa-linkedin" aria-hidden="true"></em></a></li>
                                    <?php endif; ?>
                                    <?php if (!empty($footer_social['instagram'])) : ?>
                                    <li><a href="<?php echo esc_url($footer_social['instagram']); ?>" target="_blank" rel="noopener"><em class="fa fa-instagram" aria-hidden="true"></em></a></li>
                                    <?php endif; ?>
                                    <?php if (!empty($footer_social['youtube'])) : ?>
                                    <li><a href="<?php echo esc_url($footer_social['youtube']); ?>" target="_blank" rel="noopener"><em class="fa fa-youtube" aria-hidden="true"></em></a></li>
                                    <?php endif; ?>
                                </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- End Widget -->
                    </div>

                </div><!-- Widget Row -->

            </div>
        </div>
    </div>
    <!-- End Footer Widget -->

    <!-- Copyright -->
    <div class="copyright style-v2">
        <div class="container">
            <div class="row">
            
                <div class="row">
                    <div class="site-copy col-sm-7">
                        <?php 
                        $footer_copyright = get_field('footer_copyright', 'option');
                        if ($footer_copyright) :
                        ?>
                        <p><?php echo wp_kses_post($footer_copyright); ?> <a href="<?php echo esc_url( home_url('/?page_id=28') ); ?>">Mentions légales</a></p>
                        <?php else : ?>
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <a href="<?php echo esc_url( home_url('/?page_id=28') ); ?>">Mentions légales</a></p>
                        <?php endif; ?>
                    </div>
                    <div class="site-by col-sm-5 al-right">
                        <p>Template Made by <a href="http://softnio.com/" target="_blank" rel="noopener">Softnio.</a></p>
                    </div>
                </div>
                 
            </div>
        </div>
    </div>
    <!-- End Copyright -->

    <?php wp_footer(); ?>
</body>
</html>