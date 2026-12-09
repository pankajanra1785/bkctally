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
define( 'DB_NAME', 'Q54pE5iyuFtpMO' );

/** Database username */
define( 'DB_USER', 'Q54pE5iyuFtpMO' );

/** Database password */
define( 'DB_PASSWORD', 'lo6kyXnMHUnQfC' );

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
define( 'AUTH_KEY',          ')T:p@:j}4@L>k7l6A#Q,Gj&;[(kjj{Dn<,w$|s:;eBM?EQh}thl1vgveAm_J)x[V' );
define( 'SECURE_AUTH_KEY',   'mdRc*%-,9ms@&Kx8zaGB,E`-zT}#vBvd`X})?K!f)eZH--nH)V_mY&gyi8dE3(4:' );
define( 'LOGGED_IN_KEY',     'y:t^Pj1.8m(ZCiiDqBaSX5rZ@(~zGnT6_At*]POrLKo[FI-T2zVEDh!uYig0lCEu' );
define( 'NONCE_KEY',         'm1Ea!?14V1zHn}~3etR;5~&WHtY+e.Ua5PqR,N|j)!lOx,N||0ZMf[|~U<!l>u>[' );
define( 'AUTH_SALT',         'Qnaxt~,,B]+5M}B|@xSNmWaI]?=r+!x$}Pc.b_diI !a_?Mp;|%$~Tu^NZl)N:1T' );
define( 'SECURE_AUTH_SALT',  'T$9|x3QJ+~=:7PBF20?k]vO}4z8R,[.UB*jl=NRG&2lGq m9xN%o0*4@X1(b>a5U' );
define( 'LOGGED_IN_SALT',    'i:z#Jq w$,|o^3&M@rw/b$c;.2XsVUTma(e XY-C]=[Z!,%BJ(.qQ%s%?C~)GlJw' );
define( 'NONCE_SALT',        '@6d+$=9CWrbF>kbIY,[33dc_DME=IB_~n9gaLSc(LY$PxSKdVh.jH! #f$@4h2zD' );
define( 'WP_CACHE_KEY_SALT', 'FmiG:{o:m_~r#L*A]Poz,~O5vvIPdgjL@n-oYgL6oq7U&/ rI&B`#TK9,S<)TMnc' );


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
