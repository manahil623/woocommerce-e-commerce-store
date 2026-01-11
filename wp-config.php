<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'CR$qqI/s{U`BEV%^7 63r~6gYg7MZFB:mWV _s<j*M!x:b.){VBu83E<(H$]MeOu' );
define( 'SECURE_AUTH_KEY',  '|?~9[k^}6aR-??(}}Y^pS( 97J|c`Tv&$uaFK6@v1y}h @63!Nv z4k@B,h6S`^x' );
define( 'LOGGED_IN_KEY',    '8FB8,Vwgcoo0vZm:&}wbi5NM+aM8HO3GGn-T)+!)=9{ TRgbZEM#Xl?kDV8Zr=lt' );
define( 'NONCE_KEY',        '84{1Q_~WQkk`H2p;D %1u?3qE7PTFA-2iId;QNe~>Px<n81apL|`n~rNb&@7h<ga' );
define( 'AUTH_SALT',        'EkY@GcLRjJK=,M*]7Xc-$f0s.LpD1Ll]gvv}vju(t`6N4,?g#U2+:{ud fD)[N?L' );
define( 'SECURE_AUTH_SALT', '@K7gk2A!C#lX+Iq}I[Bj^Y[/p6EW{N5#ynmO}XExe@yY|+R|-(acX]2@BDdTjSqS' );
define( 'LOGGED_IN_SALT',   '?~]WpaIe(kEgUa!VUJoFqy%7T?ya,8{65zh~>kdLKbnR#x%mwJ*-rMiW tH9L<j[' );
define( 'NONCE_SALT',       'OJ#T3Q#T&WoW2JIf^O/satV#&x]().V@:+_V2p>~FKmuti>yR)vx)go}k);Bt`@b' );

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
