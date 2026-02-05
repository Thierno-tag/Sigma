<?php
/*
 * Template Name: Bank Account
 * Description: Converted from bank_account.html to a WordPress-compatible page.
 */
get_header();

// Get ACF fields
$breadcrumb = get_field('bank_breadcrumb');
$services = get_field('bank_services');
$cta = get_field('bank_cta');
?>
	<!-- Banner/Static -->
	<div class="banner banner-static">
		<div class="banner-cpn">
			<div class="container">
				<div class="content row">
                
					<div class="banner-text">
						<h1 class="page-title"><?php echo esc_html($breadcrumb['title'] ?? 'Comptes banques & planification successorale'); ?></h1>
						<p><?php echo esc_html($breadcrumb['subtitle'] ?? 'Nous vous accompagnons pour optimiser vos comptes bancaires et structurer votre planification successorale, simplement et efficacement.'); ?></p>                        
					</div>
					<div class="page-breadcrumb">
						<ul class="breadcrumb">
							<li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php echo esc_html($breadcrumb['home'] ?? 'Accueil'); ?></a></li>
							<li class="active"><span><?php echo esc_html($breadcrumb['active'] ?? 'Nos services'); ?></span></li>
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
	<?php 
	if (!empty($services['services_list'])) :
		$service_count = 0;
		foreach ($services['services_list'] as $service) :
			$service_count++;
			$bg_class = $service['bg_color'] ?? 'bg-light';
			$image_pos = $service['image_position'] ?? 'left';
			$reverse_class = ($image_pos === 'left') ? ' reverses' : '';
			$img = $service['image'] ?? get_template_directory_uri() . '/image/photo-sm-a.jpg';
			$button_link = $service['button_link'] ?? '#';
	?>
		<div class="section section-content section-pad <?php echo esc_attr($bg_class); ?>">
			<div class="container">
				<div class="row">
	                
					<div class="row row-vm<?php echo $reverse_class; ?>">
						<div class="col-md-6 col-sm-6 res-m-bttm pad-r">
							<a href="<?php echo esc_url($button_link); ?>"><img class="img-shadow" src="<?php echo esc_url($img); ?>" alt=""></a>
						</div>
						<div class="col-md-6 col-sm-6 pad-l">
							<h2 class="heading"><?php echo esc_html($service['title']); ?></h2>
							<?php if (!empty($service['lead'])) : ?>
								<p class="lead"><?php echo esc_html($service['lead']); ?></p>
							<?php endif; ?>
							<?php if (!empty($service['description'])) : ?>
								<p><?php echo esc_html($service['description']); ?></p>
							<?php endif; ?>
							<p><a href="<?php echo esc_url($button_link); ?>" class="btn btn-outline"><?php echo esc_html($service['button_text'] ?? 'En savoir plus sur les services'); ?></a></p>
						</div>
					</div>
	                
				</div>
			</div>
		</div>
	<?php 
		endforeach;
	endif; ?>
	<!-- End Content --> 

	<!-- Call Action -->
	<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo esc_url($cta['background_image'] ?? get_template_directory_uri() . '/image/plx-cta.jpg'); ?>');">
		<div class="cta-block">
			<div class="container">
				<div class="content row">

					<div class="cta-sameline">
						<h2><?php echo esc_html($cta['title'] ?? 'Une question ?'); ?></h2>
						<p><?php echo esc_html($cta['text'] ?? "Nous sommes là pour vous aider. Envoyez-nous un e-mail ou appelez-nous au +012-345-6789. N'hésitez pas à contacter notre expert."); ?></p>
						<a class="btn btn-alt" href="<?php echo esc_url($cta['button_link'] ?? '#'); ?>"><?php echo esc_html($cta['button_text'] ?? 'Nous contacter'); ?></a>
					</div>

				</div>
			</div>
		</div>
	</div>
	<!-- End Section -->

<?php get_footer(); ?>
