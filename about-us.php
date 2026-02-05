<?php
/*
 * Template Name: About Us
 * Description: Converted from about-us.html to a WordPress-compatible page.
 */
get_header();

// Get ACF fields
$breadcrumb = get_field('about_breadcrumb');
$main_content = get_field('about_main_content');
$values = get_field('about_values');
$testimonials = get_field('about_testimonials');
$team = get_field('about_team');
$cta = get_field('about_cta');
?>
	<!-- Banner/Static -->
	<div class="banner banner-static">
		<div class="banner-cpn">
			<div class="container">
				<div class="content row">
                
					<div class="banner-text">
						<h1 class="page-title"><?php echo esc_html($breadcrumb['title'] ?? 'À propos de Finance Corp'); ?></h1>
						<p><?php echo esc_html($breadcrumb['subtitle'] ?? 'Nous accompagnons nos clients avec clarté, stratégie et accompagnement personnalisé.'); ?></p>
					</div>
					<div class="page-breadcrumb">
						<ul class="breadcrumb">
							<li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php echo esc_html($breadcrumb['home'] ?? 'Accueil'); ?></a></li>
							<li class="active"><span><?php echo esc_html($breadcrumb['active'] ?? 'À propos'); ?></span></li>
						</ul>
					</div>
                    
				</div>
			</div>
		</div>
		<div class="banner-bg imagebg">
			<?php 
			$banner_bg = $breadcrumb['background_image'] ?? get_template_directory_uri() . '/image/banner-inside-a.jpg';
			?>
			<img src="<?php echo esc_url($banner_bg); ?>" alt="" />
		</div>
	</div>
	<!-- #end Banner/Static -->
	<!-- Content -->
	<div class="section section-contents section-pad">
		<div class="container">
			<div class="content row row-vm">

				<div class="col-sm-7 npl pad-r res-m-bttm">
					<h2 class="heading-lg"><?php echo esc_html($main_content['main_title'] ?? 'À propos'); ?></h2>
				<?php if (!empty($main_content['section1_title'])) : ?>
					<h4><?php echo esc_html($main_content['section1_title']); ?></h4>
				<?php endif; ?>
				<?php if (!empty($main_content['section1_text'])) : ?>
					<?php echo wp_kses_post($main_content['section1_text']); ?>
				<?php endif; ?>
				<?php if (!empty($main_content['section2_title'])) : ?>
					<h4><?php echo esc_html($main_content['section2_title']); ?></h4>
				<?php endif; ?>
				<?php if (!empty($main_content['section2_text'])) : ?>
					<?php echo wp_kses_post($main_content['section2_text']); ?>
				<?php endif; ?>
				<?php if (!empty($main_content['section3_title'])) : ?>
					<h4><?php echo esc_html($main_content['section3_title']); ?></h4>
				<?php endif; ?>
				<?php if (!empty($main_content['section3_text'])) : ?>
					<?php echo wp_kses_post($main_content['section3_text']); ?>
				<?php endif; ?>
				</div>
				<div class="col-sm-5 npr">
				<?php 
				$side_image = $main_content['side_image'] ?? get_template_directory_uri() . '/image/photo-sm-a.jpg';
				?>
				<img class="img-shadow" alt="" src="<?php echo esc_url($side_image); ?>">

			</div>
		</div>
	</div>
	<!-- End content -->

	<!-- Why Choose -->
	<?php 
	$values_bg = $values['background_image'] ?? get_template_directory_uri() . '/image/plx-dark.jpg';
	?>
	<div class="section section-contents section-pad light has-bg fixed-bg" style="background-image: url(<?php echo esc_url($values_bg); ?>);">
		<div class="container">
			<div class="content row">

				<h2 class="heading-lg"><?php echo esc_html($values['title'] ?? 'Valeurs de la firme'); ?></h2>
                
				<div class="clear"></div>
				<div class="feature-intro space-top">

					<div class="row">
						<?php 
						if (!empty($values['values_list'])) :
							$count = 0;
							foreach ($values['values_list'] as $value) :
								$count++;
								$last_class = ($count == 4) ? '' : ' res-s-bttm';
						?>
							<div class="col-sm-3<?php echo $last_class; ?>">
								<div class="icon-box style-s1">
									<em class="fa <?php echo esc_attr($value['icon']); ?>" aria-hidden="true"></em>
								</div>
								<h4><?php echo esc_html($value['title']); ?></h4>
								<p><?php echo esc_html($value['description']); ?></p>
							</div>
						<?php 
							endforeach;
						else : 
							// Default values if none set
						?>
							<div class="col-sm-3 res-s-bttm">
								<div class="icon-box style-s1">
									<em class="fa fa-lightbulb-o" aria-hidden="true"></em>
								</div>
								<h4>Clarté</h4>
								<p>Des explications simples, des outils concrets et des décisions éclairées.</p>
							</div>
							<div class="col-sm-3 res-s-bttm">
								<div class="icon-box style-s1">
									<em class="fa fa-sitemap" aria-hidden="true"></em>
								</div>
								<h4>Stratégie</h4>
								<p>Des plans structurés, disciplinés et alignés sur vos objectifs.</p>
							</div>
							<div class="col-sm-3 res-s-bttm">
								<div class="icon-box style-s1">
									<em class="fa fa-leaf" aria-hidden="true"></em>
								</div>
								<h4>Croissance durable</h4>
								<p>Une perspective long terme avec gestion des risques mesurée.</p>
							</div>
							<div class="col-sm-3">
								<div class="icon-box style-s1">
									<em class="fa fa-user" aria-hidden="true"></em>
								</div>
								<h4>Accompagnement personnalisé</h4>
								<p>Un suivi humain et proactif à chaque étape de votre parcours.</p>
							</div>
						<?php endif; ?>
					</div>

				</div>

			</div>            
		</div>
	</div>
	<!-- End Why Choose -->

	<!-- Testimonials -->
	<div class="section section-quotes section-pad bg-light">
		<div class="container">
			<div class="content row">
            
				<div class="col-md-offset-2 col-md-8 center">
				<h2 class="heading-lg"><?php echo esc_html($testimonials['title'] ?? 'Témoignages'); ?></h2>
				</div>
				<div class="gaps"></div>
				<div class="testimonials">
					<div id="testimonial" class="quotes-slider quotes-boxed col-md-8 col-md-offset-2">
						<div class="owl-carousel loop has-carousel" data-items="1" data-loop="true" data-dots="true" data-auto="true">
							<div class="item">
								<!-- Each Quotes -->
								<div class="quotes">
									<div class="quotes-text center">
										<p>Une équipe à l’écoute, des explications claires et une grande rigueur. Nous avons gagné en sérénité dans nos décisions financières.</p>
									</div>
									<div class="profile">
										<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/profile-img.jpg" alt="">
										<h5>Marie J.</h5>
										<h6>Entrepreneure</h6>
									</div>
								</div>
								<!-- End Quotes -->
							</div>
							<!-- End Slide -->
							<!-- Each Slide -->
							<div class="item">
								<!-- Each Quotes -->
								<div class="quotes">
									<div class="quotes-text center">
										<p>Des conseils indépendants et une méthode structurée. Les recommandations sont actionnables et adaptées à nos objectifs.</p>
									</div>
									<div class="profile">
										<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/profile-img.jpg" alt="">
										<h5>Laurent P.</h5>
										<h6>Directeur financier</h6>
									</div>
								</div>
								<!-- End Quotes -->
							</div>
						</div>
						<!-- End Slide -->
					</div>
				</div>
                
			</div>
		</div>
	</div>
	<!-- End Section -->
	<!-- Teams -->
	<div class="section section-teams section-pad">
		<div class="container">
			<div class="content row">

				<div class="row">
					<div class="col-md-10 col-md-offset-1 center">
						<h2 class="heading-lg"><?php echo esc_html($team['title'] ?? 'Notre équipe de direction'); ?></h2>
						<p><?php echo esc_html($team['subtitle'] ?? 'Une équipe expérimentée et complémentaire dédiée à la protection et à la croissance durable de votre patrimoine.'); ?></p>
					</div>
				</div>
				<div class="team-member-row row">
					<?php 
					if (!empty($team['team_members'])) :
						$count = 0;
						foreach ($team['team_members'] as $member) :
							$count++;
							$class = ($count % 2 == 0) ? 'even' : 'odd';
							$photo = $member['photo'] ?? get_template_directory_uri() . '/image/team-a.jpg';
					?>
						<div class="col-md-3 col-sm-6 col-xs-6 <?php echo $class; ?>">
							<!-- Team Profile -->
							<div class="team-member">
								<div class="team-photo">
									<img alt="" src="<?php echo esc_url($photo); ?>">
								</div>
								<div class="team-info">
									<h4 class="name"><?php echo esc_html($member['name']); ?></h4>
									<p class="sub-title"><?php echo esc_html($member['position']); ?></p>
								</div>
							</div>
							<!-- Team #end -->
						</div>
					<?php 
						endforeach;
					else : 
						// Default team members if none set
					?>
						<div class="col-md-3 col-sm-6 col-xs-6 even">
							<!-- Team Profile -->
							<div class="team-member">
								<div class="team-photo">
									<img alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/team-a.jpg">
								</div>
								<div class="team-info">
									<h4 class="name">Robert Miller</h4>
									<p class="sub-title">Managing Director &amp; CEO</p>
								</div>
							</div>
							<!-- Team #end -->
						</div>
						<div class="col-md-3 col-sm-6 col-xs-6 odd">
							<!-- Team Profile -->
							<div class="team-member">
								<div class="team-photo">
									<img alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/team-b.jpg">
								</div>
								<div class="team-info">
									<h4 class="name">Stephen Everett</h4>
									<p class="sub-title">Chief Operating Officer</p>
								</div>
							</div>
							<!-- Team #end -->
						</div>
						<div class="col-md-3 col-sm-6 col-xs-6 even">
							<!-- Team Profile -->
							<div class="team-member">
								<div class="team-photo">
									<img alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/team-c.jpg">
								</div>
								<div class="team-info">
									<h4 class="name">Philip Hennessy</h4>
									<p class="sub-title">Non-Executive Director</p>
								</div>
							</div>
							<!-- Team #end -->
						</div>
						<div class="col-md-3 col-sm-6 col-xs-6 odd">
							<!-- Team Profile -->
							<div class="team-member">
								<div class="team-photo">
									<img alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/team-d.jpg">
								</div>
								<div class="team-info">
									<h4 class="name">Robert Miller</h4>
									<p class="sub-title">Head of Human Resources</p>
								</div>
							</div>
							<!-- Team #end -->
						</div>
					<?php endif; ?>
				</div><!-- TeamRow #end -->
			</div>
		</div>
	</div>         
	<!-- End Section --> 

	<!-- Call Action -->
	<?php 
	$cta_bg = $cta['background_image'] ?? get_template_directory_uri() . '/image/plx-cta.jpg';
	$cta_link = $cta['button_link'] ?? '#';
	?>
	<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo esc_url($cta_bg); ?>');">
		<div class="cta-block">
			<div class="container">
				<div class="content row">

					<div class="cta-sameline">
						<h2><?php echo esc_html($cta['title'] ?? 'Des questions ?'); ?></h2>
						<p><?php echo esc_html($cta['text'] ?? 'Nous sommes là pour vous aider. Écrivez-nous ou appelez le +1 (123) 456-7890. Contactez nos experts en toute simplicité.'); ?></p>
						<a class="btn btn-alt" href="<?php echo esc_url($cta_link); ?>"><?php echo esc_html($cta['button_text'] ?? 'Nous contacter'); ?></a>
					</div>

				</div>
			</div>
		</div>
	</div>
	<!-- End Section -->

<?php get_footer(); ?>
