<?php
/**
 * Phenix Blocks card: testimonial (meta: job-title). Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_job = get_post_meta(get_the_ID(), 'job-title', true);
?>
<div class="testimonial-card tx-align-center">
    <div class="info col">
        <h3 class="fs-16 mb-10 lineheight-100"><?php the_title(); ?></h3>
        <?php if ($phenix_starter_job) : ?><p class="fs-13 lineheight-100 mb-0"><?php echo esc_html($phenix_starter_job); ?></p><?php endif; ?>
    </div>
    <p class="fs-16 fs-md-20 pd-25"><?php echo esc_html(wp_strip_all_tags(get_the_content())); ?></p>
</div>
