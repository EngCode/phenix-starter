<?php
/**
 * Phenix Blocks card: blog post. Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
if (!$phenix_starter_thumb) $phenix_starter_thumb = get_theme_file_uri('assets/images/placeholder.svg');
?>
<div class="blog-card mb-30 col-auto" itemtype="https://schema.org/BlogPosting" itemscope>
    <div class="content-box bg-component-lvl-1 radius-lg border-1 border-solid border-alpha-10 h-min-100">
        <meta itemprop="image" content="<?php echo esc_url($phenix_starter_thumb); ?>" />
        <a itemprop="url" href="<?php the_permalink(); ?>" data-src="<?php echo esc_url($phenix_starter_thumb); ?>" class="px-media ratio-4x3 mb-20 radius-lg radius-top" aria-label="<?php the_title_attribute(); ?>"></a>
        <div class="pdb-20 pdx-25">
            <a itemprop="url" href="<?php the_permalink(); ?>" class="reset-link">
                <h3 class="fs-15 fs-md-17 weight-strong color-primary" itemprop="name"><?php the_title(); ?></h3>
            </a>
            <p class="fs-14 color-dark tx-line-clamp mb-20" style="--max-lines: 3;" itemprop="description"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p>
            <div class="flexbox align-between align-center-y">
                <span class="fs-12 tx-icon far fa-calendar-day color-primary icon-lg weight-bold" itemprop="datePublished"><?php echo esc_html(get_the_date()); ?></span>
                <a href="<?php the_permalink(); ?>" class="btn primary radius-rounded small weight-strong tx-uppercase fs-13"><?php esc_html_e('Read More', 'phenix-starter'); ?><span class="screen-reader-text"> <?php the_title(); ?></span></a>
            </div>
        </div>
    </div>
</div>
