<?php
/*
Template Name: Contact
*/
get_header();

// Get ACF fields
$breadcrumb = get_field('contact_breadcrumb');
$main_content = get_field('contact_main_content');
$details = get_field('contact_details');
$form = get_field('contact_form');
$map = get_field('contact_map');
?>

<!-- Banner/Static -->
<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo esc_html($breadcrumb['title'] ?? 'Contacter FinanceCorp'); ?></h1>
					<p><?php echo esc_html($breadcrumb['subtitle'] ?? 'Souhaitez-vous passer nous dire bonjour ?'); ?></p>
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php echo esc_html($breadcrumb['home'] ?? 'Accueil'); ?></a></li>
						<li class="active"><span><?php echo esc_html($breadcrumb['active'] ?? 'Nous contacter'); ?></span></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="banner-bg imagebg">
		<?php 
		$banner_bg = $breadcrumb['background_image'] ?? get_template_directory_uri() . '/image/banner-contact.jpg';
		?>
		<img src="<?php echo esc_url($banner_bg); ?>" alt="" />
	</div>
	<!-- End Banner/Static -->
</div>

<!-- Content -->
<div class="section section-contents section-contact section-pad">
	<div class="container">
		<div class="content row">
			<h2 class="heading-lg"><?php echo esc_html($main_content['section_title'] ?? 'Nous contacter'); ?></h2>
			<div class="contact-content row">
				<div class="drop-message col-md-7 res-m-bttm">
					<p><?php echo esc_html($main_content['intro_text'] ?? 'Vous souhaitez collaborer avec nous ou obtenir plus de détails ? Laissez-nous un message et nous vous répondrons rapidement.'); ?></p>
					<form id="quote-request" class="form-quote" action="<?php echo esc_url( get_template_directory_uri() ); ?>/form/quote-request.php" method="post">
						<div class="form-group row">
							<div class="form-field col-md-6 form-m-bttm">
								<input name="quote-request-name" type="text" placeholder="Nom *" class="form-control required">
							</div>
							<div class="form-field col-md-6">
								<input name="quote-request-company" type="text" placeholder="Entreprise" class="form-control">
							</div>
						</div>
						<div class="form-group row">
							<div class="form-field col-md-6 form-m-bttm">
								<input name="quote-request-email" type="email" placeholder="Courriel *" class="form-control required email">
							</div>
							<div class="form-field col-md-6">
								<input name="quote-request-phone" type="text" placeholder="Téléphone *" class="form-control required">
							</div>
						</div>
						<h4><?php echo esc_html($form['services_title'] ?? 'Services qui vous intéressent'); ?></h4>
						<div class="form-group row">
							<?php 
							if (!empty($form['services_list'])) :
								$services_count = count($form['services_list']);
								$half = ceil($services_count / 2);
								$first_row = array_slice($form['services_list'], 0, $half);
								$second_row = array_slice($form['services_list'], $half);
							?>
								<ul class="form-field clearfix">
									<?php foreach ($first_row as $service) : ?>
										<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="<?php echo esc_attr($service['service_value']); ?>"> <span> <?php echo esc_html($service['service_label']); ?></span></li>
									<?php endforeach; ?>
								</ul>
								<ul class="form-field clearfix">
									<?php foreach ($second_row as $service) : ?>
										<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="<?php echo esc_attr($service['service_value']); ?>"> <span> <?php echo esc_html($service['service_label']); ?></span></li>
									<?php endforeach; ?>
								</ul>
							<?php else : ?>
								<ul class="form-field clearfix">
									<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="Investment Planning"> <span> Planification d'investissement</span></li>
									<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="Loan Sanction"> <span> Octroi de prêt</span></li>
									<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="Mutual Funds"> <span> Fonds communs de placement</span></li>
								</ul>
								<ul class="form-field clearfix">
									<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="Insurance Consulting"> <span> Conseil en assurance</span></li>
									<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="Taxes Consulting"> <span> Conseil fiscal</span></li>
									<li class="col-sm-4"><input type="checkbox" name="quote-request-interest[]" value="Others"> <span> Autres</span></li>
								</ul>
							<?php endif; ?>
						</div>
						<div class="form-group row">
							<div class="form-field col-md-6">
								<p><?php echo esc_html($form['reach_label'] ?? 'Meilleur moment pour vous joindre'); ?></p>
								<select name="quote-request-reach">
									<option value="">Veuillez sélectionner</option>
									<option value="09am-12pm">09 h - 12 h</option>
									<option value="12pm-03pm">12 h - 15 h</option>
									<option value="03pm-06pm">15 h - 18 h</option>
								</select>
							</div>
							<div class="form-field col-md-6">
								<p><?php echo esc_html($form['hear_label'] ?? 'Comment nous avez-vous connu'); ?></p>
								<select name="quote-request-hear">
									<option value="">Veuillez sélectionner</option>
									<option value="Friends">Amis</option>
									<option value="Facebook">Facebook</option>
									<option value="Google">Google</option>
									<option value="Collegue">Collègue</option>
									<option value="Others">Autres</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<div class="form-field col-md-12">
								<textarea name="quote-request-message" placeholder="Message *" class="txtarea form-control required"></textarea>
							</div>
						</div>
						<input type="text" class="hidden" name="form-anti-honeypot" value="">
						<button type="submit" class="btn">Envoyer</button>
						<div class="form-results"></div>
					</form>
				</div>
				<div class="contact-details col-md-4 col-md-offset-1">
					<ul class="contact-list">
						<li><em class="fa fa-map" aria-hidden="true"></em>
							<span><?php echo esc_html($details['address'] ?? 'Mirabel, QC (Canada)'); ?></span>
						</li>
						<li><em class="fa fa-phone" aria-hidden="true"></em>
							<span>Téléphone&nbsp;: <?php echo esc_html($details['phone'] ?? '450-543-4082'); ?></span>
						</li>
						<li><em class="fa fa-envelope" aria-hidden="true"></em>
							<span>Courriel&nbsp;: <a href="mailto:<?php echo esc_attr($details['email'] ?? 'info@sitename.com'); ?>"><?php echo esc_html($details['email'] ?? 'info@sitename.com'); ?></a></span>
						</li>
						<li>
							<em class="fa fa-clock-o" aria-hidden="true"></em><span><?php echo esc_html($details['hours'] ?? 'Sam - Jeu : 8 h - 19 h'); ?></span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- End Content -->

<!-- Map -->
<div class="map-holder map-contact">
	<div id="gmap"></div>
	<!-- End map -->
</div>

<!-- Client logo -->
<div class="section section-logos section-pad-sm bg-light bdr-top">
	<div class="container">
		<div class="content row">
            
		</div>
	</div>
</div>
<!-- End Section -->

<!-- Page-specific Scripts: load before footer's theme scripts -->
<script type="text/javascript" src="https://maps.google.com/maps/api/js?key=AIzaSyDNaa8LOQISEST6NIGC78vmdnIOynR2SeU"></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/js/gmaps.js"></script>

<?php get_footer();

