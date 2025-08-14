<?php
/**
 * Page de debug pour le système de vote
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

// Déclarer la variable globale $wpdb
global $wpdb;

// Vérifier si l'utilisateur est super administrateur pour accéder aux fonctions de debug
if (!current_user_can('administrator') || (is_multisite() && !is_super_admin())) {
    wp_die(__('Accès refusé. Seuls les super administrateurs peuvent accéder à cette page de debug.'));
}

$database = new VotingSystem_Database();

// Actions de debug
if (isset($_POST['action']) && wp_verify_nonce($_POST['_wpnonce'], 'voting_debug_action')) {
    $action = sanitize_text_field($_POST['action']);
    switch ($action) {
        case 'create_tables':
            $database->create_tables();
            echo '<div class="notice notice-success"><p>Tables recréées avec succès.</p></div>';
            break;
            
        case 'test_category_creation':
            // Générer un slug unique avec timestamp
            $timestamp = time();
            $test_data = array(
                'name' => 'Test Catégorie ' . $timestamp,
                'slug' => 'test-categorie-' . $timestamp,
                'description' => 'Description de test créée le ' . date('d/m/Y H:i:s'),
                'image' => '',
                'start_date' => date('Y-m-d H:i:s'),
                'end_date' => date('Y-m-d H:i:s', strtotime('+7 days')),
                'status' => 'active',
                'max_votes_per_user' => 1
            );
            
            $result = $database->create_category($test_data);
            if ($result) {
                echo '<div class="notice notice-success"><p>Catégorie de test créée avec l\'ID: ' . $result . ' et le slug: ' . $test_data['slug'] . '</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>Erreur lors de la création de la catégorie: ' . $wpdb->last_error . '</p></div>';
            }
            break;
            
        case 'cleanup_test_data':
            // Supprimer toutes les catégories de test
            $deleted = $wpdb->query($wpdb->prepare(
                "DELETE FROM {$wpdb->prefix}vote_categories WHERE name LIKE %s",
                'Test Catégorie%'
            ));
            if ($deleted !== false) {
                echo '<div class="notice notice-success"><p>' . intval($deleted) . ' catégorie(s) de test supprimée(s).</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>Erreur lors de la suppression des catégories de test.</p></div>';
            }
            break;
            
        case 'reset_all_data':
            // Vérification supplémentaire pour cette action destructive
            if (!isset($_POST['confirm_reset']) || $_POST['confirm_reset'] !== 'yes') {
                echo '<div class="notice notice-error"><p>Confirmation requise pour cette action destructive.</p></div>';
                break;
            }
            
            // Supprimer toutes les données (ATTENTION: destructif)
            $votes_result = $wpdb->query("TRUNCATE TABLE {$wpdb->prefix}vote_votes");
            $candidates_result = $wpdb->query("TRUNCATE TABLE {$wpdb->prefix}vote_candidates");
            $categories_result = $wpdb->query("TRUNCATE TABLE {$wpdb->prefix}vote_categories");
            
            if ($votes_result !== false && $candidates_result !== false && $categories_result !== false) {
                echo '<div class="notice notice-warning"><p>Toutes les données ont été supprimées (votes, candidats, catégories).</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>Erreur lors de la suppression des données.</p></div>';
            }
            break;
            
        case 'test_frontend_shortcode':
            // Tester le shortcode frontend
            $shortcode_output = do_shortcode('[voting_system]');
            echo '<div class="notice notice-info">';
            echo '<h4>Test du shortcode [voting_system]</h4>';
            echo '<div style="border: 1px solid #ccc; padding: 10px; background: #f9f9f9;">';
            echo $shortcode_output;
            echo '</div>';
            echo '</div>';
            break;
            
        case 'create_sample_data':
            // Créer des données d'exemple complètes
            $timestamp = time();
            
            // Créer une catégorie de test
            $category_data = array(
                'name' => 'Test Awards ' . $timestamp,
                'slug' => 'test-awards-' . $timestamp,
                'description' => 'Catégorie de test créée automatiquement',
                'image' => '',
                'start_date' => date('Y-m-d H:i:s'),
                'end_date' => date('Y-m-d H:i:s', strtotime('+30 days')),
                'status' => 'active',
                'max_votes_per_user' => 1,
                'display_order' => 0
            );
            
            $category_id = $database->create_category($category_data);
            
            if ($category_id) {
                // Créer quelques candidats de test
                $candidates = array(
                    array(
                        'name' => 'Candidat Alpha',
                        'photo' => 'https://via.placeholder.com/400x400/FF6B6B/FFFFFF?text=Alpha',
                        'biography' => 'Biographie du candidat Alpha - Un candidat exceptionnel avec une grande expérience.',
                        'category_id' => $category_id,
                        'status' => 'active',
                        'display_order' => 1
                    ),
                    array(
                        'name' => 'Candidat Beta',
                        'photo' => 'https://via.placeholder.com/400x400/4ECDC4/FFFFFF?text=Beta',
                        'biography' => 'Biographie du candidat Beta - Un talent émergent avec beaucoup de potentiel.',
                        'category_id' => $category_id,
                        'status' => 'active',
                        'display_order' => 2
                    ),
                    array(
                        'name' => 'Candidat Gamma',
                        'photo' => 'https://via.placeholder.com/400x400/45B7D1/FFFFFF?text=Gamma',
                        'biography' => 'Biographie du candidat Gamma - Une personnalité créative et innovante.',
                        'category_id' => $category_id,
                        'status' => 'active',
                        'display_order' => 3
                    )
                );
                
                $created_candidates = 0;
                foreach ($candidates as $candidate_data) {
                    if ($database->create_candidate($candidate_data)) {
                        $created_candidates++;
                    }
                }
                
                echo '<div class="notice notice-success">';
                echo '<p>Données d\'exemple créées avec succès !</p>';
                echo '<ul>';
                echo '<li>Catégorie: ' . esc_html($category_data['name']) . ' (ID: ' . $category_id . ')</li>';
                echo '<li>Candidats: ' . $created_candidates . ' créés</li>';
                echo '</ul>';
                echo '</div>';
            } else {
                echo '<div class="notice notice-error"><p>Erreur lors de la création de la catégorie: ' . $wpdb->last_error . '</p></div>';
            }
            break;
            
        case 'create_multiple_candidates':
            // Créer 12 candidats et les répartir dans les catégories existantes
            $existing_categories = $database->get_categories();
            
            if (empty($existing_categories)) {
                echo '<div class="notice notice-error"><p>Aucune catégorie trouvée. Créez d\'abord des catégories ou des données d\'exemple.</p></div>';
                break;
            }
            
            // Liste de 12 candidats variés
            $candidates_data = array(
                array('name' => 'Emma Rodriguez', 'color' => 'FF6B6B', 'bio' => 'Photographe spécialisée dans les portraits avec 8 ans d\'expérience professionnelle.'),
                array('name' => 'Lucas Chen', 'color' => '4ECDC4', 'bio' => 'Artiste numérique innovant, créateur de contenus visuels pour les réseaux sociaux.'),
                array('name' => 'Sophie Martin', 'color' => '45B7D1', 'bio' => 'Designer graphique freelance passionnée par l\'identité visuelle des marques.'),
                array('name' => 'Alexandre Dubois', 'color' => '96CEB4', 'bio' => 'Photographe animalier reconnu, lauréat de plusieurs concours internationaux.'),
                array('name' => 'Léa Thompson', 'color' => 'FECA57', 'bio' => 'Illustratrice et auteure de bandes dessinées, spécialiste de l\'art jeunesse.'),
                array('name' => 'Théo Moreau', 'color' => 'FF9FF3', 'bio' => 'Vidéaste créatif, réalisateur de documentaires sur l\'environnement.'),
                array('name' => 'Camille Laurent', 'color' => '54A0FF', 'bio' => 'Architecte d\'intérieur avec une approche durable et éco-responsable.'),
                array('name' => 'Maxime Garcia', 'color' => '5F27CD', 'bio' => 'Développeur frontend créatif, expert en interfaces utilisateur interactives.'),
                array('name' => 'Clara Bonneau', 'color' => 'FF6348', 'bio' => 'Cuisinière gastronomique, cheffe dans un restaurant étoilé parisien.'),
                array('name' => 'Hugo Lefevre', 'color' => '2ED573', 'bio' => 'Musicien compositeur, créateur de musiques de films et jeux vidéo.'),
                array('name' => 'Marine Petit', 'color' => 'FFA502', 'bio' => 'Écrivaine et journaliste culturelle, spécialiste de l\'art contemporain.'),
                array('name' => 'Nathan Bernard', 'color' => '3742FA', 'bio' => 'Entrepreneur dans la tech, fondateur de plusieurs startups innovantes.')
            );
            
            $created_count = 0;
            $category_index = 0;
            $category_count = count($existing_categories);
            
            foreach ($candidates_data as $index => $candidate_info) {
                // Répartir les candidats équitablement dans les catégories
                $current_category = $existing_categories[$category_index % $category_count];
                
                $candidate_data = array(
                    'name' => $candidate_info['name'],
                    'photo' => 'https://via.placeholder.com/400x400/' . $candidate_info['color'] . '/FFFFFF?text=' . urlencode(substr($candidate_info['name'], 0, 1)),
                    'biography' => $candidate_info['bio'],
                    'category_id' => $current_category->id,
                    'status' => 'active',
                    'display_order' => $index + 1
                );
                
                if ($database->create_candidate($candidate_data)) {
                    $created_count++;
                }
                
                $category_index++;
            }
            
            echo '<div class="notice notice-success">';
            echo '<p><strong>' . $created_count . ' candidats créés avec succès !</strong></p>';
            echo '<h4>Répartition par catégorie:</h4>';
            echo '<ul>';
            
            // Afficher la répartition
            foreach ($existing_categories as $category) {
                $count = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->prefix}vote_candidates WHERE category_id = %d",
                    intval($category->id)
                ));
                echo '<li><strong>' . esc_html($category->name) . ':</strong> ' . $count . ' candidat(s)</li>';
            }
            echo '</ul>';
            echo '</div>';
            break;
            
        case 'create_multiple_categories':
            // Créer plusieurs catégories thématiques
            $timestamp = time();
            $categories_data = array(
                array(
                    'name' => 'Photographie Portrait',
                    'slug' => 'photographie-portrait-' . $timestamp,
                    'description' => 'Prix de la meilleure photographie de portrait - amateur et professionnel',
                    'start_date' => date('Y-m-d H:i:s'),
                    'end_date' => date('Y-m-d H:i:s', strtotime('+30 days')),
                    'display_order' => 1
                ),
                array(
                    'name' => 'Art Numérique',
                    'slug' => 'art-numerique-' . $timestamp,
                    'description' => 'Concours d\'art numérique et de design graphique créatif',
                    'start_date' => date('Y-m-d H:i:s'),
                    'end_date' => date('Y-m-d H:i:s', strtotime('+30 days')),
                    'display_order' => 2
                ),
                array(
                    'name' => 'Innovation Culinaire',
                    'slug' => 'innovation-culinaire-' . $timestamp,
                    'description' => 'Prix de l\'innovation en cuisine et gastronomie moderne',
                    'start_date' => date('Y-m-d H:i:s'),
                    'end_date' => date('Y-m-d H:i:s', strtotime('+30 days')),
                    'display_order' => 3
                ),
                array(
                    'name' => 'Entrepreneuriat Tech',
                    'slug' => 'entrepreneuriat-tech-' . $timestamp,
                    'description' => 'Reconnaissance des entrepreneurs innovants dans la technologie',
                    'start_date' => date('Y-m-d H:i:s'),
                    'end_date' => date('Y-m-d H:i:s', strtotime('+30 days')),
                    'display_order' => 4
                )
            );
            
            $created_categories = 0;
            foreach ($categories_data as $category_info) {
                $category_data = array(
                    'name' => $category_info['name'],
                    'slug' => $category_info['slug'],
                    'description' => $category_info['description'],
                    'image' => '',
                    'start_date' => $category_info['start_date'],
                    'end_date' => $category_info['end_date'],
                    'status' => 'active',
                    'max_votes_per_user' => 1,
                    'display_order' => $category_info['display_order']
                );
                
                if ($database->create_category($category_data)) {
                    $created_categories++;
                }
            }
            
            echo '<div class="notice notice-success">';
            echo '<p><strong>' . $created_categories . ' catégories thématiques créées !</strong></p>';
            echo '<ul>';
            foreach ($categories_data as $cat) {
                echo '<li>' . esc_html($cat['name']) . '</li>';
            }
            echo '</ul>';
            echo '<p><em>Vous pouvez maintenant créer des candidats qui seront répartis dans ces catégories.</em></p>';
            echo '</div>';
            break;
    }
}

// Vérifier l'existence des tables
$tables_status = array(
    'Categories' => $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}vote_categories'"),
    'Candidates' => $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}vote_candidates'"),
    'Votes' => $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}vote_votes'")
);

// Obtenir les catégories existantes
$categories = $database->get_categories();
?>

<div class="wrap">
    <h1>Debug - Système de Vote</h1>
    
    <!-- Status des tables -->
    <div class="card">
        <h2>État des tables de base de données</h2>
        <table class="widefat">
            <thead>
                <tr>
                    <th>Table</th>
                    <th>Statut</th>
                    <th>Nom complet</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tables_status as $table_name => $exists): ?>
                    <tr>
                        <td><?php echo $table_name; ?></td>
                        <td>
                            <?php if ($exists): ?>
                                <span style="color: green;">✓ Existe</span>
                            <?php else: ?>
                                <span style="color: red;">✗ N'existe pas</span>
                            <?php endif; ?>
                        </td>
                        <td><code><?php echo $exists ?: 'N/A'; ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Actions de debug -->
    <div class="card">
        <h2>Actions de debug</h2>
        
        <h3>🔧 Maintenance de base de données</h3>
        <form method="post" style="margin-bottom: 20px;">
            <input type="hidden" name="action" value="create_tables">
            <input type="submit" class="button button-primary" value="Recréer les tables">
            <p class="description">Force la recréation de toutes les tables de la base de données.</p>
        </form>
        
        <h3>📋 Création de données de test</h3>
        <div style="background: #f0f8ff; padding: 15px; border-radius: 4px; margin-bottom: 20px; border-left: 4px solid #2271b1;">
            <h4 style="margin-top: 0;">🚀 Pour un test complet, suivez cet ordre :</h4>
            <ol style="margin: 10px 0;">
                <li><strong>Créer 4 catégories thématiques</strong> (pour avoir plusieurs catégories)</li>
                <li><strong>Créer 12 candidats variés</strong> (répartis automatiquement dans les catégories)</li>
                <li><strong>Tester le shortcode frontend</strong> (pour voir le résultat final)</li>
            </ol>
        </div>
        
        <form method="post" style="margin-bottom: 20px;">
            <input type="hidden" name="action" value="test_category_creation">
            <input type="submit" class="button button-secondary" value="Tester la création d'une catégorie">
            <p class="description">Teste la création d'une catégorie directement via la classe Database.</p>
        </form>
        
        <form method="post" style="margin-bottom: 20px;">
            <input type="hidden" name="action" value="cleanup_test_data">
            <input type="submit" class="button" value="Nettoyer les données de test" 
                   onclick="return confirm('Supprimer toutes les catégories de test ?')">
            <p class="description">Supprime toutes les catégories dont le nom commence par "Test Catégorie".</p>
        </form>
        
        <form method="post" style="margin-bottom: 20px;">
            <?php wp_nonce_field('voting_debug_action'); ?>
            <input type="hidden" name="action" value="create_sample_data">
            <input type="submit" class="button button-secondary" value="Créer des données d'exemple">
            <p class="description">Crée une catégorie et 3 candidats de test pour tester le système complet.</p>
        </form>
        
        <form method="post" style="margin-bottom: 20px;">
            <?php wp_nonce_field('voting_debug_action'); ?>
            <input type="hidden" name="action" value="create_multiple_categories">
            <input type="submit" class="button" value="Créer 4 catégories thématiques" 
                   style="background: #2271b1; border-color: #2271b1; color: white;">
            <p class="description">Crée 4 catégories avec des thèmes différents (Photographie, Art Numérique, Culinaire, Tech).</p>
        </form>
        
        <form method="post" style="margin-bottom: 20px;">
            <?php wp_nonce_field('voting_debug_action'); ?>
            <input type="hidden" name="action" value="create_multiple_candidates">
            <input type="submit" class="button" value="Créer 12 candidats variés" 
                   style="background: #00a32a; border-color: #00a32a; color: white;">
            <p class="description">Crée 12 candidats avec des profils différents et les répartit équitablement dans les catégories existantes.</p>
        </form>
        
        <h3>🧪 Test du système</h3>
        <form method="post" style="margin-bottom: 20px;">
            <?php wp_nonce_field('voting_debug_action'); ?>
            <input type="hidden" name="action" value="test_frontend_shortcode">
            <input type="submit" class="button" value="Tester le shortcode frontend">
            <p class="description">Teste l'affichage du shortcode [voting_system] avec les données actuelles.</p>
        </form>
        
        <h3>🧹 Nettoyage des données</h3>
        
        <form method="post" style="margin-bottom: 20px;">
            <?php wp_nonce_field('voting_debug_action'); ?>
            <input type="hidden" name="action" value="cleanup_test_data">
            <input type="submit" class="button" value="Nettoyer les données de test" 
                   onclick="return confirm('Supprimer toutes les catégories de test ?')">
            <p class="description">Supprime toutes les catégories dont le nom commence par "Test Catégorie".</p>
        </form>
        
        <form method="post" style="margin-bottom: 20px;">
            <?php wp_nonce_field('voting_debug_action'); ?>
            <input type="hidden" name="action" value="reset_all_data">
            <label><input type="checkbox" name="confirm_reset" value="yes" required> Je confirme vouloir supprimer TOUTES les données</label><br><br>
            <input type="submit" class="button button-secondary" value="RESET COMPLET" 
                   style="background: #dc3232; border-color: #dc3232; color: white;"
                   onclick="return confirm('ATTENTION: Cette action supprimera TOUTES les données (catégories, candidats, votes). Êtes-vous sûr ?')">
            <p class="description" style="color: #dc3232;"><strong>ATTENTION:</strong> Supprime toutes les données du système de vote. Action irréversible !</p>
        </form>
    </div>
    
    <!-- Catégories existantes -->
    <div class="card">
        <h2>Catégories existantes (<?php echo count($categories); ?>)</h2>
        
        <?php if (empty($categories)): ?>
            <p><em>Aucune catégorie trouvée.</em></p>
            
            <?php if (current_user_can('administrator')): ?>
            <!-- Test direct de la requête -->
            <h4>Test direct de la requête SQL:</h4>
            <?php
            $test_query = "SELECT * FROM {$wpdb->prefix}vote_categories ORDER BY display_order ASC, name ASC";
            $direct_results = $wpdb->get_results($test_query);
            echo '<p><strong>Requête:</strong> <code>' . esc_html($test_query) . '</code></p>';
            if ($wpdb->last_error) {
                echo '<p style="color: red;"><strong>Erreur SQL:</strong> ' . esc_html($wpdb->last_error) . '</p>';
            }
            echo '<p><strong>Résultats trouvés:</strong> ' . intval(count($direct_results)) . '</p>';
            if (!empty($direct_results)) {
                echo '<pre>' . esc_html(print_r($direct_results, true)) . '</pre>';
            }
            ?>
            <?php endif; ?>
        <?php else: ?>
            <table class="widefat">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Statut</th>
                        <th>Ordre</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo $category->id; ?></td>
                            <td><?php echo esc_html($category->name); ?></td>
                            <td><code><?php echo esc_html($category->slug); ?></code></td>
                            <td>
                                <span style="color: <?php echo $category->status === 'active' ? 'green' : 'red'; ?>;">
                                    <?php echo $category->status; ?>
                                </span>
                            </td>
                            <td><?php echo isset($category->display_order) ? $category->display_order : 'N/A'; ?></td>
                            <td><?php echo $category->created_at; ?></td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=voting-categories&action=edit&id=' . $category->id); ?>" class="button button-small">Modifier</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- Test de liaison avec candidats -->
            <h4>Test de liaison avec candidats:</h4>
            <?php foreach ($categories as $category): ?>
                <?php
                $candidates_count = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->prefix}vote_candidates WHERE category_id = %d",
                    intval($category->id)
                ));
                ?>
                <p><strong><?php echo esc_html($category->name); ?> (ID: <?php echo $category->id; ?>):</strong> 
                <?php echo $candidates_count; ?> candidat(s)</p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Informations système -->
    <div class="card">
        <h2>Informations système</h2>
        <table class="form-table">
            <tr>
                <th scope="row">Version WordPress</th>
                <td><?php echo get_bloginfo('version'); ?></td>
            </tr>
            <tr>
                <th scope="row">Version PHP</th>
                <td><?php echo PHP_VERSION; ?></td>
            </tr>
            <tr>
                <th scope="row">Préfixe de table</th>
                <td><code><?php echo $wpdb->prefix; ?></code></td>
            </tr>
            <tr>
                <th scope="row">Charset/Collate</th>
                <td><code><?php echo $wpdb->get_charset_collate(); ?></code></td>
            </tr>
            <tr>
                <th scope="row">Dernière erreur MySQL</th>
                <td>
                    <?php if ($wpdb->last_error && current_user_can('administrator')): ?>
                        <code style="color: red;"><?php echo esc_html($wpdb->last_error); ?></code>
                    <?php else: ?>
                        <span style="color: green;">Aucune erreur</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th scope="row">Scripts WordPress Media</th>
                <td>
                    <?php if (wp_script_is('media-editor', 'enqueued')): ?>
                        <span style="color: green;">✓ Scripts Media chargés</span>
                    <?php else: ?>
                        <span style="color: red;">✗ Scripts Media NON chargés</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th scope="row">Hook courant</th>
                <td><code><?php echo esc_html($GLOBALS['hook_suffix'] ?? 'Non défini'); ?></code></td>
            </tr>
        </table>
    </div>
    
    <!-- Logs d'erreur -->
    <div class="card">
        <h2>Logs d'erreur récents</h2>
        <?php
        $error_log = ini_get('error_log');
        if ($error_log && file_exists($error_log)) {
            $logs = file_get_contents($error_log);
            $voting_logs = array_filter(explode("\n", $logs), function($line) {
                return strpos($line, 'Voting System') !== false || strpos($line, 'voting-system') !== false;
            });
            
            if (!empty($voting_logs)) {
                echo '<pre style="background: #f0f0f0; padding: 10px; border-radius: 4px; max-height: 200px; overflow-y: auto;">';
                echo esc_html(implode("\n", array_slice($voting_logs, -10)));
                echo '</pre>';
            } else {
                echo '<p><em>Aucun log spécifique au système de vote trouvé.</em></p>';
            }
        } else {
            echo '<p><em>Fichier de log non accessible.</em></p>';
        }
        ?>
    </div>
</div>

<style>
.card {
    background: #fff;
    border: 1px solid #c3c4c7;
    border-radius: 4px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 1px 1px rgba(0,0,0,.04);
}

.card h2 {
    margin-top: 0;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 10px;
}

.widefat th,
.widefat td {
    padding: 8px 10px;
}
</style>