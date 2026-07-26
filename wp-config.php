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
define( 'DB_NAME', 'technical_pots' );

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
define( 'AUTH_KEY',         'Zb~J$3A|teBU:M?N|/t%!eTnTw]+%~+yG3^BU_o_T.QE%4pqjfnFS]U.M@LO:awn' );
define( 'SECURE_AUTH_KEY',  'RqQnxUInF}&WC~yA+fv&7cgZr{If1{BcI{9>T1K`x1xv-]W!|^(z;2SXZl6|_!HG' );
define( 'LOGGED_IN_KEY',    'tlS[SB2aNScg`-fuFW%[d7l`@(9+@TZEY5G_S5jci,zmTog=)p0nT>b`?luMl286' );
define( 'NONCE_KEY',        'P$AL%lJ_!JEz:9Z&i127[7ez[:}gZR<PW@d8I~ILUiOTr;yv.sPZfsmxjUUb`6nT' );
define( 'AUTH_SALT',        '#%I!7 Kxm_+re3^Lf#a~F$5CNrS+.x e+2SsmF<.i)vqdBNV3fNQU79u,0r|*;6X' );
define( 'SECURE_AUTH_SALT', '^8,.1<#A+I8(T(XZfY=K[Y, vOY(<};)aP7qPooG]Ys*9O9fZ/S^Rh<8<<?O*@,$' );
define( 'LOGGED_IN_SALT',   'wswQANDh@p&_|6zS$$;x//p05R3hm0)|Q%0e<qlU.jqR!*8bM#|7mH`BU^@<sf/ ' );
define( 'NONCE_SALT',       '^B@,0/{(22nuj|jMB:Ir]s-wg/B*|(K!_hC`V#eG8~^.#sa_{_+JAhJyCwH,i@Q+' );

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
define('ALLOW_UNFILTERED_UPLOADS', true);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
