<?php
/**
 * Title: Hero: Dark Banner
 * Slug: phenix-starter/hero-dark
 * Categories: banner, phenix-starter-sections
 * Keywords: hero, banner, dark
 * Description: A dark full-width banner with a heading and a button.
 * Viewport Width: 1400
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"textColor":"primary-txt","gradient":"primary-deep"} -->
<div class="wp-block-group alignfull has-primary-txt-color has-text-color has-primary-deep-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}},"textColor":"secondary","fontSize":"small"} -->
<p class="has-text-align-center has-secondary-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e( 'Studio and agency', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"textColor":"primary-txt","fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-primary-txt-color has-text-color has-xxx-large-font-size"><?php esc_html_e( 'We plan, design and build websites that work', 'phenix-starter' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'Strategy, design and development under one roof, with a site you can edit yourself after launch.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Book a Call', 'phenix-starter' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
