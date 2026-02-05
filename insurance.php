<?php
/*
Template Name: Assurances de personnes
*/
get_header();

// Retrieve ACF fields
$breadcrumb = get_field('insurance_persons_breadcrumb');
$services = get_field('insurance_persons_services');
$cta = get_field('insurance_persons_cta');
?>

<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo !empty($breadcrumb['title']) ? esc_html($breadcrumb['title']) : 'Assurances de personnes'; ?></h1>
					<p><?php echo !empty($breadcrumb['subtitle']) ? esc_html($breadcrumb['subtitle']) : 'Vie, Invalidité, Tombes de maladies.'; ?></p>
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo !empty($breadcrumb['home']) ? esc_html($breadcrumb['home']) : 'Accueil'; ?></a></li>
						<li class="active"><span><?php echo !empty($breadcrumb['active']) ? esc_html($breadcrumb['active']) : 'Services'; ?></span></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="banner-bg imagebg">
		<?php if (!empty($breadcrumb['background_image'])): ?>
			<img src="<?php echo esc_url($breadcrumb['background_image']); ?>" alt="" />
		<?php else: ?>
			<img src="<?php echo get_template_directory_uri(); ?>/image/banner-inside-a.jpg" alt="" />
		<?php endif; ?>
	</div>
</div>

<?php 
// Display services sections
if (!empty($services) && !empty($services['items'])): 
	foreach ($services['items'] as $index => $service):
		$bg_class = ($service['bg_color'] === 'white') ? '' : 'bg-light';
		$reverse_class = ($service['layout'] === 'right') ? '' : 'reverses';
		$pad_classes_img = ($service['layout'] === 'right') ? 'pad-r' : 'pad-r';
		$pad_classes_text = ($service['layout'] === 'right') ? 'pad-l' : 'pad-l';
?>
<div class="section section-content section-pad <?php echo esc_attr($bg_class); ?>">
	<div class="container">
		<div class="row">
			<div class="row row-vm <?php echo esc_attr($reverse_class); ?>">
				<div class="col-md-6 col-sm-6 res-m-bttm <?php echo esc_attr($pad_classes_img); ?>">
					<?php if (!empty($service['image'])): ?>
						<a href="<?php echo esc_url($service['button_link']); ?>"><img class="img-shadow" src="<?php echo esc_url($service['image']); ?>" alt="<?php echo esc_attr($service['title']); ?>"></a>
					<?php endif; ?>
				</div>
				<div class="col-md-6 col-sm-6 <?php echo esc_attr($pad_classes_text); ?>">
					<h2 class="heading"><?php echo esc_html($service['title']); ?></h2>
					<?php if (!empty($service['lead'])): ?>
						<p class="lead"><?php echo esc_html($service['lead']); ?></p>
					<?php endif; ?>
					<?php if (!empty($service['description'])): ?>
						<p><?php echo esc_html($service['description']); ?></p>
					<?php endif; ?>
					<?php if (!empty($service['button_link'])): ?>
						<p><a href="<?php echo esc_url($service['button_link']); ?>" class="btn btn-outline"><?php echo esc_html($service['button_text']); ?></a></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
<?php 
	endforeach;
else:
	// Default fallback content - 6 services
?>
<div class="section section-content section-pad bg-light">
	<div class="container">
		<div class="row">
			<div class="row row-vm reverses">
				<div class="col-md-6 col-sm-6 res-m-bttm pad-r">
					<a href="#"><img class="img-shadow" src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-a.jpg" alt=""></a>
				</div>
				<div class="col-md-6 col-sm-6 pad-l">
					<h2 class="heading">Vie</h2>
					<p class="lead">Protection du revenu familial et transmission du patrimoine.</p>
					<p>Solutions d'assurance vie adaptées à vos objectifs : temporaire, permanente ou participative. Conçues pour protéger vos proches et structurer la succession.</p>
					<p><a href="#" class="btn btn-outline">En savoir plus</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="section section-content section-pad">
	<div class="container">
		<div class="row">
			<div class="row row-vm">
				<div class="col-md-6 col-sm-6 res-m-bttm pad-r">
					<a href="#"><img class="img-shadow" src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-b.jpg" alt=""></a>
				</div>
				<div class="col-md-6 col-sm-6 pad-l">
					<h2 class="heading">Invalidité</h2>
					<p class="lead">Maintien du niveau de vie en cas d'interruption de revenu.</p>
					<p>Assurances invalidité pour salariés et entrepreneurs : couverture du revenu, délais de carence et prestations adaptées à votre situation.</p>
					<p><a href="#" class="btn btn-outline">En savoir plus</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="section section-content section-pad bg-light">
	<div class="container">
		<div class="row">
			<div class="row row-vm reverses">
				<div class="col-md-6 col-sm-6 res-m-bttm pad-r">
					<a href="#"><img class="img-shadow" src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-c.jpg" alt=""></a>
				</div>
				<div class="col-md-6 col-sm-6 pad-l">
					<h2 class="heading">Tombes de maladies</h2>
					<p class="lead">Prestation forfaitaire en cas de diagnostic de maladie couverte.</p>
					<p>Couverture « maladies graves » pour faire face aux dépenses imprévues et préserver votre plan financier pendant la convalescence.</p>
					<p><a href="#" class="btn btn-outline">En savoir plus</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="section section-content section-pad">
	<div class="container">
		<div class="row">
			<div class="row row-vm">
				<div class="col-md-6 col-sm-6 res-m-bttm pad-r">
					<a href="#"><img class="img-shadow" src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-d.jpg" alt=""></a>
				</div>
				<div class="col-md-6 col-sm-6 pad-l">
					<h2 class="heading">Conseil en assurances</h2>
					<p class="lead">Sélection et optimisation des couvertures selon vos besoins.</p>
					<p>Analyse de votre situation, comparaison des options et recommandations indépendantes pour une protection efficace et économique.</p>
					<p><a href="#" class="btn btn-outline">En savoir plus</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="section section-content section-pad bg-light">
	<div class="container">
		<div class="row">
			<div class="row row-vm reverses">
				<div class="col-md-6 col-sm-6 res-m-bttm pad-r">
					<a href="#"><img class="img-shadow" src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-e.jpg" alt=""></a>
				</div>
				<div class="col-md-6 col-sm-6 pad-l">
					<h2 class="heading">Conseil fiscal</h2>
					<p class="lead">Optimisation fiscale coordonnée avec vos autres professionnels.</p>
					<p>Structuration des stratégies, impacts fiscaux des produits et planification pour maximiser l'efficacité après impôt.</p>
					<p><a href="#" class="btn btn-outline">En savoir plus</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="section section-content section-pad">
	<div class="container">
		<div class="row">
			<div class="row row-vm">
				<div class="col-md-6 col-sm-6 res-m-bttm pad-r">
					<a href="#"><img class="img-shadow" src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-f.jpg" alt=""></a>
				</div>
				<div class="col-md-6 col-sm-6 pad-l">
					<h2 class="heading">Audit d'entreprise</h2>
					<p class="lead">Revue indépendante des processus et recommandations pragmatiques.</p>
					<p>Évaluation des risques, contrôles et pratiques pour renforcer la résilience opérationnelle et financière.</p>
					<p><a href="#" class="btn btn-outline">En savoir plus</a></p>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo !empty($cta['bg_image']) ? esc_url($cta['bg_image']) : get_template_directory_uri() . '/image/plx-cta.jpg'; ?>');">
	<div class="cta-block">
		<div class="container">
			<div class="content row">
				<div class="cta-sameline">
					<h2><?php echo !empty($cta['title']) ? esc_html($cta['title']) : 'Des questions ?'; ?></h2>
					<p><?php echo !empty($cta['description']) ? esc_html($cta['description']) : 'Nous sommes là pour vous aider. Écrivez-nous ou appelez le +1 (123) 456-7890. Contactez nos experts en toute simplicité.'; ?></p>
					<a class="btn btn-alt" href="<?php echo !empty($cta['button_link']) ? esc_url($cta['button_link']) : esc_url(get_permalink(get_page_by_path('contact'))); ?>"><?php echo !empty($cta['button_text']) ? esc_html($cta['button_text']) : 'Nous contacter'; ?></a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
