<?php
/**
 * Plugin Name: Système de Vote - Awards & Concours
 * Description: Système complet de vote pour awards et concours photo avec gestion backend et frontend - Version sécurisée - ADPN 2025 Ready
 * Version: 2.5.0
 * Author: Jean Luc Houedanou
 * Author URI: mailto:jeanluc@houedanou.com
 * Text Domain: voting-system
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * Network: false
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

// Définition des constantes
define('VOTING_SYSTEM_VERSION', '2.5.0');
define('VOTING_SYSTEM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('VOTING_SYSTEM_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * Classe principale du plugin
 */
class VotingSystem {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Hook pour la mise à jour de la base de données si nécessaire
        add_action('plugins_loaded', array($this, 'check_version_update'));
    }
    
    /**
     * Initialisation du plugin
     */
    public function init() {
        // Charger les classes
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-admin.php';
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-frontend.php';
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-database.php';
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-ajax.php';
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-adpn.php';
        
        // Initialiser les classes
        new VotingSystem_Admin();
        new VotingSystem_Frontend();
        new VotingSystem_Ajax();
        new VotingSystem_ADPN();
        
        // Enregistrer les shortcodes
        add_shortcode('voting_system', array($this, 'voting_system_shortcode'));
        add_shortcode('voting_results', array($this, 'voting_results_shortcode'));
        
        // Enregistrer les scripts et styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
    }
    
    /**
     * Charger les traductions
     */
    public function load_textdomain() {
        load_plugin_textdomain('voting-system', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    /**
     * Activation du plugin
     */
    public function activate() {
        // Charger la classe Database avant de l'utiliser
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-database.php';
        
        $database = new VotingSystem_Database();
        $database->create_tables();
        
        // Créer les pages par défaut
        $this->create_default_pages();
        
        // Flush les règles de réécriture
        flush_rewrite_rules();
    }
    
    /**
     * Désactivation du plugin
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
    
    /**
     * Vérifier si une mise à jour de version est nécessaire
     */
    public function check_version_update() {
        $installed_version = get_option('voting_system_version', '1.0.0');
        
        if (version_compare($installed_version, VOTING_SYSTEM_VERSION, '<')) {
            $this->upgrade_database($installed_version);
            update_option('voting_system_version', VOTING_SYSTEM_VERSION);
            
            // Ajouter une notice d'information
            add_action('admin_notices', array($this, 'upgrade_notice'));
        }
    }
    
    /**
     * Mise à jour de la base de données
     */
    private function upgrade_database($from_version) {
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-database.php';
        require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-adpn.php';
        
        $database = new VotingSystem_Database();
        $adpn = new VotingSystem_ADPN();
        
        // Recréer les tables pour s'assurer qu'elles sont à jour
        $database->create_tables();
        
        // Installation ADPN pour les versions >= 2.5.0
        if (version_compare($from_version, '2.5.0', '<')) {
            $this->install_adpn_features($adpn);
        }
        
        // Log de la mise à jour
        error_log("Voting System: Mise à jour de la version {$from_version} vers " . VOTING_SYSTEM_VERSION);
    }
    
    /**
     * Installation des fonctionnalités ADPN
     */
    private function install_adpn_features($adpn_instance) {
        // Installer les catégories ADPN
        $installed_categories = $adpn_instance->install_adpn_categories();
        
        if (!empty($installed_categories)) {
            // Créer une page dédiée ADPN
            $this->create_adpn_page();
            
            // Log de l'installation ADPN
            error_log("Voting System ADPN: " . count($installed_categories) . " catégories ADPN installées");
            
            // Trigger un hook pour d'autres plugins/thèmes
            do_action('voting_system_adpn_installed', $installed_categories);
        }
    }
    
    /**
     * Créer la page ADPN
     */
    private function create_adpn_page() {
        // Vérifier si la page ADPN existe déjà
        if (get_page_by_path('awards-adpn-2025')) {
            return;
        }
        
        $page_content = '[adpn_awards type="all" columns="3"]
        
<div style="text-align: center; margin-top: 2rem; padding: 2rem; background: #f8f9fa; border-radius: 10px;">
<h3>À propos des Awards ADPN 2025</h3>
<p><strong>Thème:</strong> « Civilisation numérique : bâtir une Afrique souveraine, innovante et solidaire »</p>
<p>Les Awards du Digital et de la Presse Numérique (ADPN) constituent une initiative panafricaine de célébration, de valorisation et de professionnalisation des acteurs du numérique, de l\'information en ligne et de l\'innovation technologique sur le continent.</p>
<p><em>Organisés chaque année à Abidjan par la Plate-forme de la Presse Numérique de Côte d\'Ivoire (PNCI)</em></p>
</div>';

        wp_insert_post(array(
            'post_title' => 'Awards ADPN 2025',
            'post_content' => $page_content,
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_name' => 'awards-adpn-2025',
            'post_excerpt' => 'Votez pour les Awards du Digital et de la Presse Numérique 2025'
        ));
    }
    
    /**
     * Notice de mise à jour
     */
    public function upgrade_notice() {
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>Système de Vote:</strong> Plugin mis à jour vers la version ' . VOTING_SYSTEM_VERSION . ' avec améliorations de sécurité.</p>';
        echo '</div>';
    }
    
    /**
     * Créer les pages par défaut
     */
    private function create_default_pages() {
        // Page de vote
        if (!get_page_by_path('vote')) {
            wp_insert_post(array(
                'post_title' => __('Vote', 'voting-system'),
                'post_content' => '[voting_system]',
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_name' => 'vote'
            ));
        }
        
        // Page des résultats
        if (!get_page_by_path('resultats-vote')) {
            wp_insert_post(array(
                'post_title' => __('Résultats du Vote', 'voting-system'),
                'post_content' => '[voting_results]',
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_name' => 'resultats-vote'
            ));
        }
    }
    
    /**
     * Shortcode principal du système de vote
     */
    public function voting_system_shortcode($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'columns' => 4,
            'show_results' => 'false',
            'style' => 'modern'
        ), $atts);
        
        ob_start();
        
        $database = new VotingSystem_Database();
        $frontend = new VotingSystem_Frontend();
        
        echo '<div class="voting-system luxury-design">';
        
        // Si une catégorie spécifique est demandée
        if (!empty($atts['category'])) {
            $category = $database->get_category_by_slug($atts['category']);
            if ($category) {
                echo $frontend->display_candidates($category->id);
            } else {
                echo '<div class="voting-message error">' . __('Catégorie non trouvée.', 'voting-system') . '</div>';
            }
        } else {
            // Afficher toutes les catégories
            echo $frontend->display_categories_grid();
        }
        
        echo '</div>';
        
        return ob_get_clean();
    }
    
    /**
     * Shortcode des résultats
     */
    public function voting_results_shortcode($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'show_percentage' => 'true',
            'show_graph' => 'true',
            'animated' => 'true',
            'chart_type' => 'bar'
        ), $atts);
        
        ob_start();
        
        $database = new VotingSystem_Database();
        $frontend = new VotingSystem_Frontend();
        
        echo '<div class="voting-system luxury-design">';
        
        if (!empty($atts['category'])) {
            $category = $database->get_category_by_slug($atts['category']);
            if ($category) {
                echo $frontend->display_results($category->id);
            } else {
                echo '<div class="voting-message error">' . __('Catégorie non trouvée.', 'voting-system') . '</div>';
            }
        } else {
            echo $frontend->display_results();
        }
        
        echo '</div>';
        
        return ob_get_clean();
    }
    
    
    /**
     * Vérifier si la période de vote est active
     */
    private function is_voting_period_active($category) {
        $now = current_time('timestamp');
        $start = strtotime($category->start_date);
        $end = strtotime($category->end_date);
        
        return $now >= $start && $now <= $end;
    }
    
    /**
     * Enregistrer les scripts et styles frontend
     */
    public function enqueue_scripts() {
        wp_enqueue_style('voting-system-luxury', VOTING_SYSTEM_PLUGIN_URL . 'assets/css/frontend-luxury.css', array(), VOTING_SYSTEM_VERSION);
        wp_enqueue_script('voting-system-modern', VOTING_SYSTEM_PLUGIN_URL . 'assets/js/frontend-modern.js', array('jquery'), VOTING_SYSTEM_VERSION, true);
        
        wp_localize_script('voting-system-modern', 'voting_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('voting_nonce'),
            'strings' => array(
                'vote_success' => __('Vote enregistré avec succès !', 'voting-system'),
                'vote_error' => __('Erreur lors du vote.', 'voting-system'),
                'already_voted' => __('Vous avez déjà voté dans cette catégorie.', 'voting-system'),
                'login_required' => __('Vous devez être connecté pour voter.', 'voting-system')
            )
        ));
    }
    
    /**
     * Enregistrer les scripts et styles admin
     */
    public function admin_enqueue_scripts($hook) {
        // Debug: Log le hook pour voir ce qu'on reçoit
        error_log('Voting System: Hook reçu = ' . $hook);
        
        // Vérifier si on est sur une page du plugin de vote
        $voting_pages = array('voting-system', 'voting-categories', 'voting-candidates', 'voting-results', 'voting-settings', 'voting-debug');
        $is_voting_page = false;
        
        foreach ($voting_pages as $page) {
            if (strpos($hook, $page) !== false) {
                $is_voting_page = true;
                error_log('Voting System: Page détectée = ' . $page);
                break;
            }
        }
        
        // Forcer le chargement sur les pages d'administration qui contiennent 'voting'
        if (!$is_voting_page && isset($_GET['page']) && strpos($_GET['page'], 'voting') !== false) {
            $is_voting_page = true;
            error_log('Voting System: Détection via $_GET[page] = ' . $_GET['page']);
        }
        
        if ($is_voting_page) {
            error_log('Voting System: Chargement des scripts admin');
            
            wp_enqueue_style('voting-system-admin', VOTING_SYSTEM_PLUGIN_URL . 'assets/css/voting-system-admin.css', array(), VOTING_SYSTEM_VERSION);
            wp_enqueue_script('voting-system-admin', VOTING_SYSTEM_PLUGIN_URL . 'assets/js/voting-system-admin.js', array('jquery'), VOTING_SYSTEM_VERSION, true);
            
            // Enqueue des scripts WordPress Media pour l'upload d'images
            wp_enqueue_media();
            
            // Localisation des scripts
            wp_localize_script('voting-system-admin', 'voting_admin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('voting_admin_nonce'),
                'strings' => array(
                    'select_image' => __('Sélectionner une image', 'voting-system'),
                    'use_image' => __('Utiliser cette image', 'voting-system'),
                    'remove_image' => __('Supprimer l\'image', 'voting-system')
                )
            ));
        }
    }
}

// Initialiser le plugin
new VotingSystem(); 