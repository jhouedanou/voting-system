/**
 * Modern Frontend JavaScript - Material Design & Animations
 * Système de Vote avec effets visuels avancés
 */

(function($) {
    'use strict';
    
    // Vérification de compatibilité des fonctions d'easing
    function checkEasingCompatibility() {
        const testEasing = 'easeOutQuad';
        try {
            $('<div>').animate({opacity: 0}, {duration: 1, easing: testEasing});
            console.log('SUCCESS: Fonctions d\'easing jQuery disponibles');
        } catch (e) {
            console.warn('WARNING: Fonctions d\'easing personnalisées non disponibles, utilisation des fonctions standard');
            // Redéfinir les fonctions d'easing manquantes
            $.easing.easeOutQuad = function (x, t, b, c, d) {
                return -c * (t /= d) * (t - 2) + b;
            };
            $.easing.easeOutCubic = function (x, t, b, c, d) {
                return c * ((t = t / d - 1) * t * t + 1) + b;
            };
        }
    }
    
    // Variables globales
    let currentCandidateId = null;
    let currentCategoryId = null;
    let isVoting = false;
    let chartsInstances = {};
    
    // Configuration des images par défaut
    const DEFAULT_IMAGES = {
        candidate: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDQwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjRkY5ODAwIi8+Cjx0ZXh0IHg9IjIwMCIgeT0iMjIwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIwIiBmaWxsPSJ3aGl0ZSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+QzwvdGV4dD4KPC9zdmc+',
        category: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDQwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjMTk3NkQyIi8+Cjx0ZXh0IHg9IjIwMCIgeT0iMjIwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIwIiBmaWxsPSJ3aGl0ZSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+QzwvdGV4dD4KPC9zdmc+'
    };
    
    // Configuration des animations
    const ANIMATION_CONFIG = {
        duration: {
            fast: 200,
            medium: 300,
            slow: 500,
            extra: 800
        },
        easing: {
            material: 'cubic-bezier(0.4, 0.0, 0.2, 1)',
            bounce: 'cubic-bezier(0.68, -0.55, 0.265, 1.55)',
            smooth: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
        }
    };
    
    // Initialisation
    $(document).ready(function() {
        checkEasingCompatibility();
        initVotingSystem();
    });
    
    /**
     * Initialiser le système de vote moderne
     */
    function initVotingSystem() {
        console.log('INIT: Initialisation du système de vote moderne');
        
        // Charger les styles modernes
        loadModernStyles();
        
        // Initialiser les composants
        initMaterialComponents();
        initModernModals();
        initAdvancedAnimations();
        initVoteEvents();
        initCategorySelectors();
        initImageGalleries();
        initCharts();
        initGestures();
        initOwlCarousel();
        
        // Initialiser les effets visuels
        initRippleEffect();
        initParallaxEffects();
        initProgressBars();
        
        // Observer les éléments pour les animations
        initIntersectionObserver();
        
        // Initialiser la gestion des images
        initImageHandling();
        
        console.log('SUCCESS: Système de vote moderne initialisé');
    }
    
    /**
     * Initialiser la gestion des images
     */
    function initImageHandling() {
        // Gérer les erreurs d'images
        $(document).on('error', 'img', function() {
            const $img = $(this);
            const isCandidate = $img.closest('.voting-candidate-card, .candidate-card-modal').length > 0;
            const isCategory = $img.closest('.voting-category-card').length > 0;
            
            if (isCandidate) {
                $img.attr('src', DEFAULT_IMAGES.candidate);
            } else if (isCategory) {
                $img.attr('src', DEFAULT_IMAGES.category);
            }
        });
        
        // Précharger les images par défaut
        const preloadImages = [DEFAULT_IMAGES.candidate, DEFAULT_IMAGES.category];
        preloadImages.forEach(src => {
            const img = new Image();
            img.src = src;
        });
    }
    
    /**
     * Obtenir une image sécurisée
     */
    function getSecureImageUrl(url, type = 'candidate') {
        if (!url || url.includes('via.placeholder.com') || url.includes('placeholder.com')) {
            return DEFAULT_IMAGES[type] || DEFAULT_IMAGES.candidate;
        }
        return url;
    }
    
    /**
     * Charger les styles modernes
     */
    function loadModernStyles() {
        if (!$('link[href*="frontend-modern.css"]').length) {
            const modernCSS = $('<link>', {
                rel: 'stylesheet',
                type: 'text/css',
                href: votingSystem.pluginUrl + 'assets/css/frontend-modern.css'
            });
            $('head').append(modernCSS);
        }
    }
    
    /**
     * Initialiser les composants Material Design
     */
    function initMaterialComponents() {
        // Ajouter les classes Material aux éléments existants
        $('.voting-system').addClass('modern-design');
        
        // Initialiser les cartes avec effet hover
        $('.voting-candidate-card, .voting-category-card').each(function() {
            $(this).on('mouseenter', function() {
                $(this).css('transform', 'translateY(-8px)');
            }).on('mouseleave', function() {
                $(this).css('transform', 'translateY(0)');
            });
        });
        
        // Initialiser les boutons avec ripple effect
        initMaterialButtons();
        
        // Initialiser les champs de formulaire
        initMaterialInputs();
    }
    
    /**
     * Initialiser les boutons Material
     */
    function initMaterialButtons() {
        $('.vote-btn, .candidate-details-btn, .category-link').each(function() {
            const $btn = $(this);
            
            if (!$btn.hasClass('material-button')) {
                $btn.addClass('material-button');
                
                // Ajouter l'effet ripple
                $btn.on('click', function(e) {
                    createRipple(e, this);
                });
            }
        });
    }
    
    /**
     * Créer l'effet ripple Material
     */
    function createRipple(event, element) {
        const $element = $(element);
        const $ripple = $('<span class="ripple"></span>');
        
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        $ripple.css({
            width: size + 'px',
            height: size + 'px',
            left: x + 'px',
            top: y + 'px'
        });
        
        $element.append($ripple);
        
        setTimeout(() => {
            $ripple.remove();
        }, 600);
    }
    
    /**
     * Initialiser les champs Material
     */
    function initMaterialInputs() {
        $('input, select, textarea').each(function() {
            const $input = $(this);
            const $parent = $input.parent();
            
            if (!$parent.hasClass('material-input')) {
                $parent.addClass('material-input');
                
                $input.on('focus', function() {
                    $parent.addClass('focused');
                }).on('blur', function() {
                    if (!$(this).val()) {
                        $parent.removeClass('focused');
                    }
                });
                
                if ($input.val()) {
                    $parent.addClass('focused');
                }
            }
        });
    }
    
    /**
     * Initialiser les modales modernes
     */
    function initModernModals() {
        // Fermer les modales avec animation
        $('.voting-modal-close').off('click').on('click', function() {
            const $modal = $(this).closest('.voting-modal');
            closeModalWithAnimation($modal);
        });
        
        // Fermer en cliquant en dehors
        $('.voting-modal').off('click').on('click', function(e) {
            if (e.target === this) {
                closeModalWithAnimation($(this));
            }
        });
        
        // Fermer avec Escape
        $(document).off('keydown.modal').on('keydown.modal', function(e) {
            if (e.key === 'Escape') {
                closeAllModals();
            }
        });
        
        // Ajouter les styles CSS pour la gestion des modales
        if (!$('#modal-styles').length) {
            $('head').append(`
                <style id="modal-styles">
                .voting-modal {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    display: none;
                    justify-content: center;
                    align-items: center;
                    z-index: 1000;
                }
                
                .voting-modal.confirmation-modal {
                    z-index: 1001;
                }
                
                .voting-modal.candidates-modal {
                    z-index: 1000;
                }
                
                .voting-modal.details-modal {
                    z-index: 1000;
                }
                
                .voting-modal-content {
                    background: white;
                    border-radius: 12px;
                    padding: 24px;
                    max-width: 90%;
                    max-height: 90%;
                    overflow-y: auto;
                    position: relative;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                }
                
                .confirmation-modal .voting-modal-content {
                    max-width: 500px;
                    text-align: center;
                }
                
                .candidates-modal .voting-modal-content {
                    max-width: 800px;
                    max-height: 80vh;
                }
                
                .details-modal .voting-modal-content {
                    max-width: 600px;
                    max-height: 80vh;
                }
                
                body.modal-open {
                    overflow: hidden;
                }
                
                .modal-backdrop {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    z-index: 999;
                }
                </style>
            `);
        }
    }
    
    /**
     * Ouvrir une modale avec animation
     */
    function openModalWithAnimation($modal) {
        // Fermer toutes les autres modales d'abord
        closeAllModalsExcept($modal);
        
        // Ajouter la classe appropriée selon le type de modale
        if ($modal.attr('id') === 'vote-confirmation-modal') {
            $modal.addClass('confirmation-modal');
        } else if ($modal.attr('id') === 'candidates-modal') {
            $modal.addClass('candidates-modal');
        } else if ($modal.attr('id') === 'candidate-modal') {
            $modal.addClass('details-modal');
        }
        
        $modal.css('display', 'flex').hide().fadeIn(ANIMATION_CONFIG.duration.medium);
        
        const $content = $modal.find('.voting-modal-content');
        $content.css({
            transform: 'scale(0.8) translateY(-50px)',
            opacity: 0
        }).animate({
            opacity: 1
        }, {
            duration: ANIMATION_CONFIG.duration.medium,
            step: function(now) {
                const scale = 0.8 + (0.2 * now);
                const translateY = -50 + (50 * now);
                $(this).css('transform', `scale(${scale}) translateY(${translateY}px)`);
            }
        });
        
        $('body').addClass('modal-open');
        
        console.log('MODAL OPENED:', $modal.attr('id'));
    }
    
    /**
     * Fermer une modale avec animation
     */
    function closeModalWithAnimation($modal) {
        const $content = $modal.find('.voting-modal-content');
        
        $content.animate({
            opacity: 0
        }, {
            duration: ANIMATION_CONFIG.duration.fast,
            step: function(now) {
                const scale = 0.8 + (0.2 * now);
                const translateY = -50 + (50 * (1 - now));
                $(this).css('transform', `scale(${scale}) translateY(${translateY}px)`);
            },
            complete: function() {
                $modal.fadeOut(ANIMATION_CONFIG.duration.fast, function() {
                    // Nettoyer les classes
                    $modal.removeClass('confirmation-modal candidates-modal details-modal');
                    
                    // Vérifier s'il reste d'autres modales ouvertes
                    if ($('.voting-modal:visible').length === 0) {
                        $('body').removeClass('modal-open');
                    }
                });
            }
        });
        
        console.log('MODAL CLOSED:', $modal.attr('id'));
    }
    
    /**
     * Fermer toutes les modales
     */
    function closeAllModals() {
        $('.voting-modal:visible').each(function() {
            closeModalWithAnimation($(this));
        });
    }
    
    /**
     * Fermer toutes les modales sauf une
     */
    function closeAllModalsExcept($keepModal) {
        $('.voting-modal:visible').each(function() {
            const $modal = $(this);
            if (!$modal.is($keepModal)) {
                closeModalWithAnimation($modal);
            }
        });
    }
    
    /**
     * Initialiser les animations avancées
     */
    function initAdvancedAnimations() {
        // Animation des cartes au scroll
        $('.voting-candidate-card, .voting-category-card').each(function(index) {
            $(this).css({
                opacity: 0,
                transform: 'translateY(30px)'
            });
            
            setTimeout(() => {
                $(this).animate({
                    opacity: 1
                }, {
                    duration: ANIMATION_CONFIG.duration.slow,
                    step: function(now) {
                        const translateY = 30 - (30 * now);
                        $(this).css('transform', `translateY(${translateY}px)`);
                    }
                });
            }, index * 100);
        });
        
        // Animation des résultats
        animateResults();
    }
    
    /**
     * Animer les résultats
     */
    function animateResults() {
        $('.result-item').each(function(index) {
            const $item = $(this);
            const $bar = $item.find('.bar-fill');
            const finalWidth = $bar.attr('style')?.match(/width:\s*([^;]+)/)?.[1] || '0%';
            
            $item.css({
                opacity: 0,
                transform: 'translateX(-30px)'
            });
            
            setTimeout(() => {
                $item.animate({
                    opacity: 1
                }, {
                    duration: ANIMATION_CONFIG.duration.medium,
                    step: function(now) {
                        const translateX = -30 + (30 * now);
                        $(this).css('transform', `translateX(${translateX}px)`);
                    },
                    complete: function() {
                        // Animer la barre de progression
                        $bar.css('width', '0%').animate({
                            width: finalWidth
                        }, {
                            duration: ANIMATION_CONFIG.duration.extra,
                            easing: 'easeOutQuad' // Utiliser une fonction d'easing standard
                        });
                    }
                });
            }, index * 150);
        });
    }
    
    /**
     * Initialiser les événements de vote
     */
    function initVoteEvents() {
        // Vote avec animation
        $(document).off('click.vote', '.vote-btn').on('click.vote', '.vote-btn', function(e) {
            e.preventDefault();
            
            // Permettre le vote sans connexion
            
            const $btn = $(this);
            const candidateId = $btn.data('candidate-id');
            const categoryId = $btn.data('category-id');
            
            // Animation du bouton
            animateButtonClick($btn);
            
            showVoteConfirmation(candidateId, categoryId);
        });
        
        // Voir les candidats d'une catégorie
        $(document).off('click.category', '.view-candidates-btn').on('click.category', '.view-candidates-btn', function(e) {
            e.preventDefault();
            
            const categoryId = $(this).data('category-id');
            const categoryName = $(this).data('category-name');
            
            if (categoryId) {
                showCategoryCandidates(categoryId, categoryName);
            }
        });
        
        // Détails du candidat avec animation
        $(document).off('click.details', '.candidate-details-btn, .candidate-image, .details-btn-modal').on('click.details', '.candidate-details-btn, .candidate-image, .details-btn-modal', function(e) {
            e.preventDefault();
            
            const candidateId = $(this).data('candidate-id') || 
                               $(this).closest('.voting-candidate-card, .candidate-card-modal').data('candidate-id');
            
            if (candidateId) {
                showCandidateDetailsWithAnimation(candidateId);
            }
        });
        
        // Vote depuis la modale des candidats
        $(document).off('click.vote-modal', '.vote-btn-modal').on('click.vote-modal', '.vote-btn-modal', function(e) {
            e.preventDefault();
            
            // Permettre le vote rapide depuis la modale sans connexion
            
            const $btn = $(this);
            const candidateId = $btn.data('candidate-id');
            const categoryId = $btn.data('category-id');
            
            // Animation du bouton
            animateButtonClick($btn);
            
            showVoteConfirmation(candidateId, categoryId);
        });
        
        // Confirmation de vote
        $('#confirm-vote').off('click').on('click', function() {
            if (currentCandidateId && currentCategoryId) {
                castVoteWithAnimation(currentCandidateId, currentCategoryId);
            }
        });
        
        // Annulation de vote
        $('#cancel-vote').off('click').on('click', function() {
            closeModalWithAnimation($('#vote-confirmation-modal'));
        });
    }
    
    /**
     * Animer un clic de bouton
     */
    function animateButtonClick($btn) {
        $btn.css('transform', 'scale(0.95)');
        setTimeout(() => {
            $btn.css('transform', 'scale(1)');
        }, 150);
    }
    
    /**
     * Afficher la confirmation de vote avec animation
     */
    function showVoteConfirmation(candidateId, categoryId) {
        currentCandidateId = candidateId;
        currentCategoryId = categoryId;
        
        console.log('VOTE: Affichage de la confirmation de vote pour le candidat:', candidateId);
        
        showLoadingSpinner();
        
        $.ajax({
            url: votingSystem.ajaxUrl,
            type: 'POST',
            data: {
                action: 'get_candidate_details',
                candidate_id: candidateId,
                nonce: votingSystem.nonce
            },
            success: function(response) {
                hideLoadingSpinner();
                
                if (response.success) {
                    const candidate = response.data;
                    const securePhoto = getSecureImageUrl(candidate.photo, 'candidate');
                    $('#vote-confirmation-text').html(`
                        <div class="confirmation-content">
                            <div class="candidate-preview">
                                <img src="${securePhoto}" alt="${candidate.name}" class="preview-photo" onerror="this.src='${DEFAULT_IMAGES.candidate}'">
                                <div class="preview-info">
                                    <h4>${candidate.name}</h4>
                                    <p>${candidate.category_name}</p>
                                </div>
                            </div>
                            <p>Êtes-vous sûr de vouloir voter pour ce candidat ?</p>
                        </div>
                    `);
                    
                    // Ouvrir la modale de confirmation (elle fermera automatiquement les autres)
                    openModalWithAnimation($('#vote-confirmation-modal'));
                } else {
                    showAnimatedMessage('error', response.data);
                }
            },
            error: function() {
                hideLoadingSpinner();
                showAnimatedMessage('error', votingSystem.strings.voteError);
            }
        });
    }
    
    /**
     * Voter avec animation
     */
    function castVoteWithAnimation(candidateId, categoryId) {
        if (isVoting) return;
        
        isVoting = true;
        showLoadingSpinner();
        
        // Désactiver tous les boutons de vote pendant le traitement
        $('.vote-btn, .vote-btn-modal').prop('disabled', true);
        
        $.ajax({
            url: votingSystem.ajaxUrl,
            type: 'POST',
            data: {
                action: 'cast_vote',
                candidate_id: candidateId,
                category_id: categoryId,
                nonce: votingSystem.nonce
            },
            success: function(response) {
                hideLoadingSpinner();
                isVoting = false;
                
                if (response.success) {
                    console.log('SUCCESS: Vote réussi:', response.data);
                    
                    // Animation de succès immédiate
                    showVoteSuccessAnimation(candidateId);
                    
                    // Message de succès avec animation
                    showAnimatedMessage('success', response.data.message || 'Vote enregistré avec succès !');
                    
                    // Mettre à jour l'interface avec animation
                    updateVoteInterfaceWithAnimation(candidateId, categoryId, response.data);
                    
                    // Fermer toutes les modales avec délai
                    setTimeout(() => {
                        closeAllModals();
                    }, 2000);
                    
                    // Recharger la page après un délai plus long
                    setTimeout(() => {
                        console.log('RELOAD: Rechargement de la page...');
                        location.reload();
                    }, 4000);
                } else {
                    console.error('ERROR: Erreur de vote:', response.data);
                    showAnimatedMessage('error', response.data || 'Erreur lors du vote');
                    
                    // Réactiver les boutons en cas d'erreur
                    $('.vote-btn, .vote-btn-modal').prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX ERROR:', {xhr, status, error});
                hideLoadingSpinner();
                isVoting = false;
                showAnimatedMessage('error', 'Erreur de connexion. Veuillez réessayer.');
                
                // Réactiver les boutons en cas d'erreur
                $('.vote-btn, .vote-btn-modal').prop('disabled', false);
            }
        });
    }
    
    /**
     * Animation de succès du vote
     */
    function showVoteSuccessAnimation(candidateId) {
        console.log('SUCCESS ANIMATION: Animation de succès pour le candidat:', candidateId);
        
        const $card = $(`.voting-candidate-card[data-candidate-id=\"${candidateId}\"]`);
        
        if ($card.length === 0) {
            console.warn('WARNING: Carte du candidat non trouvée pour l\'animation');
            return;
        }
        
        // Créer l'effet de confettis
        createConfettiEffect($card);
        
        // Animation de la carte avec effet de pulsation
        $card.addClass('vote-success').css({
            transform: 'scale(1.05)',
            boxShadow: '0 10px 30px rgba(25, 118, 210, 0.3)',
            border: '3px solid #4CAF50'
        });
        
        // Ajouter un effet de brillance
        const $shine = $('<div class="vote-shine"></div>');
        $card.append($shine);
        
        $shine.css({
            position: 'absolute',
            top: 0,
            left: '-100%',
            width: '100%',
            height: '100%',
            background: 'linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent)',
            animation: 'shine 1s ease-in-out'
        });
        
        // Animation de retour à la normale
        setTimeout(() => {
            $card.css({
                transform: 'scale(1)',
                boxShadow: '0 4px 20px rgba(0,0,0,0.1)',
                border: '3px solid #4CAF50'
            });
            $shine.remove();
        }, 1000);
        
        // Ajouter des styles CSS pour l'animation de brillance
        if (!$('#vote-shine-styles').length) {
            $('head').append(`
                <style id="vote-shine-styles">
                @keyframes shine {
                    0% { left: -100%; }
                    100% { left: 100%; }
                }
                .vote-success {
                    transition: all 0.3s ease;
                }
                </style>
            `);
        }
    }
    
    /**
     * Créer un effet de confettis
     */
    function createConfettiEffect($target) {
        const colors = ['#1976d2', '#ff9800', '#4caf50', '#f44336', '#9c27b0'];
        const rect = $target[0].getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        
        for (let i = 0; i < 50; i++) {
            const $confetti = $('<div class="confetti"></div>');
            const color = colors[Math.floor(Math.random() * colors.length)];
            const size = Math.random() * 8 + 4;
            const x = centerX + (Math.random() - 0.5) * 200;
            const y = centerY + (Math.random() - 0.5) * 200;
            const rotation = Math.random() * 360;
            
            $confetti.css({
                position: 'fixed',
                left: centerX + 'px',
                top: centerY + 'px',
                width: size + 'px',
                height: size + 'px',
                backgroundColor: color,
                borderRadius: '50%',
                pointerEvents: 'none',
                zIndex: 10000,
                transform: `rotate(${rotation}deg)`
            });
            
            $('body').append($confetti);
            
            $confetti.animate({
                left: x + 'px',
                top: y + 'px',
                opacity: 0
            }, {
                duration: 1500,
                easing: 'easeOutCubic', // Utiliser une fonction d'easing standard
                complete: function() {
                    $(this).remove();
                }
            });
        }
    }
    
    /**
     * Afficher les détails du candidat avec animation
     */
    function showCandidateDetailsWithAnimation(candidateId) {
        showLoadingSpinner();
        
        $.ajax({
            url: votingSystem.ajaxUrl,
            type: 'POST',
            data: {
                action: 'get_candidate_details',
                candidate_id: candidateId,
                nonce: votingSystem.nonce
            },
            success: function(response) {
                hideLoadingSpinner();
                
                if (response.success) {
                    const candidate = response.data;
                    populateCandidateModalWithAnimation(candidate);
                    openModalWithAnimation($('#candidate-modal'));
                } else {
                    showAnimatedMessage('error', response.data);
                }
            },
            error: function() {
                hideLoadingSpinner();
                showAnimatedMessage('error', votingSystem.strings.voteError);
            }
        });
    }
    
    /**
     * Remplir la modale avec animation
     */
    function populateCandidateModalWithAnimation(candidate) {
        // Remplir les données avec image sécurisée
        const securePhoto = getSecureImageUrl(candidate.photo, 'candidate');
        $('#candidate-photo').attr('src', securePhoto).attr('onerror', `this.src='${DEFAULT_IMAGES.candidate}'`);
        $('#candidate-name').text(candidate.name);
        $('#candidate-category').text(candidate.category_name);
        $('#candidate-votes').text(candidate.vote_count);
        $('#candidate-bio').text(candidate.biography || 'Aucune biographie disponible.');
        
        // Gérer la galerie avec animation
        const $gallery = $('#candidate-gallery');
        $gallery.empty();
        
        if (candidate.gallery && candidate.gallery.length > 0) {
            $gallery.append('<h4>Galerie</h4>');
            const $galleryGrid = $('<div class=\"gallery-grid\"></div>');
            
            candidate.gallery.forEach((image, index) => {
                const $item = $(`
                    <div class=\"gallery-item\" style=\"opacity: 0; transform: scale(0.8);\">
                        <img src=\"${image}\" alt=\"${candidate.name}\">
                    </div>
                `);
                
                $galleryGrid.append($item);
                
                setTimeout(() => {
                    $item.animate({
                        opacity: 1
                    }, {
                        duration: ANIMATION_CONFIG.duration.medium,
                        step: function(now) {
                            const scale = 0.8 + (0.2 * now);
                            $(this).css('transform', `scale(${scale})`);
                        }
                    });
                }, index * 100);
            });
            
            $gallery.append($galleryGrid);
        }
        
        // Gérer les boutons d'action
        updateModalButtons(candidate);
        
        currentCategoryId = candidate.category_id;
    }
    
    /**
     * Afficher les candidats d'une catégorie
     */
    function showCategoryCandidates(categoryId, categoryName) {
        console.log('LOADING: Chargement des candidats pour la catégorie:', categoryId, categoryName);
        console.log('AJAX URL:', votingSystem.ajaxUrl);
        console.log('NONCE:', votingSystem.nonce);
        console.log('VOTING SYSTEM:', votingSystem);
        
        // Vérifier que les variables sont bien définies
        if (!votingSystem || !votingSystem.ajaxUrl) {
            console.error('ERROR: VotingSystem object ou ajaxUrl non défini');
            showAnimatedMessage('error', 'Erreur de configuration JavaScript');
            return;
        }
        
        showLoadingSpinner();
        
        $.ajax({
            url: votingSystem.ajaxUrl,
            type: 'POST',
            data: {
                action: 'get_category_candidates',
                category_id: categoryId,
                nonce: votingSystem.nonce
            },
            success: function(response) {
                console.log('AJAX RESPONSE:', response);
                hideLoadingSpinner();
                
                if (response.success) {
                    populateCandidatesModal(response.data);
                    openModalWithAnimation($('#candidates-modal'));
                } else {
                    console.error('RESPONSE ERROR:', response.data);
                    showAnimatedMessage('error', response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX ERROR:', {xhr, status, error});
                console.error('SERVER RESPONSE:', xhr.responseText);
                hideLoadingSpinner();
                showAnimatedMessage('error', 'Erreur lors du chargement des candidats: ' + error);
            }
        });
    }
    
    /**
     * Remplir la modale des candidats
     */
    function populateCandidatesModal(data) {
        const { category, candidates, user_has_voted, is_logged_in } = data;
        
        // Mettre à jour le titre et la description
        $('#candidates-modal-title').text(category.name);
        $('#candidates-modal-description').text(category.description || '');
        
        // Générer le HTML des candidats
        const $content = $('#candidates-modal-content');
        $content.empty();
        
        if (candidates.length === 0) {
            $content.html('<p style="text-align: center; padding: 40px; color: var(--md-on-surface-variant);">Aucun candidat dans cette catégorie.</p>');
            return;
        }
        
        candidates.forEach((candidate, index) => {
            const securePhoto = getSecureImageUrl(candidate.photo, 'candidate');
            const $card = $(`
                <div class="candidate-card-modal" data-candidate-id="${candidate.id}" style="opacity: 0; transform: translateY(30px);">
                    <div class="candidate-image-modal" data-candidate-id="${candidate.id}">
                        <img src="${securePhoto}" alt="${candidate.name}" onerror="this.src='${DEFAULT_IMAGES.candidate}'">
                        ${candidate.is_voted_for ? '<div class="voted-badge"></div>' : ''}
                    </div>
                    <div class="candidate-content-modal">
                        <h4>${candidate.name}</h4>
                        <div class="candidate-votes-modal">${candidate.vote_count} vote${candidate.vote_count !== 1 ? 's' : ''}</div>
                        <div class="candidate-actions-modal">
                            <button class="details-btn-modal" data-candidate-id="${candidate.id}">
                                Détails
                            </button>
                            ${candidate.can_vote ? 
                                `<button class="vote-btn-modal" data-candidate-id="${candidate.id}" data-category-id="${category.id}">
                                    Voter
                                </button>` : 
                                `<button class="vote-btn-modal" disabled>
                                    ${user_has_voted ? 'Voté' : 'Non connecté'}
                                </button>`
                            }
                        </div>
                    </div>
                </div>
            `);
            
            $content.append($card);
            
            // Animer l'apparition avec délai
            setTimeout(() => {
                $card.animate({
                    opacity: 1
                }, {
                    duration: ANIMATION_CONFIG.duration.medium,
                    step: function(now) {
                        const translateY = 30 - (30 * now);
                        $(this).css('transform', `translateY(${translateY}px)`);
                    }
                });
            }, index * 100);
        });
    }
    
    /**
     * Mettre à jour les boutons de la modale
     */
    function updateModalButtons(candidate) {
        const $voteButton = $('#vote-button');
        const $removeVoteButton = $('#remove-vote-button');
        const $statusMessage = $('#vote-status-message');
        
        $voteButton.hide();
        $removeVoteButton.hide();
        $statusMessage.removeClass('success error').text('');
        
        if (candidate.has_voted) {
            $removeVoteButton.show().css({
                opacity: 0,
                transform: 'translateY(20px)'
            }).animate({
                opacity: 1
            }, {
                duration: ANIMATION_CONFIG.duration.medium,
                step: function(now) {
                    const translateY = 20 - (20 * now);
                    $(this).css('transform', `translateY(${translateY}px)`);
                }
            });
            
            $statusMessage.addClass('success').text('Vous avez déjà voté pour ce candidat.');
        } else if (candidate.can_vote) {
            $voteButton.show().css({
                opacity: 0,
                transform: 'translateY(20px)'
            }).animate({
                opacity: 1
            }, {
                duration: ANIMATION_CONFIG.duration.medium,
                step: function(now) {
                    const translateY = 20 - (20 * now);
                    $(this).css('transform', `translateY(${translateY}px)`);
                }
            });
            
            $voteButton.data('candidate-id', candidate.id);
            $voteButton.data('category-id', candidate.category_id);
        } else {
            $statusMessage.addClass('error').text('Vous ne pouvez pas voter pour le moment.');
        }
    }
    
    /**
     * Mettre à jour l'interface après vote avec animation
     */
    function updateVoteInterfaceWithAnimation(candidateId, categoryId, data) {
        const $card = $(`.voting-candidate-card[data-candidate-id=\"${candidateId}\"]`);
        
        // Mettre à jour le compteur de votes avec animation
        const $voteCount = $card.find('.candidate-votes');
        $voteCount.css('transform', 'scale(1.2)').animate({
            scale: 1
        }, {
            duration: ANIMATION_CONFIG.duration.medium,
            step: function(now) {
                const scale = 1.2 - (0.2 * now);
                $(this).css('transform', `scale(${scale})`);
            }
        });
        
        $voteCount.text(`${data.vote_count} vote${data.vote_count > 1 ? 's' : ''}`);
        
        // Ajouter le badge de vote avec animation
        if (!$card.find('.voted-badge').length) {
            const $badge = $('<div class=\"voted-badge\"></div>');
            $card.find('.candidate-image').append($badge);
            
            $badge.css({
                opacity: 0,
                transform: 'scale(0)'
            }).animate({
                opacity: 1
            }, {
                duration: ANIMATION_CONFIG.duration.slow,
                step: function(now) {
                    const scale = now * 1.1;
                    $(this).css('transform', `scale(${scale})`);
                }
            });
        }
        
        // Désactiver tous les boutons de vote de la catégorie
        $(`.vote-btn[data-category-id=\"${categoryId}\"]`).each(function() {
            $(this).prop('disabled', true).text('Voté').addClass('voted');
        });
    }
    
    /**
     * Initialiser les sélecteurs de catégories
     */
    function initCategorySelectors() {
        $('#category-select').off('change').on('change', function() {
            const categoryId = $(this).val();
            showLoadingSpinner();
            
            if (categoryId) {
                loadCategoryResultsWithAnimation(categoryId);
            } else {
                loadAllResultsWithAnimation();
            }
        });
    }
    
    /**
     * Charger les résultats d'une catégorie avec animation
     */
    function loadCategoryResultsWithAnimation(categoryId) {
        const $resultsContent = $('#results-content');
        
        $resultsContent.animate({
            opacity: 0
        }, ANIMATION_CONFIG.duration.fast, function() {
            $(this).html('<div class=\"voting-loading\">Chargement des résultats...</div>');
            
            $.ajax({
                url: votingSystem.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'get_category_results',
                    category_id: categoryId,
                    nonce: votingSystem.nonce
                },
                success: function(response) {
                    hideLoadingSpinner();
                    
                    if (response.success) {
                        $resultsContent.html(response.data).animate({
                            opacity: 1
                        }, ANIMATION_CONFIG.duration.medium, function() {
                            animateResults();
                            initCharts();
                        });
                    } else {
                        $resultsContent.html('<p class=\"voting-message error\">Erreur lors du chargement des résultats.</p>').animate({
                            opacity: 1
                        }, ANIMATION_CONFIG.duration.medium);
                    }
                },
                error: function() {
                    hideLoadingSpinner();
                    $resultsContent.html('<p class=\"voting-message error\">Erreur lors du chargement des résultats.</p>').animate({
                        opacity: 1
                    }, ANIMATION_CONFIG.duration.medium);
                }
            });
        });
    }
    
    /**
     * Initialiser les galeries d'images
     */
    function initImageGalleries() {
        $(document).off('click.gallery', '.gallery-item img').on('click.gallery', '.gallery-item img', function() {
            const src = $(this).attr('src');
            showImageModalWithAnimation(src);
        });
    }
    
    /**
     * Afficher une modale d'image avec animation
     */
    function showImageModalWithAnimation(src) {
        const $imageModal = $(`
            <div class=\"voting-modal\" id=\"image-modal\">
                <div class=\"voting-modal-content image-modal-content\">
                    <span class=\"voting-modal-close\">&times;</span>
                    <img src=\"${src}\" class=\"modal-image\" style=\"opacity: 0; transform: scale(0.8);\">
                </div>
            </div>
        `);
        
        $('body').append($imageModal);
        
        openModalWithAnimation($imageModal);
        
        // Animer l'image
        const $img = $imageModal.find('.modal-image');
        setTimeout(() => {
            $img.animate({
                opacity: 1
            }, {
                duration: ANIMATION_CONFIG.duration.medium,
                step: function(now) {
                    const scale = 0.8 + (0.2 * now);
                    $(this).css('transform', `scale(${scale})`);
                }
            });
        }, 100);
        
        // Fermer la modale
        $imageModal.find('.voting-modal-close').on('click', function() {
            closeModalWithAnimation($imageModal);
            setTimeout(() => {
                $imageModal.remove();
            }, ANIMATION_CONFIG.duration.medium);
        });
        
        $imageModal.on('click', function(e) {
            if (e.target === this) {
                closeModalWithAnimation($imageModal);
                setTimeout(() => {
                    $imageModal.remove();
                }, ANIMATION_CONFIG.duration.medium);
            }
        });
    }
    
    /**
     * Initialiser les graphiques
     */
    function initCharts() {
        // Si Chart.js est disponible, créer des graphiques animés
        if (typeof Chart !== 'undefined') {
            $('.results-list').each(function() {
                createAnimatedChart(this);
            });
        }
    }
    
    /**
     * Créer un graphique animé
     */
    function createAnimatedChart(container) {
        const $container = $(container);
        const results = [];
        
        $container.find('.result-item').each(function() {
            const name = $(this).find('.candidate-info h3').text();
            const votes = parseInt($(this).find('.vote-count').text()) || 0;
            results.push({ name, votes });
        });
        
        if (results.length === 0) return;
        
        // Créer un canvas pour le graphique
        const $chartContainer = $('<div class=\"chart-container\"><canvas id=\"chart-' + Date.now() + '\"></canvas></div>');
        $container.before($chartContainer);
        
        const ctx = $chartContainer.find('canvas')[0].getContext('2d');
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: results.map(r => r.name),
                datasets: [{
                    data: results.map(r => r.votes),
                    backgroundColor: [
                        '#1976d2', '#ff9800', '#4caf50', '#f44336', '#9c27b0',
                        '#00bcd4', '#795548', '#607d8b', '#e91e63', '#3f51b5'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 2000
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    /**
     * Initialiser Owl Carousel pour les catégories de vote - Configuration Luxury
     */
    function initOwlCarousel() {
        console.log('OWL CAROUSEL: Initialisation d\'Owl Carousel pour les catégories');
        
        // Vérifier que Owl Carousel est chargé
        if (typeof $.fn.owlCarousel === 'undefined') {
            console.warn('WARNING: Owl Carousel non disponible, utilisation de la grille standard');
            return;
        }
        
        // Chercher le conteneur carousel
        const $carousel = $('.voting-categories-carousel');
        
        if ($carousel.length === 0) {
            console.log('INFO: Aucun carousel de catégories trouvé sur cette page');
            return;
        }
        
        console.log('SUCCESS: Carousel trouvé, initialisation...');
        
        // Configuration luxury du carousel
        $carousel.owlCarousel({
            items: 3,
            loop: true,
            margin: 32,
            nav: true,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            smartSpeed: 800,
            animateIn: 'fadeIn',
            animateOut: 'fadeOut',
            navText: [
                '<i data-lucide="chevron-left" style="stroke: currentColor; stroke-width: 3;"></i>',
                '<i data-lucide="chevron-right" style="stroke: currentColor; stroke-width: 3;"></i>'
            ],
            responsive: {
                0: {
                    items: 1,
                    margin: 16,
                    nav: true,
                    dots: true
                },
                768: {
                    items: 2,
                    margin: 24,
                    nav: true,
                    dots: true
                },
                1024: {
                    items: 3,
                    margin: 32,
                    nav: true,
                    dots: true
                }
            },
            onInitialized: function(event) {
                console.log('CAROUSEL INIT: Carousel initialisé avec', event.item.count, 'éléments');
                
                // Réinitialiser les icônes Lucide après l'initialisation
                if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
                    setTimeout(() => {
                        lucide.createIcons();
                        console.log('ICONS RELOAD: Icônes Lucide réinitialisées dans le carousel');
                    }, 100);
                }
                
                // Ajouter des effets personnalisés
                addCarouselLuxuryEffects();
            },
            onChanged: function(event) {
                // Réinitialiser les icônes Lucide après changement de slide
                if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
                    setTimeout(() => {
                        lucide.createIcons();
                    }, 100);
                }
            }
        });
        
        // Ajouter les événements personnalisés
        $carousel.on('mouseenter', '.owl-item', function() {
            if (!$(this).hasClass('active')) {
                $(this).find('.voting-category-card').css({
                    'opacity': '0.9',
                    'transform': 'scale(0.98)'
                });
            }
        }).on('mouseleave', '.owl-item', function() {
            if (!$(this).hasClass('active')) {
                $(this).find('.voting-category-card').css({
                    'opacity': '0.7',
                    'transform': 'scale(0.95)'
                });
            }
        });
        
        console.log('LUXURY CAROUSEL: Carousel luxury configuré avec autoplay et 3 slides visibles');
    }
    
    /**
     * Ajouter des effets luxury personnalisés au carousel
     */
    function addCarouselLuxuryEffects() {
        const $carousel = $('.voting-categories-carousel');
        
        // Effet de particules doré sur les slides actifs
        $carousel.find('.owl-item.active').each(function() {
            const $item = $(this);
            
            // Créer des particules dorées
            for (let i = 0; i < 5; i++) {
                const $particle = $('<div class="gold-particle"></div>');
                $particle.css({
                    position: 'absolute',
                    width: '4px',
                    height: '4px',
                    background: 'var(--luxury-gold)',
                    borderRadius: '50%',
                    pointerEvents: 'none',
                    zIndex: 10,
                    top: Math.random() * 100 + '%',
                    left: Math.random() * 100 + '%',
                    opacity: 0,
                    animation: `goldParticle ${2 + Math.random() * 3}s infinite ease-in-out ${Math.random() * 2}s`
                });
                
                $item.find('.voting-category-card').append($particle);
            }
        });
        
        // Ajouter les styles d'animation des particules
        if (!$('#carousel-luxury-effects').length) {
            $('head').append(`
                <style id="carousel-luxury-effects">
                @keyframes goldParticle {
                    0%, 100% {
                        opacity: 0;
                        transform: translateY(0) scale(0);
                    }
                    50% {
                        opacity: 0.8;
                        transform: translateY(-20px) scale(1);
                    }
                }
                
                .voting-categories-carousel .owl-item.center .voting-category-card {
                    transform: scale(1.05) !important;
                    opacity: 1 !important;
                    box-shadow: var(--luxury-shadow-glow) !important;
                }
                
                .voting-categories-carousel .owl-nav button {
                    transition: all var(--luxury-transition-medium) !important;
                }
                
                .voting-categories-carousel .owl-nav button:hover {
                    background: linear-gradient(135deg, var(--luxury-gold-accent) 0%, var(--luxury-gold) 100%) !important;
                    box-shadow: 0 0 30px rgba(212, 175, 55, 0.6) !important;
                }
                
                .voting-categories-carousel .owl-dots button:hover,
                .voting-categories-carousel .owl-dots button.active {
                    box-shadow: 0 0 20px rgba(212, 175, 55, 0.8) !important;
                }
                </style>
            `);
        }
    }
    
    /**
     * Initialiser les gestes tactiles
     */
    function initGestures() {
        // Swipe pour les galeries
        $('.gallery-grid').each(function() {
            let startX = 0;
            let startY = 0;
            
            $(this).on('touchstart', function(e) {
                startX = e.originalEvent.touches[0].clientX;
                startY = e.originalEvent.touches[0].clientY;
            });
            
            $(this).on('touchend', function(e) {
                const endX = e.originalEvent.changedTouches[0].clientX;
                const endY = e.originalEvent.changedTouches[0].clientY;
                const diffX = startX - endX;
                const diffY = startY - endY;
                
                if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                    if (diffX > 0) {
                        // Swipe left
                        console.log('Swipe left');
                    } else {
                        // Swipe right
                        console.log('Swipe right');
                    }
                }
            });
        });
    }
    
    /**
     * Initialiser l'effet ripple
     */
    function initRippleEffect() {
        // Ajouter les styles CSS pour l'effet ripple
        if (!$('#ripple-styles').length) {
            $('head').append(`
                <style id=\"ripple-styles\">
                .ripple {
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.6);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    pointer-events: none;
                }
                
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                </style>
            `);
        }
    }
    
    /**
     * Initialiser les effets parallax
     */
    function initParallaxEffects() {
        // Effet parallax désactivé pour éviter l'animation de scroll sur les images
        // $(window).on('scroll', function() {
        //     const scrolled = $(this).scrollTop();
        //     const rate = scrolled * -0.5;
        //     
        //     $('.category-image, .candidate-image').each(function() {
        //         $(this).find('img').css('transform', `translateY(${rate}px)`);
        //     });
        // });
    }
    
    /**
     * Initialiser les barres de progression
     */
    function initProgressBars() {
        $('.result-bar .bar-fill').each(function() {
            const $bar = $(this);
            const width = $bar.attr('style')?.match(/width:\s*([^;]+)/)?.[1] || '0%';
            
            $bar.css('width', '0%');
            
            setTimeout(() => {
                $bar.animate({
                    width: width
                }, {
                    duration: 1500,
                    easing: 'easeOutQuad' // Utiliser une fonction d'easing standard
                });
            }, 500);
        });
    }
    
    /**
     * Initialiser l'observateur d'intersection pour les animations
     */
    function initIntersectionObserver() {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        $(entry.target).addClass('animate-in');
                    }
                });
            });
            
            $('.voting-candidate-card, .voting-category-card, .result-item').each(function() {
                observer.observe(this);
            });
        }
    }
    
    /**
     * Afficher un message animé
     */
    function showAnimatedMessage(type, message) {
        console.log(`MESSAGE ${type.toUpperCase()}:`, message);
        
        const $message = $(`
            <div class="voting-message ${type}" style="opacity: 0; transform: translateY(-20px); position: fixed; top: 20px; right: 20px; z-index: 10000; max-width: 400px; padding: 16px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div class="message-icon" style="font-size: 24px;">
                        ${type === 'success' ? '[OK]' : type === 'error' ? '[ERROR]' : type === 'warning' ? '[WARNING]' : '[INFO]'}
                    </div>
                    <div class="message-content">
                        <div style="font-weight: 600; margin-bottom: 4px;">
                            ${type === 'success' ? 'Succès' : type === 'error' ? 'Erreur' : type === 'warning' ? 'Attention' : 'Information'}
                        </div>
                        <div>${message}</div>
                    </div>
                    <button type="button" class="close-message" style="background: none; border: none; font-size: 20px; cursor: pointer; color: inherit; opacity: 0.7;">&times;</button>
                </div>
            </div>
        `);
        
        // Supprimer les anciens messages
        $('.voting-message').remove();
        
        // Ajouter le nouveau message
        $('body').append($message);
        
        // Animer l'apparition
        $message.animate({
            opacity: 1
        }, {
            duration: ANIMATION_CONFIG.duration.medium,
            step: function(now) {
                const translateY = -20 + (20 * now);
                $(this).css('transform', `translateY(${translateY}px)`);
            }
        });
        
        // Auto-fermeture après 6 secondes pour les messages de succès
        const autoCloseDelay = type === 'success' ? 6000 : 5000;
        setTimeout(() => {
            $message.animate({
                opacity: 0
            }, {
                duration: ANIMATION_CONFIG.duration.medium,
                step: function(now) {
                    const translateY = -20 * (1 - now);
                    $(this).css('transform', `translateY(${translateY}px)`);
                },
                complete: function() {
                    $(this).remove();
                }
            });
        }, autoCloseDelay);
        
        // Fermer manuellement
        $message.find('.close-message').on('click', function() {
            const $msg = $(this).closest('.voting-message');
            $msg.animate({
                opacity: 0
            }, {
                duration: ANIMATION_CONFIG.duration.fast,
                complete: function() {
                    $(this).remove();
                }
            });
        });
        
        // Ajouter les styles CSS pour les messages
        if (!$('#voting-message-styles').length) {
            $('head').append(`
                <style id="voting-message-styles">
                .voting-message.success {
                    background: linear-gradient(135deg, #4CAF50, #45a049);
                    color: white;
                }
                .voting-message.error {
                    background: linear-gradient(135deg, #f44336, #d32f2f);
                    color: white;
                }
                .voting-message.warning {
                    background: linear-gradient(135deg, #ff9800, #f57c00);
                    color: white;
                }
                .voting-message.info {
                    background: linear-gradient(135deg, #2196F3, #1976D2);
                    color: white;
                }
                .close-message:hover {
                    opacity: 1 !important;
                }
                </style>
            `);
        }
    }
    
    /**
     * Afficher le spinner de chargement
     */
    function showLoadingSpinner() {
        if (!$('#voting-loading-overlay').length) {
            const $overlay = $(`
                <div id=\"voting-loading-overlay\">
                    <div class=\"loading-spinner\">
                        <div class=\"spinner\"></div>
                        <p>Chargement...</p>
                    </div>
                </div>
            `);
            
            $('body').append($overlay);
            $overlay.fadeIn(ANIMATION_CONFIG.duration.fast);
        }
    }
    
    /**
     * Masquer le spinner de chargement
     */
    function hideLoadingSpinner() {
        $('#voting-loading-overlay').fadeOut(ANIMATION_CONFIG.duration.fast, function() {
            $(this).remove();
        });
    }
    
    // Exposer les fonctions publiques
    window.VotingSystemModern = {
        showMessage: showAnimatedMessage,
        showModal: openModalWithAnimation,
        closeModal: closeModalWithAnimation,
        castVote: castVoteWithAnimation,
        showCandidateDetails: showCandidateDetailsWithAnimation,
        createRipple: createRipple,
        animateResults: animateResults
    };
    
})(jQuery);