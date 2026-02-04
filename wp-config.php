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
define( 'DB_NAME', 'db_agrilabour' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3307' );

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
define( 'AUTH_KEY',         'H#d&e~nwpoJO_S4ET.Te-$G}&W|0-JmlbkHJzI#I:VS%]tM*=!4-,3Fu}[`+f?Bo' );
define( 'SECURE_AUTH_KEY',  '969z)yd%xOi}&5#?^p$7GgKIJ!ADC]#Hv]ZAiIP$H^d$t6x$vE>f8?> +D_^I|NX' );
define( 'LOGGED_IN_KEY',    'g8NA=_bCQkx4If;/RV$@t*kiJe]-?95V8XORi|Q5E-e/o(a0pPs(*H_Dr3CC*^>e' );
define( 'NONCE_KEY',        '`k-,gT;Vv%UK|{ON7s^>p]mzjt>01)3*+xI_t[qnGR{LAH)1uz4nd=JE&ocv;MT^' );
define( 'AUTH_SALT',        'N}7PYX}j,B)>fcM|Cwrx-78=OK`kx(OB_D%L?jIov9a8_SP4iH|6>+zsn)~5Q_;7' );
define( 'SECURE_AUTH_SALT', '#FBh[78WJduiJ$DQ0y2^jumz$TR=?]P$d*vGh: jqiwMI=7QzjL)1qj824w-]e<=' );
define( 'LOGGED_IN_SALT',   'fV%yLK1J+e&-xp,wgP59diDOJrge|sHx?z#a)YZ~$<QY-e/;ctI-BeE-?|!>$IqI' );
define( 'NONCE_SALT',       ']5`nX0Qt),Jhx<ZW>>;jB4/Rl>SI0cG[;SLb5+Q@!LPnd4FEy;[Mhu2;UKK6hvxf' );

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
