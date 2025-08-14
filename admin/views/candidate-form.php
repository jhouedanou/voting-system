<?php
/**
 * Formulaire d'ajout/modification de candidat
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

$is_edit = !empty($candidate);
$title = $is_edit ? __('Modifier le candidat', 'voting-system') : __('Ajouter un candidat', 'voting-system');
?>

<div class="wrap">
    <h1><?php echo $title; ?></h1>
    
    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('voting_candidate_nonce'); ?>
        <input type="hidden" name="voting_action" value="save_candidate">
        <?php if ($is_edit): ?>
            <input type="hidden" name="candidate_id" value="<?php echo $candidate->id; ?>">
        <?php endif; ?>
        
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="name"><?php _e('Nom du candidat', 'voting-system'); ?> *</label>
                </th>
                <td>
                    <input type="text" id="name" name="name" class="regular-text" 
                           value="<?php echo $is_edit ? esc_attr($candidate->name) : ''; ?>" required>
                    <p class="description"><?php _e('Le nom complet du candidat.', 'voting-system'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="category_id"><?php _e('Catégorie', 'voting-system'); ?> *</label>
                </th>
                <td>
                    <select id="category_id" name="category_id" required>
                        <option value=""><?php _e('Sélectionner une catégorie', 'voting-system'); ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category->id; ?>" 
                                    <?php echo $is_edit && $candidate->category_id == $category->id ? 'selected' : ''; ?>>
                                <?php echo esc_html($category->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description"><?php _e('La catégorie dans laquelle ce candidat concourt.', 'voting-system'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="photo"><?php _e('Photo principale', 'voting-system'); ?> *</label>
                </th>
                <td>
                    <div class="image-upload-container">
                        <input type="url" id="photo" name="photo" class="regular-text" 
                               value="<?php echo $is_edit ? esc_url($candidate->photo) : ''; ?>" 
                               placeholder="<?php _e('URL de l\'image ou cliquez pour sélectionner', 'voting-system'); ?>" required>
                        <button type="button" class="button" id="select-photo">
                            <?php _e('Sélectionner une photo', 'voting-system'); ?>
                        </button>
                        <button type="button" class="button" id="remove-photo" style="display: none;">
                            <?php _e('Supprimer', 'voting-system'); ?>
                        </button>
                    </div>
                    
                    <div id="photo-preview" class="image-preview" style="display: none;">
                        <img src="" alt="" style="max-width: 300px; max-height: 300px; border-radius: 4px;">
                    </div>
                    
                    <p class="description"><?php _e('La photo principale du candidat (recommandé : format carré, minimum 400x400px).', 'voting-system'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="biography"><?php _e('Biographie', 'voting-system'); ?></label>
                </th>
                <td>
                    <textarea id="biography" name="biography" rows="6" class="large-text"><?php echo $is_edit ? esc_textarea($candidate->biography) : ''; ?></textarea>
                    <p class="description"><?php _e('Une description du candidat, ses réalisations, son parcours...', 'voting-system'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="gallery"><?php _e('Galerie d\'images', 'voting-system'); ?></label>
                </th>
                <td>
                    <div id="gallery-container">
                        <div id="gallery-images">
                            <?php if ($is_edit && !empty($candidate->gallery)): ?>
                                <?php
                                $gallery_images = json_decode($candidate->gallery, true);
                                if (is_array($gallery_images)):
                                    foreach ($gallery_images as $index => $image_url):
                                ?>
                                    <div class="gallery-item" data-index="<?php echo $index; ?>">
                                        <img src="<?php echo esc_url($image_url); ?>" alt="" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px;">
                                        <button type="button" class="remove-gallery-item" title="<?php _e('Supprimer', 'voting-system'); ?>">&times;</button>
                                    </div>
                                <?php 
                                    endforeach;
                                endif;
                                ?>
                            <?php endif; ?>
                        </div>
                        
                        <button type="button" class="button" id="add-gallery-image">
                            <?php _e('Ajouter une image', 'voting-system'); ?>
                        </button>
                        
                        <input type="hidden" id="gallery" name="gallery" value="<?php echo $is_edit ? esc_attr($candidate->gallery) : ''; ?>">
                    </div>
                    
                    <p class="description"><?php _e('Images supplémentaires pour présenter le candidat (maximum 10 images).', 'voting-system'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="status"><?php _e('Statut', 'voting-system'); ?></label>
                </th>
                <td>
                    <select id="status" name="status">
                        <option value="active" <?php echo $is_edit && $candidate->status === 'active' ? 'selected' : ''; ?>>
                            <?php _e('Actif', 'voting-system'); ?>
                        </option>
                        <option value="inactive" <?php echo $is_edit && $candidate->status === 'inactive' ? 'selected' : ''; ?>>
                            <?php _e('Inactif', 'voting-system'); ?>
                        </option>
                    </select>
                    <p class="description"><?php _e('Le statut détermine si le candidat est visible et accessible pour le vote.', 'voting-system'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="display_order"><?php _e('Ordre d\'affichage', 'voting-system'); ?></label>
                </th>
                <td>
                    <input type="number" id="display_order" name="display_order" min="0" max="999" 
                           value="<?php echo $is_edit ? esc_attr($candidate->display_order) : '0'; ?>">
                    <p class="description"><?php _e('L\'ordre d\'affichage du candidat dans la liste (0 = premier).', 'voting-system'); ?></p>
                </td>
            </tr>
        </table>
        
        <p class="submit">
            <input type="submit" name="submit" id="submit" class="button button-primary" 
                   value="<?php echo $is_edit ? __('Mettre à jour le candidat', 'voting-system') : __('Ajouter le candidat', 'voting-system'); ?>">
            <a href="<?php echo admin_url('admin.php?page=voting-candidates'); ?>" class="button button-secondary">
                <?php _e('Annuler', 'voting-system'); ?>
            </a>
        </p>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    var galleryImages = [];
    
    // Initialiser la galerie existante
    <?php if ($is_edit && !empty($candidate->gallery)): ?>
        <?php
        $gallery_images = json_decode($candidate->gallery, true);
        if (is_array($gallery_images)):
        ?>
            galleryImages = <?php echo json_encode($gallery_images); ?>;
        <?php endif; ?>
    <?php endif; ?>
    
    // Gestion de l'upload de la photo principale
    $('#select-photo').on('click', function(e) {
        e.preventDefault();
        
        // Vérifier si wp.media est disponible
        if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
            alert('<?php _e('Erreur: Les scripts WordPress Media ne sont pas chargés. Actualisez la page.', 'voting-system'); ?>');
            return;
        }
        
        var image = wp.media({
            title: '<?php _e('Sélectionner une photo', 'voting-system'); ?>',
            button: {
                text: '<?php _e('Utiliser cette photo', 'voting-system'); ?>'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        }).on('select', function() {
            var attachment = image.state().get('selection').first().toJSON();
            $('#photo').val(attachment.url);
            $('#photo-preview img').attr('src', attachment.url);
            $('#photo-preview').show();
            $('#remove-photo').show();
        }).open();
    });
    
    // Supprimer la photo principale
    $('#remove-photo').on('click', function(e) {
        e.preventDefault();
        $('#photo').val('');
        $('#photo-preview').hide();
        $('#remove-photo').hide();
    });
    
    // Afficher l'aperçu de la photo existante
    if ($('#photo').val()) {
        $('#photo-preview img').attr('src', $('#photo').val());
        $('#photo-preview').show();
        $('#remove-photo').show();
    }
    
    // Ajouter une image à la galerie
    $('#add-gallery-image').on('click', function(e) {
        e.preventDefault();
        
        if (galleryImages.length >= 10) {
            alert('<?php _e('Vous ne pouvez pas ajouter plus de 10 images à la galerie.', 'voting-system'); ?>');
            return;
        }
        
        // Vérifier si wp.media est disponible
        if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
            alert('<?php _e('Erreur: Les scripts WordPress Media ne sont pas chargés. Actualisez la page.', 'voting-system'); ?>');
            return;
        }
        
        var image = wp.media({
            title: '<?php _e('Ajouter à la galerie', 'voting-system'); ?>',
            button: {
                text: '<?php _e('Ajouter cette image', 'voting-system'); ?>'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        }).on('select', function() {
            var attachment = image.state().get('selection').first().toJSON();
            addImageToGallery(attachment.url);
        }).open();
    });
    
    // Fonction pour ajouter une image à la galerie
    function addImageToGallery(imageUrl) {
        var index = galleryImages.length;
        galleryImages.push(imageUrl);
        
        var galleryItem = $('<div class="gallery-item" data-index="' + index + '">' +
            '<img src="' + imageUrl + '" alt="" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px;">' +
            '<button type="button" class="remove-gallery-item" title="<?php _e('Supprimer', 'voting-system'); ?>">&times;</button>' +
            '</div>');
        
        $('#gallery-images').append(galleryItem);
        updateGalleryInput();
    }
    
    // Supprimer une image de la galerie
    $(document).on('click', '.remove-gallery-item', function(e) {
        e.preventDefault();
        var $item = $(this).closest('.gallery-item');
        var index = parseInt($item.data('index'));
        
        // Supprimer de l'array
        galleryImages.splice(index, 1);
        
        // Supprimer l'élément DOM
        $item.remove();
        
        // Réindexer les éléments restants
        $('#gallery-images .gallery-item').each(function(newIndex) {
            $(this).attr('data-index', newIndex);
        });
        
        updateGalleryInput();
    });
    
    // Mettre à jour le champ caché de la galerie
    function updateGalleryInput() {
        $('#gallery').val(JSON.stringify(galleryImages));
    }
    
    // Validation du formulaire
    $('form').on('submit', function(e) {
        var name = $('#name').val().trim();
        var categoryId = $('#category_id').val();
        var photo = $('#photo').val().trim();
        
        var errors = [];
        
        if (!name) {
            errors.push('<?php _e('Le nom du candidat est requis.', 'voting-system'); ?>');
        }
        
        if (!categoryId) {
            errors.push('<?php _e('La catégorie est requise.', 'voting-system'); ?>');
        }
        
        if (!photo) {
            errors.push('<?php _e('La photo principale est requise.', 'voting-system'); ?>');
        }
        
        if (errors.length > 0) {
            alert(errors.join('\n'));
            e.preventDefault();
            return false;
        }
    });
    
    // Auto-complétion des suggestions pour la biographie
    $('#biography').on('focus', function() {
        if (!$(this).val()) {
            $(this).attr('placeholder', '<?php _e('Exemple: Photographe professionnel depuis 15 ans, spécialisé dans...', 'voting-system'); ?>');
        }
    });
});
</script>

<style>
.image-upload-container {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-bottom: 10px;
}

.image-preview {
    margin-top: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: #f9f9f9;
    display: inline-block;
}

#gallery-container {
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 15px;
    background: #f9f9f9;
}

#gallery-images {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
    min-height: 50px;
}

.gallery-item {
    position: relative;
    display: inline-block;
}

.remove-gallery-item {
    position: absolute;
    top: -5px;
    right: -5px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #dc3232;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 12px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.remove-gallery-item:hover {
    background: #a02020;
}

.form-table input[type="number"] {
    width: 100px;
}

@media (max-width: 768px) {
    .image-upload-container {
        flex-direction: column;
        align-items: flex-start;
    }
    
    #gallery-images {
        justify-content: center;
    }
}

/* Style pour les champs requis */
.form-table th label:after {
    content: "";
}

.form-table th label[for="name"]:after,
.form-table th label[for="category_id"]:after,
.form-table th label[for="photo"]:after {
    content: " *";
    color: #dc3232;
}

/* Animation pour les éléments de galerie */
.gallery-item {
    transition: all 0.3s ease;
}

.gallery-item:hover {
    transform: scale(1.05);
}

/* Styles pour les messages d'aide */
.description {
    font-style: italic;
    color: #666;
    margin-top: 5px !important;
}
</style>