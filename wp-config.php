<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'benefitsempyrean' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'yC~}[/nQ}{>`:aL_XaHwUC9SQ=N*97t4i7+DB)^hli[WIg:Cym6Ylty6Nx{aat6E' );
define( 'SECURE_AUTH_KEY',  'S`;&s|/0F*jq,Np/Bq2}ea#bvUOhFyQR@q/]ywe}uY&c2/ZX0VKZW(!tKm.}_Yk`' );
define( 'LOGGED_IN_KEY',    '61.3*Zz0/tsa3*.JDhvleT3Id36d}*jL96-Ng^r+}?BS mjQ|mB-wQMJe(<A-^Z5' );
define( 'NONCE_KEY',        '`R]:u -%_`!a}V >U4T}K`RZw84VmiL|nb .Ktf-wH{PT|i]YMt&-^8McD=?Dd&*' );
define( 'AUTH_SALT',        'Pf!1KP;T/$S$X$|eZLX]JXU9A`GXrym(*nybKcJJLcxi-=b Oh0Y`s?N[:*~*KyT' );
define( 'SECURE_AUTH_SALT', 'G:<&.0wTt-`X%@Fkk^n;g&+90m58}Mg)!%r5wu*XqD?nQ$=.tk,e*ZdzTc-]o^#l' );
define( 'LOGGED_IN_SALT',   'J8c(GnX!uU+vgVqZ[W/1C-DwIA;+b4y3asR!K 6?SK|q8NQ`IW&rHKa4/*_~6yd_' );
define( 'NONCE_SALT',       'F#.}B#L|qwRN6~XI6AJcW^@B/?X-6`q;qU3w4W4XS~RY*uW--Yi{5S~c2vq,0=o*' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'bfe_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
