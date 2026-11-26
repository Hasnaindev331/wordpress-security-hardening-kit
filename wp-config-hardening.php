<?php
/**
 * WordPress Production Security Hardening Snippets
 * Author: Muhammad Hasnain (Full-Stack & Web Security Specialist)
 */

// 1. Disable Theme and Plugin File Editor in Dashboard
define( 'DISALLOW_FILE_EDIT', true );

// 2. Force SSL for Admin Logins and Sessions
define( 'FORCE_SSL_ADMIN', true );

// 3. Limit Post Revisions to Prevent Database Bloat
define( 'WP_POST_REVISIONS', 5 );

// 4. Disable Unfiltered HTML for Non-Super-Admins
define( 'DISALLOW_UNFILTERED_HTML', true );

// 5. Block External HTTP Requests Except Whitelisted Domains
define( 'WP_HTTP_BLOCK_EXTERNAL', true );
define( 'WP_ACCESSIBLE_HOSTS', '*.wordpress.org,*.stripe.com,*.paypal.com' );
