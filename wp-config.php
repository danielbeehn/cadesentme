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
define( 'AUTH_KEY',          'anpNNpe|L184b/1!uMZl>4&:=m(,wv@(e}]iS:Ea~fmE<[Ngx5uRP .h!_LgEc3o' );
define( 'SECURE_AUTH_KEY',   '//2Ogg3u.*4c72doZI.{Mfco3ZPa.+_zJhlTS6)C~u]44&He=9z FRX(n:0rs%/}' );
define( 'LOGGED_IN_KEY',     '`7lL2|N&NDp[;>h,l7bfAaY/W>YZ0T/5rxa<B)|}&K:3z?=j`b|#1Vux?#d_nZg<' );
define( 'NONCE_KEY',         'kdk2WE/ApLkF;G: k0cf iF}zO1Fd/>KE!s$vv}tV4(TtO{26[Bj+[cPa1iMLMK]' );
define( 'AUTH_SALT',         'xmSR]|NiT7F>n|y0*xbQa?x;%td58w;):Due>kfJ(.L30S#QCR!SxYYe5tBK6X7;' );
define( 'SECURE_AUTH_SALT',  '`UkX^,p.#Nj#oF]5`S^E0}w;j`zbm| Xv-b64s&Tu3]5:~~ OIs{?*yOn`>X&.t5' );
define( 'LOGGED_IN_SALT',    'dVP^=4xgQPe<aOK@$~1&H?FpOa/]QsYd?^/hgU^TpmUbR3m]<y$tHS@X 7[#kQX;' );
define( 'NONCE_SALT',        '^@>o8ler}_onSX0};H[E.$$>wI6GC^Z%=,<`{`ZIx?>GYDRyfjboMul?oME&ik?C' );
define( 'WP_CACHE_KEY_SALT', 'XC3PFCZ+-?=^1?2U/i4!y7f7aHL-Udeb+j55?.AS_fousbX4EkPykKxvN0P1qo1)' );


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
