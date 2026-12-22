<?php if (!defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * Admin Pages Class
 * 
 * Handles Loan Calculator
 *
 * @package Loan Calculator
 * @since 1.0.0
 */
if (!class_exists('WW_Loan_Calculator_Admin_Pages')) {

	class WW_Loan_Calculator_Admin_Pages {

		public function __construct() {
			// Construct properties
		}

		/**
		 * Admin Pages Class
		 * 
		 * Handles Loan Calculator Menu
		 *
		 * @package Loan Calculator
		 * @since 1.0.0
		 */
		public function ww_loan_calculator_admin_menu() {
			// Loan Calculator Menu
			add_menu_page(esc_html__('Loan Calculator', 'loan-calculator-wp'), esc_html__('Loan Calculator', 'loan-calculator-wp'), WW_LOAN_CALCULATOR_LEVEL, 'ww_loan_calculator_page', '', 'dashicons-calculator');

			add_submenu_page('ww_loan_calculator_page', esc_html__('Loan Calculator', 'loan-calculator-wp'), esc_html__('Loan Calculator', 'loan-calculator-wp'), WW_LOAN_CALCULATOR_LEVEL, 'ww_loan_calculator_page', array($this, 'ww_loan_calculator_page'));
		}

		/**
		 * Setting Page for Loan Calculator Plugin
		 *
		 * Handles Function to Setting Page for Loan Calculator Setting Page
		 * 
		 * @package Loan Calculator
		 * @since 1.0.0
		 */
		public function ww_loan_calculator_page() {
			// Include Loan Calculator Setting page
			include_once(WW_LOAN_CALCULATOR_ADMIN . '/forms/ww-loan-calculator-setting.php');
		}

		public function loan_calculator_settings() {

			// Register Loan Calculator Setting
			register_setting('ww_loan_calculaor_option', 'ww_loan_option');

			//  Section Setting Tab
			add_settings_section('section_setting_id', 'Section Setting', '', 'section-setting-admin');
		}

		public function loan_calculator_wp_admin_notice() {
			if (is_plugin_active('loan-calculator-wp/loan-calculator-wp.php')) {
				if (is_admin() && current_user_can('manage_options')) {
					global $pagenow;
					if ($pagenow === 'index.php' || (isset($_GET['page']) && $_GET['page'] === 'ww_loan_calculator_page')) { // phpcs:ignore
						$user_id = get_current_user_id();
						$avoid_notice = (int) get_user_meta($user_id, 'lc_avoid_notice', true);
						$display_notice_yes = (int) get_user_meta($user_id, 'lc_rating_notice', true);
						$last_notice_timestamp = (int) get_user_meta($user_id, 'last_notice_timestamp', true);
						$future_popup_date = strtotime("+7 days", $last_notice_timestamp);
						$current_time = strtotime('now');

						if (get_option('plugin_activation_time')) {
							if ($display_notice_yes == 0 && $avoid_notice == 0) {
								?>

								<div class="admin_notice_hide notice notice-info is-dismissible" data-nonce="<?php echo esc_attr(wp_create_nonce('lc_admin_notice_nonce')); ?>">
									<p>
										<?php esc_html_e("You have been using Loan Calculator Plugin for a while Would you like to leave a review?", "loan-calculator-wp"); ?>
									</p>
									<p>
										<button type="button" id='ww_loan_calculator_response_yes' class='rating_yes button button-primary'><?php esc_attr_e("Yes, I'd love to!", "loan-calculator-wp") ?></button>
										<button type="button" class='button button-secondary notice_avoid_yes dismissable-button' id='ww_loan_calculator_avoid_now'><?php esc_attr_e("No, thanks", "loan-calculator-wp") ?></button>
									</p>
								</div>

								<?php
							} else if ($current_time >= $future_popup_date && $avoid_notice == 1) {
								?>

								<div class="admin_notice_hide notice notice-info is-dismissible" data-nonce="<?php echo esc_attr(wp_create_nonce('lc_admin_notice_nonce')); ?>">
									<p>
										<?php esc_html_e("You have been using Loan Calculator Plugin for a while Would you like to leave a review?", "loan-calculator-wp"); ?>
									</p>
									<p>
										<button type="button" id='ww_loan_calculator_response_yes' class='rating_yes button button-primary'><?php esc_attr_e("Yes, I'd love to!", "loan-calculator-wp") ?><a href="https://wordpress.org/plugins/loan-calculator-wp/#reviews" target="_blank" rel="noopener noreferrer"></a></button>
										<button type="button" class='button button-secondary notice_avoid_yes dismissable-button' id='ww_loan_calculator_avoid_now'><?php esc_attr_e("No, thanks", "loan-calculator-wp") ?></button>
									</p>
								</div>

								<?php
							}
						}
					}
				}
			}
		}

		public function update_user_choice_weekly() {
			/* it's an Ajax call */
			if (defined('DOING_AJAX') && DOING_AJAX) {
				if (!check_ajax_referer('lc_admin_notice_nonce', 'nonce', false)) {
					wp_send_json_error(array('message' => 'Security check failed. Please refresh the page and try again.'));
				}

				if (!current_user_can('manage_options')) {
					wp_send_json_error(array('message' => 'You are not allowed to perform this action.'));
				}

				$user_id = get_current_user_id();
				update_user_meta($user_id, 'lc_avoid_notice', 1);
				update_user_meta($user_id, 'last_notice_timestamp', current_time('mysql'));

				wp_send_json_success(array('message' => 'We\'ve noted your response, Thank you for your efforts.'));
			} else {
				wp_send_json_error(array('message' => 'Something went wrong!'));
			}
		}

		public function update_display_notice_option() {
			/* it's an Ajax call */
			if (defined('DOING_AJAX') && DOING_AJAX) {
				if (!check_ajax_referer('lc_admin_notice_nonce', 'nonce', false)) {
					wp_send_json_error(array('message' => 'Security check failed. Please refresh the page and try again.'));
				}

				if (!current_user_can('manage_options')) {
					wp_send_json_error(array('message' => 'You are not allowed to perform this action.'));
				}

				$user_id = get_current_user_id();
				$updated = update_user_meta($user_id, 'lc_rating_notice', 1);
				// update_user_meta() also returns false when the value is already 1.
				if ($updated || (int) get_user_meta($user_id, 'lc_rating_notice', true) === 1) {
					wp_send_json_success(array('message' => 'Thank You!'));
				} else {
					wp_send_json_error(array('message' => 'Something went wrong!'));
				}
			} else {
				wp_send_json_error(array('message' => 'Something went wrong!'));
			}
		}

		/**
		 * Adding Hooks
		 *
		 * @package Loan Calculator
		 * @since 1.0.0
		 */
		public function add_hooks() {
			add_action('admin_menu', array($this, 'ww_loan_calculator_admin_menu'));
			add_action('admin_init', array($this, 'loan_calculator_settings'));
			add_action('admin_notices', array($this, 'loan_calculator_wp_admin_notice'));
			add_action('wp_ajax_plugin_notice_review_yes', array($this, 'update_display_notice_option'));
			add_action('wp_ajax_avoid_admin_notice', array($this, 'update_user_choice_weekly'));
		}
	}
}
