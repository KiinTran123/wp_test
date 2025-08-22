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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '|sFLhcqY@ JOW4gmEKojfnPIVZ]cYt:Sob~ksN85Ps(n>}diNw>#~Xc@A?[F^9k8' );
define( 'SECURE_AUTH_KEY',   'E*!pKcBx;N7~ZlC:x,+}*wF#A?N2-e>9&PNhDZ>wg)4J_Z@|n(zW!mfRO;(oJ~5O' );
define( 'LOGGED_IN_KEY',     'LE&`ei?k/yJK[wNb02bzuvK*qEB$bGrjIPuTdTRn3f);ZRUw]FTEK!H22!HP<Xio' );
define( 'NONCE_KEY',         'RwxC I}s<:n l]9}*zPu#w1Ui_D:vUE|f]`.U.*Kh{T$$<CUqFu>.X6md!t7>+C@' );
define( 'AUTH_SALT',         'ZPyII_?3Ek}(v6l@xLwT|brYn5~nG.5os}N^XKMP6ID&e^!J*)eiI-A&fX;J}8gB' );
define( 'SECURE_AUTH_SALT',  'P%TDDq*-fSO^@$&.|;x#r5+<:IXSybx~_S=S{0lE<rQA p{dmsn8pf ODjO/UEV>' );
define( 'LOGGED_IN_SALT',    'MZs0>-[!`1hH470FkZb`aaZXxD_;1mcHY&>Iu rWN2AY,IKfo=}h^$hK2g<aWPy)' );
define( 'NONCE_SALT',        '^}V%:cX-T;]=Yh Wc3)tTM|0mF;ODfuGL>ru^ yQJ63yJF|`(5]~m Ml6&M9g=cB' );
define( 'WP_CACHE_KEY_SALT', 'MiVm^!MUZh%IS}]7)fO9Eum,;ElbQLP@z:I:]|fnC:=^-V%E1ZwfVA>/BCU;!97g' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
