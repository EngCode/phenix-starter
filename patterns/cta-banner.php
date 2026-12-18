<?php
/**
 * Title: Call to Action: Dark Banner
 * Slug: phenix-starter/cta-banner
 * Categories: call-to-action, phenix-starter-sections
 * Keywords: cta, call to action, banner
 * Description: A dark banner with a heading and a button.
 * Viewport Width: 1400
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"textColor":"primary-txt","gradient":"primary-deep"} -->
<div class="wp-block-group alignfull has-primary-txt-color has-text-color has-primary-deep-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","textColor":"primary-txt"} -->
<h2 class="wp-block-heading has-text-align-center has-primary-txt-color has-text-color"><?php esc_html_e( 'Ready to start your next website?', 'phenix-starter' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'Tell us about your project and get a plan and a fixed quote within two days.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get a Quote', 'phenix-starter' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
