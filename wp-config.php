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
define( 'DB_NAME', 'wp_gentlemansjournallocal_db' );

/** Database username */
define( 'DB_USER', 'wp_gentlemansjournallocal_user' );

/** Database password */
define( 'DB_PASSWORD', 'wp_gentlemansjournallocal_pw' );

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
define( 'AUTH_KEY',          'h&iQ-(J25c)&%DTocheo?7 G+R)OeB=lQa7N8&,H|I;pR+wNvRU+M2NGa< ;`X!F' );
define( 'SECURE_AUTH_KEY',   '5*rtvk0w1k5fQT=lq)lIA%pf^Y;VLd72{gvEl|ESo:C$Y*X1v-CP8HZKHOIg}!UP' );
define( 'LOGGED_IN_KEY',     '4U=}S>df;b^-HpmX97+^qU^(P#D WT>L|2Z8v#k4/{)LmM}Ub &[-w/^.haq[nkf' );
define( 'NONCE_KEY',         'VN[9bI|4@u2$3zAn[2me) V2 =nj<$ TUdr@r^Bls@St.:h]05+gXr92nr`?Gq?=' );
define( 'AUTH_SALT',         'g=}h/k4kFmgpa^Smq_J(6%}^ QaTH4A.,TR2;llaD3;fM$|E*Dt8nYi-+Dwb @`j' );
define( 'SECURE_AUTH_SALT',  '7I.1L_6.>q}$Rt5%.]hFY*nu(Ty4rGPs.,?C` i56I7)V3eNo`i,1z$E)Dg2NZoY' );
define( 'LOGGED_IN_SALT',    '0J8G^su&%$n5**P|dcrYA>*]UWLJ@WjUeP5f]HqrV3kA]:H:-OMRA:eu;v@~x}]]' );
define( 'NONCE_SALT',        'g)ZgfH#WP77maD&kaS?^pI#kE#hb$hh/p|O#>ZZ8WJQak1pN$dx<~^_A7$MDVt1u' );
define( 'WP_CACHE_KEY_SALT', 'eN?g^bBh/Tp+W.me!}Fj*mJv}]PTPQ^X$tT;ip @sxG<pWD (T=4LDjZo_k,;9,G' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
