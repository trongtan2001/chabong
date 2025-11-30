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
define( 'DB_NAME', 'chabong_db' );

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
define( 'AUTH_KEY',         'xR|Ip<_/^.<j-n.k2hWTMFPy>I{NiJ{g/3W1_5$5r.DAHWG]77qi,u.{l(uo!I<D' );
define( 'SECURE_AUTH_KEY',  'J[IdC zu<+=g_Vm )cL,;rf rZ4&sQ$AnmJe6TBb}|{zFwz%|rX6`W` &w~qq1]Y' );
define( 'LOGGED_IN_KEY',    'CZJ=~5+ofn`|M~T$ivu!lpr^YvP (^E[Vf|TAa3([BjVnWjIzr]av7Fnfi[tj8,?' );
define( 'NONCE_KEY',        '!h=lN.&cU&5j9x[=NSSHwWCQWfJlub+Nit@(d4|As c?SkHh+v6Aj~W-^Rs}!/=N' );
define( 'AUTH_SALT',        '&5]zD0TMgAHp%P5pp()]zt(9/}`ek2/-mTK9wWS:t%i|z8q[=f0!a_Lsv1*-ZDHH' );
define( 'SECURE_AUTH_SALT', 'gS#A;t6pJ2h}jfjjQ-X*a;?<R`|e}#pVavz{Ak|eM6)lfG]g_;CirC9XbvlNt1a[' );
define( 'LOGGED_IN_SALT',   'mU^_S.LW>bzlX1=|UhX%q2MO%>Yb}>{x^=$M/JS<Wa6l:lvzt0/O@8Kz.k)^JfZ}' );
define( 'NONCE_SALT',       'A)#I3j!b!b,S*u=;qA^YQv@C]_PW1a6o|niiR=]iCKE-LRtobWPwnhkDJ)V;L;wP' );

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
