<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'n386VaNd4baweD' );

/** Database username */
define( 'DB_USER', 'n386VaNd4baweD' );

/** Database password */
define( 'DB_PASSWORD', 'I3wTZiBQalL0Py' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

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
define( 'AUTH_KEY',          'RrwC?oc=X5Src~IpaP1`8jrtWM]4t^N2RSr,bK)!:7Mp2oBF;d5=8oGIA=oJ}+|o' );
define( 'SECURE_AUTH_KEY',   '3b~3cj~01uoTp1c`ttmvcn<ilb _=a1gzW(+IP@@eld2+zB;iB;CPJp90FM0j#Ix' );
define( 'LOGGED_IN_KEY',     'y&b#Qa#lnz^8n5EeI%KW-RI^?cJZLVZFrRPoEKDO$* |>p(* u[WFwB#!Ty;:ige' );
define( 'NONCE_KEY',         'tMra]A|hzX|Yg}BDlUwxXwNzI<#37VVaWn%}I%0t:hbNa<)8ipr4Y}7r,tBBNT|!' );
define( 'AUTH_SALT',         'j!fd}5==r[NZH`)S38]UM@]#I~72qj5~8uc|_O=&HP6<QQs(~.M;%2>>Dc0IqJzD' );
define( 'SECURE_AUTH_SALT',  'B+*iEXt[h!icPS:CH2tJ@Y_uN*H%w>%*Oy+@je!C8pe$_!S4=WliIrrtCCmT;@_`' );
define( 'LOGGED_IN_SALT',    '(D;x3sOEH%&~jOH5`|Sj#0R& 3(}7+^(!Oog)>(*`mKGUjW!9_72{OiS24a.rJM[' );
define( 'NONCE_SALT',        'h5m|>n:lvk]Tfo9:aE[lIg_zAIr4VQ=8nP<@DTr_(g(t1AgxaCcFq0,a+]Q%?(LO' );
define( 'WP_CACHE_KEY_SALT', 'Pz8)0={ptSwG7Dn9sXUok8G>p:O &uf!8$^&=T?qJU0`Gg*`XTif%BFV1;+a?sug' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
