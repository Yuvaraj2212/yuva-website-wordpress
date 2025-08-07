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
define( 'DB_NAME', 'yuvawordpress' );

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
define( 'AUTH_KEY',         '5<}EC|Pms5~rl[Gz}11nimf}`j9UXA#cUO84q25zwFz+pcpOrK[!x+h43D%soi9%' );
define( 'SECURE_AUTH_KEY',  'Pn7#vXv cUs&bD &VhW`[jp_5!b%<tWZRCo&psRSHQ7gv@Hphnx;k2Wu^r)Y&Pd[' );
define( 'LOGGED_IN_KEY',    '|XJW+QpM<8h]%q>y5JFqR!&xCy3:3G?KR!TwP@ i(H$C7S:s^r47&((=!8%#ja?[' );
define( 'NONCE_KEY',        'Ref7=u>C4ED$Lzh18,vlpAYX2WHr:aScmx=2+`pW&s}7Qr/_7FA!e`Aal&b2]3#M' );
define( 'AUTH_SALT',        '<l(evy)BsMEUd4+_VMq/j0Slg<@f[HEPXevi?*;{[}ju0.J+*Y15ryDv<gFgEj|:' );
define( 'SECURE_AUTH_SALT', 'qX&_#?d5fq^+0Bv#`$+RB7O*)S#RzWoB9fckQ1J$9MDZ m+TuAJspq2{v^gg#!LN' );
define( 'LOGGED_IN_SALT',   '%H{N(zF1XSXvku^q~ jc8KNG+zQ7]? &=rP3SA@)f.{qrhW^u!OlcR8##@:m&7Pd' );
define( 'NONCE_SALT',       'T;!Y/ZuCt&T6m9T93k3t#eGi*r2RYsQc[`-?{PjU/fr_D(KgW?7/3}P!e$#.>cIt' );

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
