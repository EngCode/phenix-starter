<?php
/**
 * Phenix Blocks card: icon and text. Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_thumb = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
if (!$phenix_starter_thumb) $phenix_starter_thumb = get_theme_file_uri('assets/images/placeholder.svg');
?>
<div class="icon-info-card col-auto tx-align-center">
    <div class="content-wrapper bg-component-lvl-1 radius-lg border-1 border-solid border-alpha-10 pdy-25 pdy-lg-30 pdx-25">
        <a href="<?php the_permalink(); ?>" class="icon" tabindex="-1" aria-hidden="true">
            <img src="<?php echo esc_url($phenix_starter_thumb); ?>" style="width: 4.688rem;" alt="" class="mb-15" loading="lazy" />
        </a>
        <a href="<?php the_permalink(); ?>" class="color-inherit">
            <h3 class="fs-16 weight-medium"><?php the_title(); ?></h3>
        </a>
        <p class="fs-13"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p>
    </div>
</div>
