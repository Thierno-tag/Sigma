<?php
/*
Template Name: Stratégies financières intégrées
*/
get_header();

// Get ACF fields
$breadcrumb = get_field('financial_breadcrumb');
$services = get_field('financial_services');
$cta = get_field('financial_cta');
?>

<!-- Banner/Static -->
<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo esc_html($breadcrumb['title'] ?? 'Stratégies financières intégrées'); ?></h1>
					<p><?php echo esc_html($breadcrumb['subtitle'] ?? 'Diagnostic & planification, vision à long terme et gestion structurée.'); ?></p>
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php echo esc_html($breadcrumb['home'] ?? 'Accueil'); ?></a></li>
						<li class="active"><span><?php echo esc_html($breadcrumb['active'] ?? 'Services'); ?></span></li>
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

<!-- Service Section -->
<div class="section section-services section-pad">
	<div class="container">
		<div class="content row">
			<div class="wide-md center">
				<h2 class="heading-lead"><?php echo esc_html($services['section_title'] ?? 'Stratégies financières intégrées'); ?></h2>
				<p><?php echo esc_html($services['section_subtitle'] ?? 'Diagnostic & planification • Vision à long terme • Gestion de patrimoine structurée.'); ?></p>
			</div>
			<!-- Feature Row  -->
			<div class="feature-row feature-service-row row">
				<?php 
				if (!empty($services['services_list'])) :
					$service_index = 0;
					foreach ($services['services_list'] as $service) :
						$service_index++;
						// Determine class: even/odd and first
						$class_even_odd = ($service_index % 2 == 0) ? 'even' : 'odd';
						$class_first = (($service_index - 1) % 3 == 0) ? ' first' : '';
						$image = $service['image'] ?? get_template_directory_uri() . '/image/photo-sm-a.jpg';
						$link = $service['link'] ?? '#';
				?>
				<div class="col-md-4 col-sm-6 <?php echo $class_even_odd . $class_first; ?>">
					<div class="feature boxed">
						<a href="<?php echo esc_url($link); ?>">
							<div class="fbox-photo">
								<img src="<?php echo esc_url($image); ?>" alt="">
							</div>
						</a>
						<div class="fbox-content">
							<h3 class="lead"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($service['title']); ?></a></h3>
							<p><?php echo esc_html($service['description']); ?></p>
							<p><a href="<?php echo esc_url($link); ?>" class="btn-link link-arrow-sm">En savoir plus</a></p>
						</div>
					</div>
				</div>
				<?php 
					endforeach;
				endif;
				?>
			</div>
			<!-- Feture Row  #end -->
		</div>
	</div>
	<!-- End Section -->
</div>

<!-- Call Action -->
<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo esc_url($cta['background_image'] ?? get_template_directory_uri() . '/image/plx-cta.jpg'); ?>');">
	<div class="cta-block">
		<div class="container">
			<div class="content row">
				<div class="cta-sameline">
					<h2><?php echo esc_html($cta['title'] ?? 'Des questions ?'); ?></h2>
					<p><?php echo esc_html($cta['text'] ?? 'Nous sommes là pour vous aider. Écrivez-nous ou appelez le +1 (123) 456-7890. Contactez nos experts en toute simplicité.'); ?></p>
					<a class="btn btn-alt" href="<?php echo esc_url($cta['button_link'] ?? 'contact.html'); ?>"><?php echo esc_html($cta['button_text'] ?? 'Nous contacter'); ?></a>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- End Section -->

<?php get_footer();
