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
define( 'DB_NAME', 'u683719788_R1iDF' );

/** Database username */
define( 'DB_USER', 'u683719788_cmXXL' );

/** Database password */
define( 'DB_PASSWORD', 'Uuune57Swg' );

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
define( 'AUTH_KEY',          '(D|~1)LQnJF<ug$!`)5Hq:/+|.;2qAcJbU]K7k,(?Asvt!wet(Ty *>.ZO+tX5A|' );
define( 'SECURE_AUTH_KEY',   'oD=DO0/oJx5w,5!odVCdHnV1MczJud`O{9:*s.[>S,O@N?qU.-R/lrIAwTc2P-4(' );
define( 'LOGGED_IN_KEY',     '<B#7IQh?^*FY9#7Ua$&GT;}V^2KU*8rF7/dFC|*$M)% Kr[0n+ZZ F,-85YPR%oD' );
define( 'NONCE_KEY',         'eRF+X?Tp(U+54/+)7zrak2VQDhXN~R&]6|j@9H9Y4^6TmNgsJkHGr81~y>%EX{b)' );
define( 'AUTH_SALT',         '$NgzJalZh4Zw1$H<,pZ5_!(Z,!/fkQs9=)i+jkw#*!;6-B.9XP)}j-;0|I$dpZRD' );
define( 'SECURE_AUTH_SALT',  'Z.N,Sdxeb);;r,vFw;quTb/Wasq2/W4  *?>Y:nM5{`QEsJ73{_VjBQc9|bUIMKx' );
define( 'LOGGED_IN_SALT',    'K`vD?N8M%tuP9M3d]Rc~vTgTA<s7DMtPQ&twxv(cgc[N(?|{X}[-ZC;h7r|nz.2R' );
define( 'NONCE_SALT',        '|~>:Uh9`A&DofNgCH*!O@s0hcqo@avAfumUk=%xX6.1nh_{H3S6LP]MMOW-}wuv2' );
define( 'WP_CACHE_KEY_SALT', 'MHVJt^F>C./Y<7B@0yI;.(vB4eD^c$!]cB/p/,KWNz_b{;X7D;95G!_|(az:|(#u' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
