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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1:10006' );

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
define( 'AUTH_KEY',          'f0=V|uXwwQqB`DwI<j0I1|k=6V:7XwP @N(.6*_P=^Pl0wL/{H1c}40F%E}Km@2J' );
define( 'SECURE_AUTH_KEY',   '9Mq-dmt$B6Ap(*h<Z,H5IIk7Q+4#oFR62N)tD?X@%;*`e?h08:Xp%nI&)-er_[eM' );
define( 'LOGGED_IN_KEY',     'v{J#WLhst-iRDjzQ73I@Sx`yoW+?qkiCv0 0KY!|rQ!MP_85p-Csx0&zGim@Um]g' );
define( 'NONCE_KEY',         'iq#=v?QC5DEf%iK<e &k{9uAI3#}~4mT!1b=mfY=$?4>=B>XELOr.fZy+*/!tH,@' );
define( 'AUTH_SALT',         'k&&hkA]P&C;>D~|O3jGSXw >_TNAjc*I.BRm0Bn>?dwXd0`P|[0JslP7omX-Uv`E' );
define( 'SECURE_AUTH_SALT',  'k`T3voK oUx+B-C/o8hp=3vWp_3t*@E;*3$p+EZ-M{+eK@V+`RiA~<a*lFJ%7mv0' );
define( 'LOGGED_IN_SALT',    'Ht;oQqfU Z44h#^vL @/)wa[P?y~pj s)bK&>aT!^SAd,_U;,08..8(u>O/4Zf=F' );
define( 'NONCE_SALT',        '$L!i5?0e8,R)!`/1SU+gg!tCW;UL^85vBWs%fRf/%_4C0 Q*j^r<di2Z;t{_ZNkE' );
define( 'WP_CACHE_KEY_SALT', '=utETAkX)&&$|-LF7+v(J4*e<h!6G8NxN4uG#UMv-Tbp>fOE^$gy|`b`igd7aw%a' );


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
