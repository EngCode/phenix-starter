<?php
/**
 * Phenix Starter functions and definitions.
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

/**======> Reference By Comment <======
 * ===> 01 - Theme Setup
 * ===> 02 - Theme Styles
 * ===> 03 - Block Styles
 * ===> 04 - Pattern Categories
 * ===> 05 - Phenix Blocks: page patterns, recommendation notice
*/

if (!defined('ABSPATH')) : exit; endif;

/*====> Theme Setup <====*/
if (!function_exists('phenix_starter_setup')) :
	/**
	 * Editor styles and the features theme.json does not turn on.
	 * @since Phenix Starter 1.0.0
	 * @return void
	*/
	function phenix_starter_setup() {
		add_editor_style('style.css');
		add_theme_support('wp-block-styles');
		//===> The theme ships its own patterns <===//
		remove_theme_support('core-block-patterns');
		//===> Phenix Blocks plugin: keep the core block layouts this theme is built on <===//
		add_theme_support('pds-core-layout');
	}

	add_action('after_setup_theme', 'phenix_starter_setup');
endif;

/*====> Theme Styles <====*/
if (!function_exists('phenix_starter_styles')) :
	/**
	 * Load style.css on the front end.
	 * @since Phenix Starter 1.0.0
	 * @return void
	*/
	function phenix_starter_styles() {
		wp_enqueue_style('phenix-starter-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
	}

	add_action('wp_enqueue_scripts', 'phenix_starter_styles');
endif;

/*====> Block Styles <====*/
if (!function_exists('phenix_starter_block_styles')) :
	/**
	 * Card style for groups and a check-mark style for lists (CSS in style.css).
	 * @since Phenix Starter 1.0.0
	 * @return void
	*/
	function phenix_starter_block_styles() {
		register_block_style('core/group', array(
			'name'  => 'phenix-card',
			'label' => __('Card', 'phenix-starter'),
		));
		register_block_style('core/list', array(
			'name'  => 'phenix-checklist',
			'label' => __('Checklist', 'phenix-starter'),
		));
	}

	add_action('init', 'phenix_starter_block_styles');
endif;

/*====> Pattern Categories <====*/
if (!function_exists('phenix_starter_pattern_categories')) :
	/**
	 * Pattern categories for the theme's patterns folder.
	 * @since Phenix Starter 1.0.0
	 * @return void
	*/
	function phenix_starter_pattern_categories() {
		register_block_pattern_category('phenix-starter-pages', array(
			'label'       => __('Phenix Pages', 'phenix-starter'),
			'description' => __('Full pages made of the Phenix Starter sections.', 'phenix-starter'),
		));
		register_block_pattern_category('phenix-starter-sections', array(
			'label'       => __('Phenix Sections', 'phenix-starter'),
			'description' => __('Heroes, features, pricing, testimonials and other page sections.', 'phenix-starter'),
		));
	}

	add_action('init', 'phenix_starter_pattern_categories');
endif;

/*====> Phenix Blocks: Page Patterns <====*/
if (!function_exists('phenix_starter_phenix_pages')) :
	/**
	 * With the Phenix Blocks plugin active, the new-page patterns are its Phenix-block pages: the theme's core-block pages are taken out of the list.
	 * @since Phenix Starter 1.0.0
	 * @return void
	*/
	function phenix_starter_phenix_pages() {
		$registry = WP_Block_Patterns_Registry::get_instance();
		foreach (array('home', 'about', 'services', 'contact') as $page) {
			if ($registry->is_registered('pds-blocks/page-' . $page) && $registry->is_registered('phenix-starter/page-' . $page)) {
				unregister_block_pattern('phenix-starter/page-' . $page);
			}
		}
	}

	add_action('init', 'phenix_starter_phenix_pages', 30);
endif;

/*====> Phenix Blocks: Recommendation Notice <====*/
if (!function_exists('phenix_starter_plugin_notice')) :
	/**
	 * A dismissible notice on the Dashboard and Themes screens that recommends the Phenix Blocks plugin, for users who can install or activate plugins.
	 * @since Phenix Starter 1.0.0
	 * @return void
	*/
	function phenix_starter_plugin_notice() {
		$screen = get_current_screen();
		if (defined('PDS_BLOCKS_VERSION') || !$screen || !in_array($screen->id, array('dashboard', 'themes'), true)) return;
		if (!current_user_can('install_plugins') && !current_user_can('activate_plugins')) return;
		if (get_user_meta(get_current_user_id(), 'phenix_starter_notice_dismissed', true)) return;

		$dismiss = wp_nonce_url(add_query_arg('phenix-starter-dismiss', '1'), 'phenix_starter_dismiss');
		$install = current_user_can('install_plugins') ? admin_url('plugin-install.php?s=phenix+blocks&tab=search&type=term') : admin_url('plugins.php');
		?>
		<div class="notice notice-info">
			<p><?php esc_html_e('Phenix Starter works on its own. Add the free Phenix Blocks plugin for the Phenix-block pages and sections, sliders, menus, popups and query grids.', 'phenix-starter'); ?></p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url($install); ?>"><?php esc_html_e('Get Phenix Blocks', 'phenix-starter'); ?></a>
				<a class="button" href="<?php echo esc_url($dismiss); ?>"><?php esc_html_e('Dismiss', 'phenix-starter'); ?></a>
			</p>
		</div>
		<?php
	}

	add_action('admin_notices', 'phenix_starter_plugin_notice');
endif;

/*====> Phenix Blocks: Dismiss the Notice <====*/
if (!function_exists('phenix_starter_dismiss_notice')) :
	/**
	 * Saves the notice dismissal for the current user (a nonce-checked link).
	 * @since Phenix Starter 1.0.0
	 * @return void
	*/
	function phenix_starter_dismiss_notice() {
		if (!isset($_GET['phenix-starter-dismiss'])) return;
		check_admin_referer('phenix_starter_dismiss');
		update_user_meta(get_current_user_id(), 'phenix_starter_notice_dismissed', 1);
		wp_safe_redirect(remove_query_arg(array('phenix-starter-dismiss', '_wpnonce')));
		exit;
	}

	add_action('admin_init', 'phenix_starter_dismiss_notice');
endif;
