<?php
/**
 * Title: Page Not Found
 * Slug: phenix-starter/404
 * Categories: text
 * Inserter: no
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"800","lineHeight":"1"}},"textColor":"primary-hvr","fontSize":"xxx-large"} -->
<p class="has-text-align-center has-primary-hvr-color has-text-color has-xxx-large-font-size" style="font-weight:800;line-height:1">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Page not found', 'phenix-starter' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'The page you are looking for has moved or no longer exists. Search the site or go back to the home page.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"phenix-starter/search-form"} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'phenix-starter' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
