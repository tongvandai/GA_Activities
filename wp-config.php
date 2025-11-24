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
define( 'DB_NAME', 'goactivities' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'password' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define( 'FS_METHOD', 'direct' );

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
define( 'AUTH_KEY',         'Xt5^s#c?tbY?leSeNUY|MWe#.tr,x{8wDCIX9L8}V{}`:hwTe9R$njEDu=!t4x:l' );
define( 'SECURE_AUTH_KEY',  'SP/m;^`mSO^6rNnejD=+Yo)eKD`FiU1$%3^oedP8:**b;yY$J8E0UB4$(hzwH1.C' );
define( 'LOGGED_IN_KEY',    '=f1i<T5LLE}eQ.N{%?oAu.XzmNBlYH-~_WVuq^:Jz(bqx&^As.Qp$Skb}?(g5A&-' );
define( 'NONCE_KEY',        '&/N!N=k[5 E>;V=(N{QQ1|)tthEkD@?mI]@eoB78`@~L)MowA;_F^Uy5W3./l}+T' );
define( 'AUTH_SALT',        '9N1-~[[e5+;:Ko6-`Yo`bV)ve}3;-N (4,m4HH IYSdNdpa=&1uUEtM8zg Yc2dp' );
define( 'SECURE_AUTH_SALT', ' wFjbLi#2)DTBK07ecJOjPhw8]k(+2Pcs|r99-DJ)jo2x^ye]0wX3dn=e+i %:vS' );
define( 'LOGGED_IN_SALT',   '0))!B2hwSMPTc$` `QO(rt3Uu3bBP=zYb2@nI]x2ji!NjF(gx+Tbq!#T0knxfS2O' );
define( 'NONCE_SALT',       'UWwJDz%Kk|*W#y?a90BUew.-JEH(CH.:*!g4jI9s HWc*5TnpDQ+a<?r(f![BgDd' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
