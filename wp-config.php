<?php
/** Configuration de base de WordPress */

// ** Réglages MySQL ** //
define( 'DB_NAME', 'wordpress' );       // Nom de la base de données
define( 'DB_USER', 'root' );            // Nom d’utilisateur MySQL
define( 'DB_PASSWORD', '' );            // Mot de passe MySQL (à remplir si tu en as un)
define( 'DB_HOST', 'localhost' );       // Adresse du serveur MySQL

define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/** Clés uniques d’authentification et salage. */
define('AUTH_KEY',         'put your unique phrase here');
define('SECURE_AUTH_KEY',  'put your unique phrase here');
define('LOGGED_IN_KEY',    'put your unique phrase here');
define('NONCE_KEY',        'put your unique phrase here');
define('AUTH_SALT',        'put your unique phrase here');
define('SECURE_AUTH_SALT', 'put your unique phrase here');
define('LOGGED_IN_SALT',   'put your unique phrase here');
define('NONCE_SALT',       'put your unique phrase here');

/**
 * Préfixe de table pour la base de données WordPress.
 */
$table_prefix = 'wp_';

/**
 * Pour les développeurs : le mode de débogage de WordPress.
 */
define( 'WP_DEBUG', false );

/** Chemin absolu vers le répertoire WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Réglage des variables de WordPress et inclusion des fichiers. */
require_once ABSPATH . 'wp-settings.php';
?>