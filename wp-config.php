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
define( 'DB_NAME', 'mywordpress' );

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
define( 'AUTH_KEY',         '|QuL>h@N,dkWIPoD~uy(Og7/E28rLc*SR 0-Qj2A(V}DB*>0Lu#evV8^K]bhRI=!' );
define( 'SECURE_AUTH_KEY',  '$;E)q%=/ix)T!}2SN@G~jXKJ/_YkF:8pJui4 Rd@!%Z3So 0G_*p,JlZ o2k_.-#' );
define( 'LOGGED_IN_KEY',    'z0<[PMZ?7@?<E0h~rz<,7F%DWn!oqH~dluAR%5yySeF6UN1 8t02&($H@;rO|a41' );
define( 'NONCE_KEY',        ':QP]=|/Se?YPY:<L^&ZD:3=$UO.BcFSiRrkx+V`s&wiWP;M64YRVj;c{0lq*phLu' );
define( 'AUTH_SALT',        '3il*;15HY#)L3I}~@n0U=]:xM9q$qNa}WK&*w5FE=W?@[5^X;vPoeVO4}Oy2$5cU' );
define( 'SECURE_AUTH_SALT', 'IhF2e.Nd14uhi(!YzCJPgbjuxKpB?J-Tq8%2RpzjC&Z=#R&(Z`ZBB;?dV0RZ,zn?' );
define( 'LOGGED_IN_SALT',   ']9V/IF0!-b*p5KHVhCre1k.E%*eGS~&=%c8v;QDOZ[K>E10;xtQdQ9 @-^*nt/p=' );
define( 'NONCE_SALT',       'b,?VF0XUf>tB$RZ`!<*#R<!B7oXqPj@6=o]?>{Y.Md]v@i>V2j4+JTggFX@bl)Fh' );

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
$table_prefix = 'wp_';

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
