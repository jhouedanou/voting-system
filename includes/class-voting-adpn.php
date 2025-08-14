<?php
/**
 * Classe spécifique pour les Awards ADPN 2025
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

class VotingSystem_ADPN {
    
    private $database;
    
    public function __construct() {
        $this->database = new VotingSystem_Database();
        add_action('init', array($this, 'init'));
    }
    
    /**
     * Initialisation des fonctionnalités ADPN
     */
    public function init() {
        // Hook pour l'installation des catégories ADPN
        add_action('voting_system_install_adpn', array($this, 'install_adpn_categories'));
        
        // Shortcode spécifique ADPN
        add_shortcode('adpn_awards', array($this, 'adpn_awards_shortcode'));
        
        // Styles spécifiques ADPN
        add_action('wp_enqueue_scripts', array($this, 'enqueue_adpn_styles'));
    }
    
    /**
     * Installation automatique des catégories ADPN 2025
     */
    public function install_adpn_categories() {
        // Vérifier si les catégories ADPN existent déjà
        $existing = $this->database->get_category_by_slug('adpn-presse-numerique-2025');
        if ($existing) {
            return false; // Déjà installé
        }
        
        $categories = $this->get_adpn_categories_data();
        $created_categories = array();
        
        foreach ($categories as $category_data) {
            $category_id = $this->database->create_category($category_data);
            if ($category_id) {
                $created_categories[] = array(
                    'id' => $category_id,
                    'name' => $category_data['name'],
                    'slug' => $category_data['slug']
                );
                
                // Ajouter les candidats/prix par défaut pour cette catégorie
                if (isset($category_data['default_nominees'])) {
                    $this->create_default_nominees($category_id, $category_data['default_nominees']);
                }
            }
        }
        
        // Enregistrer les catégories créées
        update_option('adpn_categories_installed', $created_categories);
        update_option('adpn_installation_date', current_time('mysql'));
        
        return $created_categories;
    }
    
    /**
     * Données des catégories ADPN 2025
     */
    private function get_adpn_categories_data() {
        $current_date = current_time('Y-m-d H:i:s');
        $end_date = date('Y-m-d H:i:s', strtotime('+3 months'));
        
        return array(
            // CATÉGORIE 1: PRESSE NUMÉRIQUE & INFORMATION WEB
            array(
                'name' => 'Prix Médias - Meilleur Média Numérique',
                'slug' => 'adpn-meilleur-media-numerique-2025',
                'description' => 'Récompense le média en ligne le plus influent et innovant (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 1,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Prix du Meilleur Journaliste Digital',
                'slug' => 'adpn-meilleur-journaliste-digital-2025',
                'description' => 'Distinction pour un(e) journaliste ayant produit des contenus de haute qualité (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 2,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Prix de la Meilleure Rédaction Régionale',
                'slug' => 'adpn-meilleure-redaction-regionale-2025',
                'description' => 'Valorise les rédactions numériques promouvant les réalités régionales (CIV)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 3,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Prix du Meilleur Fact-checker',
                'slug' => 'adpn-meilleur-fact-checker-2025',
                'description' => 'Récompense un acteur majeur de la lutte contre la désinformation (Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 4,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Prix de la Meilleure Presse Digitale Pays',
                'slug' => 'adpn-meilleure-presse-digitale-pays-2025',
                'description' => 'Prix attribué au pays ayant la meilleure presse numérique en Afrique',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 5,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Meilleure Entreprise de Presse/Média Numérique',
                'slug' => 'adpn-meilleure-entreprise-presse-2025',
                'description' => 'Récompense un média numérique de référence en Côte d\'Ivoire et en Afrique',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 6,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Prix du Meilleur Média Digital Spécialisé',
                'slug' => 'adpn-meilleur-media-specialise-2025',
                'description' => 'Récompense un média numérique ayant une spécialisation remarquable (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 7,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Prix de la Meilleure Transformation Digitale Média',
                'slug' => 'adpn-meilleure-transformation-digitale-2025',
                'description' => 'Valorise une initiative remarquable dans la digitalisation d\'un média traditionnel (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 8,
                'category_type' => 'adpn_presse'
            ),
            array(
                'name' => 'Prix du Meilleur Média Viral',
                'slug' => 'adpn-meilleur-media-viral-2025',
                'description' => 'Récompense le média numérique ayant généré le plus grand impact viral en ligne (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 9,
                'category_type' => 'adpn_presse'
            ),
            
            // CONTENU DIGITAL
            array(
                'name' => 'Prix du Meilleur Créateur de Contenu Digital',
                'slug' => 'adpn-meilleur-createur-contenu-2025',
                'description' => 'Célèbre un créateur de contenu ayant marqué le web par son originalité et son engagement (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 10,
                'category_type' => 'adpn_contenu',
                'vote_public' => true
            ),
            array(
                'name' => 'Prix du Meilleur Podcast',
                'slug' => 'adpn-meilleur-podcast-2025',
                'description' => 'Met en avant un podcast qui se distingue par sa qualité et son impact (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 11,
                'category_type' => 'adpn_contenu',
                'vote_public' => true
            ),
            array(
                'name' => 'Prix de l\'Influenceur Web de l\'Année',
                'slug' => 'adpn-influenceur-web-annee-2025',
                'description' => 'Distinction pour un(e) influenceur(e) ayant utilisé sa notoriété pour des causes positives (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 12,
                'category_type' => 'adpn_contenu',
                'vote_public' => true
            ),
            
            // DIGITAL - INNOVATION
            array(
                'name' => 'Prix de la Meilleure Innovation Numérique',
                'slug' => 'adpn-meilleure-innovation-numerique-2025',
                'description' => 'Distingue une startup ou entreprise ayant développé une solution digitale innovante (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 13,
                'category_type' => 'adpn_digital'
            ),
            array(
                'name' => 'Prix d\'Excellence CNPS - Meilleur Manager Digital',
                'slug' => 'adpn-meilleur-manager-digital-2025',
                'description' => 'Récompense le/la meilleur(e) manager d\'entreprise digitale pour sa gestion, son innovation et son impact (Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 14,
                'category_type' => 'adpn_digital'
            ),
            array(
                'name' => 'Prix de la Meilleure Stratégie Digitale',
                'slug' => 'adpn-meilleure-strategie-digitale-2025',
                'description' => 'Valorise les initiatives ayant boosté leur impact via des stratégies numériques efficaces (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 15,
                'category_type' => 'adpn_digital'
            ),
            
            // IA & CYBERSÉCURITÉ
            array(
                'name' => 'Prix de la Meilleure Solution de Cybersécurité',
                'slug' => 'adpn-meilleure-solution-cybersecurite-2025',
                'description' => 'Récompense une entreprise ou startup ayant développé une solution de protection des données (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 16,
                'category_type' => 'adpn_ia_cyber'
            ),
            array(
                'name' => 'Prix de la Meilleure Application d\'IA',
                'slug' => 'adpn-meilleure-application-ia-2025',
                'description' => 'Récompense une utilisation innovante de l\'IA dans l\'information, la communication ou l\'entreprise (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 17,
                'category_type' => 'adpn_ia_cyber'
            ),
            array(
                'name' => 'Prix de la Meilleure Startup IA en Afrique',
                'slug' => 'adpn-meilleure-startup-ia-2025',
                'description' => 'Distinction pour une startup révolutionnant un secteur grâce à l\'intelligence artificielle',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 18,
                'category_type' => 'adpn_ia_cyber'
            ),
            array(
                'name' => 'Prix de la Meilleure Initiative en IA',
                'slug' => 'adpn-meilleure-initiative-ia-2025',
                'description' => 'Récompense une initiative remarquable dans le domaine de l\'IA',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 19,
                'category_type' => 'adpn_ia_cyber'
            ),
            array(
                'name' => 'Prix de la Justice Algorithmique et de l\'Éthique de l\'IA',
                'slug' => 'adpn-justice-algorithmique-ethique-ia-2025',
                'description' => 'Valorise les initiatives respectant les principes d\'équité, de transparence et de responsabilité dans l\'IA',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 20,
                'category_type' => 'adpn_ia_cyber'
            ),
            
            // ENGAGEMENT & IMPACT SOCIAL
            array(
                'name' => 'Prix Bruno Nabagné Koné - Souveraineté Numérique Africaine',
                'slug' => 'adpn-prix-bruno-nabagne-kone-2025',
                'description' => 'Récompense les initiatives contribuant à la gestion souveraine des données et infrastructures numériques en Afrique',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 21,
                'category_type' => 'adpn_social'
            ),
            array(
                'name' => 'Prix Sandrine Roland - Meilleure Initiative Féminine',
                'slug' => 'adpn-prix-sandrine-roland-2025',
                'description' => 'Récompense une initiative numérique féminine ayant un impact social fort (CIV/Afrique)',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 22,
                'category_type' => 'adpn_social'
            ),
            array(
                'name' => 'Prix de l\'Inclusion Numérique',
                'slug' => 'adpn-inclusion-numerique-2025',
                'description' => 'Récompense les projets promouvant l\'inclusion numérique pour femmes, jeunes, populations rurales, handicapés et diaspora',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 23,
                'category_type' => 'adpn_social'
            ),
            array(
                'name' => 'Prix de l\'Innovation Frugale',
                'slug' => 'adpn-innovation-frugale-2025',
                'description' => 'Récompense les projets numériques innovants développés pour répondre aux défis uniques de l\'Afrique',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 24,
                'category_type' => 'adpn_social'
            ),
            
            // JEUNES & ÉDUCATION
            array(
                'name' => 'Prix du Meilleur Projet Digital Jeune',
                'slug' => 'adpn-meilleur-projet-digital-jeune-2025',
                'description' => 'Récompense une initiative numérique portée par des jeunes entrepreneurs',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 25,
                'category_type' => 'adpn_education'
            ),
            array(
                'name' => 'Prix de la Meilleure Plateforme d\'Éducation Numérique',
                'slug' => 'adpn-meilleure-plateforme-education-2025',
                'description' => 'Valorise une solution innovante pour l\'apprentissage en ligne',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 26,
                'category_type' => 'adpn_education'
            ),
            array(
                'name' => 'Prix de l\'Éducation Numérique et Transformation de l\'Enseignement',
                'slug' => 'adpn-education-numerique-transformation-2025',
                'description' => 'Récompense les initiatives facilitant l\'accès à l\'éducation numérique et l\'amélioration de l\'enseignement en Afrique',
                'image' => '',
                'start_date' => $current_date,
                'end_date' => $end_date,
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 27,
                'category_type' => 'adpn_education'
            )
        );
    }
    
    /**
     * Créer des candidats par défaut si nécessaire
     */
    private function create_default_nominees($category_id, $nominees) {
        foreach ($nominees as $nominee_data) {
            $nominee_data['category_id'] = $category_id;
            $nominee_data['status'] = 'active';
            $this->database->create_candidate($nominee_data);
        }
    }
    
    /**
     * Shortcode spécifique pour les awards ADPN
     */
    public function adpn_awards_shortcode($atts) {
        $atts = shortcode_atts(array(
            'type' => 'all', // presse, contenu, digital, ia_cyber, social, education
            'layout' => 'grid',
            'show_description' => 'true',
            'columns' => 3
        ), $atts);
        
        ob_start();
        
        echo '<div class="adpn-awards-container">';
        echo '<div class="adpn-header">';
        echo '<h2 class="adpn-title">Awards du Digital et de la Presse Numérique 2025</h2>';
        echo '<p class="adpn-subtitle">Civilisation numérique : bâtir une Afrique souveraine, innovante et solidaire</p>';
        echo '</div>';
        
        // Filtrer les catégories selon le type demandé
        $categories = $this->get_adpn_categories_by_type($atts['type']);
        
        if (!empty($categories)) {
            echo '<div class="adpn-categories-grid columns-' . intval($atts['columns']) . '">';
            
            foreach ($categories as $category) {
                $this->display_adpn_category_card($category, $atts);
            }
            
            echo '</div>';
        } else {
            echo '<p class="adpn-no-categories">Aucune catégorie trouvée pour ce type.</p>';
        }
        
        echo '</div>';
        
        return ob_get_clean();
    }
    
    /**
     * Obtenir les catégories ADPN par type
     */
    private function get_adpn_categories_by_type($type) {
        $categories = $this->database->get_categories();
        
        if ($type === 'all') {
            return array_filter($categories, function($cat) {
                return strpos($cat->slug, 'adpn-') === 0;
            });
        }
        
        $type_mapping = array(
            'presse' => 'adpn_presse',
            'contenu' => 'adpn_contenu', 
            'digital' => 'adpn_digital',
            'ia_cyber' => 'adpn_ia_cyber',
            'social' => 'adpn_social',
            'education' => 'adpn_education'
        );
        
        if (!isset($type_mapping[$type])) {
            return array();
        }
        
        return array_filter($categories, function($cat) use ($type_mapping, $type) {
            return strpos($cat->slug, 'adpn-') === 0; // Filtrer par slug ADPN pour l'instant
        });
    }
    
    /**
     * Afficher une carte de catégorie ADPN
     */
    private function display_adpn_category_card($category, $atts) {
        $candidates = $this->database->get_candidates_by_category($category->id);
        $vote_count = 0;
        foreach ($candidates as $candidate) {
            $vote_count += $this->database->get_vote_count($candidate->id);
        }
        
        echo '<div class="adpn-category-card" data-category-id="' . $category->id . '">';
        echo '<div class="adpn-card-header">';
        echo '<h3 class="adpn-category-name">' . esc_html($category->name) . '</h3>';
        echo '</div>';
        
        echo '<div class="adpn-card-body">';
        if ($atts['show_description'] === 'true') {
            echo '<p class="adpn-category-description">' . esc_html($category->description) . '</p>';
        }
        
        echo '<div class="adpn-category-stats">';
        echo '<span class="adpn-candidates-count">' . count($candidates) . ' candidat(s)</span>';
        echo '<span class="adpn-votes-count">' . $vote_count . ' vote(s)</span>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="adpn-card-footer">';
        echo '<button class="adpn-vote-btn" data-category="' . $category->id . '">Voir et Voter</button>';
        echo '</div>';
        
        echo '</div>';
    }
    
    /**
     * Enqueue des styles spécifiques ADPN
     */
    public function enqueue_adpn_styles() {
        wp_enqueue_style(
            'voting-system-adpn', 
            VOTING_SYSTEM_PLUGIN_URL . 'assets/css/adpn.css', 
            array('voting-system-luxury'), 
            VOTING_SYSTEM_VERSION
        );
    }
    
    /**
     * Vérifier si ADPN est installé
     */
    public static function is_adpn_installed() {
        $installed_categories = get_option('adpn_categories_installed', array());
        return !empty($installed_categories);
    }
    
    /**
     * Obtenir les statistiques ADPN
     */
    public function get_adpn_stats() {
        $categories = $this->database->get_categories();
        $adpn_categories = array_filter($categories, function($cat) {
            return strpos($cat->slug, 'adpn-') === 0;
        });
        
        $total_votes = 0;
        $total_candidates = 0;
        
        foreach ($adpn_categories as $category) {
            $candidates = $this->database->get_candidates_by_category($category->id);
            $total_candidates += count($candidates);
            
            foreach ($candidates as $candidate) {
                $total_votes += $this->database->get_vote_count($candidate->id);
            }
        }
        
        return array(
            'total_categories' => count($adpn_categories),
            'total_candidates' => $total_candidates,
            'total_votes' => $total_votes,
            'installation_date' => get_option('adpn_installation_date', '')
        );
    }
}

// Initialiser la classe ADPN
new VotingSystem_ADPN();