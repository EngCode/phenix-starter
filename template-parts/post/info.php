<?php
/**
 * Phenix Blocks card: post date, author and share links. Printed by the Phenix Blocks query blocks (Template Part option).
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

if (!defined('ABSPATH')) : exit; endif;

$phenix_starter_url   = rawurlencode(get_permalink());
$phenix_starter_title = rawurlencode(wp_strip_all_tags(get_the_title()));
$phenix_starter_share = array(
    'facebook' => array('fab fa-facebook-f', __('Share on Facebook', 'phenix-starter'), 'https://www.facebook.com/sharer/sharer.php?u=' . $phenix_starter_url),
    'x'        => array('fab fa-x-twitter', __('Share on X', 'phenix-starter'), 'https://twitter.com/intent/tweet?url=' . $phenix_starter_url . '&text=' . $phenix_starter_title),
    'linkedin' => array('fab fa-linkedin-in', __('Share on LinkedIn', 'phenix-starter'), 'https://www.linkedin.com/shareArticle?mini=true&url=' . $phenix_starter_url . '&title=' . $phenix_starter_title),
    'whatsapp' => array('fab fa-whatsapp', __('Share on WhatsApp', 'phenix-starter'), 'https://wa.me/?text=' . $phenix_starter_title . '%20' . $phenix_starter_url),
);
?>
<div class="flexbox align-center-y align-between fs-14">
    <div class="info">
        <span class="tx-icon far fa-calendar-day color-primary weight-bold me-15"><?php echo esc_html(get_the_date()); ?></span>
        <span class="tx-icon far fa-user color-primary weight-bold"><?php the_author(); ?></span>
    </div>
    <div class="flexbox align-center-y">
        <span class="inline-block"><?php esc_html_e('Share', 'phenix-starter'); ?></span>
        <?php foreach ($phenix_starter_share as $phenix_starter_item) : ?>
            <a href="<?php echo esc_url($phenix_starter_item[2]); ?>" target="_blank" rel="noopener noreferrer" class="btn square <?php echo esc_attr($phenix_starter_item[0]); ?> fs-17 color-gray radius-sm bg-transparent small" title="<?php echo esc_attr($phenix_starter_item[1]); ?>"><span class="screen-reader-text"><?php echo esc_html($phenix_starter_item[1]); ?></span></a>
        <?php endforeach; ?>
    </div>
</div>
