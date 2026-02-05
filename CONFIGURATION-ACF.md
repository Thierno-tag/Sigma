# Guide de Configuration ACF - Header & Footer

## ✅ Modifications Effectuées

### 1. Header (header.php)
- ✅ Topbar dynamique utilisant les champs ACF `header_topbar`
- ✅ Logos dynamiques avec `header_logo` et `header_logo_dark`
- ✅ Bouton CTA configurable avec `header_cta`
- ✅ Menu WordPress natif via `wp_nav_menu()`

### 2. Footer (footer.php)
- ✅ Logo et description dynamiques avec `footer_about`
- ✅ Menu Services avec fallback
- ✅ Liens rapides configurables via `footer_menu`
- ✅ Coordonnées dynamiques avec `footer_contact`
- ✅ Réseaux sociaux configurables avec `footer_social`
- ✅ Copyright dynamique avec année automatique

### 3. Functions (functions.php)
- ✅ Ajout de l'emplacement de menu "services-menu" pour le footer
- ✅ Les champs ACF sont déjà enregistrés et compatibles WordPress

## 🔧 Configuration Requise dans WordPress

### Étape 1 : Vérifier ACF
1. Allez dans **Extensions** → Vérifiez que **Advanced Custom Fields** (ou ACF PRO) est installé et activé
2. Si non installé, installez le plugin depuis le repository WordPress

### Étape 2 : Configurer les Options Header & Footer
1. Allez dans **Header & Footer** dans le menu latéral WordPress
2. Configurez les options suivantes :

#### 📱 Onglet Header
- **Logo** : Téléchargez votre logo principal
- **Logo (version sombre)** : Logo pour le mode sombre (optionnel)
- **Barre supérieure** :
  - ☑️ Activer la barre supérieure
  - Email : votreemail@exemple.com
  - Téléphone : +1 (123) 456-7890
- **Bouton d'action** :
  - ☑️ Activer le bouton
  - Texte : "Prendre rendez-vous"
  - Lien : Sélectionnez la page appropriée

#### 👣 Onglet Footer
- **Section "À propos"** :
  - Logo : Téléchargez le logo du footer
  - Description : Texte descriptif de votre entreprise
- **Informations de contact** :
  - Téléphone : +1 (123) 456-7890
  - Email : contact@exemple.com
  - Adresse : Votre adresse complète
  - Heures d'ouverture : Lun - Ven: 9h00 - 18h00
- **Réseaux sociaux** :
  - Facebook : https://facebook.com/votrepage
  - Twitter/X : https://twitter.com/votrepage
  - LinkedIn : https://linkedin.com/company/votrepage
  - Instagram : (optionnel)
  - YouTube : (optionnel)
- **Texte de copyright** : © 2024 Votre Entreprise
- **Liens rapides** : Ajoutez des liens supplémentaires

### Étape 3 : Configurer les Menus
1. Allez dans **Apparence** → **Menus**
2. Créez ou modifiez votre menu principal :
   - Assignez-le à l'emplacement **"Menu Principal"**
   - Ajoutez vos pages/liens
3. Créez un menu "Services" :
   - Assignez-le à l'emplacement **"Menu Services (Footer)"**
   - Ajoutez vos pages de services

## 🎯 Avantages de la Nouvelle Configuration

### Compatibilité WordPress
- ✅ Utilise les fonctions natives WordPress (`wp_nav_menu()`, `bloginfo()`, `home_url()`)
- ✅ Échappement de sécurité approprié (`esc_url()`, `esc_html()`, `esc_attr()`)
- ✅ Support multilingue via `__()` et `bloginfo()`
- ✅ Fallbacks automatiques si ACF n'est pas configuré

### Gestion Facilitée
- 🎨 Modifier le contenu sans toucher au code
- 🔄 Mises à jour faciles via l'interface WordPress
- 👥 Accès client sans compétences techniques
- 📱 Responsive et adaptatif

### Sécurité
- 🔒 Validation et échappement des données
- 🛡️ Protection contre les injections XSS
- ✅ Conformité aux standards WordPress

## 🚨 Dépannage

### Le header/footer ne s'affiche pas correctement
1. Vérifiez que ACF est installé et activé
2. Allez dans **Header & Footer** et configurez les options
3. Videz le cache du site si vous utilisez un plugin de cache

### Les menus ne s'affichent pas
1. Allez dans **Apparence** → **Menus**
2. Assignez vos menus aux emplacements appropriés
3. Vérifiez que les menus contiennent des éléments

### Les champs ACF n'apparaissent pas
1. Vérifiez que ACF est à jour (min. version 5.8)
2. Désactivez puis réactivez le thème
3. Les champs sont enregistrés par code dans `functions.php` (pas besoin de les créer manuellement)

## 📝 Notes Importantes

- Les champs ACF sont déjà enregistrés dans `functions.php` - **pas besoin de les créer manuellement**
- Les valeurs par défaut sont définies pour assurer un affichage même sans configuration
- Tous les liens utilisent les fonctions WordPress natives pour la compatibilité
- Le code est prêt pour la traduction (i18n)

## 🔄 Prochaines Étapes

1. ✅ Installer/Activer ACF
2. ✅ Configurer Header & Footer dans WordPress
3. ✅ Créer et assigner les menus
4. ✅ Tester sur le site
5. ✅ Ajuster les valeurs selon vos besoins
