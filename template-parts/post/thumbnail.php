<?php
/**
 * Phenix Blocks card: post featured image. Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_thumb = get_the_post_thumbnail_url(get_the_ID(), 'full');
if (!$phenix_starter_thumb) return;
?>
<div data-src="<?php echo esc_url($phenix_starter_thumb); ?>" class="px-media ratio-4x3 mb-20 radius-lg" role="img" aria-label="<?php the_title_attribute(); ?>"></div>
