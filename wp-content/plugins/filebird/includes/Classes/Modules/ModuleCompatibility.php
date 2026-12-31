<?php
namespace FileBird\Classes\Modules;

defined( 'ABSPATH' ) || exit;

class ModuleCompatibility {
	public function __construct() {
		// MailPoet plugin support
        add_filter( 'mailpoet_conflict_resolver_whitelist_script', array( $this, 'mailpoet_conflict_resolver_whitelist_script' ), 10, 1 );
		add_filter( 'mailpoet_conflict_resolver_whitelist_style', array( $this, 'mailpoet_conflict_resolver_whitelist_style' ), 10, 1 );

		add_filter( 'fluent_crm_asset_listed_slugs', array( $this, 'fluent_crm_asset_listed_slugs' ), 10, 1 );
		add_filter( 'fluent_crm_editor/asset_listed_slugs', array( $this, 'fluent_crm_asset_listed_slugs' ), 10, 1 );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_REQUEST['fluent_crm_block_editor'] ) ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_fluent_crm_block_editor' ), 20 );
		}
	}

	public function enqueue_fluent_crm_block_editor() {
		wp_enqueue_media();
		\FileBird\Classes\Core::getInstance()->enqueueAdminScripts( 'fluentcrm-block-editor' );
	}

	public function fluent_crm_asset_listed_slugs( $slugs ) {
		$slugs[] = '\\/' . preg_quote( dirname( NJFB_PLUGIN_BASE_NAME ), '/' ) . '\\/';
		return $slugs;
	}

	public function mailpoet_conflict_resolver_whitelist_script( $scripts ) {
		$scripts[] = 'filebird';
		$scripts[] = 'filebird-pro';
		return $scripts;
	}

	public function mailpoet_conflict_resolver_whitelist_style( $styles ) {
		$styles[] = 'filebird';
		$styles[] = 'filebird-pro';
		return $styles;
	}
}
