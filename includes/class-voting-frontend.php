<?php
/**
 * Classe Frontend pour le système de vote
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

class VotingSystem_Frontend {
    
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_footer', array($this, 'add_voting_modals'));
        add_filter('the_content', array($this, 'maybe_add_voting_content'));
        add_action('wp_head', array($this, 'add_custom_styles'));
    }
    
    /**
     * Charger les scripts et styles frontend
     */
    public function enqueue_scripts() {
        // Styles luxueux
        wp_enqueue_style(
            'voting-system-frontend-luxury',
            VOTING_SYSTEM_PLUGIN_URL . 'assets/css/frontend-luxury.css',
            array(),
            VOTING_SYSTEM_VERSION
        );
        
        // Scripts modernes
        wp_enqueue_script(
            'voting-system-frontend-modern',
            VOTING_SYSTEM_PLUGIN_URL . 'assets/js/frontend-modern.js',
            array('jquery'),
            VOTING_SYSTEM_VERSION,
            true
        );
        
        // Charger Chart.js pour les graphiques
        wp_enqueue_script(
            'chartjs',
            'https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js',
            array(),
            '3.9.1',
            true
        );
        
        // Charger Owl Carousel pour le carousel luxury des catégories
        wp_enqueue_style(
            'owl-carousel',
            'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css',
            array(),
            '2.3.4'
        );
        wp_enqueue_style(
            'owl-carousel-theme',
            'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css',
            array('owl-carousel'),
            '2.3.4'
        );
        wp_enqueue_script(
            'owl-carousel',
            'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js',
            array('jquery'),
            '2.3.4',
            true
        );
        
        // Préchargement forcé des polices Trajan Pro et Crimson Text
        add_action('wp_head', function() {
            echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
            echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
            echo '<link rel="preload" href="https://fonts.gstatic.com/s/trajan/v15/7Au9p_AqnyWWAxW2Wk3swUz56MS91Ew40dY.woff2" as="font" type="font/woff2" crossorigin>';
            echo '<link rel="preload" href="https://fonts.gstatic.com/s/trajan/v15/7Au7p_AqnyWWAxW2Wk3swUz5-N299A.woff2" as="font" type="font/woff2" crossorigin>';
            echo '<style>
                /* Forcer le chargement immédiat des polices */
                @font-face {
                    font-family: "Trajan Pro";
                    src: url("https://fonts.gstatic.com/s/trajan/v15/7Au9p_AqnyWWAxW2Wk3swUz56MS91Ew40dY.woff2") format("woff2");
                    font-weight: 400;
                    font-style: normal;
                    font-display: block;
                }
                @font-face {
                    font-family: "Trajan Pro";
                    src: url("https://fonts.gstatic.com/s/trajan/v15/7Au7p_AqnyWWAxW2Wk3swUz5-N299A.woff2") format("woff2");
                    font-weight: 700;
                    font-style: normal;
                    font-display: block;
                }
                /* Test de chargement des polices */
                .font-test-trajan { font-family: "Trajan Pro", serif; opacity: 0; position: absolute; }
                .font-test-crimson { font-family: "Crimson Text", serif; opacity: 0; position: absolute; }
            </style>';
            echo '<div class="font-test-trajan">Test</div>';
            echo '<div class="font-test-crimson">Test</div>';
        });
        
        // Localiser le script avec fallback
        $ajax_data = array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('voting_nonce'),
            'isLoggedIn' => is_user_logged_in(),
            'loginUrl' => wp_login_url(get_permalink()),
            'pluginUrl' => VOTING_SYSTEM_PLUGIN_URL,
            'strings' => array(
                'voteSuccess' => __('Vote enregistré avec succès !', 'voting-system'),
                'voteError' => __('Erreur lors du vote.', 'voting-system'),
                'alreadyVoted' => __('Vous avez déjà voté dans cette catégorie.', 'voting-system'),
                'loginRequired' => __('Vous devez être connecté pour voter.', 'voting-system'),
                'loading' => __('Chargement...', 'voting-system'),
                'confirmVote' => __('Êtes-vous sûr de vouloir voter pour ce candidat ?', 'voting-system'),
                'confirmRemoveVote' => __('Êtes-vous sûr de vouloir supprimer votre vote ?', 'voting-system'),
                'voteConfirmation' => __('Confirmation de vote', 'voting-system'),
                'candidateDetails' => __('Détails du candidat', 'voting-system'),
                'gallery' => __('Galerie', 'voting-system'),
                'biography' => __('Biographie', 'voting-system'),
                'noResults' => __('Aucun résultat disponible.', 'voting-system'),
                'totalVotes' => __('Total des votes', 'voting-system')
            )
        );
        
        wp_localize_script('voting-system-frontend-modern', 'votingSystem', $ajax_data);
        
        // Ajouter aussi un fallback global dans le HTML
        add_action('wp_footer', function() use ($ajax_data) {
            echo '<script type="text/javascript">';
            echo 'window.votingSystemFallback = ' . wp_json_encode($ajax_data) . ';';
            echo 'if (typeof votingSystem === "undefined") { window.votingSystem = window.votingSystemFallback; }';
            echo '</script>';
        });
    }
    
    /**
     * Ajouter les modales de vote modernes
     */
    public function add_voting_modals() {
        ?>
        <!-- Modal Détails Candidat Moderne -->
        <div id="candidate-modal" class="voting-modal">
            <div class="voting-modal-content">
                <span class="voting-modal-close"></span>
                <div class="candidate-details">
                    <div class="candidate-header">
                        <img id="candidate-photo" src="" alt="" style="opacity: 0;">
                        <div class="candidate-info">
                            <h3 id="candidate-name"></h3>
                            <p id="candidate-category"></p>
                            <div class="vote-count">
                                <span id="candidate-votes">0</span> <?php _e('votes', 'voting-system'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="candidate-biography">
                        <h4><?php _e('Biographie', 'voting-system'); ?></h4>
                        <p id="candidate-bio"></p>
                    </div>
                    <div class="candidate-gallery" id="candidate-gallery">
                        <!-- Galerie d'images avec animation -->
                    </div>
                    <div class="candidate-actions">
                        <button id="vote-button" class="vote-btn" style="display: none;">
                            <?php _e('Voter', 'voting-system'); ?>
                        </button>
                        <button id="remove-vote-button" class="remove-vote-btn" style="display: none;">
                            <?php _e('Supprimer mon vote', 'voting-system'); ?>
                        </button>
                        <div id="vote-status-message"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Modal Confirmation Vote Moderne -->
        <div id="vote-confirmation-modal" class="voting-modal">
            <div class="voting-modal-content">
                <div class="confirmation-header">
                    <h3><?php _e('Confirmation de vote', 'voting-system'); ?></h3>
                </div>
                <div id="vote-confirmation-text" class="confirmation-content">
                    <!-- Contenu dynamique avec prévisualisation candidat -->
                </div>
                <div class="modal-actions">
                    <button id="confirm-vote" class="btn btn-primary">
                        <?php _e('Confirmer', 'voting-system'); ?>
                    </button>
                    <button id="cancel-vote" class="btn btn-secondary">
                        <?php _e('Annuler', 'voting-system'); ?>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Modal Résultats avec Graphiques -->
        <div id="results-modal" class="voting-modal">
            <div class="voting-modal-content results-modal-content">
                <span class="voting-modal-close"></span>
                <div class="results-header">
                    <h3><?php _e('Résultats du vote', 'voting-system'); ?></h3>
                    <div class="chart-toggle">
                        <button class="chart-type-btn active" data-type="list">Liste</button>
                        <button class="chart-type-btn" data-type="chart">Graphique</button>
                    </div>
                </div>
                <div id="results-content" class="results-modal-content">
                    <!-- Contenu des résultats avec graphiques -->
                </div>
            </div>
        </div>
        
        <!-- Modal Candidats d'une Catégorie -->
        <div id="candidates-modal" class="voting-modal">
            <div class="voting-modal-content candidates-modal-content">
                <span class="voting-modal-close"></span>
                <div class="candidates-header">
                    <h3 id="candidates-modal-title"><?php _e('Candidats', 'voting-system'); ?></h3>
                    <p id="candidates-modal-description"></p>
                </div>
                <div id="candidates-modal-content" class="candidates-grid-modal">
                    <!-- Contenu des candidats chargé dynamiquement -->
                </div>
            </div>
        </div>
        
        <!-- Lucide Icons CDN -->
        <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
        <script>
        // Initialiser les icônes Lucide
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            
            // Réinitialiser les icônes après les modifications DOM
            if (typeof window.votingSystemReInitLucide === 'undefined') {
                window.votingSystemReInitLucide = function() {
                    lucide.createIcons();
                };
            }
        });
        </script>
        
        <!-- Styles supplémentaires pour les modales luxury -->
        <style>
        /* Gestion des modales unifiée - Design Luxury */
        .voting-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            animation: luxuryFadeIn 0.3s ease-out;
        }
        
        .voting-modal.confirmation-modal {
            z-index: 1001;
        }
        
        .voting-modal-content {
            background: linear-gradient(135deg, var(--luxury-bg-medium) 0%, var(--luxury-bg-light) 100%);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: var(--luxury-radius-large);
            padding: 32px;
            max-width: 90%;
            max-height: 90%;
            overflow-y: auto;
            position: relative;
            box-shadow: var(--luxury-shadow-strong);
            animation: luxuryModalSlideIn 0.4s ease-out;
            color: var(--luxury-text-white);
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: scale(0.8) translateY(-50px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        
        .confirmation-modal .voting-modal-content {
            max-width: 500px;
            text-align: center;
        }
        
        .candidates-modal .voting-modal-content {
            max-width: 900px;
            max-height: 85vh;
        }
        
        .details-modal .voting-modal-content {
            max-width: 700px;
            max-height: 85vh;
        }
        
        .voting-modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 32px;
            height: 32px;
            background: rgba(0,0,0,0.1);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #666;
            transition: all 0.3s ease;
        }
        
        .voting-modal-close:hover {
            background: rgba(0,0,0,0.2);
            color: #333;
        }
        
        .voting-modal-close::before {
            content: '×';
            font-weight: bold;
        }
        
        body.modal-open {
            overflow: hidden;
        }
        
        .confirmation-content {
            text-align: center;
            padding: 20px 0;
        }
        
        .candidate-preview {
            display: flex;
            align-items: center;
            gap: 16px;
            background: var(--md-surface-variant);
            padding: 16px;
            border-radius: var(--md-radius-medium);
            margin-bottom: 20px;
        }
        
        .preview-photo {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--md-primary);
        }
        
        .preview-info h4 {
            margin: 0 0 4px 0;
            color: var(--md-on-surface);
            font-size: 1.1rem;
        }
        
        .preview-info p {
            margin: 0;
            color: var(--md-primary);
            font-weight: 500;
        }
        
        .confirmation-header {
            text-align: center;
            padding: 24px 24px 0 24px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            margin-bottom: 24px;
        }
        
        .confirmation-header h3 {
            margin: 0;
            color: var(--md-on-surface);
            font-size: 1.5rem;
            font-weight: 500;
        }
        
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 24px 0 24px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            margin-bottom: 24px;
        }
        
        .chart-toggle {
            display: flex;
            gap: 8px;
        }
        
        .chart-type-btn {
            padding: 8px 16px;
            border: 1px solid var(--md-primary);
            background: transparent;
            color: var(--md-primary);
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .chart-type-btn.active,
        .chart-type-btn:hover {
            background: var(--md-primary);
            color: white;
        }
        
        .chart-container {
            background: var(--md-surface);
            border-radius: var(--md-radius-medium);
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--md-elevation-1);
        }
        
        .chart-container canvas {
            max-height: 300px;
        }
        
        .image-modal-content {
            max-width: 90vw;
            max-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            box-shadow: none;
        }
        
        .modal-image {
            max-width: 100%;
            max-height: 100%;
            border-radius: var(--md-radius-medium);
            box-shadow: var(--md-elevation-5);
        }
        
        .results-modal-content {
            max-width: 800px;
        }
        
        .candidates-modal-content {
            max-width: 1000px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .candidates-header {
            text-align: center;
            padding: 24px 24px 0 24px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            margin-bottom: 24px;
        }
        
        .candidates-header h3 {
            margin: 0 0 8px 0;
            color: var(--md-on-surface);
            font-size: 1.5rem;
            font-weight: 500;
        }
        
        .candidates-header p {
            margin: 0 0 16px 0;
            color: var(--md-on-surface-variant);
            font-size: 1rem;
        }
        
        .candidates-grid-modal {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 0 24px 24px 24px;
        }
        
        .candidate-card-modal {
            background: var(--md-surface-variant);
            border-radius: var(--md-radius-large);
            overflow: hidden;
            transition: all var(--md-transition-medium);
            box-shadow: var(--md-elevation-1);
        }
        
        .candidate-card-modal:hover {
            transform: translateY(-4px);
            box-shadow: var(--md-elevation-3);
        }
        
        .candidate-image-modal {
            height: 200px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
        }
        
        .candidate-image-modal img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform var(--md-transition-medium);
        }
        
        .candidate-card-modal:hover .candidate-image-modal img {
            transform: scale(1.05);
        }
        
        .candidate-content-modal {
            padding: 16px;
        }
        
        .candidate-content-modal h4 {
            margin: 0 0 8px 0;
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--md-on-surface);
        }
        
        .candidate-votes-modal {
            color: var(--md-primary);
            font-weight: 500;
            margin-bottom: 12px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .candidate-votes-modal::before {
            content: '';
            display: inline-block;
            width: 14px;
            height: 14px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11H5a2 2 0 0 0-2 2v3c0 1.1.9 2 2 2h4l3-3 3 3h4a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2h-4l-3 3-3-3z"/><path d="M7 21V10a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v11"/></svg>');
            background-size: contain;
            background-repeat: no-repeat;
            margin-right: 4px;
        }
        
        .candidate-actions-modal {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .vote-btn-modal,
        .details-btn-modal {
            flex: 1;
            min-width: 100px;
            padding: 8px 16px;
            border: none;
            border-radius: var(--md-radius-medium);
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all var(--md-transition-medium);
            text-align: center;
        }
        
        .vote-btn-modal {
            background: var(--md-primary);
            color: white;
        }
        
        .vote-btn-modal:hover {
            background: var(--md-primary-dark);
        }
        
        .vote-btn-modal:disabled {
            background: #bdbdbd;
            cursor: not-allowed;
        }
        
        .details-btn-modal {
            background: transparent;
            color: var(--md-primary);
            border: 1px solid var(--md-primary);
        }
        
        .details-btn-modal:hover {
            background: var(--md-primary);
            color: white;
        }
        
        @media (max-width: 768px) {
            .candidate-preview {
                flex-direction: column;
                text-align: center;
            }
            
            .results-header {
                flex-direction: column;
                gap: 16px;
                align-items: stretch;
            }
            
            .chart-toggle {
                justify-content: center;
            }
        }
        </style>
        <?php
    }
    
    /**
     * Ajouter du contenu de vote si nécessaire
     */
    public function maybe_add_voting_content($content) {
        global $post;
        
        // Vérifier si c'est une page avec shortcode de vote
        if (has_shortcode($content, 'voting_system') || has_shortcode($content, 'voting_results')) {
            return $content;
        }
        
        // Vérifier si c'est une page de vote spécifique
        $voting_pages = get_option('voting_system_pages', array());
        
        if (in_array($post->ID, $voting_pages)) {
            $shortcode = '[voting_system]';
            if (strpos($content, '[voting_results]') !== false) {
                $shortcode = '[voting_results]';
            }
            return $content . do_shortcode($shortcode);
        }
        
        return $content;
    }
    
    /**
     * Ajouter des styles personnalisés
     */
    public function add_custom_styles() {
        $settings = get_option('voting_system_settings', array());
        $custom_css = get_option('voting_system_custom_css', '');
        
        if (!empty($custom_css)) {
            echo '<style type="text/css">' . $custom_css . '</style>';
        }
    }
    
    /**
     * Afficher la grille des catégories
     */
    public function display_categories_grid() {
        $database = new VotingSystem_Database();
        $categories = $database->get_categories();
        
        if (empty($categories)) {
            return '<p>' . __('Aucune catégorie disponible.', 'voting-system') . '</p>';
        }
        
        ob_start();
        ?>
        <div class="voting-categories-grid voting-categories-carousel owl-carousel owl-theme">
            <?php foreach ($categories as $category): ?>
                <?php if ($category->status === 'active'): ?>
                    <div class="voting-category-card" data-category-id="<?php echo $category->id; ?>">
                        <div class="category-image">
                            <?php if ($category->image): ?>
                                <img src="<?php echo esc_url($category->image); ?>" alt="<?php echo esc_attr($category->name); ?>">
                            <?php else: ?>
                                <div class="category-placeholder">
                                    <i data-lucide="image" style="color: var(--luxury-text-gold);"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="category-content">
                            <h3><?php echo esc_html($category->name); ?></h3>
                            <p><?php echo esc_html($category->description); ?></p>
                            <div class="category-meta">
                                <span class="category-status">
                                    <?php echo $this->get_category_status_text($category); ?>
                                </span>
                                <span class="candidates-count">
                                    <?php 
                                    $candidates = $database->get_candidates_by_category($category->id);
                                    echo sprintf(_n('%d candidat', '%d candidats', count($candidates), 'voting-system'), count($candidates));
                                    ?>
                                </span>
                            </div>
                            <button class="category-link view-candidates-btn" data-category-id="<?php echo $category->id; ?>" data-category-name="<?php echo esc_attr($category->name); ?>">
                                <?php _e('Voir les candidats', 'voting-system'); ?>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Afficher les candidats d'une catégorie
     */
    public function display_candidates($category_id = null) {
        $database = new VotingSystem_Database();
        
        if (!$category_id) {
            $category_id = $_GET['category'] ?? 0;
        }
        
        if (!$category_id) {
            return '<p>' . __('Catégorie non spécifiée.', 'voting-system') . '</p>';
        }
        
        $category = $database->get_category($category_id);
        if (!$category) {
            return '<p>' . __('Catégorie non trouvée.', 'voting-system') . '</p>';
        }
        
        $candidates = $database->get_candidates_by_category($category_id);
        $user_id = get_current_user_id();
        $has_voted = $user_id ? $database->user_has_voted($user_id, $category_id) : false;
        $user_vote = $has_voted ? $database->get_user_vote($user_id, $category_id) : null;
        
        ob_start();
        ?>
        <div class="voting-category-header">
            <h2><?php echo esc_html($category->name); ?></h2>
            <p><?php echo esc_html($category->description); ?></p>
            <div class="category-info">
                <span class="voting-period">
                    <?php echo $this->get_voting_period_text($category); ?>
                </span>
                <?php if ($has_voted): ?>
                    <span class="voted-status">
                        <?php 
                        $voted_candidate = $database->get_candidate($user_vote->candidate_id);
                        printf(__('Vous avez voté pour : %s', 'voting-system'), $voted_candidate->name);
                        ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="voting-candidates-grid">
            <?php if (empty($candidates)): ?>
                <p><?php _e('Aucun candidat dans cette catégorie.', 'voting-system'); ?></p>
            <?php else: ?>
                <?php foreach ($candidates as $candidate): ?>
                    <div class="voting-candidate-card" data-candidate-id="<?php echo $candidate->id; ?>">
                        <div class="candidate-image">
                            <img src="<?php echo esc_url($candidate->photo); ?>" alt="<?php echo esc_attr($candidate->name); ?>">
                            <?php if ($has_voted && $user_vote->candidate_id == $candidate->id): ?>
                                <div class="voted-badge">
                                    <i data-lucide="check" style="color: white;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="candidate-content">
                            <h3><?php echo esc_html($candidate->name); ?></h3>
                            <div class="candidate-votes">
                                <?php 
                                $vote_count = $database->get_vote_count($candidate->id);
                                echo sprintf(_n('%d vote', '%d votes', $vote_count, 'voting-system'), $vote_count);
                                ?>
                            </div>
                            <button class="candidate-details-btn" data-candidate-id="<?php echo $candidate->id; ?>">
                                <?php _e('Voir détails', 'voting-system'); ?>
                            </button>
                            <?php if (!$has_voted && $category->status === 'active'): ?>
                                <button class="vote-btn" data-candidate-id="<?php echo $candidate->id; ?>" data-category-id="<?php echo $category_id; ?>">
                                    <?php _e('Voter', 'voting-system'); ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Afficher les résultats
     */
    public function display_results($category_id = null) {
        $database = new VotingSystem_Database();
        
        if (!$category_id) {
            $category_id = $_GET['category'] ?? 0;
        }
        
        $categories = $database->get_categories();
        
        ob_start();
        ?>
        <div class="voting-results">
            <?php if (empty($categories)): ?>
                <p><?php _e('Aucune catégorie disponible.', 'voting-system'); ?></p>
            <?php else: ?>
                <div class="results-category-selector">
                    <label for="category-select"><?php _e('Sélectionner une catégorie :', 'voting-system'); ?></label>
                    <select id="category-select">
                        <option value=""><?php _e('Toutes les catégories', 'voting-system'); ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>" <?php selected($category_id, $category->id); ?>>
                                <?php echo esc_html($category->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="results-content">
                    <?php if ($category_id): ?>
                        <?php echo $this->display_category_results($category_id); ?>
                    <?php else: ?>
                        <?php echo $this->display_all_results(); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Afficher les résultats d'une catégorie
     */
    private function display_category_results($category_id) {
        $database = new VotingSystem_Database();
        $category = $database->get_category($category_id);
        $results = $database->get_candidates_with_votes($category_id);
        
        if (!$category) {
            return '<p>' . __('Catégorie non trouvée.', 'voting-system') . '</p>';
        }
        
        ob_start();
        ?>
        <div class="category-results">
            <h2><?php echo esc_html($category->name); ?></h2>
            
            <?php if (empty($results)): ?>
                <p><?php _e('Aucun résultat disponible.', 'voting-system'); ?></p>
            <?php else: ?>
                <div class="results-list">
                    <?php foreach ($results as $index => $candidate): ?>
                        <div class="result-item" data-position="<?php echo $index + 1; ?>">
                            <div class="result-position">
                                <span class="position-number"><?php echo $index + 1; ?></span>
                            </div>
                            <div class="result-candidate">
                                <img src="<?php echo esc_url($candidate->photo); ?>" alt="<?php echo esc_attr($candidate->name); ?>">
                                <div class="candidate-info">
                                    <h3><?php echo esc_html($candidate->name); ?></h3>
                                    <div class="vote-stats">
                                        <span class="vote-count"><?php echo $candidate->vote_count; ?> votes</span>
                                        <?php if ($candidate->total_votes > 0): ?>
                                            <span class="vote-percentage">
                                                (<?php echo round(($candidate->vote_count / $candidate->total_votes) * 100, 1); ?>%)
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="result-bar">
                                <div class="bar-fill" style="width: <?php echo $candidate->total_votes > 0 ? ($candidate->vote_count / $candidate->total_votes) * 100 : 0; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="results-summary">
                    <p>
                        <?php 
                        $total_votes = array_sum(array_column($results, 'vote_count'));
                        printf(__('Total des votes : %d', 'voting-system'), $total_votes);
                        ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Afficher tous les résultats
     */
    private function display_all_results() {
        $database = new VotingSystem_Database();
        $categories = $database->get_categories();
        
        ob_start();
        ?>
        <div class="all-results">
            <h2><?php _e('Résultats de tous les votes', 'voting-system'); ?></h2>
            
            <?php foreach ($categories as $category): ?>
                <?php if ($category->status === 'active'): ?>
                    <div class="category-results-summary">
                        <h3><?php echo esc_html($category->name); ?></h3>
                        <?php echo $this->display_category_results($category->id); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Obtenir le texte de statut d'une catégorie
     */
    private function get_category_status_text($category) {
        $now = current_time('timestamp');
        $start = strtotime($category->start_date);
        $end = strtotime($category->end_date);
        
        if ($now < $start) {
            return sprintf(__('Débute le %s', 'voting-system'), date_i18n('d/m/Y H:i', $start));
        } elseif ($now > $end) {
            return __('Terminé', 'voting-system');
        } else {
            return __('Vote en cours', 'voting-system');
        }
    }
    
    /**
     * Obtenir le texte de la période de vote
     */
    private function get_voting_period_text($category) {
        $start = strtotime($category->start_date);
        $end = strtotime($category->end_date);
        
        return sprintf(
            __('Du %s au %s', 'voting-system'),
            date_i18n('d/m/Y H:i', $start),
            date_i18n('d/m/Y H:i', $end)
        );
    }
    
    /**
     * Générer un graphique des résultats
     */
    public function generate_results_chart($category_id) {
        $database = new VotingSystem_Database();
        $results = $database->get_candidates_with_votes($category_id);
        
        if (empty($results)) {
            return '';
        }
        
        $chart_data = array();
        foreach ($results as $candidate) {
            $chart_data[] = array(
                'name' => $candidate->name,
                'votes' => $candidate->vote_count
            );
        }
        
        // Trier par nombre de votes décroissant
        usort($chart_data, function($a, $b) {
            return $b['votes'] - $a['votes'];
        });
        
        return json_encode($chart_data);
    }
} 