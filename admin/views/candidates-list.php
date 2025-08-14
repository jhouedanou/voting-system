<?php
/**
 * Vue de liste des candidats
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

$selected_category = $_GET['category'] ?? '';
?>

<div class="wrap voting-candidates-list">
    <h1 class="wp-heading-inline"><?php _e('Candidats', 'voting-system'); ?></h1>
    <a href="<?php echo admin_url('admin.php?page=voting-candidates&action=add'); ?>" class="page-title-action">
        <?php _e('Ajouter un candidat', 'voting-system'); ?>
    </a>
    <hr class="wp-header-end">
    
    <!-- Filtre par catégorie -->
    <div class="tablenav top">
        <div class="alignleft actions">
            <select name="category_filter" id="category-filter">
                <option value=""><?php _e('Toutes les catégories', 'voting-system'); ?></option>
                <?php
                $database = new VotingSystem_Database();
                $categories = $database->get_categories();
                foreach ($categories as $category):
                ?>
                    <option value="<?php echo $category->id; ?>" <?php selected($selected_category, $category->id); ?>>
                        <?php echo esc_html($category->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="submit" name="filter_action" id="doaction" class="button action" value="<?php _e('Filtrer', 'voting-system'); ?>">
        </div>
    </div>
    
    <?php if (empty($candidates)): ?>
        <div class="notice notice-info">
            <p><?php _e('Aucun candidat trouvé.', 'voting-system'); ?></p>
            
            <!-- Debug info -->
            <?php if (current_user_can('manage_options')): ?>
                <details style="margin-top: 10px;">
                    <summary>Informations de debug</summary>
                    <p><strong>Nombre de candidats trouvés:</strong> <?php echo is_array($candidates) ? count($candidates) : 'Variable non définie'; ?></p>
                    <p><strong>Catégorie sélectionnée:</strong> <?php echo esc_html($selected_category); ?></p>
                    <?php
                    if (!isset($database)) {
                        $database = new VotingSystem_Database();
                    }
                    $all_candidates = $database->get_all_candidates_with_categories ? 'Méthode existe' : 'Méthode manquante';
                    ?>
                    <p><strong>Base de données:</strong> <?php echo $all_candidates; ?></p>
                </details>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th scope="col" class="manage-column column-cb check-column">
                        <input type="checkbox" id="cb-select-all-1">
                    </th>
                    <th scope="col" class="manage-column column-photo"><?php _e('Photo', 'voting-system'); ?></th>
                    <th scope="col" class="manage-column column-name"><?php _e('Nom', 'voting-system'); ?></th>
                    <th scope="col" class="manage-column column-category"><?php _e('Catégorie', 'voting-system'); ?></th>
                    <th scope="col" class="manage-column column-status"><?php _e('Statut', 'voting-system'); ?></th>
                    <th scope="col" class="manage-column column-votes"><?php _e('Votes', 'voting-system'); ?></th>
                    <th scope="col" class="manage-column column-order"><?php _e('Ordre', 'voting-system'); ?></th>
                    <th scope="col" class="manage-column column-actions"><?php _e('Actions', 'voting-system'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($candidates as $candidate): ?>
                    <?php
                    $vote_count = $database->get_vote_count($candidate->id);
                    ?>
                    <tr>
                        <th scope="row" class="check-column">
                            <input type="checkbox" name="candidate[]" value="<?php echo $candidate->id; ?>">
                        </th>
                        <td class="column-photo">
                            <?php if ($candidate->photo): ?>
                                <img src="<?php echo esc_url($candidate->photo); ?>" alt="<?php echo esc_attr($candidate->name); ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #999;">
                                    <span class="dashicons dashicons-format-image"></span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="column-name">
                            <strong>
                                <a href="<?php echo admin_url('admin.php?page=voting-candidates&action=edit&id=' . $candidate->id); ?>">
                                    <?php echo esc_html($candidate->name); ?>
                                </a>
                            </strong>
                            <?php if ($candidate->biography): ?>
                                <br>
                                <small style="color: #666;"><?php echo esc_html(wp_trim_words($candidate->biography, 15)); ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="column-category">
                            <?php if ($candidate->category_name): ?>
                                <a href="<?php echo admin_url('admin.php?page=voting-categories&action=edit&id=' . $candidate->category_id); ?>">
                                    <?php echo esc_html($candidate->category_name); ?>
                                </a>
                            <?php else: ?>
                                <span style="color: #999;"><?php _e('Aucune catégorie', 'voting-system'); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="column-status">
                            <?php if ($candidate->status === 'active'): ?>
                                <span class="status-active"><?php _e('Actif', 'voting-system'); ?></span>
                            <?php else: ?>
                                <span class="status-inactive"><?php _e('Inactif', 'voting-system'); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="column-votes">
                            <strong style="color: #2271b1; font-size: 16px;"><?php echo intval($vote_count); ?></strong>
                            <?php if ($vote_count > 0): ?>
                                <br>
                                <a href="<?php echo admin_url('admin.php?page=voting-results&category=' . $candidate->category_id); ?>" 
                                   style="font-size: 12px; text-decoration: none;">
                                    <?php _e('Voir résultats', 'voting-system'); ?>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td class="column-order">
                            <input type="number" value="<?php echo esc_attr($candidate->display_order); ?>" 
                                   min="0" max="999" style="width: 60px;" 
                                   onchange="updateCandidateOrder(<?php echo $candidate->id; ?>, this.value)">
                        </td>
                        <td class="column-actions">
                            <div class="row-actions">
                                <span class="edit">
                                    <a href="<?php echo admin_url('admin.php?page=voting-candidates&action=edit&id=' . $candidate->id); ?>">
                                        <?php _e('Modifier', 'voting-system'); ?>
                                    </a> |
                                </span>
                                <span class="view">
                                    <a href="#" onclick="viewCandidateDetails(<?php echo $candidate->id; ?>); return false;">
                                        <?php _e('Voir détails', 'voting-system'); ?>
                                    </a> |
                                </span>
                                <span class="delete">
                                    <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=voting-candidates&action=delete&id=' . $candidate->id), 'delete_candidate_' . $candidate->id); ?>" 
                                       onclick="return confirm('<?php _e('Êtes-vous sûr de vouloir supprimer ce candidat ? Cette action supprimera également tous les votes associés.', 'voting-system'); ?>')">
                                        <?php _e('Supprimer', 'voting-system'); ?>
                                    </a>
                                    |
                                    <a href="#" class="ajax-delete-candidate" data-id="<?php echo $candidate->id; ?>" data-name="<?php echo esc_attr($candidate->name); ?>">
                                        <?php _e('Supprimer (AJAX)', 'voting-system'); ?>
                                    </a>
                                </span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Actions groupées -->
        <div class="tablenav bottom">
            <div class="alignleft actions bulkactions">
                <select name="action2">
                    <option value="-1"><?php _e('Actions groupées', 'voting-system'); ?></option>
                    <option value="activate"><?php _e('Activer', 'voting-system'); ?></option>
                    <option value="deactivate"><?php _e('Désactiver', 'voting-system'); ?></option>
                    <option value="delete"><?php _e('Supprimer', 'voting-system'); ?></option>
                </select>
                <input type="submit" name="doaction2" id="doaction2" class="button action" value="<?php _e('Appliquer', 'voting-system'); ?>">
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal pour voir les détails du candidat -->
<div id="candidate-details-modal" style="display: none;">
    <div class="candidate-modal-content">
        <span class="candidate-modal-close">&times;</span>
        <div id="candidate-details-content">
            <!-- Le contenu sera chargé dynamiquement -->
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Filtre par catégorie
    $('#category-filter').on('change', function() {
        var categoryId = $(this).val();
        var url = '<?php echo admin_url('admin.php?page=voting-candidates'); ?>';
        if (categoryId) {
            url += '&category=' + categoryId;
        }
        window.location.href = url;
    });
    
    // Sélection multiple
    $('#cb-select-all-1').on('change', function() {
        var checked = $(this).is(':checked');
        $('input[name="candidate[]"]').prop('checked', checked);
    });
    
    // Modal des détails
    var modal = $('#candidate-details-modal');
    
    $('.candidate-modal-close').on('click', function() {
        modal.hide();
    });
    
    $(window).on('click', function(event) {
        if (event.target === modal[0]) {
            modal.hide();
        }
    });
});

// Fonction pour mettre à jour l'ordre d'affichage
function updateCandidateOrder(candidateId, order) {
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'voting_admin_action',
            admin_action: 'update_candidate_order',
            candidate_id: candidateId,
            display_order: order,
            nonce: '<?php echo wp_create_nonce('voting_admin_nonce'); ?>'
        },
        success: function(response) {
            if (!response.success) {
                alert('<?php _e('Erreur lors de la mise à jour de l\'ordre.', 'voting-system'); ?>');
            }
        }
    });
}

// Fonction pour voir les détails d'un candidat
function viewCandidateDetails(candidateId) {
    jQuery.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'voting_admin_action',
            admin_action: 'get_candidate_details',
            candidate_id: candidateId,
            nonce: '<?php echo wp_create_nonce('voting_admin_nonce'); ?>'
        },
        success: function(response) {
            if (response.success) {
                var candidate = response.data;
                var content = '<h2>' + candidate.name + '</h2>';
                if (candidate.photo) {
                    content += '<img src="' + candidate.photo + '" alt="' + candidate.name + '" style="max-width: 200px; border-radius: 4px; margin-bottom: 15px;">';
                }
                if (candidate.biography) {
                    content += '<p><strong><?php _e('Biographie:', 'voting-system'); ?></strong></p>';
                    content += '<p>' + candidate.biography + '</p>';
                }
                if (candidate.gallery) {
                    content += '<p><strong><?php _e('Galerie:', 'voting-system'); ?></strong></p>';
                    content += '<div class="candidate-gallery">' + candidate.gallery + '</div>';
                }
                
                jQuery('#candidate-details-content').html(content);
                jQuery('#candidate-details-modal').show();
            } else {
                alert('<?php _e('Erreur lors du chargement des détails.', 'voting-system'); ?>');
            }
        }
    });
}

// Suppression AJAX des candidats
jQuery(document).ready(function($) {
    $('.ajax-delete-candidate').on('click', function(e) {
        e.preventDefault();
        
        var button = $(this);
        var candidateId = button.data('id');
        var candidateName = button.data('name');
        
        if (!confirm('Êtes-vous sûr de vouloir supprimer le candidat "' + candidateName + '" ?\n\nCette action supprimera également tous les votes associés.')) {
            return;
        }
        
        // Désactiver le bouton et afficher un loading
        button.text('Suppression...');
        button.addClass('disabled');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'voting_admin_action',
                admin_action: 'delete_candidate',
                candidate_id: candidateId,
                nonce: '<?php echo wp_create_nonce('voting_admin_nonce'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    // Masquer la ligne avec une animation
                    button.closest('tr').fadeOut(300, function() {
                        $(this).remove();
                        
                        // Afficher un message de succès
                        $('h1.wp-heading-inline').after('<div class="notice notice-success is-dismissible"><p>' + response.data + '</p></div>');
                        
                        // Supprimer automatiquement le message après 3 secondes
                        setTimeout(function() {
                            $('.notice.notice-success').fadeOut();
                        }, 3000);
                    });
                } else {
                    alert('Erreur: ' + response.data);
                    button.text('Supprimer (AJAX)');
                    button.removeClass('disabled');
                }
            },
            error: function() {
                alert('Erreur de communication avec le serveur.');
                button.text('Supprimer (AJAX)');
                button.removeClass('disabled');
            }
        });
    });
});
</script>

<style>
.status-active {
    background: #d4edda;
    color: #155724;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.status-inactive {
    background: #f8d7da;
    color: #721c24;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.column-photo {
    width: 80px;
}

.column-status {
    width: 100px;
}

.column-votes {
    width: 80px;
    text-align: center;
}

.column-order {
    width: 80px;
}

.column-actions {
    width: 200px;
}

.row-actions {
    font-size: 12px;
}

.row-actions span {
    margin-right: 5px;
}

.row-actions span:last-child {
    margin-right: 0;
}

/* Modal styles */
#candidate-details-modal {
    position: fixed;
    z-index: 100000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.4);
}

.candidate-modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 600px;
    position: relative;
    max-height: 80vh;
    overflow-y: auto;
}

.candidate-modal-close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    top: 10px;
    right: 20px;
}

.candidate-modal-close:hover,
.candidate-modal-close:focus {
    color: black;
}

.candidate-gallery img {
    max-width: 150px;
    margin: 5px;
    border-radius: 4px;
}

.ajax-delete-candidate {
    color: #dc3232 !important;
}

.ajax-delete-candidate:hover {
    color: #a02020 !important;
}

@media (max-width: 768px) {
    .candidate-modal-content {
        width: 95%;
        margin: 10% auto;
    }
}
</style>