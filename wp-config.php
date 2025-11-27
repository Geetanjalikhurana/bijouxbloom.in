<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u944066710_zFfFg' );

/** Database username */
define( 'DB_USER', 'u944066710_x05BJ' );

/** Database password */
define( 'DB_PASSWORD', 'SQvbD8qtNA' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '`$`o^n@.V6gQrlFia6a@#}b(,M9*l@?rQ.tF0cMmYFA5Dkbc]COEp%=@53|67jnR' );
define( 'SECURE_AUTH_KEY',   '$`mG5~M^9jI`l0JygNm1QYO~!2jT.2jM>Hn@=[i-7nNXZ,18uabvjY9@3a}m{8dJ' );
define( 'LOGGED_IN_KEY',     'Q?I9TEyP#J$}>{y,BfODf-B`~V2eX$8cRL/@QY3I5aAYJb.$akJZl%@***ca`2A+' );
define( 'NONCE_KEY',         '9H`mf[MyqS[/MDId`GbC[*r9t^KbV1-`Ll_Y/K${ I!(tSwKz_{VP@m86U4O-NQ2' );
define( 'AUTH_SALT',         '8[}?q.cT$o9g/R~/lM?{LVD-F=zq$`GE`k7=u!mGFnZ}}G&..Um|@R&CkUh6QRI/' );
define( 'SECURE_AUTH_SALT',  '{{0(8(UEC @Su4511^xkFB}`AhRsjaN!]h&)}&aEt8-m13.7AIowC:{Y2&|x- zs' );
define( 'LOGGED_IN_SALT',    'mO3?)!v#>~k|$C(svA>`>XLH.v]f]1c!}O3aCw^>)`o,WWp`-ERyusRSK-*0;)lW' );
define( 'NONCE_SALT',        '<peg ^v8b;5Aju>98yc@gdykfvF=kkAO%*@HkKgW#!g+$`*?B7K)g!8^b8:}Dnqo' );
define( 'WP_CACHE_KEY_SALT', ' ic>2A+.~px4Rz:/mMLaX{<3ymgdB$.g_b9Htt5.HSE*5Ry5t}Xio&_eNT5=D{~8' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '6d59b174d1ada1ae1d5d6e5d34cb18ab' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
