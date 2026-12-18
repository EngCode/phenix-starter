<?php
/**
 * Title: Testimonials: Three Quotes
 * Slug: phenix-starter/testimonials-grid
 * Categories: testimonials, phenix-starter-sections
 * Keywords: testimonials, reviews, quotes, clients
 * Description: Three client quotes with names and avatars.
 * Viewport Width: 1400
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"backgroundColor":"component-bg-lvl-1"} -->
<div class="wp-block-group alignfull has-component-bg-lvl-1-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}},"textColor":"primary-hvr","fontSize":"small"} -->
<p class="has-text-align-center has-primary-hvr-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e( 'Testimonials', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'What our clients say', 'phenix-starter' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"gray"} -->
<p class="has-text-align-center has-gray-color has-text-color"><?php esc_html_e( 'Real projects, real results.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"is-style-phenix-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-phenix-card" style="min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">“<?php esc_html_e( 'The new site took two weeks and our enquiries doubled in the first month.', 'phenix-starter' ); ?>”</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"50%"}},"width":"48px"} -->
<figure class="wp-block-image size-full has-custom-border is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/avatar-1.svg' ) ); ?>" alt="<?php esc_attr_e( 'Avatar of Sara Ahmed', 'phenix-starter' ); ?>" style="border-radius:50%;width:48px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700">Sara Ahmed</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"gray","fontSize":"small"} -->
<p class="has-gray-color has-text-color has-small-font-size"><?php esc_html_e( 'Founder, Bloom Studio', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-phenix-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-phenix-card" style="min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">“<?php esc_html_e( 'We edit every page ourselves now. No more waiting for a developer for a small change.', 'phenix-starter' ); ?>”</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"50%"}},"width":"48px"} -->
<figure class="wp-block-image size-full has-custom-border is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/avatar-2.svg' ) ); ?>" alt="<?php esc_attr_e( 'Avatar of Omar Khalil', 'phenix-starter' ); ?>" style="border-radius:50%;width:48px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700">Omar Khalil</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"gray","fontSize":"small"} -->
<p class="has-gray-color has-text-color has-small-font-size"><?php esc_html_e( 'Marketing Lead, Northwind', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-phenix-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-phenix-card" style="min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">“<?php esc_html_e( 'Clean, fast and easy to keep consistent. Exactly what our team needed.', 'phenix-starter' ); ?>”</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"50%"}},"width":"48px"} -->
<figure class="wp-block-image size-full has-custom-border is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/avatar-3.svg' ) ); ?>" alt="<?php esc_attr_e( 'Avatar of Lina Haddad', 'phenix-starter' ); ?>" style="border-radius:50%;width:48px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700">Lina Haddad</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"gray","fontSize":"small"} -->
<p class="has-gray-color has-text-color has-small-font-size"><?php esc_html_e( 'Operations, Cedar Clinic', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
