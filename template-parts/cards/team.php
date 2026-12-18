<?php
/**
 * Phenix Blocks card: team member (meta: job-title, twitter, linkedin, email). Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
if (!$phenix_starter_thumb) $phenix_starter_thumb = get_theme_file_uri('assets/images/avatar-1.svg');
$phenix_starter_job      = get_post_meta(get_the_ID(), 'job-title', true);
$phenix_starter_twitter  = get_post_meta(get_the_ID(), 'twitter', true);
$phenix_starter_linkedin = get_post_meta(get_the_ID(), 'linkedin', true);
$phenix_starter_email    = get_post_meta(get_the_ID(), 'email', true);
?>
<div class="standard-card col-auto">
    <div class="content-box bg-component-lvl-1 radius-lg border-1 border-solid border-alpha-10 h-min-100 tx-align-center overflow-hidden">
        <div data-src="<?php echo esc_url($phenix_starter_thumb); ?>" class="px-media ratio-1x1 mb-20"></div>
        <div class="pdb-25 pdx-25">
            <h3 class="fs-18 mb-5"><?php the_title(); ?></h3>
            <?php if ($phenix_starter_job) : ?><p class="fs-13"><?php echo esc_html($phenix_starter_job); ?></p><?php endif; ?>
            <div class="fs-13 mb-15"><?php the_content(); ?></div>
            <div class="tx-align-center">
                <?php if ($phenix_starter_twitter) : ?>
                    <a href="<?php echo esc_url($phenix_starter_twitter); ?>" class="btn small square dark radius-circle fab fa-x-twitter" target="_blank" rel="noopener noreferrer"><span class="screen-reader-text"><?php esc_html_e('X (Twitter)', 'phenix-starter'); ?></span></a>
                <?php endif; ?>
                <?php if ($phenix_starter_linkedin) : ?>
                    <a href="<?php echo esc_url($phenix_starter_linkedin); ?>" class="btn small square dark radius-circle fab fa-linkedin" target="_blank" rel="noopener noreferrer"><span class="screen-reader-text"><?php esc_html_e('LinkedIn', 'phenix-starter'); ?></span></a>
                <?php endif; ?>
                <?php if ($phenix_starter_email && is_email($phenix_starter_email)) : ?>
                    <a href="<?php echo esc_url('mailto:' . antispambot($phenix_starter_email)); ?>" class="btn small square dark radius-circle fas fa-envelope"><span class="screen-reader-text"><?php esc_html_e('Email', 'phenix-starter'); ?></span></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
