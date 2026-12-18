<?php
/**
 * Phenix Blocks card: post tags. Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_tags = get_the_tags();
if (empty($phenix_starter_tags) || is_wp_error($phenix_starter_tags)) return;
?>
<div class="tags-wraper flexbox pdt-20 divider-t">
    <h3 class="fluid fs-15 mb-10"><?php esc_html_e('Tags', 'phenix-starter'); ?></h3>
    <?php foreach ($phenix_starter_tags as $phenix_starter_tag) : ?>
        <a href="<?php echo esc_url(get_tag_link($phenix_starter_tag->term_id)); ?>" class="btn tiny gray mb-5 me-5"><?php echo esc_html($phenix_starter_tag->name); ?></a>
    <?php endforeach; ?>
</div>
