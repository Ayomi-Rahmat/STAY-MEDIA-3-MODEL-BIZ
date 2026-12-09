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
define( 'DB_NAME', 'stay-media' );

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
define( 'AUTH_KEY',         'U@6B!;M)xsz0;3M5+J`*mgPY,{Q=oga.ffFq7FvPo&T+n*h=Us(BJNfgYSVP Brv' );
define( 'SECURE_AUTH_KEY',  '[l*io(%q%;Cqikqnk/gmAEVKyH=QQ``O&JL#vkT&mGwDG5X)PDwjRWMuSx/qjskZ' );
define( 'LOGGED_IN_KEY',    'mDJlW:zV%uo_OQL!#CfsPu1fxM40Emq8cO&>?&93kIA18x#jdW5RgclHu9s+3JQ/' );
define( 'NONCE_KEY',        'zJ)Bski/*joO[ccmg98?/H`OM8:^(g~m?3vP3;Nf*&?qX{V^3nW6T/43/Z/E$.RQ' );
define( 'AUTH_SALT',        '`%60$jr`[cyafa O W>iW6$4%0E<Y.yBJIe+(11*Vo{X8{#3%7/V(oJ^yCLL$?Ok' );
define( 'SECURE_AUTH_SALT', 'Xkd8wsD!vssM:@iT-iEZI((qYsBm@$.m@IPL?9-{X4n-]ZS0e@hYVJQVd9kYuc@ ' );
define( 'LOGGED_IN_SALT',   '-8Dk#E1J_Dwn3B|RL- {E`0eRaSq9^t|@IR_;?.-I.A{/:MP!9}k=:PI)d3)PrO9' );
define( 'NONCE_SALT',       'hJg2h8_MSJ)d^#NtABJj%#Z).~_0cOl2V$m`vF*!9W:-40f7<AY=y/ d;T>2SW4(' );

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
