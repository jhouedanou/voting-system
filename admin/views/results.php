<?php
/**
 * Vue des résultats de vote
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

// Déclarer la variable globale $wpdb
global $wpdb;
?>

<div class="wrap">
    <h1 class="wp-heading-inline"><?php _e('Résultats des votes', 'voting-system'); ?></h1>
    <hr class="wp-header-end">
    
    <!-- Sélecteur de catégorie -->
    <div class="tablenav top">
        <div class="alignleft actions">
            <form method="get" action="">
                <input type="hidden" name="page" value="voting-results">
                <select name="category" id="category-selector">
                    <option value=""><?php _e('Sélectionner une catégorie', 'voting-system'); ?></option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat->id; ?>" <?php selected($selected_category, $cat->id); ?>>
                            <?php echo esc_html($cat->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="submit" name="filter_action" id="doaction" class="button action" value="<?php _e('Afficher les résultats', 'voting-system'); ?>">
                
                <?php if (!empty($selected_category)): ?>
                    <a href="<?php echo admin_url('admin.php?page=voting-results&export=csv&category=' . $selected_category); ?>" 
                       class="button action" style="margin-left: 10px;">
                        <?php _e('Exporter CSV', 'voting-system'); ?>
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <?php if (empty($selected_category)): ?>
        <div class="notice notice-info">
            <p><?php _e('Veuillez sélectionner une catégorie pour afficher les résultats.', 'voting-system'); ?></p>
        </div>
    <?php elseif (empty($results)): ?>
        <div class="notice notice-warning">
            <p><?php _e('Aucun candidat trouvé dans cette catégorie.', 'voting-system'); ?></p>
        </div>
    <?php else: ?>
        
        <!-- Statistiques générales -->
        <div class="voting-stats-container" style="background: #fff; border: 1px solid #c3c4c7; padding: 20px; margin-bottom: 20px; border-radius: 4px;">
            <h2><?php printf(__('Résultats pour: %s', 'voting-system'), esc_html($category->name)); ?></h2>
            
            <?php
            $total_votes = 0;
            $total_voters = 0;
            foreach ($results as $result) {
                $total_votes += $result->vote_count;
            }
            
            // Calculer le nombre d'électeurs uniques (utilisateurs connectés + IPs anonymes)
            $database = new VotingSystem_Database();
            $total_voters = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(DISTINCT COALESCE(user_id, ip_address)) FROM {$wpdb->prefix}vote_votes WHERE category_id = %d",
                $selected_category
            ));
            ?>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin: 20px 0;">
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: bold; color: #2271b1;"><?php echo count($results); ?></div>
                    <div style="color: #666;"><?php _e('Candidats', 'voting-system'); ?></div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: bold; color: #2271b1;"><?php echo $total_votes; ?></div>
                    <div style="color: #666;"><?php _e('Votes total', 'voting-system'); ?></div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: bold; color: #2271b1;"><?php echo $total_voters; ?></div>
                    <div style="color: #666;"><?php _e('Électeurs', 'voting-system'); ?></div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: bold; color: #2271b1;">
                        <?php echo $total_voters > 0 ? round(($total_votes / $total_voters), 1) : '0'; ?>
                    </div>
                    <div style="color: #666;"><?php _e('Votes/électeur', 'voting-system'); ?></div>
                </div>
            </div>
            
            <!-- Période de vote -->
            <?php if ($category->start_date && $category->end_date): ?>
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e0e0e0;">
                    <strong><?php _e('Période de vote:', 'voting-system'); ?></strong>
                    <?php echo date_i18n('d/m/Y H:i', strtotime($category->start_date)); ?>
                    - <?php echo date_i18n('d/m/Y H:i', strtotime($category->end_date)); ?>
                    
                    <?php
                    $now = current_time('timestamp');
                    $start = strtotime($category->start_date);
                    $end = strtotime($category->end_date);
                    
                    if ($now < $start): ?>
                        <span style="color: #856404; margin-left: 10px;">(<?php _e('À venir', 'voting-system'); ?>)</span>
                    <?php elseif ($now > $end): ?>
                        <span style="color: #721c24; margin-left: 10px;">(<?php _e('Terminé', 'voting-system'); ?>)</span>
                    <?php else: ?>
                        <span style="color: #155724; margin-left: 10px;">(<?php _e('En cours', 'voting-system'); ?>)</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Classement des candidats -->
        <div style="background: #fff; border: 1px solid #c3c4c7; border-radius: 4px; overflow: hidden;">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th scope="col" style="width: 60px; text-align: center;"><?php _e('Position', 'voting-system'); ?></th>
                        <th scope="col" style="width: 80px;"><?php _e('Photo', 'voting-system'); ?></th>
                        <th scope="col"><?php _e('Nom du candidat', 'voting-system'); ?></th>
                        <th scope="col" style="width: 100px; text-align: center;"><?php _e('Votes', 'voting-system'); ?></th>
                        <th scope="col" style="width: 80px; text-align: center;"><?php _e('%', 'voting-system'); ?></th>
                        <th scope="col" style="width: 200px;"><?php _e('Progression', 'voting-system'); ?></th>
                        <th scope="col" style="width: 120px;"><?php _e('Actions', 'voting-system'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $index => $result): ?>
                        <?php
                        $position = $index + 1;
                        $percentage = $total_votes > 0 ? round(($result->vote_count / $total_votes) * 100, 1) : 0;
                        
                        // Classe pour le podium
                        $position_class = '';
                        if ($position == 1) $position_class = 'position-first';
                        elseif ($position == 2) $position_class = 'position-second';
                        elseif ($position == 3) $position_class = 'position-third';
                        ?>
                        <tr class="<?php echo $position_class; ?>">
                            <td style="text-align: center;">
                                <div class="position-badge position-<?php echo $position; ?>">
                                    <?php if ($position <= 3): ?>
                                        <?php
                                        $medals = ['🥇', '🥈', '🥉'];
                                        echo $medals[$position - 1];
                                        ?>
                                    <?php else: ?>
                                        #<?php echo $position; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($result->photo): ?>
                                    <img src="<?php echo esc_url($result->photo); ?>" alt="<?php echo esc_attr($result->name); ?>" 
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 2px solid #ddd;">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #999; border: 2px solid #ddd;">
                                        <span class="dashicons dashicons-format-image"></span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong style="font-size: 16px;"><?php echo esc_html($result->name); ?></strong>
                                <?php if ($result->biography): ?>
                                    <br>
                                    <small style="color: #666; font-style: italic;">
                                        <?php echo esc_html(wp_trim_words($result->biography, 10)); ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <div style="font-size: 24px; font-weight: bold; color: #2271b1;">
                                    <?php echo intval($result->vote_count); ?>
                                </div>
                                <small style="color: #666;">
                                    <?php echo _n('vote', 'votes', $result->vote_count, 'voting-system'); ?>
                                </small>
                            </td>
                            <td style="text-align: center;">
                                <div style="font-size: 18px; font-weight: bold; color: #2271b1;">
                                    <?php echo $percentage; ?>%
                                </div>
                            </td>
                            <td>
                                <div class="progress-bar-container" style="background: #f0f0f0; border-radius: 10px; height: 20px; position: relative; overflow: hidden;">
                                    <div class="progress-bar" style="background: linear-gradient(90deg, #4CAF50, #2196F3); height: 100%; width: <?php echo $percentage; ?>%; transition: width 0.5s ease;"></div>
                                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 12px; font-weight: bold; color: <?php echo $percentage > 50 ? '#fff' : '#333'; ?>;">
                                        <?php echo $percentage; ?>%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=voting-candidates&action=edit&id=' . $result->id); ?>" 
                                   class="button button-small">
                                    <?php _e('Modifier', 'voting-system'); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Graphique en secteurs (optionnel) -->
        <div style="background: #fff; border: 1px solid #c3c4c7; padding: 20px; margin-top: 20px; border-radius: 4px;">
            <h3><?php _e('Répartition des votes', 'voting-system'); ?></h3>
            <canvas id="vote-chart" width="400" height="200"></canvas>
        </div>
        
    <?php endif; ?>
</div>

<style>
.position-badge {
    font-size: 18px;
    font-weight: bold;
    padding: 5px;
    border-radius: 50%;
    min-width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.position-first {
    background-color: #fff3cd !important;
}

.position-second {
    background-color: #e2e3e5 !important;
}

.position-third {
    background-color: #f8d7da !important;
}

.progress-bar-container {
    margin: 5px 0;
    box-shadow: inset 0 1px 3px rgba(0,0,0,.2);
}

.voting-stats-container h2 {
    margin-top: 0;
    color: #1d2327;
    border-bottom: 2px solid #2271b1;
    padding-bottom: 10px;
}

/* Animation pour les barres de progression */
.progress-bar {
    animation: progressAnimation 1s ease-out;
}

@keyframes progressAnimation {
    from { width: 0%; }
}

/* Responsive */
@media (max-width: 768px) {
    .voting-stats-container > div {
        grid-template-columns: repeat(2, 1fr) !important;
    }
    
    .wp-list-table th,
    .wp-list-table td {
        padding: 8px 4px;
        font-size: 12px;
    }
    
    .position-badge {
        font-size: 14px;
        min-width: 30px;
        height: 30px;
    }
}

/* Styles pour l'impression */
@media print {
    .tablenav,
    .column-actions,
    #vote-chart {
        display: none !important;
    }
    
    .voting-stats-container {
        border: 2px solid #000 !important;
    }
    
    .wp-list-table {
        border: 1px solid #000 !important;
    }
    
    .wp-list-table th,
    .wp-list-table td {
        border: 1px solid #000 !important;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Auto-submit du formulaire de filtre
    $('#category-selector').on('change', function() {
        if ($(this).val()) {
            $(this).closest('form').submit();
        }
    });
    
    // Graphique en secteurs simple avec Chart.js (si disponible)
    <?php if (!empty($results) && count($results) > 0): ?>
        var canvas = document.getElementById('vote-chart');
        if (canvas && typeof Chart !== 'undefined') {
            var ctx = canvas.getContext('2d');
            
            var data = {
                labels: [
                    <?php foreach ($results as $result): ?>
                        '<?php echo esc_js($result->name); ?>',
                    <?php endforeach; ?>
                ],
                datasets: [{
                    data: [
                        <?php foreach ($results as $result): ?>
                            <?php echo intval($result->vote_count); ?>,
                        <?php endforeach; ?>
                    ],
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                        '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FF6384'
                    ]
                }]
            };
            
            new Chart(ctx, {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: true,
                    legend: {
                        position: 'bottom'
                    }
                }
            });
        } else {
            // Graphique simple en barres si Chart.js n'est pas disponible
            $('#vote-chart').replaceWith('<div class="simple-chart"></div>');
            var chartHtml = '';
            <?php foreach ($results as $index => $result): ?>
                <?php $percentage = $total_votes > 0 ? round(($result->vote_count / $total_votes) * 100, 1) : 0; ?>
                chartHtml += '<div style="margin: 10px 0; display: flex; align-items: center;">';
                chartHtml += '<div style="width: 120px; text-align: right; margin-right: 10px; font-size: 12px;"><?php echo esc_js($result->name); ?>:</div>';
                chartHtml += '<div style="background: #f0f0f0; border-radius: 5px; height: 25px; flex: 1; position: relative; max-width: 300px;">';
                chartHtml += '<div style="background: #2271b1; height: 100%; width: <?php echo $percentage; ?>%; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: bold;"><?php echo $percentage; ?>%</div>';
                chartHtml += '</div>';
                chartHtml += '<div style="width: 50px; text-align: center; margin-left: 10px; font-weight: bold;"><?php echo intval($result->vote_count); ?></div>';
                chartHtml += '</div>';
            <?php endforeach; ?>
            $('.simple-chart').html(chartHtml);
        }
    <?php endif; ?>
    
    // Rafraîchissement automatique des résultats (toutes les 30 secondes)
    <?php if (!empty($selected_category)): ?>
        setInterval(function() {
            // Seulement si la page est visible
            if (!document.hidden) {
                location.reload();
            }
        }, 30000);
    <?php endif; ?>
});
</script>