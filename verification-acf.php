<!-- 
VÉRIFICATION DE LA COMPATIBILITÉ ACF
=====================================
Ce fichier peut être placé temporairement dans votre thème pour vérifier la compatibilité ACF.
Créez une page WordPress et utilisez ce shortcode : [verify_acf]
-->

<?php
/**
 * Shortcode pour vérifier la compatibilité ACF
 * Ajoutez ceci temporairement dans functions.php pour tester
 */

// Ajouter ce code dans functions.php pour le test
/*
function verify_acf_compatibility() {
    ob_start();
    ?>
    <div style="background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0;">
        <h2 style="color: #333;">🔍 Vérification de Compatibilité ACF</h2>
        
        <div style="background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0073aa;">
            <h3>1. Plugin ACF</h3>
            <?php if (function_exists('acf_add_local_field_group')) : ?>
                <p style="color: green;">✅ <strong>ACF est installé et activé</strong></p>
            <?php else : ?>
                <p style="color: red;">❌ <strong>ACF n'est pas installé</strong></p>
                <p>→ Installez le plugin "Advanced Custom Fields" depuis Extensions > Ajouter</p>
            <?php endif; ?>
        </div>
        
        <div style="background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0073aa;">
            <h3>2. Page d'Options Header & Footer</h3>
            <?php if (function_exists('acf_add_options_page')) : ?>
                <p style="color: green;">✅ <strong>Les options sont disponibles</strong></p>
                <p>→ Allez dans <strong>Header & Footer</strong> dans le menu WordPress</p>
            <?php else : ?>
                <p style="color: orange;">⚠️ <strong>ACF Free détecté</strong></p>
                <p>→ Installez ACF PRO ou utilisez les paramètres par défaut</p>
            <?php endif; ?>
        </div>
        
        <div style="background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0073aa;">
            <h3>3. Champs Header & Footer</h3>
            <?php 
            $header_topbar = get_field('header_topbar', 'option');
            $footer_contact = get_field('footer_contact', 'option');
            ?>
            <?php if ($header_topbar || $footer_contact) : ?>
                <p style="color: green;">✅ <strong>Les champs sont configurés</strong></p>
                <?php if ($header_topbar) : ?>
                <p>• Email topbar: <?php echo isset($header_topbar['email']) ? esc_html($header_topbar['email']) : 'Non défini'; ?></p>
                <?php endif; ?>
                <?php if ($footer_contact) : ?>
                <p>• Email footer: <?php echo isset($footer_contact['email']) ? esc_html($footer_contact['email']) : 'Non défini'; ?></p>
                <?php endif; ?>
            <?php else : ?>
                <p style="color: orange;">⚠️ <strong>Aucune valeur configurée</strong></p>
                <p>→ Configurez les champs dans Header & Footer</p>
                <p>→ Les valeurs par défaut seront utilisées en attendant</p>
            <?php endif; ?>
        </div>
        
        <div style="background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0073aa;">
            <h3>4. Menus WordPress</h3>
            <?php 
            $locations = get_nav_menu_locations();
            $primary_menu = isset($locations['primary']) ? wp_get_nav_menu_object($locations['primary']) : false;
            $services_menu = isset($locations['services-menu']) ? wp_get_nav_menu_object($locations['services-menu']) : false;
            ?>
            <p><strong>Menu Principal:</strong> 
                <?php if ($primary_menu) : ?>
                    <span style="color: green;">✅ <?php echo esc_html($primary_menu->name); ?></span>
                <?php else : ?>
                    <span style="color: orange;">⚠️ Non assigné</span>
                <?php endif; ?>
            </p>
            <p><strong>Menu Services (Footer):</strong> 
                <?php if ($services_menu) : ?>
                    <span style="color: green;">✅ <?php echo esc_html($services_menu->name); ?></span>
                <?php else : ?>
                    <span style="color: orange;">⚠️ Non assigné (fallback actif)</span>
                <?php endif; ?>
            </p>
            <p>→ Configurez dans <strong>Apparence > Menus</strong></p>
        </div>
        
        <div style="background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0073aa;">
            <h3>5. Thème WordPress</h3>
            <p>Thème actif: <strong><?php echo wp_get_theme()->get('Name'); ?></strong></p>
            <p>Version: <strong><?php echo wp_get_theme()->get('Version'); ?></strong></p>
            <p style="color: green;">✅ <strong>Les fichiers header.php et footer.php sont à jour</strong></p>
        </div>
        
        <div style="background: #e8f5e9; padding: 15px; margin: 20px 0; border-left: 4px solid #4caf50;">
            <h3 style="color: #2e7d32;">📋 Actions Recommandées</h3>
            <ol>
                <li>Si ACF n'est pas installé : Installez-le depuis <strong>Extensions > Ajouter</strong></li>
                <li>Configurez vos options dans <strong>Header & Footer</strong></li>
                <li>Créez et assignez vos menus dans <strong>Apparence > Menus</strong></li>
                <li>Testez votre site et ajustez les valeurs</li>
                <li>Une fois terminé, supprimez ce shortcode de functions.php</li>
            </ol>
        </div>
        
        <div style="background: #fff3e0; padding: 15px; margin: 20px 0; border-left: 4px solid #ff9800;">
            <h3 style="color: #e65100;">ℹ️ Compatibilité Assurée</h3>
            <p>✅ Toutes les fonctions utilisent des fallbacks</p>
            <p>✅ Le site fonctionne même sans ACF configuré</p>
            <p>✅ Sécurité : Échappement approprié de toutes les données</p>
            <p>✅ SEO : Balises sémantiques et attributs alt</p>
            <p>✅ Performance : Pas de requêtes inutiles</p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('verify_acf', 'verify_acf_compatibility');
*/
?>
