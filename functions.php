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
