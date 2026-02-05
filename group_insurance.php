<?php
/*
Template Name: Assurances et rentes collectives
*/
get_header();

// Get ACF fields
$breadcrumb = get_field('insurance_breadcrumb');
$content = get_field('insurance_content');
$sidebar = get_field('insurance_sidebar');
$cta = get_field('insurance_cta');
?>

<!-- Banner/Static -->
<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo esc_html($breadcrumb['title'] ?? 'Assurances et rentes collectives'); ?></h1>
					<p><?php echo esc_html($breadcrumb['subtitle'] ?? 'Solutions pour entreprises, avantages employés et optimisation fiscale.'); ?></p>
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php echo esc_html($breadcrumb['home'] ?? 'Accueil'); ?></a></li>
						<li><a href="financial_strategies.html"><?php echo esc_html($breadcrumb['parent'] ?? 'Services'); ?></a></li>
						<li class="active"><span><?php echo esc_html($breadcrumb['active'] ?? 'Collectifs'); ?></span></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="banner-bg imagebg">
		<?php 
		$banner_bg = $breadcrumb['background_image'] ?? get_template_directory_uri() . '/image/banner-inside-b.jpg';
		?>
		<img src="<?php echo esc_url($banner_bg); ?>" alt="" />
	</div>
</div>
<!-- #end Banner/Static -->

<!-- Contents -->
<div class="section section-contents section-pad">
	<div class="container">
		<div class="content row">
			<div class="row">
				<div class="col-md-8">
					<h2 class="heading-lg"><?php echo esc_html($content['main_title'] ?? 'Assurances et rentes collectives'); ?></h2>
					<p class="lead"><?php echo esc_html($content['lead'] ?? 'Des régimes collectifs performants pour attirer et fidéliser vos talents tout en maîtrisant les coûts.'); ?></p>

					<?php 
					if (!empty($content['sections'])) :
						foreach ($content['sections'] as $section) :
							$title_class = !empty($section['title_color']) ? ' class="' . esc_attr($section['title_color']) . '"' : '';
					?>
						<h3<?php echo $title_class; ?>><?php echo esc_html($section['title']); ?></h3>
						<?php echo wpautop($section['content']); ?>
					<?php 
						endforeach;
					else : 
					?>
						<h3>Solutions pour entreprises</h3>
						<p>Conception, mise en place et gouvernance de régimes collectifs (assurances, rentes, REER collectifs). Pilotage budgétaire, appels d'offres et négociation avec les assureurs.</p>
						<p>Accompagnement de la direction et des RH pour aligner le régime sur vos enjeux d'attraction, de rétention et de performance.</p>

						<h3 class="color-primary">Avantages employés</h3>
						<p>Couvertures adaptées par population, communication claire et outils pédagogiques pour favoriser l'adhésion et l'utilisation adéquate des régimes.</p>
					<?php endif; ?>

					<?php if (!empty($content['accordion_items'])) : ?>
					<div class="panel-group accordion" id="general" role="tablist" aria-multiselectable="true">
						<?php 
						$accordion_index = 0;
						foreach ($content['accordion_items'] as $accordion_item) :
							$accordion_index++;
							$panel_id = 'ques-i' . $accordion_index;
							$panel_content_id = 'ques-ans-i' . $accordion_index;
						?>
						<div class="panel panel-default">
							<div class="panel-heading" role="tab" id="<?php echo esc_attr($panel_id); ?>">
								<h4 class="panel-title">
									<a class="collapsed" role="button" data-toggle="collapse" data-parent="#general" href="#<?php echo esc_attr($panel_content_id); ?>" aria-expanded="false">
										<?php echo esc_html($accordion_item['title']); ?>
										<span class="plus-minus"><span></span></span>
									</a>
								</h4>
							</div>
							<div id="<?php echo esc_attr($panel_content_id); ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="<?php echo esc_attr($panel_id); ?>">
								<div class="panel-body">
									<?php echo wp_kses_post($accordion_item['content']); ?>
								</div>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
					<?php else : ?>
					<div class="panel-group accordion" id="general" role="tablist" aria-multiselectable="true">
						<div class="panel panel-default">
							<div class="panel-heading" role="tab" id="ques-i1">
								<h4 class="panel-title">
									<a class="collapsed" role="button" data-toggle="collapse" data-parent="#general" href="#ques-ans-i1" aria-expanded="false">
										Couvertures adaptées et évolutives
										<span class="plus-minus"><span></span></span>
									</a>
								</h4>
							</div>
							<div id="ques-ans-i1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="ques-i1">
								<div class="panel-body">
									<p>Architecture de régimes modulaires et évolutifs, options de franchise et de coassurance ajustées aux besoins de vos équipes.</p>
								</div>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading" role="tab" id="ques-i2">
								<h4 class="panel-title">
									<a class="collapsed" role="button" data-toggle="collapse" data-parent="#general" href="#ques-ans-i2" aria-expanded="false">
										Accompagnement des employeurs et RH
										<span class="plus-minus"><span></span></span>
									</a>
								</h4>
							</div>
							<div id="ques-ans-i2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="ques-i2">
								<div class="panel-body">
									<p>Processus clairs, documentation et sessions d'information pour faciliter l'administration du régime et la compréhension des employés.</p>
								</div>
							</div>
						</div>
						<div class="panel panel-default">
							<div class="panel-heading" role="tab" id="ques-i3">
								<h4 class="panel-title">
									<a class="collapsed" role="button" data-toggle="collapse" data-parent="#general" href="#ques-ans-i3" aria-expanded="false">
										Soutien et conseils continus
										<span class="plus-minus"><span></span></span>
									</a>
								</h4>
							</div>
							<div id="ques-ans-i3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="ques-i3">
								<div class="panel-body">
									<p>Tableaux de bord, audits périodiques et recommandations actionnables afin d'améliorer en continu la qualité et le coût du régime.</p>
								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<?php if (!empty($content['content_image'])) : ?>
					<img src="<?php echo esc_url($content['content_image']); ?>" alt="" class="aligncenter">
					<?php else : ?>
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/photo-lg-a.jpg" alt="" class="aligncenter">
					<?php endif; ?>

					<h3 class="color-secondary">Optimisation fiscale</h3>
					<p>Structuration des régimes et des options de contribution pour maximiser l'efficacité fiscale pour l'employeur et les employés.</p>
					<p>Pour toute question sur nos services, <strong><a href="contact.html">contactez‑nous</a></strong> ou appelez le <strong>+1 (123) 456‑7890</strong>.</p>
				</div>

				<div class="col-md-4">
					<div class="sidebar-right">
						<?php if (!empty($sidebar['menu_items'])) : ?>
						<div class="wgs-box wgs-menus">
							<div class="wgs-content">
								<ul class="list list-grouped">
									<li class="list-heading">
										<span><?php echo esc_html($sidebar['menu_title'] ?? 'Nos solutions et services'); ?></span>
										<ul>
											<?php foreach ($sidebar['menu_items'] as $menu_item) : 
												$active_class = !empty($menu_item['active']) ? ' class="active"' : '';
												$link = $menu_item['link'] ?? '#';
											?>
											<li<?php echo $active_class; ?>><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($menu_item['text']); ?></a></li>
											<?php endforeach; ?>
										</ul>
									</li>
								</ul>
							</div>
						</div>
						<?php else : ?>
						<div class="wgs-box wgs-menus">
							<div class="wgs-content">
								<ul class="list list-grouped">
									<li class="list-heading">
										<span>Nos solutions et services</span>
										<ul>
											<li><a href="#">Octroi de prêts</a></li>
											<li class="active"><a href="#">Planification d'investissement</a></li>
											<li><a href="#">Conseil en assurances</a></li>
											<li><a href="#">Conseil fiscal</a></li>
											<li><a href="#">Audit d'entreprise</a></li>
											<li><a href="#">Fonds communs</a></li>
										</ul>
									</li>
								</ul>
							</div>
						</div>
						<?php endif; ?>

						<?php 
						if (!empty($sidebar['widgets'])) :
							foreach ($sidebar['widgets'] as $widget) :
								$style = $widget['style'] ?? 'light';
								$has_bg = ($style === 'light' && !empty($widget['bg_image']));
								
								// Determine classes
								if ($style === 'light') {
									$widget_class = 'wgs-box boxed light has-bg';
								} elseif ($style === 'secondary') {
									$widget_class = 'wgs-box boxed bg-secondary light';
								} else {
									$widget_class = 'wgs-box boxed bg-primary light';
								}
						?>
						<div class="<?php echo esc_attr($widget_class); ?>">
							<div class="wgs-content">
								<h3><?php echo esc_html($widget['title']); ?></h3>
								<p><?php echo esc_html($widget['content']); ?></p>
								<?php if (!empty($widget['button_text'])) : 
									$button_link = $widget['button_link'] ?? '#';
									$button_class = ($style === 'light') ? 'btn btn-alt btn-outline' : 'btn btn-light';
								?>
								<a href="<?php echo esc_url($button_link); ?>" class="<?php echo esc_attr($button_class); ?>"> <?php echo esc_html($widget['button_text']); ?></a>
								<?php endif; ?>
							</div>
							<?php if ($has_bg) : ?>
							<div class="wgs-bg imagebg">
								<img src="<?php echo esc_url($widget['bg_image']); ?>" alt="">
							</div>
							<?php endif; ?>
						</div>
						<?php 
							endforeach;
						else : 
						?>
						<div class="wgs-box boxed light has-bg">
							<div class="wgs-content">
								<h3>Outils innovants pour votre entreprise</h3>
								<p>Plateformes numériques et tableaux de bord pour piloter vos régimes collectifs et informer vos employés.</p>
								<a href="#" class="btn btn-alt btn-outline"> En savoir plus</a>
							</div>
							<div class="wgs-bg imagebg">
								<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/photo-sd-a.jpg" alt="">
							</div>
						</div>

						<div class="wgs-box boxed bg-secondary light">
							<div class="wgs-content">
								<h3>Besoin d'aide pour votre régime collectif&nbsp;?</h3>
								<p>Nos experts vous accompagnent dans la mise en place et l'optimisation de vos avantages sociaux.</p>
								<a href="contact.html" class="btn btn-light"> Nous contacter</a>
							</div>
						</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- End Section -->

<!-- Call Action -->
<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo esc_url($cta['background_image'] ?? get_template_directory_uri() . '/image/plx-cta.jpg'); ?>');">
	<div class="cta-block">
		<div class="container">
			<div class="content row">
				<div class="cta-sameline">
					<h2><?php echo esc_html($cta['title'] ?? 'Des questions ?'); ?></h2>
					<p><?php echo esc_html($cta['description'] ?? 'Nous sommes là pour vous aider. Écrivez-nous ou appelez-nous. Notre équipe se fera un plaisir de vous répondre.'); ?></p>
					<a class="btn btn-alt" href="<?php echo esc_url($cta['button_link'] ?? 'contact.html'); ?>"><?php echo esc_html($cta['button_text'] ?? 'Nous contacter'); ?></a>
				</div>
			</div>
		</div>
	</div>
	<!-- End Section -->
</div>

<?php get_footer();
