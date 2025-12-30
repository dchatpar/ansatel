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
define( 'DB_NAME', 'u362391755_karanAsquad' );

/** Database username */
define( 'DB_USER', 'u362391755_karan' );

/** Database password */
define( 'DB_PASSWORD', '2kX/v&c|r^Bq' );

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
define( 'AUTH_KEY',         'GwjLT}NCjEF/6WlKYtL}9pF_mPy<9lni_sP`E<zZ<8#kw!#w~rD>?>`85k}&)~vh' );
define( 'SECURE_AUTH_KEY',  '.)HEJ@%*O|4r#3!{W03OoUuL={NRVZpPvW,$~v@^s+{t[/PSPU4C@f:-c&UyXIeU' );
define( 'LOGGED_IN_KEY',    'R}vSu9n8;]R_KvQ{z*XjHD?m5f[ =0acOAb:[w&aYKcR`Rs+(ZO_:_9(?%Uwby*d' );
define( 'NONCE_KEY',        'oS(a$uV?}6+qOr[_hM!2*pR@>@J8!xONVX0p)l/*~1YE5gmX)x{M3r2U0bzYbM]$' );
define( 'AUTH_SALT',        '3`Vsx*X,4_/)2I v3F,A5td]^+b&br3{Ovi> re8uTZNidj2s^t^F u(H+@?A9;D' );
define( 'SECURE_AUTH_SALT', '+6h_zgM07rd/@lcIKn*sz:8hZe<FB2/%*UK|qvg 6U=u M QK[H@>(hdHb;QbKpS' );
define( 'LOGGED_IN_SALT',   '  <tRs.Pxp,&~=( i2c=4Z~bkbRL]s2_/7&E@iU&)OlFYv<ep*yjMdGoVoJf,$NZ' );
define( 'NONCE_SALT',       'l;$)xkGQ#;_Bdn3Jbo]/3Q-.8Aje5s1!3EuKED!7rx#}`OQdzoypf[QSUm6k(K~+' );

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
