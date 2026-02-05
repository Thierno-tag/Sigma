<?php
/*
Template Name: Mentions légales
*/
get_header();

// Retrieve ACF fields
$breadcrumb = get_field('legal_breadcrumb');
$content = get_field('legal_content');
?>

<div class="banner banner-static">
	<div class="banner-cpn">
		<div class="container">
			<div class="content row">
				<div class="banner-text">
					<h1 class="page-title"><?php echo !empty($breadcrumb['title']) ? esc_html($breadcrumb['title']) : 'Mentions légales / Confidentialité'; ?></h1>
					<p><?php echo !empty($breadcrumb['subtitle']) ? esc_html($breadcrumb['subtitle']) : 'Obligatoire pour la conformité (finances = secteur réglementé)'; ?></p>                        
				</div>
				<div class="page-breadcrumb">
					<ul class="breadcrumb">
						<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo !empty($breadcrumb['home']) ? esc_html($breadcrumb['home']) : 'Accueil'; ?></a></li>
						<li class="active"><span><?php echo !empty($breadcrumb['active']) ? esc_html($breadcrumb['active']) : 'Mentions légales'; ?></span></li>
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

<div class="section section-contents section-pad">
	<div class="container">
		<div class="content row">
			<div class="col-md-10 col-md-offset-1">
				<?php if ($content && isset($content['sections']) && is_array($content['sections']) && count($content['sections']) > 0): ?>
					<?php if (!empty($content['main_title'])): ?>
						<h2 class="heading-section"><?php echo esc_html($content['main_title']); ?></h2>
					<?php endif; ?>
					<?php if (!empty($content['update_date'])): ?>
						<p class="lead"><?php echo esc_html($content['update_date']); ?></p>
					<?php endif; ?>

					<div class="gaps size-sm"></div>

					<?php foreach ($content['sections'] as $section): ?>
						<?php if (!empty($section['title'])): ?>
							<h3><?php echo esc_html($section['title']); ?></h3>
						<?php endif; ?>
						<?php if (!empty($section['content'])): ?>
							<?php echo wp_kses_post($section['content']); ?>
						<?php endif; ?>
						<div class="gaps size-sm"></div>
					<?php endforeach; ?>
				<?php else: ?>
					<!-- Default content when ACF is not filled -->
					<h2 class="heading-section">Mentions légales et informations réglementaires</h2>
					<p class="lead">Dernière mise à jour&nbsp;: 17 décembre 2025</p>

					<div class="gaps size-sm"></div>

					<h3>Informations sur l'entreprise</h3>
					<p><strong>Finance Corp</strong><br>
					1234 Sed ut perspiciatis Route<br>
					At vero eos, D58 8975, Londres<br>
					Tél&nbsp;: (123) 1234 5678<br>
					Courriel&nbsp;: info@financecorp.com</p>

					<p><strong>Immatriculation de l'entreprise&nbsp;:</strong> [Numéro d'enregistrement]<br>
					<strong>Numéro de TVA&nbsp;:</strong> [ID TVA]<br>
					<strong>Autorisé par&nbsp;:</strong> [Nom de l'autorité de régulation]<br>
					<strong>Numéro de licence&nbsp;:</strong> [Numéro de licence]</p>

					<div class="gaps size-sm"></div>

					<h3>Conformité réglementaire</h3>
					<p>Finance Corp est autorisée et réglementée par la [Autorité de régulation financière]. Nous nous engageons à maintenir les plus hauts standards de conduite professionnelle et de conformité réglementaire dans l'ensemble de nos opérations.</p>
					<p>Nos services sont fournis conformément aux réglementations applicables en matière de services financiers, y compris (sans s'y limiter)&nbsp;:</p>
					<ul class="list-style dots">
						<li>Loi sur les services et les marchés financiers</li>
						<li>Réglementation contre le blanchiment d'argent</li>
						<li>Lois sur la protection des données et la vie privée</li>
						<li>Réglementation de protection des consommateurs</li>
					</ul>

					<div class="gaps size-sm"></div>

					<h3>Assurance responsabilité professionnelle</h3>
					<p>Finance Corp maintient une assurance responsabilité professionnelle conformément aux exigences des autorités de régulation. Les détails de la couverture sont disponibles sur demande.</p>

					<div class="gaps size-sm"></div>

					<h3>Avertissements importants</h3>
					<p><strong>Risque d'investissement&nbsp;:</strong> La valeur des investissements et les revenus qui en découlent peuvent baisser autant que monter, et vous pourriez ne pas récupérer le montant initialement investi. Les performances passées ne constituent pas un indicateur fiable des résultats futurs.</p>
					<p><strong>Conseil professionnel&nbsp;:</strong> Les informations fournies sur ce site sont à titre informatif général uniquement et ne constituent pas un conseil financier, d'investissement ou juridique. Nous recommandons de solliciter un conseil professionnel indépendant avant toute décision financière.</p>
					<p><strong>Absence de garanties&nbsp;:</strong> Bien que nous nous efforcions d'assurer l'exactitude des informations sur ce site, nous ne faisons aucune déclaration ni garantie, expresse ou implicite, quant à l'exhaustivité, l'exactitude, la fiabilité ou l'adéquation des informations.</p>

					<div class="gaps size-sm"></div>

					<h3>Confidentialité et protection des données</h3>
					<p>Nous nous engageons à protéger votre vie privée et vos données personnelles conformément aux lois applicables sur la protection des données, y compris le RGPD. Pour des informations détaillées sur la manière dont nous collectons, utilisons et protégeons vos données personnelles, veuillez consulter notre <a href="#">Politique de confidentialité</a>.</p>

					<div class="gaps size-sm"></div>

					<h3>Procédure de réclamation</h3>
					<p>Si vous avez une réclamation concernant nos services, veuillez nous contacter&nbsp;:</p>
					<p>Département des réclamations<br>
					Courriel&nbsp;: complaints@financecorp.com<br>
					Tél&nbsp;: (123) 1234 5678</p>
					<p>Nous accuserons réception de votre réclamation sous 3 jours ouvrables et fournirons une réponse complète sous 8 semaines. Si vous n'êtes pas satisfait de notre réponse, vous pouvez saisir le [Service du Médiateur financier].</p>

					<div class="gaps size-sm"></div>

					<h3>Propriété intellectuelle</h3>
					<p>Tout le contenu de ce site, y compris les textes, graphiques, logos, images et logiciels, est la propriété de Finance Corp et est protégé par les lois sur le droit d'auteur et la propriété intellectuelle. Toute utilisation ou reproduction non autorisée est interdite.</p>

					<div class="gaps size-sm"></div>

					<h3>Conditions d'utilisation du site Web</h3>
					<p>En accédant et en utilisant ce site, vous acceptez d'être lié par ces termes et conditions. Nous nous réservons le droit de modifier ces termes à tout moment sans préavis.</p>

					<div class="gaps size-sm"></div>

					<h3>Contact pour les questions juridiques</h3>
					<p>Pour toute question juridique ou relative à cet avis, veuillez contacter&nbsp;:<br>
					Département juridique<br>
					Courriel&nbsp;: legal@financecorp.com<br>
					Adresse&nbsp;: 1234 Sed ut perspiciatis Route, At vero eos, D58 8975, Londres</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
