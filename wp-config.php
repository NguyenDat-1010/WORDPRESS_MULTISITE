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
define( 'DB_NAME', 'mysite_db' );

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
define( 'AUTH_KEY',         '2/SSZ69$ -Z~)q]6? KPh/2`nMobxjZUe?Z#hra.fe5eAL+6AuG{8rUq(v;#Vr)G' );
define( 'SECURE_AUTH_KEY',  'L{;FCt&nW%7.CZ@s,a{EBT+{[;ESc){(!]~i=y*y}$sddBb(#<Jx#e.TiQ4O<)87' );
define( 'LOGGED_IN_KEY',    '*c#zH%4X2Zl#;cE)*&@*^|U2r4!%/;>5+:y%UG}``mA]J(BCc#tQ{;s:DS_lbKW`' );
define( 'NONCE_KEY',        'C:qzc|9c:kaI;Em^0YS~q$,7GcY`>F*vrV</X^LMShk?g Uanr,Gx6QQ(MYQG+at' );
define( 'AUTH_SALT',        'W&t5|q.`t__nD%IHsj#QA2 WfgJ$s#eSezJe$e8rE@B~8>S^m%[fE_>Axpdp#(2N' );
define( 'SECURE_AUTH_SALT', '*AhbK^XPfjB!UGw$(ckNMdfHMl |5h<MCo7-)i>;M^83_S1_^9HRd;p,/)rs1-JK' );
define( 'LOGGED_IN_SALT',   'fNe*MhM=_;BPDUt,<Rq?eH/?gpw1ZKU,n;uX1i*OfPQ6bvH@w:s(q![raz S%[{)' );
define( 'NONCE_SALT',       '&*9|;0. d9S+z7#:F/b|+)q:PTmzw61zQqkfAC6$wU|^uFJ:}MdF;UFAbckC${$d' );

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

define('WP_ALLOW_MULTISITE', true);
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'localhost' );
define( 'PATH_CURRENT_SITE', '/mysite/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
