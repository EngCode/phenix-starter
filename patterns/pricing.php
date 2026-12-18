<?php
/**
 * Title: Pricing: Three Plans
 * Slug: phenix-starter/pricing
 * Categories: call-to-action, featured, phenix-starter-sections
 * Keywords: pricing, plans, prices, packages
 * Description: Three pricing plans, the middle one highlighted.
 * Viewport Width: 1400
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}},"textColor":"primary-hvr","fontSize":"small"} -->
<p class="has-text-align-center has-primary-hvr-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e( 'Pricing', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Simple plans, no surprises', 'phenix-starter' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"gray"} -->
<p class="has-text-align-center has-gray-color has-text-color"><?php esc_html_e( 'Fixed prices for common projects. Ask for a quote for anything else.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"is-style-phenix-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.75rem"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-phenix-card" style="min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Starter', 'phenix-starter' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}},"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size" style="font-weight:800">$490</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"gray"} -->
<p class="has-gray-color has-text-color"><?php esc_html_e( 'One-page site for a launch or an event.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-phenix-checklist"} -->
<ul class="wp-block-list is-style-phenix-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'One landing page', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Contact section', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Basic SEO setup', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Two review rounds', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Choose Plan', 'phenix-starter' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-phenix-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.75rem"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-phenix-card" style="min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"phenix-starter-badge","style":{"typography":{"fontWeight":"800"},"spacing":{"padding":{"top":"0.35rem","bottom":"0.35rem","left":"0.85rem","right":"0.85rem"}},"border":{"radius":"999px"}},"backgroundColor":"secondary","textColor":"secondary-txt","fontSize":"small"} -->
<p class="phenix-starter-badge has-secondary-txt-color has-secondary-background-color has-text-color has-background has-small-font-size" style="border-radius:999px;padding-top:0.35rem;padding-right:0.85rem;padding-bottom:0.35rem;padding-left:0.85rem;font-weight:800"><?php esc_html_e( 'Most popular', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Business', 'phenix-starter' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}},"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size" style="font-weight:800">$1,490</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"gray"} -->
<p class="has-gray-color has-text-color"><?php esc_html_e( 'A full site for a small business.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-phenix-checklist"} -->
<ul class="wp-block-list is-style-phenix-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Up to six pages', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Blog and news', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Brand colours and fonts', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Editor training', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Choose Plan', 'phenix-starter' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-phenix-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.75rem"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-phenix-card" style="min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Custom', 'phenix-starter' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}},"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size" style="font-weight:800"><?php esc_html_e( 'Let\'s talk', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"gray"} -->
<p class="has-gray-color has-text-color"><?php esc_html_e( 'Larger sites, shops and custom features.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-phenix-checklist"} -->
<ul class="wp-block-list is-style-phenix-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Unlimited pages', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Custom blocks', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Shop setup', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e( 'Ongoing support', 'phenix-starter' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Choose Plan', 'phenix-starter' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
