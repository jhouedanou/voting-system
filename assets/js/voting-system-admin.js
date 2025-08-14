/**
 * Scripts administrateur pour le système de vote
 */

(function($) {
    'use strict';

    // Initialisation
    $(document).ready(function() {
        initImageUpload();
        initFormValidation();
        initDataTables();
        initConfirmDialogs();
        initDatePickers();
    });

    /**
     * Gestion de l'upload d'images
     */
    function initImageUpload() {
        $('.voting-upload-btn').on('click', function(e) {
            e.preventDefault();
            
            // Vérifier si wp.media est disponible
            if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
                alert('Erreur: Les scripts WordPress Media ne sont pas chargés. Actualisez la page.');
                return;
            }
            
            var button = $(this);
            var previewContainer = button.siblings('.voting-image-preview');
            var hiddenInput = button.siblings('input[type="hidden"]');
            
            var frame = wp.media({
                title: 'Sélectionner une image',
                button: {
                    text: 'Utiliser cette image'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                
                previewContainer.html('<img src="' + attachment.url + '" alt="">');
                hiddenInput.val(attachment.id);
                
                // Ajouter le bouton de suppression
                if (!button.siblings('.voting-remove-image').length) {
                    button.after('<button type="button" class="voting-remove-image">Supprimer</button>');
                }
            });
            
            frame.open();
        });
        
        // Suppression d'image
        $(document).on('click', '.voting-remove-image', function(e) {
            e.preventDefault();
            
            var button = $(this);
            var previewContainer = button.siblings('.voting-image-preview');
            var hiddenInput = button.siblings('input[type="hidden"]');
            
            previewContainer.html('');
            hiddenInput.val('');
            button.remove();
        });
    }

    /**
     * Validation des formulaires
     */
    function initFormValidation() {
        $('.voting-form').on('submit', function(e) {
            var form = $(this);
            var errors = [];
            
            // Validation des champs requis
            form.find('[required]').each(function() {
                var field = $(this);
                if (!field.val().trim()) {
                    errors.push('Le champ "' + field.attr('name') + '" est requis.');
                    field.addClass('error');
                } else {
                    field.removeClass('error');
                }
            });
            
            // Validation des dates
            var startDate = form.find('input[name="start_date"]').val();
            var endDate = form.find('input[name="end_date"]').val();
            
            if (startDate && endDate && new Date(startDate) >= new Date(endDate)) {
                errors.push('La date de fin doit être postérieure à la date de début.');
            }
            
            // Validation des emails
            form.find('input[type="email"]').each(function() {
                var email = $(this).val();
                if (email && !isValidEmail(email)) {
                    errors.push('L\'adresse email "' + email + '" n\'est pas valide.');
                    $(this).addClass('error');
                } else {
                    $(this).removeClass('error');
                }
            });
            
            if (errors.length > 0) {
                e.preventDefault();
                showErrorMessage(errors.join('<br>'));
            }
        });
    }

    /**
     * Initialisation des tableaux de données
     */
    function initDataTables() {
        if ($.fn.DataTable) {
            $('.voting-data-table').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
                },
                responsive: true,
                pageLength: 25,
                order: [[0, 'desc']]
            });
        }
    }

    /**
     * Confirmation des actions dangereuses
     */
    function initConfirmDialogs() {
        $('.voting-confirm-delete').on('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
        
        $('.voting-confirm-action').on('click', function(e) {
            var message = $(this).data('confirm') || 'Êtes-vous sûr de vouloir effectuer cette action ?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    }

    /**
     * Sélecteurs de date
     */
    function initDatePickers() {
        if ($.fn.datepicker) {
            $('.voting-datepicker').datepicker({
                dateFormat: 'yy-mm-dd',
                firstDay: 1,
                dayNamesMin: ['Di', 'Lu', 'Ma', 'Me', 'Je', 'Ve', 'Sa'],
                monthNames: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                           'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre']
            });
        }
    }

    /**
     * Gestion des onglets
     */
    $('.voting-tab-nav a').on('click', function(e) {
        e.preventDefault();
        
        var tab = $(this);
        var target = tab.attr('href');
        
        // Désactiver tous les onglets
        $('.voting-tab-nav a').removeClass('active');
        $('.voting-tab-content').hide();
        
        // Activer l'onglet sélectionné
        tab.addClass('active');
        $(target).show();
    });

    /**
     * Gestion des notifications AJAX
     */
    function showSuccessMessage(message) {
        showNotice(message, 'success');
    }

    function showErrorMessage(message) {
        showNotice(message, 'error');
    }

    function showNotice(message, type) {
        var notice = $('<div class="voting-notice notice-' + type + '">' + message + '</div>');
        $('.voting-admin-wrap').prepend(notice);
        
        setTimeout(function() {
            notice.fadeOut(function() {
                notice.remove();
            });
        }, 5000);
    }

    /**
     * Validation email
     */
    function isValidEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    /**
     * Gestion des statistiques en temps réel
     */
    function refreshStats() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'voting_get_stats',
                nonce: voting_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('.voting-stat-number').each(function() {
                        var stat = $(this);
                        var key = stat.data('stat');
                        if (response.data[key] !== undefined) {
                            stat.text(response.data[key]);
                        }
                    });
                }
            }
        });
    }

    // Actualiser les stats toutes les 30 secondes
    if ($('.voting-stats').length) {
        setInterval(refreshStats, 30000);
    }

    /**
     * Prévisualisation des formulaires
     */
    $('.voting-preview-btn').on('click', function(e) {
        e.preventDefault();
        
        var form = $(this).closest('form');
        var formData = form.serialize();
        
        // Ouvrir la prévisualisation dans une nouvelle fenêtre
        var previewWindow = window.open('', 'preview', 'width=800,height=600,scrollbars=yes');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: formData + '&action=voting_preview',
            success: function(response) {
                if (response.success) {
                    previewWindow.document.write(response.data.html);
                } else {
                    previewWindow.document.write('<p>Erreur lors de la génération de la prévisualisation.</p>');
                }
            },
            error: function() {
                previewWindow.document.write('<p>Erreur lors de la génération de la prévisualisation.</p>');
            }
        });
    });

    /**
     * Export des données
     */
    $('.voting-export-btn').on('click', function(e) {
        e.preventDefault();
        
        var exportType = $(this).data('export');
        var categoryId = $(this).data('category') || '';
        
        window.location.href = ajaxurl + '?action=voting_export&type=' + exportType + '&category=' + categoryId + '&nonce=' + voting_admin.nonce;
    });

    /**
     * Filtrage des tableaux
     */
    $('.voting-filter').on('change', function() {
        var filter = $(this);
        var table = $(filter.data('table'));
        var column = filter.data('column');
        var value = filter.val();
        
        if ($.fn.DataTable && table.hasClass('voting-data-table')) {
            table.DataTable().column(column).search(value).draw();
        }
    });

    /**
     * Sélection multiple pour actions groupées
     */
    $('.voting-select-all').on('change', function() {
        var checked = $(this).is(':checked');
        $('.voting-item-checkbox').prop('checked', checked);
        updateBulkActions();
    });

    $('.voting-item-checkbox').on('change', function() {
        updateBulkActions();
        
        var total = $('.voting-item-checkbox').length;
        var checked = $('.voting-item-checkbox:checked').length;
        $('.voting-select-all').prop('checked', total === checked);
    });

    function updateBulkActions() {
        var selected = $('.voting-item-checkbox:checked').length;
        $('.voting-bulk-actions').toggle(selected > 0);
        $('.voting-selected-count').text(selected);
    }

    /**
     * Actions groupées
     */
    $('.voting-bulk-action-btn').on('click', function(e) {
        e.preventDefault();
        
        var action = $('.voting-bulk-action-select').val();
        var selectedItems = $('.voting-item-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (!action || selectedItems.length === 0) {
            alert('Veuillez sélectionner une action et au moins un élément.');
            return;
        }
        
        if (!confirm('Êtes-vous sûr de vouloir effectuer cette action sur ' + selectedItems.length + ' élément(s) ?')) {
            return;
        }
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'voting_bulk_action',
                bulk_action: action,
                items: selectedItems,
                nonce: voting_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showSuccessMessage(response.data.message);
                    location.reload();
                } else {
                    showErrorMessage(response.data.message || 'Erreur lors de l\'exécution de l\'action.');
                }
            },
            error: function() {
                showErrorMessage('Erreur de communication avec le serveur.');
            }
        });
    });

})(jQuery);