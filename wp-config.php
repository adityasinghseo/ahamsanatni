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
define( 'AUTH_KEY',          'w@#@46IZ|pV85,b?B@3z7feho ?|kt1-,ujHdlD,Kv(_(N+l?(`bF3:g#V84c9*v' );
define( 'SECURE_AUTH_KEY',   'Mu4K9^=IQ,u&iYrEwNgTviyhvF#dOXOS2)t8ejjFWJ{7;0Hx-B?A,szR `lo?~O@' );
define( 'LOGGED_IN_KEY',     'gQ%!Ttcya^ie+A=5S?ZMuuiNY[kv=q:Ltm1QyX]!?i>27{y<&nhJ~E=J+T} Ce*(' );
define( 'NONCE_KEY',         'KmJ.Sm/qE)$FZv=Xg0Mu,^lgj^:Tf20U<EgN:BsKh1f% {O/~6hRRe=YfCAKw6*2' );
define( 'AUTH_SALT',         'p:tsBc/?,LECAT4)S.GL!W255=.y`Q<-M<8xSM)OKgcQB?}fV?>!XwsT4!nx+P.T' );
define( 'SECURE_AUTH_SALT',  'A@Wq8+Tw{?pSgG-z*)&qjT;5MR+hJ/Uzm5f,X5Y?H/$I2h&KcaoqcJ!h;Qdc<t2n' );
define( 'LOGGED_IN_SALT',    'p!sX$8lvDK(sk<[(1[u~Yj}W5_O}#(=;xP,h{Dxfa-}G(,~,I$FL6sH$@x)y{%Mf' );
define( 'NONCE_SALT',        'TD}@l}T},~gssBtv#S)mr8|+1kCWFs=6zl9EL!_RMT7_RA%H%XqK-*KZyFi@M-h8' );
define( 'WP_CACHE_KEY_SALT', 'QI^:JQDD>1CNJ4Ph.^BIvtGPhExSj&m?{fD47Qj9[dF u.~JAC1<!)08S[o8-<#p' );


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
