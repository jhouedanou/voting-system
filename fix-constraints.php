<?php
/**
 * Script pour corriger les contraintes de la table des votes
 * À exécuter une seule fois pour nettoyer les contraintes problématiques
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    require_once('../../../../wp-config.php');
}

global $wpdb;

$votes_table = $wpdb->prefix . 'vote_votes';

echo "Nettoyage des contraintes sur la table $votes_table...\n";

// Supprimer toutes les contraintes uniques problématiques
$queries = [
    "ALTER TABLE $votes_table DROP INDEX IF EXISTS unique_vote",
    "ALTER TABLE $votes_table DROP INDEX IF EXISTS unique_user_vote", 
    "ALTER TABLE $votes_table DROP INDEX IF EXISTS unique_ip_vote"
];

foreach ($queries as $query) {
    $result = $wpdb->query($query);
    if ($result === false) {
        echo "Erreur lors de l'exécution: $query\n";
        echo "Erreur MySQL: " . $wpdb->last_error . "\n";
    } else {
        echo "✓ Exécuté: $query\n";
    }
}

// Ajouter les nouveaux index non-uniques s'ils n'existent pas
$index_queries = [
    "ALTER TABLE $votes_table ADD KEY user_id_category (user_id, category_id)",
    "ALTER TABLE $votes_table ADD KEY ip_address_category (ip_address, category_id)"
];

foreach ($index_queries as $query) {
    $result = $wpdb->query($query);
    if ($result === false) {
        // Si l'erreur est "Duplicate key name", c'est normal, l'index existe déjà
        if (strpos($wpdb->last_error, 'Duplicate key name') === false) {
            echo "Erreur lors de l'exécution: $query\n";
            echo "Erreur MySQL: " . $wpdb->last_error . "\n";
        } else {
            echo "✓ Index déjà existant: $query\n";
        }
    } else {
        echo "✓ Exécuté: $query\n";
    }
}

echo "\nNettoyage terminé. Vous pouvez maintenant voter sans erreur de contrainte unique.\n";