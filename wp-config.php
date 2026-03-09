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
define( 'DB_NAME', 'socialmedia' );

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
define( 'AUTH_KEY',         '[<q }oU,Z)eLYt/En[%`Hj]7xF-?J9`rLYwSa!?vqA8B-&cC&G 6(Zg}}2G3ca]w' );
define( 'SECURE_AUTH_KEY',  'j%DIw9(GZK^*twib=,t*Gs9I$#{W-()N{Suz[/S+0pwoGD~t9(p,fhv8Vw+>/nzR' );
define( 'LOGGED_IN_KEY',    '&}at-`C~K>E<,t1xed`U9R}=5FxB nn(dcZ@{9flnWas;:x/U[gUo~*AiXN1m|DT' );
define( 'NONCE_KEY',        '#Z+t~Wyg@`[9^<nixe.^q9s6Z`x6WMFwCngg.:;j2N7{jJ _<<yZ|PGr@zS|;[[A' );
define( 'AUTH_SALT',        '@E<a_xM4RmT{m%7zyP*ie7ED7[* >;fSAAmiB:_Us=@Z!Zv!##)bG ,Rtg?w0.%7' );
define( 'SECURE_AUTH_SALT', '|6@A|hL,0,UfhTU>ke{b#guzJ)o3JTw6iR 9~9dMDNMn0a`pi<F.#sZ(<x4J.:IK' );
define( 'LOGGED_IN_SALT',   'ImOHMbs.A48rB@CiZg5}_7#=M|,PTSf,D 7U82y)w>YB!.al=C4 =)$z%zEz$r@F' );
define( 'NONCE_SALT',       'j}!}87ZGRw-)cGu^t*r&:#qn.t?-}(,2%)LjVO(x5pd}yN19Gb^;c(hV9[M;sJh>' );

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
