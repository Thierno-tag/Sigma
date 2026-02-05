<?php
/*
Template Name: Blog / Ressources
*/
get_header();

// Get ACF fields
$breadcrumb = get_field('blog_breadcrumb');
$articles = get_field('blog_articles');
$testimonials = get_field('blog_testimonials');
$sidebar = get_field('blog_sidebar');
$cta = get_field('blog_cta');
?>

<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo esc_html($breadcrumb['title'] ?? 'Ressources / Blogue (Éducation clientèle)'); ?></h1>
				<p><?php echo esc_html($breadcrumb['description'] ?? 'Aligné avec l\'objectif de contenu éducatif et professionnel.'); ?></p>                        
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($breadcrumb['home'] ?? 'Accueil'); ?></a></li>
						<?php if (!empty($breadcrumb['parent'])) : ?>
							<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'about-us' ) ) ); ?>"><?php echo esc_html($breadcrumb['parent']); ?></a></li>
						<?php endif; ?>
						<li class="active"><span><?php echo esc_html($breadcrumb['active'] ?? 'Blogue'); ?></span></li>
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

<div class="section section-contents section-pad">
	<div class="container">
		<div class="row">
			<div class="wide-md">
				<div class="row">
					<div class="col-md-8 col-lg-9">
						<div class="blog-grid row">
							<?php 
							if (!empty($articles['items'])) :
								foreach ($articles['items'] as $article) :
									$image = $article['image'] ?? get_template_directory_uri() . '/image/photo-sm-a.jpg';
									$link = $article['link'] ?? '#';
									$anchor = !empty($article['anchor']) ? ' id="' . esc_attr($article['anchor']) . '"' : '';
							?>
							<article class="col-sm-6 col-xs-12 res-m-bttm">
								<div class="panel panel-default">
									<div class="panel-image">
										<a href="<?php echo esc_url($link); ?>"><img class="img-responsive img-shadow" src="<?php echo esc_url($image); ?>" alt=""></a>
									</div>
									<div class="panel-body">
										<h3<?php echo $anchor; ?>><?php echo esc_html($article['title']); ?></h3>
										<p><?php echo esc_html($article['description']); ?></p>
									</div>
								</div>
							</article>
							<?php 
								endforeach;
							endif;
							?>
						</div>

						<?php if (!empty($testimonials['items'])) : ?>
						<div class="testimonials testimonials-list res-m-bttm">
							<div class="panel panel-default">
								<div class="panel-body">
									<h3><?php echo esc_html($testimonials['title'] ?? 'Témoignages clients (confiance sociale)'); ?></h3>
									<?php foreach ($testimonials['items'] as $testimonial) : ?>
									<div class="quotes">
										<div class="quotes-text">
											<p><i>« <?php echo esc_html($testimonial['text']); ?> »</i></p>
										</div>
										<div class="profile">
											<h5><?php echo esc_html($testimonial['name']); ?></h5>
											<h6><?php echo esc_html($testimonial['position']); ?></h6>
										</div>
									</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
						<?php endif; ?>
					</div>
					<div class="col-md-4 col-lg-3">
						<aside class="sidebar">
							<div class="wgs wgs-content">
								<h4><?php echo esc_html($sidebar['form_title'] ?? 'Formulaire client — Proximité du site'); ?></h4>
								<p><?php echo esc_html($sidebar['form_text'] ?? 'Partagez vos besoins et objectifs via notre formulaire pour être recontacté rapidement par un conseiller.'); ?></p>
								<p><a href="<?php echo esc_url($sidebar['form_button_link'] ?? get_permalink( get_page_by_path( 'rendez-vous' ) )); ?>" class="btn btn-outline"><?php echo esc_html($sidebar['form_button_text'] ?? 'Remplir le formulaire'); ?></a></p>
							</div>
							<div class="wgs wgs-menu">
								<h5 class="wgs-title"><?php echo esc_html($sidebar['menu_title'] ?? 'Sommaire'); ?></h5>
								<div class="wgs-content">
									<ul class="menu">
										<?php 
										if (!empty($articles['items'])) :
											foreach ($articles['items'] as $article) :
												if (!empty($article['anchor'])) :
										?>
											<li><a href="#<?php echo esc_attr($article['anchor']); ?>"><?php echo esc_html($article['title']); ?></a></li>
										<?php 
												endif;
											endforeach;
										endif;
										?>
									</ul>
								</div>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php 
$cta_bg = $cta['bg_image'] ?? get_template_directory_uri() . '/image/plx-cta.jpg';
$cta_link = $cta['button_link'] ?? get_permalink( get_page_by_path( 'contact' ) );
?>
<div class="call-action cta-small has-bg bg-primary" style="background-image: url('<?php echo esc_url($cta_bg); ?>');">
	<div class="cta-block">
		<div class="container">
			<div class="content row">
				<div class="cta-sameline">
					<h2><?php echo esc_html($cta['title'] ?? 'Une question ?'); ?></h2>
					<p><?php echo esc_html($cta['text'] ?? 'Nous sommes là pour vous aider.'); ?></p>
					<a class="btn btn-alt" href="<?php echo esc_url($cta_link); ?>"><?php echo esc_html($cta['button_text'] ?? 'Nous contacter'); ?></a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
