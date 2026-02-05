<?php
/*
Template Name: Investissements et valeurs mobilières
*/
get_header();

// Retrieve ACF fields
$breadcrumb = get_field('investments_breadcrumb');
$intro = get_field('investments_intro');
$boxes = get_field('investments_boxes');
$cta_mid = get_field('investments_cta_mid');
$service = get_field('investments_service');
$details = get_field('investments_details');
$cta = get_field('investments_cta');
?>

<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo !empty($breadcrumb['title']) ? esc_html($breadcrumb['title']) : 'Investissements et valeurs mobilières'; ?></h1>
					<p><?php echo !empty($breadcrumb['subtitle']) ? esc_html($breadcrumb['subtitle']) : 'Portefeuilles diversifiés, profil de risque et aide à la décision.'; ?></p>
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo !empty($breadcrumb['home']) ? esc_html($breadcrumb['home']) : 'Accueil'; ?></a></li>
						<?php if (!empty($breadcrumb['parent'])): ?>
							<li><a href="<?php echo esc_url(get_permalink(get_page_by_path('financial_strategies'))); ?>"><?php echo esc_html($breadcrumb['parent']); ?></a></li>
						<?php endif; ?>
						<li class="active"><span><?php echo !empty($breadcrumb['active']) ? esc_html($breadcrumb['active']) : 'Investissements et valeurs mobilières'; ?></span></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="banner-bg imagebg">
		<?php if (!empty($breadcrumb['background_image'])): ?>
			<img src="<?php echo esc_url($breadcrumb['background_image']); ?>" alt="" />
		<?php else: ?>
			<img src="<?php echo get_template_directory_uri(); ?>/image/banner-inside-b.jpg" alt="" />
		<?php endif; ?>
	</div>
</div>

<?php if (!empty($intro)): ?>
<div class="section section-contents section-pad">
	<div class="container">
		<div class="content row">
			<?php if (!empty($intro['title'])): ?>
				<h2 class="heading-lg"><?php echo esc_html($intro['title']); ?></h2>
			<?php endif; ?>
			<?php if (!empty($intro['image'])): ?>
				<img src="<?php echo esc_url($intro['image']); ?>" alt="" class="alignright col-md-4 no-round">
			<?php endif; ?>
			<?php if (!empty($intro['content'])): ?>
				<?php echo wp_kses_post($intro['content']); ?>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php else: ?>
<div class="section section-contents section-pad">
	<div class="container">
		<div class="content row">
			<h2 class="heading-lg">Investissements et valeurs mobilières</h2>
			<p><img src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-j.jpg" alt="" class="alignright col-md-4 no-round">Nous concevons des portefeuilles diversifiés alignés sur vos objectifs et votre tolérance au risque. Notre démarche combine recherche, discipline et suivi régulier pour des décisions éclairées et mesurables.</p>
			<p>Avec une approche rigoureuse du profil de risque, nous équilibrons rendement et volatilité pour bâtir des stratégies adaptées au long terme.</p>
			<p>Nos recommandations sont pédagogiques et actionnables afin de vous aider à décider avec confiance.</p>
		</div>
	</div>
</div>
<?php endif; ?>

<?php if (!empty($boxes) && !empty($boxes['items'])): ?>
<div class="section section-contents section-pad bg-light">
	<div class="container">
		<div class="content row">
			<?php foreach ($boxes['items'] as $box): ?>
			<div class="content-box">
				<h4>
					<?php if (!empty($box['icon'])): ?>
						<img class="alignright no-resize" src="<?php echo esc_url($box['icon']); ?>" alt="" width="120" height="120">
					<?php endif; ?>
					<?php echo esc_html($box['title']); ?>
				</h4>
				<p><?php echo esc_html($box['description']); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php else: ?>
<div class="section section-contents section-pad bg-light">
	<div class="container">
		<div class="content row">
			<div class="content-box">
				<h4><img class="alignright no-resize" src="<?php echo get_template_directory_uri(); ?>/image/graph-a.png" alt="" width="120" height="120">Portefeuilles diversifiés</h4>
				<p>Construction de portefeuilles multi-actifs, répartition par classes d'actifs et rééquilibrages disciplinés pour une création de valeur durable.</p>
			</div>
			<div class="content-box">
				<h4><img class="alignright no-resize" src="<?php echo get_template_directory_uri(); ?>/image/graph-b.png" alt="" width="120" height="120">Profil de risque</h4>
				<p>Évaluation structurée de votre tolérance et capacité au risque afin d'ajuster l'exposition et la volatilité attendue.</p>
			</div>
			<div class="content-box">
				<h4><img class="alignright no-resize" src="<?php echo get_template_directory_uri(); ?>/image/graph-c.png" alt="" width="120" height="120">Aide à la décision</h4>
				<p>Indicateurs clairs, rapports synthétiques et points de suivi pour décider avec confiance à chaque étape.</p>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<div class="call-action cta-small bg-primary">
	<div class="cta-block">
		<div class="container">
			<div class="content row">
				<div class="cta-sameline">
					<h4><?php echo !empty($cta_mid['title']) ? esc_html($cta_mid['title']) : 'Besoin d\'un accompagnement professionnel pour vos investissements ?'; ?></h4>
					<a class="btn" href="<?php echo !empty($cta_mid['button_link']) ? esc_url($cta_mid['button_link']) : esc_url(get_permalink(get_page_by_path('contact'))); ?>"><?php echo !empty($cta_mid['button_text']) ? esc_html($cta_mid['button_text']) : 'Nous contacter'; ?></a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php if (!empty($service)): ?>
<div class="section section-services section-pad">
	<div class="container">
		<div class="content row">
			<?php if (!empty($service['title'])): ?>
				<h2>
					<?php if (!empty($service['image'])): ?>
						<img src="<?php echo esc_url($service['image']); ?>" alt="" class="alignright col-md-4 no-round">
					<?php endif; ?>
					<?php echo esc_html($service['title']); ?>
				</h2>
			<?php endif; ?>
			<?php if (!empty($service['content'])): ?>
				<?php echo wp_kses_post($service['content']); ?>
			<?php endif; ?>
			<div class="clear"></div>
			<div class="gaps size-xs"></div>
			<?php if (!empty($service['features'])): ?>
			<div class="feature-intro">
				<div class="row">
					<?php foreach ($service['features'] as $feature): ?>
					<div class="col-sm-4 res-s-bttm">
						<div class="icon-box style-s1">
							<em class="fa <?php echo esc_attr($feature['icon']); ?>" aria-hidden="true"></em>
						</div>
						<h4><?php echo esc_html($feature['title']); ?></h4>
						<p><?php echo esc_html($feature['description']); ?></p>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php else: ?>
<div class="section section-services section-pad">
	<div class="container">
		<div class="content row">
			<h2><img src="<?php echo get_template_directory_uri(); ?>/image/photo-sm-k.jpg" alt="" class="alignright col-md-4 no-round"> Un service client d'exception</h2>
			<p>Des échanges clairs, des suivis réguliers et une pédagogie concrète pour vous aider à décider sereinement.</p>
			<p>Nous coordonnons au besoin avec vos autres professionnels afin d'assurer la cohérence globale de vos décisions financières.</p>
			<div class="clear"></div>
			<div class="gaps size-xs"></div>
			<div class="feature-intro">
				<div class="row">
					<div class="col-sm-4 res-s-bttm">
						<div class="icon-box style-s1">
							<em class="fa fa-bar-chart-o" aria-hidden="true"></em>
						</div>
						<h4>Portefeuilles diversifiés</h4>
						<p>Répartition multi-actifs et rééquilibrages pour une trajectoire stable.</p>
					</div>
					<div class="col-sm-4 res-s-bttm">
						<div class="icon-box style-s1">
							<em class="fa fa-users" aria-hidden="true"></em>
						</div>
						<h4>Profil de risque</h4>
						<p>Alignement précis de l'exposition avec votre tolérance au risque.</p>
					</div>
					<div class="col-sm-4">
						<div class="icon-box style-s1">
							<em class="fa fa-credit-card" aria-hidden="true"></em>
						</div>
						<h4>Aide à la décision</h4>
						<p>Rapports synthétiques et indicateurs concrets pour arbitrer.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<?php 
$bg_image = !empty($details['bg_image']) ? esc_url($details['bg_image']) : get_template_directory_uri() . '/image/plx-dark.jpg';
?>
<?php if (!empty($details)): ?>
<div class="section section-contents section-pad has-bg has-parallax light" style="background-image: url('<?php echo $bg_image; ?>');">
	<div class="container">
		<div class="content row"> 
			<?php if (!empty($details['title'])): ?>
				<h2><?php echo esc_html($details['title']); ?></h2>
			<?php endif; ?>
			<div class="row">
				<?php if (!empty($details['intro'])): ?>
				<div class="col-sm-5 res-m-bttm">
					<p><?php echo esc_html($details['intro']); ?></p>
				</div>
				<?php endif; ?>
				<?php if (!empty($details['list_1'])): ?>
				<div class="col-sm-3 col-sm-offset-1 res-m-bttm-xs">
					<ul class="list-style">
						<?php foreach ($details['list_1'] as $item): ?>
							<li><?php echo esc_html($item['item']); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php endif; ?>
				<?php if (!empty($details['list_2'])): ?>
				<div class="col-sm-3">
					<ul class="list-style">
						<?php foreach ($details['list_2'] as $item): ?>
							<li><?php echo esc_html($item['item']); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<?php else: ?>
<div class="section section-contents section-pad has-bg has-parallax light" style="background-image: url('<?php echo $bg_image; ?>');">
	<div class="container">
		<div class="content row"> 
			<h2>Nos services d'investissement comprennent :</h2>
			<div class="row">
				<div class="col-sm-5 res-m-bttm">
					<p>Notre équipe met en œuvre une méthodologie éprouvée alliant recherche, discipline et transparence afin de protéger et développer votre patrimoine.</p>
				</div>
				<div class="col-sm-3 col-sm-offset-1 res-m-bttm-xs">
					<ul class="list-style">
						<li>Définir la stratégie d'investissement</li>
						<li>Spécifier l'allocation cible</li>
						<li>Mettre en place et rééquilibrer</li>
						<li>Normes et contrôles de suivi</li>
					</ul>
				</div>
				<div class="col-sm-3">
					<ul class="list-style">
						<li>Responsabilité financière</li>
						<li>Qualité des placements</li>
						<li>Valeur et durabilité</li>
						<li>Exigence des standards</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<div class="section section-logos section-pad-sm bg-light bdr-top">
	<div class="container">
		<div class="content row">
			<!-- Client logos can be added here if needed -->
		</div>
	</div>    
</div>

<?php 
$cta_bg = !empty($cta['bg_image']) ? esc_url($cta['bg_image']) : get_template_directory_uri() . '/image/plx-cta.jpg';
?>
<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo $cta_bg; ?>');">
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
