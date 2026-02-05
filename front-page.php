<?php
/*
 * Template Name: Front Page
 * Description: Converted from index.html to a WordPress-compatible front page.
 */
get_header();

// Get slider data
$slider = get_field('front_slider');
?>
		<!-- Banner/Slider -->
		<div id="slider" class="banner banner-slider slider-large carousel slide carousel-fade">
			<!-- Wrapper for Slides -->
			<div class="carousel-inner">
				<?php 
				if ($slider && isset($slider['slides']) && is_array($slider['slides']) && count($slider['slides']) > 0) {
					$slide_count = 0;
					foreach ($slider['slides'] as $slide) {
						$active_class = ($slide_count === 0) ? 'active' : '';
						$bg_image = !empty($slide['image']) ? esc_url($slide['image']) : esc_url(get_template_directory_uri() . '/image/slider-lg-a.jpg');
						?>
						<div class="item <?php echo $active_class; ?>">
							<div class="fill" style="background-image:url('<?php echo $bg_image; ?>');">
								<div class="banner-content">
									<div class="container">
										<div class="row">
											<div class="banner-text al-left pos-left light">
												<?php if (!empty($slide['title'])) : ?>
													<h2><?php echo esc_html($slide['title']); ?><strong>.</strong></h2>
												<?php endif; ?>
												<?php if (!empty($slide['description'])) : ?>
													<p><?php echo esc_html($slide['description']); ?></p>
												<?php endif; ?>
												<?php if (!empty($slide['button1_text']) && !empty($slide['button1_link'])) : ?>
													<a href="<?php echo esc_url($slide['button1_link']); ?>" class="btn"><?php echo esc_html($slide['button1_text']); ?></a>
												<?php else : ?>
													<a href="<?php echo esc_url(get_permalink(get_page_by_path('rendez-vous'))); ?>" class="btn">Planifier une consultation</a>
												<?php endif; ?>
												<?php if (!empty($slide['button2_text']) && !empty($slide['button2_link'])) : ?>
													<a href="<?php echo esc_url($slide['button2_link']); ?>" class="btn btn-alt"><?php echo esc_html($slide['button2_text']); ?></a>
												<?php else : ?>
													<a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn btn-alt">Nous contacter</a>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
						$slide_count++;
					}
				} else {
					// Default slider when ACF is not filled
					?>
					<div class="item active">
						<div class="fill" style="background-image:url('<?php echo get_template_directory_uri(); ?>/image/slider-lg-a.jpg');">
							<div class="banner-content">
								<div class="container">
									<div class="row">
										<div class="banner-text al-left pos-left light">
											<h2>Notre mission : protéger et faire croître votre patrimoine<strong>.</strong></h2>
											<p>Des conseils financiers indépendants, personnalisés et fondés sur la recherche.</p>
											<a href="<?php echo esc_url(get_permalink(get_page_by_path('rendez-vous'))); ?>" class="btn">Planifier une consultation</a>
											<a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn btn-alt">Nous contacter</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
				?>
			</div>
			<!-- Left and right controls -->
			<a class="left carousel-control" href="#slider" role="button" data-slide="prev">
				<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
				<span class="sr-only">Previous</span>
			</a>
			<a class="right carousel-control" href="#slider" role="button" data-slide="next">
				<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
				<span class="sr-only">Next</span>
			</a>
		</div>
		<!-- #end Banner/Slider -->
	<!-- End Header (from header.php) -->
    
	<!-- Service Section -->
	<?php 
	$pillars = get_field('front_pillars');
	if ($pillars && isset($pillars['items']) && !empty($pillars['items'])) :
	?>
	<div class="section section-services">
		<div class="container">
			<div class="content row">
				<!-- Feature Row  -->
				<div class="feature-row feature-service-row pillars-5 row feature-s4 off-text boxed-filled boxed-w">
					<div class="heading-box clearfix">
						<div class="col-sm-3">
							<h2 class="heading-section"><?php echo esc_html($pillars['title']); ?></h2>
						</div>
						<div class="col-sm-8 col-sm-offset-1">
							<span><?php echo esc_html($pillars['subtitle']); ?></span>
						</div>
					</div>
					<?php 
					if (isset($pillars['items']) && !empty($pillars['items'])) {
						$pillar_count = 0;
						foreach ($pillars['items'] as $pillar) {
							$class = ($pillar_count % 2 === 0) ? 'even' : 'odd';
							?>
							<div class="col-md-3 col-sm-6 col-xs-6 <?php echo $class; ?> pillar-col">
								<!-- Feature box -->
								<div class="feature">
									<a href="<?php echo esc_url($pillar['link']); ?>">
										<div class="fbox-photo">
											<img src="<?php echo esc_url($pillar['image']); ?>" alt="<?php echo esc_attr($pillar['title']); ?>">
										</div>
										<div class="fbox-over">
											<h3 class="title"><?php echo esc_html($pillar['title']); ?></h3>
											<div class="fbox-content">
												<p><?php echo esc_html($pillar['description']); ?></p>
												<span class="btn">En savoir plus</span>
											</div>
										</div>
									</a>
								</div>
								<!-- End Feature box -->
							</div>
							<?php
							$pillar_count++;
						}
					}
					?>
				</div>
				<!-- Feture Row  #end -->

			</div>
		</div>
	</div>
	<?php else : ?>
	<div class="section section-services">
		<div class="container">
			<div class="content row">
				<!-- Feature Row  -->
				<div class="feature-row feature-service-row pillars-5 row feature-s4 off-text boxed-filled boxed-w">
					<div class="heading-box clearfix">
						<div class="col-sm-3">
							<h2 class="heading-section">Nos 5 piliers de services</h2>
						</div>
						<div class="col-sm-8 col-sm-offset-1">
							<span>Une approche intégrée pour protéger et faire croître votre patrimoine.</span>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 even pillar-col">
						<div class="feature">
							<a href="<?php echo esc_url(get_permalink(get_page_by_path('financial_strategies'))); ?>">
								<div class="fbox-photo">
									<img src="<?php echo get_template_directory_uri(); ?>/image/photo-pt-a.jpg" alt="Stratégies financières intégrées">
								</div>
								<div class="fbox-over">
									<h3 class="title">Stratégies financières</h3>
									<div class="fbox-content">
										<p>Conception de stratégies sur mesure alignées sur vos objectifs.</p>
										<span class="btn">En savoir plus</span>
									</div>
								</div>
							</a>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 odd pillar-col">
						<div class="feature">
							<a href="<?php echo esc_url(get_permalink(get_page_by_path('invenstments'))); ?>">
								<div class="fbox-photo">
									<img src="<?php echo get_template_directory_uri(); ?>/image/photo-pt-b.jpg" alt="Investissements et valeurs mobilières">
								</div>
								<div class="fbox-over">
									<h3 class="title">Investissements & valeurs mobilières</h3>
									<div class="fbox-content">
										<p>Portefeuilles diversifiés, gestion des risques et création de valeur.</p>
										<span class="btn">En savoir plus</span>
									</div>
								</div>
							</a>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 even pillar-col">
						<div class="feature">
							<a href="<?php echo esc_url(get_permalink(get_page_by_path('insurance'))); ?>">
								<div class="fbox-photo">
									<img src="<?php echo get_template_directory_uri(); ?>/image/photo-pt-c.jpg" alt="Assurances personnelles">
								</div>
								<div class="fbox-over">
									<h3 class="title">Assurances personnelles</h3>
									<div class="fbox-content">
										<p>Protection de la famille, du revenu et du patrimoine.</p>
										<span class="btn">En savoir plus</span>
									</div>
								</div>
							</a>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 odd pillar-col">
						<div class="feature">
							<a href="<?php echo esc_url(get_permalink(get_page_by_path('group_insurance'))); ?>">
								<div class="fbox-photo">
									<img src="<?php echo get_template_directory_uri(); ?>/image/photo-pt-d.jpg" alt="Collectifs de rentes et assurances">
								</div>
								<div class="fbox-over">
									<h3 class="title">Collectifs de rentes & assurances</h3>
									<div class="fbox-content">
										<p>Solutions collectives pour entreprises : rentes, assurances et avantages sociaux.</p>
										<span class="btn">En savoir plus</span>
									</div>
								</div>
							</a>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 even pillar-col">
						<div class="feature">
							<a href="<?php echo esc_url(get_permalink(get_page_by_path('bank_account'))); ?>">
								<div class="fbox-photo">
									<img src="<?php echo get_template_directory_uri(); ?>/image/photo-pt-e.jpg" alt="Comptes bancaires et planification">
								</div>
								<div class="fbox-over">
									<h3 class="title">Comptes bancaires & planification</h3>
									<div class="fbox-content">
										<p>Gestion des liquidités, comptes et planification bancaire.</p>
										<span class="btn">En savoir plus</span>
									</div>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<!-- End Section -->

	<!-- Content -->
	<?php 
	$about = get_field('front_about');
	if ($about && !empty($about['title'])) :
	?>
	<div class="section section-content section-pad">
		<div class="container">
			<div class="content row">

				<div class="row row-vm">
					<div class="col-md-6 res-m-bttm">
						<h5 class="heading-sm-lead"><?php echo esc_html($about['small_title']); ?></h5>
						<h2 class="heading-section"><?php echo esc_html($about['title']); ?></h2>
						<?php echo wp_kses_post($about['content']); ?>
					</div>  
					<div class="col-md-5 col-md-offset-1">
						<img class="no-round" src="<?php echo esc_url($about['image']); ?>" alt="">
					</div>
				</div>
                
			</div> 
		</div>
	</div>
	<?php else : ?>
	<div class="section section-content section-pad">
		<div class="container">
			<div class="content row">
				<div class="row row-vm">
					<div class="col-md-6 res-m-bttm">
						<h5 class="heading-sm-lead">À propos</h5>
						<h2 class="heading-section">Qui nous sommes</h2>
						<p>Finance Corp accompagne les familles et entrepreneurs avec des conseils financiers indépendants et transparents.</p>
						<p>Notre mission : protéger et faire croître votre patrimoine grâce à une planification rigoureuse et des stratégies d'investissement éprouvées.</p>
						<p>Dirigée par Francis et une équipe d'experts, notre approche est humaine, pédagogique et entièrement personnalisée.</p>
					</div>  
					<div class="col-md-5 col-md-offset-1">
						<img class="no-round" src="<?php echo get_template_directory_uri(); ?>/image/photo-home-a.jpg" alt="">
					</div>
				</div>
			</div> 
		</div>
	</div>
	<?php endif; ?>
	<!-- End Content -->

	<!-- Content -->
	<?php 
	$services = get_field('front_services');
	if ($services && isset($services['items']) && !empty($services['items'])) :
	?>
	<div class="section section-contents section-pad image-on-right bg-light">
		<div class="container">
			<div class="row">
            
				<h5 class="heading-sm-lead"><?php echo esc_html($services['small_title']); ?></h5>
				<h2 class="heading-section"><?php echo esc_html($services['title']); ?></h2>
				<div class="feature-intro">
					<div class="row">
						<div class="col-sm-7 col-md-6">
							<div class="row">
								<?php 
								if (isset($services['items']) && !empty($services['items'])) {
									$service_count = 0;
									foreach ($services['items'] as $service) {
										$res_class = ($service_count == 0 || $service_count == 2) ? 'res-s-bttm' : '';
										$gaps = ($service_count == 1) ? '<div class="gaps size-lg"></div>' : '';
										echo $gaps;
										?>
										<div class="col-sm-6 <?php echo $res_class; ?>">
											<div class="icon-box style-s1">
												<em class="fa <?php echo esc_attr($service['icon']); ?>" aria-hidden="true"></em>
											</div>
											<h4><?php echo esc_html($service['title']); ?></h4>
											<p><?php echo esc_html($service['description']); ?></p>
										</div>
										<?php
										$service_count++;
									}
								}
								?>
							</div>
						</div>
					</div>

				</div>

			</div>         
		</div>
		<div class="section-bg imagebg"><img src="<?php echo esc_url($services['bg_image']); ?>" alt=""></div>
	</div>
	<?php else : ?>
	<div class="section section-contents section-pad image-on-right bg-light">
		<div class="container">
			<div class="row">
				<h5 class="heading-sm-lead">Nos services</h5>
				<h2 class="heading-section">Ce que nous faisons</h2>
				<div class="feature-intro">
					<div class="row">
						<div class="col-sm-7 col-md-6">
							<div class="row">
								<div class="col-sm-6 res-s-bttm">
									<div class="icon-box style-s1 photo-plx-full">
										<em class="fa fa-bar-chart-o" aria-hidden="true"></em>
									</div>
									<h4>Planification patrimoniale</h4>
									<p>Structuration financière, objectifs de vie, fiscalité et transmission.</p>
								</div>
								<div class="col-sm-6">
									<div class="icon-box style-s1">
										<em class="fa fa-users" aria-hidden="true"></em>
									</div>
									<h4>Conseil stratégique</h4>
									<p>Accompagnement personnalisé et recommandations fondées sur la recherche.</p>
								</div>
								<div class="gaps size-lg"></div>
								<div class="col-sm-6 res-s-bttm">
									<div class="icon-box style-s1">
										<em class="fa fa-credit-card" aria-hidden="true"></em>
									</div>
									<h4>Fiscalité & comptabilité</h4>
									<p>Optimisation fiscale et coordination avec vos professionnels.</p>
								</div>
								<div class="col-sm-6">
									<div class="icon-box style-s1">
										<em class="fa fa-trademark" aria-hidden="true"></em>
									</div>
									<h4>Protection du patrimoine</h4>
									<p>Assurances, gestion des risques et sécurité financière.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="section-bg imagebg"><img src="<?php echo get_template_directory_uri(); ?>/image/photo-half-a.jpg" alt=""></div>
	</div>
	<?php endif; ?>
	<!-- End Content -->

	<!-- Testimonials -->
	<?php 
	$testimonials = get_field('front_testimonials');
	if ($testimonials && isset($testimonials['items']) && !empty($testimonials['items'])) :
	?>
	<div class="section section-quotes section-pad">
		<div class="container">
			<div class="content row">
            
				<div class="col-md-offset-2 col-md-8 center">
					<h5 class="heading-sm-lead"><?php echo esc_html($testimonials['small_title']); ?></h5>
					<h2 class="heading-section"><?php echo esc_html($testimonials['title']); ?></h2>
				</div>
				<div class="gaps"></div>
				<div class="testimonials">
					<div id="testimonial" class="quotes-slider col-md-8 col-md-offset-2">
						<div class="owl-carousel loop has-carousel" data-items="1" data-loop="true" data-dots="true" data-auto="true">
							<?php 
							if (isset($testimonials['items']) && !empty($testimonials['items'])) {
								foreach ($testimonials['items'] as $testimonial) {
									?>
									<div class="item">
										<!-- Each Quotes -->
										<div class="quotes">
											<div class="quotes-text center">
												<p><?php echo esc_html($testimonial['text']); ?></p>
											</div>
											<div class="profile">
												<img src="<?php echo esc_url($testimonial['image']); ?>" alt="<?php echo esc_attr($testimonial['name']); ?>">
												<h5><?php echo esc_html($testimonial['name']); ?></h5>
												<h6><?php echo esc_html($testimonial['position']); ?></h6>
											</div>
										</div>
										<!-- End Quotes -->
									</div>
									<!-- End Slide -->
									<?php
								}
							}
							?>
						</div>
						<!-- End Slide -->
					</div>
				</div>
                
			</div>
		</div>
	</div>
	<?php endif; ?>
	<!-- End Section -->

	<!-- Content -->
	<div class="section section-contents section-pad has-bg fixed-bg light bg-alternet">
		<div class="container">
			<div class="row">
                
				<div class="row">
					<div class="col-md-4 pad-r res-m-bttm">
						<h2 class="heading-lead">Notre équipe offre des conseils indépendants fondés sur des méthodes éprouvées.</h2>
					</div>
					<div class="col-md-8">
						<div class="row">
							<div class="col-sm-6 res-s-bttm">
								<div class="icon-box style-s4 photo-plx-full">
									<em class="fa fa-bar-chart-o" aria-hidden="true"></em>
								</div>
								<h4>Expérimentés</h4>
								<p>Des années d'expérience au service de votre patrimoine.</p>
							</div>
							<div class="col-sm-6">
								<div class="icon-box style-s4">
									<em class="fa fa-users" aria-hidden="true"></em>
								</div>
								<h4>Pédagogiques</h4>
								<p>Des explications claires et des outils concrets pour décider.</p>
							</div>
							<div class="gaps size-lg"></div>
							<div class="col-sm-6 res-s-bttm">
								<div class="icon-box style-s4">
									<em class="fa fa-credit-card" aria-hidden="true"></em>
								</div>
								<h4>Professionnels</h4>
								<p>Une éthique irréprochable et une transparence totale.</p>
							</div>
							<div class="col-sm-6">
								<div class="icon-box style-s4">
									<em class="fa fa-trademark" aria-hidden="true"></em>
								</div>
								<h4>Protection</h4>
								<p>Gestion des risques et sécurisation de vos acquis.</p>
							</div>
							</div>
					</div>
				</div>
			</div>
		</div>
		<div class="section-bg imagebg"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/plx-full.jpg" alt=""></div>
	</div>
	<!-- End Content -->
	<!-- Teams -->
	<?php 
	$team = get_field('front_team');
	if ($team && isset($team['members']) && !empty($team['members'])) :
	?>
	<div class="section section-teams section-pad bdr-bottom">
		<div class="container">
			<div class="content row">

				<div class="col-md-offset-2 col-md-8 center">
					<h5 class="heading-sm-lead"><?php echo esc_html($team['small_title']); ?></h5>
					<h2 class="heading-section"><?php echo esc_html($team['title']); ?></h2>
				</div>
				<div class="gaps"></div>
				<div class="team-member-row row">
					<?php 
					if (isset($team['members']) && !empty($team['members'])) {
						$member_count = 0;
						foreach ($team['members'] as $member) {
							$class = ($member_count % 2 === 0) ? 'even' : 'odd';
							?>
							<div class="col-md-3 col-sm-6 col-xs-6 <?php echo $class; ?>">
								<!-- Team Profile -->
								<div class="team-member">
									<div class="team-photo">
										<img alt="<?php echo esc_attr($member['name']); ?>" src="<?php echo esc_url($member['photo']); ?>">
									</div>
									<div class="team-info center">
										<h4 class="name"><?php echo esc_html($member['name']); ?></h4>
										<p class="sub-title"><?php echo esc_html($member['position']); ?></p>
									</div>
								</div>
								<!-- Team #end -->
							</div>
							<?php
							$member_count++;
						}
					}
					?>
				</div><!-- TeamRow #end -->
			</div>
		</div>
	</div>         
	<?php else : ?>
	<div class="section section-teams section-pad bdr-bottom">
		<div class="container">
			<div class="content row">
				<div class="col-md-offset-2 col-md-8 center">
					<h5 class="heading-sm-lead">L'équipe</h5>
					<h2 class="heading-section">Nos conseillers</h2>
				</div>
				<div class="gaps"></div>
				<div class="team-member-row row">
					<div class="col-md-3 col-sm-6 col-xs-6 even">
						<div class="team-member">
							<div class="team-photo">
								<img alt="" src="<?php echo get_template_directory_uri(); ?>/image/team-a.jpg">
							</div>
							<div class="team-info center">
								<h4 class="name">Robert Miller</h4>
								<p class="sub-title">Managing Director &amp; CEO</p>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 odd">
						<div class="team-member">
							<div class="team-photo">
								<img alt="" src="<?php echo get_template_directory_uri(); ?>/image/team-b.jpg">
							</div>
							<div class="team-info center">
								<h4 class="name">Stephen Everett</h4>
								<p class="sub-title">Chief Financial Officer</p>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 even">
						<div class="team-member">
							<div class="team-photo">
								<img alt="" src="<?php echo get_template_directory_uri(); ?>/image/team-c.jpg">
							</div>
							<div class="team-info center">
								<h4 class="name">Stacy Hennessy</h4>
								<p class="sub-title">Senior Tax Specialist</p>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 odd">
						<div class="team-member">
							<div class="team-photo">
								<img alt="" src="<?php echo get_template_directory_uri(); ?>/image/team-d.jpg">
							</div>
							<div class="team-info center">
								<h4 class="name">Carlton Phillips</h4>
								<p class="sub-title">Chief Financial Advisor</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<!-- End Section -->
	<!-- Latest News -->
	<?php 
	$news = get_field('front_news');
	if ($news && isset($news['items']) && !empty($news['items'])) :
	?>
	<div class="section section-news section-pad">
		<div class="container">
			<div class="content row">
                
				<h5 class="heading-sm-lead center"><?php echo esc_html($news['small_title']); ?></h5>
				<h2 class="heading-section center"><?php echo esc_html($news['title']); ?></h2>

				<div class="row">
					<!-- Blog Post Loop -->
					<div class="blog-posts">
						<?php 
						if (isset($news['items']) && !empty($news['items'])) {
							foreach ($news['items'] as $article) {
								?>
								<div class="post post-loop col-md-4">
									<div class="post-thumbs">
										<a href="<?php echo esc_url($article['link']); ?>"><img alt="" src="<?php echo esc_url($article['image']); ?>"></a>
									</div>
									<div class="post-entry">
										<div class="post-meta"><span class="pub-date"><?php echo esc_html($article['date']); ?></span></div>
										<h2><a href="<?php echo esc_url($article['link']); ?>"><?php echo esc_html($article['article_title']); ?></a></h2>
										<p><?php echo esc_html($article['excerpt']); ?></p>
										<a class="btn btn-alt" href="<?php echo esc_url($article['link']); ?>">Lire l'article</a>
									</div>
								</div>
								<?php
							}
						}
						?>
					</div>
				</div>
                
			</div>
		</div>
	</div>
	<?php else : ?>
	<div class="section section-news section-pad">
		<div class="container">
			<div class="content row">
				<h5 class="heading-sm-lead center">Actualités</h5>
				<h2 class="heading-section center">Nos mises à jour financières</h2>
				<div class="row">
					<div class="blog-posts">
						<div class="post post-loop  col-md-4">
							<div class="post-thumbs">
								<a href="#"><img alt="" src="<?php echo get_template_directory_uri(); ?>/image/post-thumb-a.jpg"></a>
							</div>
							<div class="post-entry">
								<div class="post-meta"><span class="pub-date">15 août 2017</span></div>
								<h2><a href="#">La reprise se confirme : hausse des revenus</a></h2>
								<p>Analyse des tendances et implications pour votre portefeuille d'investissement.</p>
								<a class="btn btn-alt" href="#">Lire l'article</a>
							</div>
						</div>
						<div class="post post-loop col-md-4">
							<div class="post-thumbs">
								<a href="#"><img alt="" src="<?php echo get_template_directory_uri(); ?>/image/post-thumb-b.jpg"></a>
							</div>
							<div class="post-entry">
								<div class="post-meta"><span class="pub-date">4 juil. 2017</span></div>
								<h2><a href="#">Un Nobel d'économie ancré dans le réel</a></h2>
								<p>Ce que cela signifie pour les investisseurs à long terme.</p>
								<a class="btn btn-alt" href="#">Lire l'article</a>
							</div>
						</div>
						<div class="post post-loop col-md-4">
							<div class="post-thumbs">
								<a href="#"><img alt="" src="<?php echo get_template_directory_uri(); ?>/image/post-thumb-c.jpg"></a>
							</div>
							<div class="post-entry">
								<div class="post-meta"><span class="pub-date">26 déc. 2016</span></div>
								<h2><a href="#">Relire l'économie de l'offre : enseignements clés</a></h2>
								<p>Perspective long terme et impacts potentiels sur la planification.</p>
								<a class="btn btn-alt" href="#">Lire l'article</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<!-- End Section -->
    

	<!-- Call Action -->
	<?php 
	$cta = get_field('front_cta');
	if ($cta && !empty($cta['title'])) :
		$cta_bg = !empty($cta['bg_image']) ? esc_url($cta['bg_image']) : esc_url(get_template_directory_uri() . '/image/plx-cta.jpg');
	?>
	<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo $cta_bg; ?>');">
		<div class="cta-block">
			<div class="container">
				<div class="content row">

					<div class="cta-sameline">
						<h2><?php echo esc_html($cta['title']); ?></h2>
						<p><?php echo esc_html($cta['text']); ?></p>
						<a class="btn btn-alt" href="<?php echo esc_url($cta['button_link']); ?>"><?php echo esc_html($cta['button_text']); ?></a>
					</div>

				</div>
			</div>
		</div>
	</div>
	<?php else : ?>
	<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo get_template_directory_uri(); ?>/image/plx-cta.jpg');">
		<div class="cta-block">
			<div class="container">
				<div class="content row">
					<div class="cta-sameline">
						<h2>Des questions ?</h2>
						<p>Nous sommes là pour vous aider. Écrivez-nous ou appelez le +012-345-6789. Contactez nos experts en toute simplicité.</p>
						<a class="btn btn-alt" href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>">Nous contacter</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<!-- End Section -->

	<!-- Rreload Image for Slider -->
	<div class="preload hide">
		<img alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/slider-lg-a.jpg">
		<img alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/slider-lg-b.jpg">
	</div>
	<!-- End -->

<?php get_footer(); ?>
