<?php
/**
 * Page d'administration ADPN 2025
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

// Vérifier les permissions
if (!current_user_can('manage_options')) {
    wp_die(__('Vous n\'avez pas les permissions nécessaires pour accéder à cette page.'));
}

// Instancer ADPN
require_once VOTING_SYSTEM_PLUGIN_PATH . 'includes/class-voting-adpn.php';
$adpn = new VotingSystem_ADPN();
$database = new VotingSystem_Database();

// Actions
if (isset($_POST['action']) && wp_verify_nonce($_POST['_wpnonce'], 'adpn_admin_action')) {
    $action = sanitize_text_field($_POST['action']);
    
    switch ($action) {
        case 'install_adpn':
            if (!VotingSystem_ADPN::is_adpn_installed()) {
                $installed_categories = $adpn->install_adpn_categories();
                if (!empty($installed_categories)) {
                    echo '<div class="notice notice-success"><p><strong>ADPN 2025 installé avec succès !</strong><br>';
                    echo count($installed_categories) . ' catégories créées.</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>Erreur lors de l\'installation ADPN.</p></div>';
                }
            }
            break;
            
        case 'uninstall_adpn':
            // Logique de désinstallation (optionnelle)
            echo '<div class="notice notice-info"><p>Désinstallation ADPN (fonctionnalité à développer si nécessaire).</p></div>';
            break;
    }
}

// Obtenir les statistiques ADPN
$adpn_stats = $adpn->get_adpn_stats();
$is_adpn_installed = VotingSystem_ADPN::is_adpn_installed();
?>

<div class="wrap">
    <h1>🏆 Awards du Digital et de la Presse Numérique 2025</h1>
    
    <div class="adpn-admin-container">
        <!-- Header ADPN -->
        <div class="adpn-admin-header">
            <div class="adpn-logo">
                <h2>ADPN 2025</h2>
                <p class="adpn-theme">« Civilisation numérique : bâtir une Afrique souveraine, innovante et solidaire »</p>
            </div>
            <div class="adpn-status">
                <?php if ($is_adpn_installed): ?>
                    <span class="adpn-status-badge installed">✅ Installé</span>
                <?php else: ?>
                    <span class="adpn-status-badge not-installed">❌ Non installé</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistiques ADPN -->
        <?php if ($is_adpn_installed): ?>
        <div class="adpn-stats-grid">
            <div class="adpn-stat-card">
                <div class="stat-number"><?php echo $adpn_stats['total_categories']; ?></div>
                <div class="stat-label">Catégories ADPN</div>
            </div>
            <div class="adpn-stat-card">
                <div class="stat-number"><?php echo $adpn_stats['total_candidates']; ?></div>
                <div class="stat-label">Candidats</div>
            </div>
            <div class="adpn-stat-card">
                <div class="stat-number"><?php echo $adpn_stats['total_votes']; ?></div>
                <div class="stat-label">Votes Total</div>
            </div>
            <div class="adpn-stat-card">
                <div class="stat-number">
                    <?php echo $adpn_stats['installation_date'] ? date('d/m/Y', strtotime($adpn_stats['installation_date'])) : 'N/A'; ?>
                </div>
                <div class="stat-label">Date d'installation</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions d'installation -->
        <div class="adpn-actions-section">
            <h3>Actions ADPN</h3>
            
            <?php if (!$is_adpn_installed): ?>
            <div class="adpn-install-section">
                <h4>Installation des Awards ADPN 2025</h4>
                <p>Cette action va créer automatiquement toutes les catégories des Awards ADPN 2025 :</p>
                
                <div class="adpn-categories-preview">
                    <h5>Catégories qui seront créées :</h5>
                    <div class="categories-list">
                        <div class="category-group">
                            <strong>📰 PRESSE NUMÉRIQUE & INFORMATION WEB (11 prix)</strong>
                            <ul>
                                <li>Prix Médias (9 prix) : Meilleur Média Numérique, Journaliste Digital, etc.</li>
                                <li>Prix Contenu Digital (3 prix) : Créateur de Contenu, Podcast, Influenceur</li>
                            </ul>
                        </div>
                        <div class="category-group">
                            <strong>💻 DIGITAL (15 prix)</strong>
                            <ul>
                                <li>Innovation et Transformation Numérique (3 prix)</li>
                                <li>Intelligence Artificielle et Cybersécurité (5 prix)</li>
                                <li>Engagement et Impact Social (4 prix)</li>
                                <li>Jeunes et Éducation Numérique (3 prix)</li>
                            </ul>
                        </div>
                    </div>
                    <p><strong>Total : 27 catégories</strong></p>
                </div>
                
                <form method="post">
                    <?php wp_nonce_field('adpn_admin_action'); ?>
                    <input type="hidden" name="action" value="install_adpn">
                    <input type="submit" class="button button-primary button-large" 
                           value="🚀 Installer ADPN 2025" 
                           onclick="return confirm('Êtes-vous sûr de vouloir installer toutes les catégories ADPN 2025 ?')">
                </form>
            </div>
            <?php else: ?>
            <div class="adpn-manage-section">
                <h4>Gestion ADPN</h4>
                <div class="adpn-management-grid">
                    <a href="<?php echo admin_url('admin.php?page=voting-categories'); ?>" class="button button-secondary">
                        📝 Gérer les Catégories
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=voting-candidates'); ?>" class="button button-secondary">
                        👥 Gérer les Candidats
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=voting-results'); ?>" class="button button-secondary">
                        📊 Voir les Résultats
                    </a>
                    <a href="<?php echo get_permalink(get_page_by_path('awards-adpn-2025')); ?>" class="button button-secondary" target="_blank">
                        🌐 Voir la Page ADPN
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Informations sur ADPN -->
        <div class="adpn-info-section">
            <h3>À propos des Awards ADPN 2025</h3>
            <div class="adpn-info-content">
                <p><strong>Les Awards du Digital et de la Presse Numérique (ADPN)</strong> constituent une initiative panafricaine de célébration, de valorisation et de professionnalisation des acteurs du numérique, de l'information en ligne et de l'innovation technologique sur le continent.</p>
                
                <p>Lancés en 2020 à l'initiative de la <strong>Plate-forme de la Presse Numérique de Côte d'Ivoire (PNCI)</strong>, les ADPN s'imposent aujourd'hui comme le rendez-vous incontournable de l'écosystème digital ivoirien et africain francophone.</p>
                
                <p><strong>Édition 2025 :</strong> « Civilisation numérique : bâtir une Afrique souveraine, innovante et solidaire »</p>
                
                <div class="adpn-features">
                    <h4>Fonctionnalités du plugin :</h4>
                    <ul>
                        <li>✅ <strong>Installation automatique</strong> des 27 catégories ADPN</li>
                        <li>✅ <strong>Shortcode dédié</strong> : <code>[adpn_awards]</code></li>
                        <li>✅ <strong>Design spécifique</strong> aux couleurs ADPN</li>
                        <li>✅ <strong>Gestion des votes</strong> par catégorie</li>
                        <li>✅ <strong>Statistiques avancées</strong> et export des résultats</li>
                        <li>✅ <strong>Prix spéciaux nominatifs</strong> (Bruno Nabagné Koné, Sandrine Roland)</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Shortcodes disponibles -->
        <?php if ($is_adpn_installed): ?>
        <div class="adpn-shortcodes-section">
            <h3>Shortcodes ADPN disponibles</h3>
            <div class="shortcode-examples">
                <div class="shortcode-item">
                    <code>[adpn_awards]</code>
                    <span>Affiche toutes les catégories ADPN</span>
                </div>
                <div class="shortcode-item">
                    <code>[adpn_awards type="presse"]</code>
                    <span>Catégories Presse uniquement</span>
                </div>
                <div class="shortcode-item">
                    <code>[adpn_awards type="digital"]</code>
                    <span>Catégories Digital uniquement</span>
                </div>
                <div class="shortcode-item">
                    <code>[adpn_awards type="ia_cyber"]</code>
                    <span>Catégories IA & Cybersécurité</span>
                </div>
                <div class="shortcode-item">
                    <code>[adpn_awards columns="2"]</code>
                    <span>Affichage sur 2 colonnes</span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.adpn-admin-container {
    max-width: 1200px;
    margin: 0 auto;
}

.adpn-admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #ff6b35 0%, #004643 100%);
    color: white;
    padding: 2rem;
    border-radius: 10px;
    margin-bottom: 2rem;
}

.adpn-logo h2 {
    margin: 0;
    font-size: 2rem;
    font-weight: bold;
}

.adpn-theme {
    font-style: italic;
    opacity: 0.9;
    margin: 0.5rem 0 0 0;
}

.adpn-status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: bold;
}

.adpn-status-badge.installed {
    background: rgba(255,255,255,0.2);
    color: white;
}

.adpn-status-badge.not-installed {
    background: rgba(255,255,255,0.2);
    color: white;
}

.adpn-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.adpn-stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    border-top: 4px solid #ff6b35;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: #004643;
}

.stat-label {
    color: #666;
    margin-top: 0.5rem;
}

.adpn-actions-section,
.adpn-info-section,
.adpn-shortcodes-section {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.adpn-categories-preview {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    margin: 1rem 0;
}

.categories-list {
    margin: 1rem 0;
}

.category-group {
    margin-bottom: 1rem;
}

.category-group ul {
    margin-left: 1rem;
}

.adpn-management-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.adpn-features ul {
    list-style: none;
    padding: 0;
}

.adpn-features li {
    margin: 0.5rem 0;
    padding-left: 1rem;
}

.shortcode-examples {
    display: grid;
    gap: 1rem;
}

.shortcode-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 5px;
}

.shortcode-item code {
    background: #004643;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
}

@media (max-width: 768px) {
    .adpn-admin-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .adpn-management-grid {
        grid-template-columns: 1fr;
    }
}
</style>