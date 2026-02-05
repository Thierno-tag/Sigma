<?php
/*
Template Name: Rendez-vous
*/
get_header();

// Retrieve ACF fields
$breadcrumb = get_field('appointment_breadcrumb');
$form = get_field('appointment_form');
$sidebar = get_field('appointment_sidebar');
$contact = get_field('appointment_contact');
$cta = get_field('appointment_cta');
?>

<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo !empty($breadcrumb['title']) ? esc_html($breadcrumb['title']) : 'Prendre rendez-vous'; ?></h1>
					<p><?php echo !empty($breadcrumb['subtitle']) ? esc_html($breadcrumb['subtitle']) : 'Planifiez une consultation avec nos experts financiers'; ?></p>                        
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo !empty($breadcrumb['home']) ? esc_html($breadcrumb['home']) : 'Accueil'; ?></a></li>
						<li class="active"><span><?php echo !empty($breadcrumb['active']) ? esc_html($breadcrumb['active']) : 'Rendez-vous'; ?></span></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="banner-bg imagebg">
		<?php if (!empty($breadcrumb['background_image'])): ?>
			<img src="<?php echo esc_url($breadcrumb['background_image']); ?>" alt="" />
		<?php else: ?>
			<img src="<?php echo get_template_directory_uri(); ?>/image/banner-contact.jpg" alt="" />
		<?php endif; ?>
	</div>
</div>

<div class="section section-contents section-contact section-pad">
	<div class="container">
		<div class="content row">
			<h2 class="heading-lg"><?php echo !empty($form['title']) ? esc_html($form['title']) : 'Prendre rendez-vous'; ?></h2>
			<div class="contact-content row">
				<div class="drop-message col-md-7 res-m-bttm">
					<h3><?php echo !empty($form['heading']) ? esc_html($form['heading']) : 'Formulaire guidé sur les besoins'; ?></h3>
					<p><?php echo !empty($form['description']) ? esc_html($form['description']) : 'Parlez-nous de vos besoins et objectifs financiers. Nous vous aiderons à trouver la solution adéquate.'; ?></p>
					<form id="appointment-request" class="form-quote" action="<?php echo get_template_directory_uri(); ?>/form/quote-request.php" method="post">
						<div class="form-group row">
							<div class="form-field col-md-6 form-m-bttm">
								<input name="appointment-name" type="text" placeholder="Nom complet *" class="form-control required">
							</div>
							<div class="form-field col-md-6">
								<input name="appointment-email" type="email" placeholder="Courriel *" class="form-control required email">
							</div>
						</div>
						<div class="form-group row">
							<div class="form-field col-md-6 form-m-bttm">
								<input name="appointment-phone" type="text" placeholder="Numéro de téléphone *" class="form-control required">
							</div>
							<div class="form-field col-md-6">
								<input name="appointment-date" type="date" placeholder="Date préférée" class="form-control required">
							</div>
						</div>
						<h4>Type de consultation</h4>
						<div class="form-group row">
							<div class="form-field col-md-12">
								<select name="appointment-type" class="form-control required">
									<option value="">Sélectionner le type de consultation *</option>
									<?php if ($form && isset($form['consultation_types']) && is_array($form['consultation_types']) && count($form['consultation_types']) > 0): ?>
										<?php foreach ($form['consultation_types'] as $type): ?>
											<option value="<?php echo esc_attr($type['value']); ?>"><?php echo esc_html($type['label']); ?></option>
										<?php endforeach; ?>
									<?php else: ?>
										<option value="initial">Consultation initiale (60 min)</option>
										<option value="discovery">Appel découverte (15 minutes)</option>
										<option value="follow-up">Rencontre de suivi (30 min)</option>
										<option value="late-night">Session en soirée (après 18 h)</option>
									<?php endif; ?>
								</select>
							</div>
						</div>
						<h4>Domaines d'intérêt</h4>
						<div class="form-group row">
							<?php if ($form && isset($form['interests']) && is_array($form['interests']) && count($form['interests']) > 0): ?>
								<?php 
								$interests_count = count($form['interests']);
								for ($i = 0; $i < $interests_count; $i += 2): 
								?>
									<ul class="form-field clearfix">
										<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="<?php echo esc_attr($form['interests'][$i]['value']); ?>"> <span> <?php echo esc_html($form['interests'][$i]['label']); ?></span></li>
										<?php if (isset($form['interests'][$i + 1])): ?>
											<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="<?php echo esc_attr($form['interests'][$i + 1]['value']); ?>"> <span> <?php echo esc_html($form['interests'][$i + 1]['label']); ?></span></li>
										<?php endif; ?>
									</ul>
								<?php endfor; ?>
							<?php else: ?>
								<ul class="form-field clearfix">
									<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="Financial Planning"> <span> Planification financière</span></li>
									<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="Investment Strategy"> <span> Stratégie d'investissement</span></li>
								</ul>
								<ul class="form-field clearfix">
									<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="Insurance"> <span> Solutions d'assurance</span></li>
									<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="Retirement"> <span> Planification de la retraite</span></li>
								</ul>
								<ul class="form-field clearfix">
									<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="Tax Planning"> <span> Planification fiscale</span></li>
									<li class="col-sm-6"><input type="checkbox" name="appointment-interest[]" value="Other"> <span> Autres services</span></li>
								</ul>
							<?php endif; ?>
						</div>
						<div class="form-group row">
							<div class="form-field col-md-6">
								<p>Créneau horaire préféré</p>
								<select name="appointment-time" class="form-control">
									<option value="">Sélectionner un créneau</option>
									<?php if ($form && isset($form['time_slots']) && is_array($form['time_slots']) && count($form['time_slots']) > 0): ?>
										<?php foreach ($form['time_slots'] as $slot): ?>
											<option value="<?php echo esc_attr($slot['value']); ?>"><?php echo esc_html($slot['label']); ?></option>
										<?php endforeach; ?>
									<?php else: ?>
										<option value="09am-10am">09:00 - 10:00</option>
										<option value="10am-11am">10:00 - 11:00</option>
										<option value="11am-12pm">11:00 - 12:00</option>
										<option value="01pm-02pm">13:00 - 14:00</option>
										<option value="02pm-03pm">14:00 - 15:00</option>
										<option value="03pm-04pm">15:00 - 16:00</option>
										<option value="late-night">Soirée (après 18 h)</option>
									<?php endif; ?>
								</select>
							</div>
							<div class="form-field col-md-6">
								<p>Préférence de rencontre</p>
								<select name="appointment-format" class="form-control">
									<option value="">Sélectionner le format</option>
									<?php if ($form && isset($form['formats']) && is_array($form['formats']) && count($form['formats']) > 0): ?>
										<?php foreach ($form['formats'] as $format): ?>
											<option value="<?php echo esc_attr($format['value']); ?>"><?php echo esc_html($format['label']); ?></option>
										<?php endforeach; ?>
									<?php else: ?>
										<option value="in-person">Rencontre en personne</option>
										<option value="video-call">Appel vidéo</option>
										<option value="phone-call">Appel téléphonique</option>
									<?php endif; ?>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<div class="form-field col-md-12">
								<textarea name="appointment-message" placeholder="Parlez-nous de vos objectifs financiers et de vos questions spécifiques *" class="txtarea form-control required"></textarea>
							</div>
						</div>
						<input type="text" class="hidden" name="form-anti-honeypot" value="">
						<button type="submit" class="btn">Prendre rendez-vous</button>
						<div class="form-results"></div>
					</form>
				</div>
				<div class="contact-details col-md-4 col-md-offset-1">
					<h4><?php echo !empty($sidebar['title']) ? esc_html($sidebar['title']) : 'Options de planification rapide'; ?></h4>
					<?php if ($sidebar && isset($sidebar['options']) && is_array($sidebar['options']) && count($sidebar['options']) > 0): ?>
						<?php foreach ($sidebar['options'] as $index => $option): ?>
							<div class="content-box">
								<h5>
									<?php if (!empty($option['icon'])): ?>
										<em class="fa <?php echo esc_attr($option['icon']); ?>" aria-hidden="true"></em> 
									<?php endif; ?>
									<?php echo esc_html($option['title']); ?>
								</h5>
								<?php if (!empty($option['description'])): ?>
									<p><?php echo esc_html($option['description']); ?></p>
								<?php endif; ?>
								<?php if (!empty($option['button_text']) && !empty($option['button_link'])): ?>
									<a href="<?php echo esc_url($option['button_link']); ?>" class="btn btn-alt"><?php echo esc_html($option['button_text']); ?></a>
								<?php endif; ?>
								<?php if (!empty($option['extra_info'])): ?>
									<?php echo wpautop(esc_html($option['extra_info'])); ?>
								<?php endif; ?>
							</div>
							<?php if ($index < count($sidebar['options']) - 1): ?>
								<div class="gaps size-sm"></div>
							<?php endif; ?>
						<?php endforeach; ?>
					<?php else: ?>
						<div class="content-box">
							<h5><em class="fa fa-calendar" aria-hidden="true"></em> Calendrier intégré</h5>
							<p>Consultez nos disponibilités en temps réel et réservez instantanément via notre calendrier intégré.</p>
							<a href="#" class="btn btn-alt">Voir le calendrier</a>
						</div>
						<div class="gaps size-sm"></div>
						<div class="content-box">
							<h5><em class="fa fa-phone" aria-hidden="true"></em> Appel découverte de 15 minutes</h5>
							<p>Vous ne savez pas par où commencer&nbsp;? Réservez un appel découverte pour discuter de vos besoins.</p>
							<a href="#" class="btn btn-alt">Réserver un appel découverte</a>
						</div>
						<div class="gaps size-sm"></div>
						<div class="content-box">
							<h5><em class="fa fa-moon-o" aria-hidden="true"></em> Planification en soirée (module tardif automatisé)</h5>
							<p>Nous proposons une planification automatisée en soirée pour les clients aux horaires chargés.</p>
							<p><strong>Disponible&nbsp;:</strong> 18 h - 21 h<br>Lundi - Jeudi</p>
						</div>
					<?php endif; ?>
					<div class="gaps size-sm"></div>
					<ul class="contact-list">
						<li><em class="fa fa-clock-o" aria-hidden="true"></em>
							<span><strong><?php echo !empty($contact['hours_title']) ? esc_html($contact['hours_title']) : 'Heures d\'ouverture :'; ?></strong><br>
							<?php echo !empty($contact['hours_text']) ? wp_kses_post($contact['hours_text']) : 'Lun - Ven : 9 h - 18 h<br>Soir : sur rendez-vous'; ?></span>
						</li>
						<li><em class="fa fa-phone" aria-hidden="true"></em>
							<span>Ligne directe&nbsp;: <?php echo !empty($contact['phone_direct']) ? esc_html($contact['phone_direct']) : '(123) 1234 5678'; ?><br>
							Numéro gratuit&nbsp;: <?php echo !empty($contact['phone_toll_free']) ? esc_html($contact['phone_toll_free']) : '(123) 4567 8910'; ?></span>
						</li>
						<li><em class="fa fa-envelope" aria-hidden="true"></em>
							<span>Courriel&nbsp;: <a href="mailto:<?php echo !empty($contact['email']) ? esc_attr($contact['email']) : 'appointments@financecorp.com'; ?>"><?php echo !empty($contact['email']) ? esc_html($contact['email']) : 'appointments@financecorp.com'; ?></a></span>
						</li>
					</ul>
				</div>
			</div>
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
					<h2><?php echo !empty($cta['title']) ? esc_html($cta['title']) : 'Vous préférez parler maintenant ?'; ?></h2>
					<p><?php echo !empty($cta['description']) ? esc_html($cta['description']) : 'Notre équipe est disponible pour répondre à vos questions. Appelez-nous au +012-345-6789 ou envoyez-nous un message.'; ?></p>
					<a class="btn btn-alt" href="<?php echo !empty($cta['button_link']) ? esc_url($cta['button_link']) : esc_url(get_permalink(get_page_by_path('contact'))); ?>"><?php echo !empty($cta['button_text']) ? esc_html($cta['button_text']) : 'Nous contacter'; ?></a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
