<?php
/**
 * Phenix Blocks card: post list item. Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_thumb = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
if (!$phenix_starter_thumb) $phenix_starter_thumb = get_theme_file_uri('assets/images/placeholder.svg');
?>
<div class="display-flex align-center-y pdy-15 pdx-25 divider-b" itemtype="https://schema.org/BlogPosting" itemscope>
    <a href="<?php the_permalink(); ?>" class="inline-block w-50 flex-shrink-off" tabindex="-1" aria-hidden="true">
        <img src="<?php echo esc_url($phenix_starter_thumb); ?>" alt="" class="radius-sm" itemprop="image" style="width: 100%; height: auto;" loading="lazy">
    </a>
    <a itemprop="url" href="<?php the_permalink(); ?>" class="reset-link col color-primary">
        <h3 class="fs-13 weight-strong mb-0 lineheight-150 pds-15" itemprop="name"><?php the_title(); ?></h3>
    </a>
</div>
