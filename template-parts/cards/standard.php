<?php
/**
 * Phenix Blocks card: standard. Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
if (!$phenix_starter_thumb) $phenix_starter_thumb = get_theme_file_uri('assets/images/placeholder.svg');
?>
<div class="standard-card col-auto">
    <div class="content-box bg-component-lvl-1 radius-lg border-1 border-solid border-alpha-10 h-min-100 tx-align-center">
        <a href="<?php the_permalink(); ?>" data-src="<?php echo esc_url($phenix_starter_thumb); ?>" class="px-media ratio-4x3 mb-20 radius-lg radius-top" aria-label="<?php the_title_attribute(); ?>"></a>
        <div class="pdb-25 pdx-25">
            <a href="<?php the_permalink(); ?>" class="reset-link color-dark">
                <h3 class="fs-16"><?php the_title(); ?></h3>
            </a>
        </div>
    </div>
</div>
