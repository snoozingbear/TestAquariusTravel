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
define( 'DB_NAME', 'testaquariustravel_db' );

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
define( 'AUTH_KEY',         'ro?q.Y10D7-~@R3d?oIG_k;o?Wi_/ragotpQh17/3lJ>H0vg;<1XLXxL*YUYP^1F' );
define( 'SECURE_AUTH_KEY',  '[w1^k0DxmN8TQ-X1g(H$<G{?fCGA!J!u:Ar#fG]ba{LVEGO9XD2%$FxUeC<~^O9[' );
define( 'LOGGED_IN_KEY',    '!Yq0=)Mr7wVPzS`COLXM6Hek_;v,DPCbs;M(#>jS+@AD)G#OLF%!~8xz`-t*ndy5' );
define( 'NONCE_KEY',        '>o,E;m{ULq[WcmF)grDLrkqol?]:i[g=1[MC|Cf~+|&K(liLJmV<c2K,+Y] q{Jr' );
define( 'AUTH_SALT',        'qMDz&eNz&8*g<1lokK=Mo;v=cBYMnmMCv`wP9X&4?vxxA#t+TyItSKNfq+zU0K1c' );
define( 'SECURE_AUTH_SALT', 'U1PFU$/BUuT=-1.^&ZTZCDf.!!anO>X|HI~?GN3,JKXqY}vVb|KVxFP:<bH0!Aq^' );
define( 'LOGGED_IN_SALT',   '<#_katw+63T|K@w+XRRqeSO*rr,t-d34]vFZ,8xy<R(W#GWuwiX/5A,-q6XkU#D2' );
define( 'NONCE_SALT',       '+1]F*qdP{?1:vSKKq&08` ]bI^B]K@5Aju;5-#I33-V/1(/<&2E2gUqH{290t%,9' );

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
