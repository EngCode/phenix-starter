<?php
/**
 * Phenix Blocks card: category (term meta: icon). Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

if (!isset($args) || !is_object($args) || empty($args->term_id)) return;
$phenix_starter_link  = get_term_link($args);
$phenix_starter_thumb = get_term_meta($args->term_id, 'icon', true);
if (!$phenix_starter_thumb) $phenix_starter_thumb = get_theme_file_uri('assets/images/placeholder.svg');
if (is_wp_error($phenix_starter_link)) return;
?>
<div class="category-card col-auto">
    <a href="<?php echo esc_url($phenix_starter_link); ?>" data-src="<?php echo esc_url($phenix_starter_thumb); ?>" class="px-media color-white tx-align-center radius-sm overflow-hidden" data-size="16x9">
        <h3 class="bg-alpha-50 fs-14 weight-medium mb-0 pd-15 lineheight-100 position-ab pos-bottom-0 pos-start-0 fluid"><?php echo esc_html($args->name); ?></h3>
    </a>
</div>
