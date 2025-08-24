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
define( 'AUTH_KEY',          '6({oeu6,2yw<FIFb:N3^S$|y]]u]9KZy#A0Hk&YS?;=ype%UUMot?IaZ?;`74>h_' );
define( 'SECURE_AUTH_KEY',   '4o<120uLn1U-7`,nyj@>4/Ap<jq}t>ekRFDVQ;%)CII`(O%*H[SGAlSOH|[p|7Ty' );
define( 'LOGGED_IN_KEY',     '$YO6%sVy!5=B*PAr1]dok~nA^%HUQIlP#j{E/ffa@5797{08`~b;eMlC:SKFS-(.' );
define( 'NONCE_KEY',         ';zp(`y-_,Sbj~?~m@YeBNpQu9Pk/Z{v%jLUcKV@zbUN+~!QP6_X&/Q5@pE F$*}O' );
define( 'AUTH_SALT',         'b*1f/%ETF?R2.XheQv1mtOe>r/4+3FMK%TG/DR6)9#-6+X~.fTy 02s*n2v/<F8_' );
define( 'SECURE_AUTH_SALT',  ':Zpsa;x(83w9^.g=:duDYVT3Ts.KnCpz x|Jmd$c!@Y?bo$%o&`cz O~P?T>q/`t' );
define( 'LOGGED_IN_SALT',    '-,Di`Jj|E*y_GZow~TVh GL5T|>FlpLDE`DuHBT4qvmX`,n@V-5oarbzMIQ+w#`$' );
define( 'NONCE_SALT',        '!dl5 f4pME)p|vXq8hA^2ZQ=0u ^%.`q<s$8@O/>)lS&#o]vo&H8[T_`i`VeIP0H' );
define( 'WP_CACHE_KEY_SALT', '<G$,bdw*UHAnG|{1t3{/v-C`rP1{$TZw&(ZuNjPd,jgDjS*Hz|fof&uPlSH$sSBw' );
/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

// ** WordPress Multisite Configuration ** //
define( 'WP_ALLOW_MULTISITE', true );
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', true );
define( 'DOMAIN_CURRENT_SITE', 'arteup.local' );
define( 'PATH_CURRENT_SITE', '/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );

define( 'DUPLICATOR_AUTH_KEY', 'M(+*~uf2m+E 33b5m^/6TKbjU!o ?[uFMf043Ig3vNNIO(8[2~.+<#-58|,_l:Jq' );
/* That's all, stop editing! Happy publishing. */

/** For developers: WordPress debugging mode. */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/** WordPress Environment Type */
if ( ! defined( 'WP_ENVIRONMENT_TYPE' ) ) {
    define( 'WP_ENVIRONMENT_TYPE', 'local' );
}

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
