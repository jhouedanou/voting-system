<?php
/**
 * Vue du tableau de bord d'administration
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap voting-dashboard">
    <h1><?php _e('Tableau de bord - Système de Vote', 'voting-system'); ?></h1>
    
    <!-- Statistiques générales -->
    <div class="postbox-container" style="width: 100%;">
        <div class="meta-box-sortables">
            <div class="postbox">
                <h2 class="hndle"><span><?php _e('Statistiques générales', 'voting-system'); ?></span></h2>
                <div class="inside">
                    <table class="wp-list-table widefat fixed striped">
                        <tbody>
                            <tr>
                                <td>
                                    <span class="dashicons dashicons-category" style="color: #82878c;"></span>
                                    <strong><?php _e('Catégories', 'voting-system'); ?></strong>
                                </td>
                                <td><span class="count"><?php echo count($stats); ?></span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="dashicons dashicons-groups" style="color: #82878c;"></span>
                                    <strong><?php _e('Candidats', 'voting-system'); ?></strong>
                                </td>
                                <td><span class="count"><?php echo array_sum(array_column($stats, 'total_candidates')); ?></span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="dashicons dashicons-chart-bar" style="color: #82878c;"></span>
                                    <strong><?php _e('Votes totaux', 'voting-system'); ?></strong>
                                </td>
                                <td><span class="count"><?php echo array_sum(array_column($stats, 'total_votes')); ?></span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="dashicons dashicons-admin-users" style="color: #82878c;"></span>
                                    <strong><?php _e('Votants uniques', 'voting-system'); ?></strong>
                                </td>
                                <td><span class="count"><?php echo array_sum(array_column($stats, 'total_voters')); ?></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
        
    <!-- Actions rapides -->
    <div class="postbox-container" style="width: 100%;">
        <div class="meta-box-sortables">
            <div class="postbox">
                <h2 class="hndle"><span><?php _e('Actions rapides', 'voting-system'); ?></span></h2>
                <div class="inside">
                    <p>
                        <a href="<?php echo admin_url('admin.php?page=voting-categories&action=add'); ?>" class="button button-primary">
                            <span class="dashicons dashicons-plus"></span>
                            <?php _e('Ajouter une catégorie', 'voting-system'); ?>
                        </a>
                        
                        <a href="<?php echo admin_url('admin.php?page=voting-candidates&action=add'); ?>" class="button button-secondary">
                            <span class="dashicons dashicons-admin-users"></span>
                            <?php _e('Ajouter un candidat', 'voting-system'); ?>
                        </a>
                        
                        <a href="<?php echo admin_url('admin.php?page=voting-results'); ?>" class="button button-secondary">
                            <span class="dashicons dashicons-chart-bar"></span>
                            <?php _e('Voir les résultats', 'voting-system'); ?>
                        </a>
                        
                        <a href="<?php echo admin_url('admin.php?page=voting-settings'); ?>" class="button button-secondary">
                            <span class="dashicons dashicons-admin-settings"></span>
                            <?php _e('Paramètres', 'voting-system'); ?>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
        
    <!-- Statistiques par catégorie -->
    <div class="postbox-container" style="width: 100%;">
        <div class="meta-box-sortables">
            <div class="postbox">
                <h2 class="hndle"><span><?php _e('Statistiques par catégorie', 'voting-system'); ?></span></h2>
                <div class="inside">
                    <?php if (empty($stats)): ?>
                        <p><?php _e('Aucune catégorie trouvée.', 'voting-system'); ?></p>
                    <?php else: ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php _e('Catégorie', 'voting-system'); ?></th>
                                    <th><?php _e('Candidats', 'voting-system'); ?></th>
                                    <th><?php _e('Votes', 'voting-system'); ?></th>
                                    <th><?php _e('Votants', 'voting-system'); ?></th>
                                    <th><?php _e('Actions', 'voting-system'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats as $stat): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo esc_html($stat->category_name); ?></strong>
                                        </td>
                                        <td><?php echo $stat->total_candidates; ?></td>
                                        <td><?php echo $stat->total_votes; ?></td>
                                        <td><?php echo $stat->total_voters; ?></td>
                                        <td>
                                            <a href="<?php echo admin_url('admin.php?page=voting-results&category=' . $stat->category_id); ?>" class="button button-small">
                                                <?php _e('Résultats', 'voting-system'); ?>
                                            </a>
                                            <a href="<?php echo admin_url('admin.php?page=voting-candidates&category=' . $stat->category_id); ?>" class="button button-small">
                                                <?php _e('Candidats', 'voting-system'); ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
        
    <!-- Votes récents -->
    <div class="postbox-container" style="width: 100%;">
        <div class="meta-box-sortables">
            <div class="postbox">
                <h2 class="hndle"><span><?php _e('Votes récents', 'voting-system'); ?></span></h2>
                <div class="inside">
                    <?php if (empty($recent_votes)): ?>
                        <p><?php _e('Aucun vote récent.', 'voting-system'); ?></p>
                    <?php else: ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php _e('Utilisateur', 'voting-system'); ?></th>
                                    <th><?php _e('Candidat', 'voting-system'); ?></th>
                                    <th><?php _e('Catégorie', 'voting-system'); ?></th>
                                    <th><?php _e('Date', 'voting-system'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_votes as $vote): ?>
                                    <tr>
                                        <td><?php echo esc_html($vote->user_name); ?></td>
                                        <td><?php echo esc_html($vote->candidate_name); ?></td>
                                        <td><?php echo esc_html($vote->category_name); ?></td>
                                        <td><?php echo date_i18n('d/m/Y H:i', strtotime($vote->voted_at)); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <p class="description">
                            <a href="<?php echo admin_url('admin.php?page=voting-results'); ?>">
                                <?php _e('Voir tous les votes', 'voting-system'); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

 