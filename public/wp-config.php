<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'prod' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'yo9%^TmG (3w`2EqX0!It?I(t5.FnkO.([{#Hx?(p3fht`%EWJD`0&FAK> i[2F:' );
define( 'SECURE_AUTH_KEY',   '|5`egpgBQ~gF 8X]0jQ4H]oYI!-b3*9bVl1t~Zz=*8O9j>^vNF6.e~J?Su.^RXyV' );
define( 'LOGGED_IN_KEY',     '6oX{gpeEZ#oVRkdtB$x}=|zLi9ma|&~<IpA:N260o/peR4r8)t^SA2DTQZuK3rEa' );
define( 'NONCE_KEY',         'l&ur&YvPk #E]bmlF0f[Jpi+N[&&KWUE o}^q#8b_p_p7z1i415(oya.7bLR8uRp' );
define( 'AUTH_SALT',         'ZOKM,&*g 2$E23.0OnOR&D`O{8Egga=M]dyI=Cj-gYTOpM A?($$%{G-/y|9(ldy' );
define( 'SECURE_AUTH_SALT',  ';q7YQK&=FjXhT)0TqP/U11C&KpHdw^]^z/uf*&)qU,9Ntu9*UE81[9e}(;g(18gM' );
define( 'LOGGED_IN_SALT',    'YNK;%rm6k@e<LcKrX`=;^h15G#|C.cz(k&w8pA1y2Q% Pc0aWUJ-#6 ffeeE!H!<' );
define( 'NONCE_SALT',        'BisLN?mHdZ<z}L{%.]@.I+dG^1``<2perT5dKsdzFm[sCM,QLuBeB+yeKa@-iPQ=' );
define( 'WP_CACHE_KEY_SALT', '2}=Dmvp%a#Pm%}I{+.62I|$J7({`&LL)uNW]HNz;Eyq`43lr[sDitpegy)ndZ/#o' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
