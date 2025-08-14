<?php
/**
 * Classe de gestion de la base de données pour le système de vote
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

class VotingSystem_Database {
    
    private $wpdb;
    private $categories_table;
    private $candidates_table;
    private $votes_table;
    
    public function __construct() {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->categories_table = $wpdb->prefix . 'vote_categories';
        $this->candidates_table = $wpdb->prefix . 'vote_candidates';
        $this->votes_table = $wpdb->prefix . 'vote_votes';
    }
    
    /**
     * Créer les tables de la base de données
     */
    public function create_tables() {
        $charset_collate = $this->wpdb->get_charset_collate();
        
        // Table des catégories (sans contraintes de clés étrangères pour dbDelta)
        $sql_categories = "CREATE TABLE {$this->categories_table} (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            slug varchar(255) NOT NULL,
            description text,
            image varchar(255),
            start_date datetime,
            end_date datetime,
            status varchar(20) NOT NULL DEFAULT 'active',
            max_votes_per_user int(11) NOT NULL DEFAULT 1,
            display_order int(11) NOT NULL DEFAULT 0,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug)
        ) $charset_collate;";
        
        // Table des candidats
        $sql_candidates = "CREATE TABLE {$this->candidates_table} (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            photo varchar(255) NOT NULL,
            biography text,
            category_id int(11),
            gallery text,
            status varchar(20) NOT NULL DEFAULT 'active',
            display_order int(11) NOT NULL DEFAULT 0,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY category_id (category_id)
        ) $charset_collate;";
        
        // Table des votes (user_id peut être NULL pour les votes anonymes)
        $sql_votes = "CREATE TABLE {$this->votes_table} (
            id int(11) NOT NULL AUTO_INCREMENT,
            user_id int(11) NULL,
            candidate_id int(11) NOT NULL,
            category_id int(11) NOT NULL,
            ip_address varchar(45),
            user_agent text,
            voted_at timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY candidate_id (candidate_id),
            KEY category_id (category_id),
            KEY ip_address (ip_address),
            KEY user_id_category (user_id, category_id),
            KEY ip_address_category (ip_address, category_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_categories);
        dbDelta($sql_candidates);
        dbDelta($sql_votes);
        
        // Vérifier si les tables ont été créées
        $tables_created = array(
            $this->categories_table => $this->wpdb->get_var("SHOW TABLES LIKE '{$this->categories_table}'"),
            $this->candidates_table => $this->wpdb->get_var("SHOW TABLES LIKE '{$this->candidates_table}'"),
            $this->votes_table => $this->wpdb->get_var("SHOW TABLES LIKE '{$this->votes_table}'")
        );
        
        // Log des erreurs si les tables ne sont pas créées
        foreach ($tables_created as $table_name => $exists) {
            if (!$exists) {
                error_log("Voting System: Table $table_name n'a pas été créée");
            }
        }
        
        // Mettre à jour la structure pour permettre le vote anonyme
        $this->update_votes_table_for_anonymous_voting();
    }
    
    /**
     * Mettre à jour la table des votes pour permettre le vote anonyme
     */
    private function update_votes_table_for_anonymous_voting() {
        // Modifier user_id pour accepter NULL
        $this->wpdb->query("ALTER TABLE {$this->votes_table} MODIFY COLUMN user_id int(11) NULL");
        
        // Supprimer toutes les contraintes uniques problématiques
        $this->wpdb->query("ALTER TABLE {$this->votes_table} DROP INDEX IF EXISTS unique_vote");
        $this->wpdb->query("ALTER TABLE {$this->votes_table} DROP INDEX IF EXISTS unique_user_vote");
        $this->wpdb->query("ALTER TABLE {$this->votes_table} DROP INDEX IF EXISTS unique_ip_vote");
        
        // Ajouter seulement les index normaux (pas de contraintes uniques)
        $this->wpdb->query("ALTER TABLE {$this->votes_table} ADD KEY user_id_category (user_id, category_id)");
        $this->wpdb->query("ALTER TABLE {$this->votes_table} ADD KEY ip_address_category (ip_address, category_id)");
        $this->wpdb->query("ALTER TABLE {$this->votes_table} ADD KEY ip_address (ip_address)");
    }
    
    /**
     * Obtenir toutes les catégories
     */
    public function get_categories() {
        return $this->wpdb->get_results(
            "SELECT * FROM {$this->categories_table} ORDER BY display_order ASC, name ASC"
        );
    }
    
    /**
     * Obtenir une catégorie par ID
     */
    public function get_category($id) {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->categories_table} WHERE id = %d",
                $id
            )
        );
    }
    
    /**
     * Obtenir une catégorie par slug
     */
    public function get_category_by_slug($slug) {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->categories_table} WHERE slug = %s",
                $slug
            )
        );
    }
    
    /**
     * Créer une nouvelle catégorie
     */
    public function create_category($data) {
        $defaults = array(
            'name' => '',
            'slug' => '',
            'description' => '',
            'image' => '',
            'start_date' => '',
            'end_date' => '',
            'status' => 'active',
            'max_votes_per_user' => 1,
            'display_order' => 0
        );
        
        $data = wp_parse_args($data, $defaults);
        
        // Générer le slug si non fourni
        if (empty($data['slug'])) {
            $data['slug'] = sanitize_title($data['name']);
        }
        
        $result = $this->wpdb->insert(
            $this->categories_table,
            array(
                'name' => sanitize_text_field($data['name']),
                'slug' => sanitize_title($data['slug']),
                'description' => sanitize_textarea_field($data['description']),
                'image' => esc_url_raw($data['image']),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => $data['status'],
                'max_votes_per_user' => intval($data['max_votes_per_user']),
                'display_order' => intval($data['display_order'])
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d')
        );
        
        return $result ? $this->wpdb->insert_id : false;
    }
    
    /**
     * Mettre à jour une catégorie
     */
    public function update_category($id, $data) {
        return $this->wpdb->update(
            $this->categories_table,
            array(
                'name' => sanitize_text_field($data['name']),
                'slug' => sanitize_title($data['slug']),
                'description' => sanitize_textarea_field($data['description']),
                'image' => esc_url_raw($data['image']),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => $data['status'],
                'max_votes_per_user' => intval($data['max_votes_per_user']),
                'display_order' => intval($data['display_order'])
            ),
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d'),
            array('%d')
        );
    }
    
    /**
     * Supprimer une catégorie
     */
    public function delete_category($id) {
        return $this->wpdb->delete(
            $this->categories_table,
            array('id' => $id),
            array('%d')
        );
    }
    
    /**
     * Obtenir les candidats d'une catégorie
     */
    public function get_candidates_by_category($category_id) {
        return $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->candidates_table} WHERE category_id = %d AND status = 'active' ORDER BY display_order ASC, name ASC",
                $category_id
            )
        );
    }
    
    /**
     * Obtenir tous les candidats avec leurs catégories
     */
    public function get_all_candidates_with_categories() {
        return $this->wpdb->get_results(
            "SELECT c.*, cat.name as category_name 
             FROM {$this->candidates_table} c
             LEFT JOIN {$this->categories_table} cat ON c.category_id = cat.id
             ORDER BY c.display_order ASC, c.name ASC"
        );
    }
    
    /**
     * Obtenir un candidat par ID
     */
    public function get_candidate($id) {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->candidates_table} WHERE id = %d",
                $id
            )
        );
    }
    
    /**
     * Créer un nouveau candidat
     */
    public function create_candidate($data) {
        $defaults = array(
            'name' => '',
            'photo' => '',
            'biography' => '',
            'category_id' => 0,
            'gallery' => '',
            'status' => 'active',
            'display_order' => 0
        );
        
        $data = wp_parse_args($data, $defaults);
        
        $result = $this->wpdb->insert(
            $this->candidates_table,
            array(
                'name' => sanitize_text_field($data['name']),
                'photo' => esc_url_raw($data['photo']),
                'biography' => sanitize_textarea_field($data['biography']),
                'category_id' => intval($data['category_id']),
                'gallery' => $data['gallery'],
                'status' => $data['status'],
                'display_order' => intval($data['display_order'])
            ),
            array('%s', '%s', '%s', '%d', '%s', '%s', '%d')
        );
        
        return $result ? $this->wpdb->insert_id : false;
    }
    
    /**
     * Mettre à jour un candidat
     */
    public function update_candidate($id, $data) {
        return $this->wpdb->update(
            $this->candidates_table,
            array(
                'name' => sanitize_text_field($data['name']),
                'photo' => esc_url_raw($data['photo']),
                'biography' => sanitize_textarea_field($data['biography']),
                'category_id' => intval($data['category_id']),
                'gallery' => $data['gallery'],
                'status' => $data['status'],
                'display_order' => intval($data['display_order'])
            ),
            array('id' => $id),
            array('%s', '%s', '%s', '%d', '%s', '%s', '%d'),
            array('%d')
        );
    }
    
    /**
     * Supprimer un candidat
     */
    public function delete_candidate($id) {
        return $this->wpdb->delete(
            $this->candidates_table,
            array('id' => $id),
            array('%d')
        );
    }
    
    /**
     * Vérifier si un utilisateur a déjà voté dans une catégorie
     */
    public function user_has_voted($user_id, $category_id, $user_ip = null) {
        // Obtenir l'IP actuelle si non fournie
        if (!$user_ip) {
            $user_ip = $this->get_client_ip();
        }
        
        if ($user_id) {
            // Utilisateur connecté - vérifier par user_id ET par IP (double protection)
            $vote_by_user = $this->wpdb->get_row(
                $this->wpdb->prepare(
                    "SELECT * FROM {$this->votes_table} WHERE user_id = %d AND category_id = %d",
                    $user_id,
                    $category_id
                )
            );
            
            $vote_by_ip = $this->wpdb->get_row(
                $this->wpdb->prepare(
                    "SELECT * FROM {$this->votes_table} WHERE ip_address = %s AND category_id = %d",
                    $user_ip,
                    $category_id
                )
            );
            
            return !empty($vote_by_user) || !empty($vote_by_ip);
        } else {
            // Utilisateur non connecté - vérifier par IP uniquement
            $vote = $this->wpdb->get_row(
                $this->wpdb->prepare(
                    "SELECT * FROM {$this->votes_table} WHERE ip_address = %s AND category_id = %d",
                    $user_ip,
                    $category_id
                )
            );
            
            return !empty($vote);
        }
    }
    
    /**
     * Obtenir le vote d'un utilisateur dans une catégorie
     */
    public function get_user_vote($user_id, $category_id, $user_ip = null) {
        // Obtenir l'IP actuelle si non fournie
        if (!$user_ip) {
            $user_ip = $this->get_client_ip();
        }
        
        if ($user_id) {
            // Utilisateur connecté - chercher d'abord par user_id, puis par IP
            $vote = $this->wpdb->get_row(
                $this->wpdb->prepare(
                    "SELECT * FROM {$this->votes_table} WHERE user_id = %d AND category_id = %d",
                    $user_id,
                    $category_id
                )
            );
            
            // Si pas trouvé par user_id, chercher par IP
            if (!$vote) {
                $vote = $this->wpdb->get_row(
                    $this->wpdb->prepare(
                        "SELECT * FROM {$this->votes_table} WHERE ip_address = %s AND category_id = %d",
                        $user_ip,
                        $category_id
                    )
                );
            }
            
            return $vote;
        } else {
            // Utilisateur non connecté - chercher par IP
            return $this->wpdb->get_row(
                $this->wpdb->prepare(
                    "SELECT * FROM {$this->votes_table} WHERE ip_address = %s AND category_id = %d",
                    $user_ip,
                    $category_id
                )
            );
        }
    }
    
    /**
     * Enregistrer un vote
     */
    public function cast_vote($user_id, $candidate_id, $category_id, $user_ip = null) {
        // Vérifier si l'utilisateur a déjà voté dans cette catégorie
        if ($this->user_has_voted($user_id, $category_id, $user_ip)) {
            return false;
        }
        
        // Vérifier que le candidat appartient à la catégorie
        $candidate = $this->get_candidate($candidate_id);
        if (!$candidate || $candidate->category_id != $category_id) {
            return false;
        }
        
        // Préparer les données pour l'insertion
        $data = array(
            'user_id' => $user_id, // Peut être NULL pour les votes anonymes
            'candidate_id' => $candidate_id,
            'category_id' => $category_id,
            'ip_address' => $user_ip ?: $this->get_client_ip(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
        );
        
        // Formats pour wpdb (NULL sera géré automatiquement)
        $formats = array('%d', '%d', '%d', '%s', '%s');
        
        $result = $this->wpdb->insert(
            $this->votes_table,
            $data,
            $formats
        );
        
        return $result ? $this->wpdb->insert_id : false;
    }
    
    /**
     * Supprimer un vote
     */
    public function remove_vote($user_id, $category_id, $user_ip = null) {
        if ($user_id) {
            // Utilisateur connecté - supprimer par user_id
            return $this->wpdb->delete(
                $this->votes_table,
                array(
                    'user_id' => $user_id,
                    'category_id' => $category_id
                ),
                array('%d', '%d')
            );
        } else {
            // Utilisateur non connecté - supprimer par IP
            return $this->wpdb->delete(
                $this->votes_table,
                array(
                    'ip_address' => $user_ip,
                    'category_id' => $category_id,
                    'user_id' => null
                ),
                array('%s', '%d', '%d')
            );
        }
    }
    
    /**
     * Obtenir le nombre de votes pour un candidat
     */
    public function get_vote_count($candidate_id) {
        return $this->wpdb->get_var(
            $this->wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->votes_table} WHERE candidate_id = %d",
                $candidate_id
            )
        );
    }
    
    /**
     * Obtenir les candidats avec leurs votes pour une catégorie
     */
    public function get_candidates_with_votes($category_id) {
        return $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT c.*, 
                        COUNT(v.id) as vote_count,
                        (SELECT COUNT(*) FROM {$this->votes_table} WHERE category_id = %d) as total_votes
                 FROM {$this->candidates_table} c
                 LEFT JOIN {$this->votes_table} v ON c.id = v.candidate_id
                 WHERE c.category_id = %d AND c.status = 'active'
                 GROUP BY c.id
                 ORDER BY vote_count DESC, c.display_order ASC, c.name ASC",
                $category_id,
                $category_id
            )
        );
    }
    
    /**
     * Obtenir les statistiques de vote
     */
    public function get_voting_stats($category_id = null) {
        $where_clause = '';
        if ($category_id) {
            $where_clause = $this->wpdb->prepare("WHERE category_id = %d", $category_id);
        }
        
        return $this->wpdb->get_results(
            "SELECT 
                c.name as category_name,
                c.id as category_id,
                COUNT(DISTINCT v.user_id) as total_voters,
                COUNT(v.id) as total_votes,
                COUNT(DISTINCT cand.id) as total_candidates
             FROM {$this->categories_table} c
             LEFT JOIN {$this->candidates_table} cand ON c.id = cand.category_id
             LEFT JOIN {$this->votes_table} v ON c.id = v.category_id
             {$where_clause}
             GROUP BY c.id
             ORDER BY c.name ASC"
        );
    }
    
    /**
     * Obtenir l'historique des votes
     */
    public function get_vote_history($limit = 50) {
        return $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT v.*, 
                        c.name as candidate_name,
                        cat.name as category_name,
                        u.display_name as user_name
                 FROM {$this->votes_table} v
                 JOIN {$this->candidates_table} c ON v.candidate_id = c.id
                 JOIN {$this->categories_table} cat ON v.category_id = cat.id
                 JOIN {$this->wpdb->users} u ON v.user_id = u.ID
                 ORDER BY v.voted_at DESC
                 LIMIT %d",
                $limit
            )
        );
    }
    
    /**
     * Obtenir l'adresse IP du client
     */
    private function get_client_ip() {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR');
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }
    
    /**
     * Nettoyer les anciens votes (maintenance)
     */
    public function cleanup_old_votes($days = 30) {
        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        return $this->wpdb->query(
            $this->wpdb->prepare(
                "DELETE FROM {$this->votes_table} WHERE voted_at < %s",
                $date
            )
        );
    }
    
    /**
     * Exporter les résultats en CSV
     */
    public function export_results_csv($category_id = null) {
        $candidates = $this->get_candidates_with_votes($category_id);
        
        $filename = 'voting_results_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // En-têtes
        fputcsv($output, array('Position', 'Nom', 'Catégorie', 'Votes', 'Pourcentage'));
        
        // Données
        foreach ($candidates as $index => $candidate) {
            $position = $index + 1;
            $percentage = $candidate->total_votes > 0 ? round(($candidate->vote_count / $candidate->total_votes) * 100, 1) : 0;
            
            fputcsv($output, array(
                $position,
                $candidate->name,
                $candidate->category_name ?? '',
                $candidate->vote_count,
                $percentage . '%'
            ));
        }
        
        fclose($output);
        exit;
    }
} 