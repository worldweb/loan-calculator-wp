<?php

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

/**
 * Public Class
 *
 * Handles Loan Calculator
 *
 * @package Loan Calculator
 * @since 1.0.0
 */
if (!class_exists('WW_Loan_Calculator_Public')) {

	class WW_Loan_Calculator_Public
	{
		/**
		 * Loan Calculator Shortcode
		 *
		 * Handle to Loan Calculator Shortcode
		 *
		 * @package Loan Calculator
		 * @since 1.0.0
		 */
		public function ww_loan_calculator_shortcode_fn($atts, $content = null)
		{
			global $setting_data;

			// Default attributes
			$atts = shortcode_atts(
				array(
					'id' => '',
					'title' => '',
					'mobile-view' => 'true',
					'shortcode_render' => 'true'
				),
				$atts,
				'loan_calculator'
			);

			// Apply filter on ww_loan_calculator_all_setting_data
			//$loan_all_setting_data = apply_filters( 'ww_loan_calculator_all_setting_data', get_option( 'ww_loan_option' ), $atts);

			// Calculator Settings
			if ( ! empty( $atts['id'] ) ) {

			    $calculator_id = absint( $atts['id'] );

			    $loan_all_setting_data = get_post_meta(
			        $calculator_id,
			        'ww_loancalc_value',
			        true
			    );

			    // fallback to Basic settings
			    if ( empty( $loan_all_setting_data ) ) {
			        $loan_all_setting_data = get_option( 'ww_loan_option' );
			    }

			} else {

			    // Basic shortcode
			    $loan_all_setting_data = get_option( 'ww_loan_option' );

			}

			$loan_all_setting_data = apply_filters(
			    'ww_loan_calculator_all_setting_data',
			    $loan_all_setting_data,
			    $atts
			);

			// If repayment chat is enabled then only enqueue chart js
			if (isset($loan_all_setting_data['enable_repayment_chart']) && $loan_all_setting_data['enable_repayment_chart'] == 1) { // Chart JS
				wp_enqueue_script('loan-calculator-chart-js');
			}

			// enqueue font awesome CSS
			$disable_font_awesome = isset($loan_all_setting_data['disable_font_awesome']) ? $loan_all_setting_data['disable_font_awesome'] : "";
			if (empty($disable_font_awesome)) { // If Disable font awesome is disable then only enqueue font awesome CSS
				wp_enqueue_style('loan-calculator-font-awesome-css');
			}

			// Get all currency symbole
			$ww_loan_currency = isset($loan_all_setting_data['ww_loan_currency']) ? $loan_all_setting_data['ww_loan_currency'] : "";

			$select_theme = isset($loan_all_setting_data['select_theme']) ? $loan_all_setting_data['select_theme'] : "";


			$down_payment_option = isset($loan_all_setting_data['down_payment_option']) ? $loan_all_setting_data['down_payment_option'] : "";

			$down_payment_mode = isset($loan_all_setting_data['down_payment_mode']) ? $loan_all_setting_data['down_payment_mode'] : "fixed";

			 $down_payment_max_per = isset($loan_all_setting_data['down_payment_max_per']) ? $loan_all_setting_data['down_payment_max_per'] : "100";			


			$extra_payment_option = isset($loan_all_setting_data['extra_payment_option']) ? $loan_all_setting_data['extra_payment_option'] : "";

			$extra_payment_max_per = isset($loan_all_setting_data['extra_payment_max_per']) ? $loan_all_setting_data['extra_payment_max_per'] : "100";	


			$hide_total_extra_payments = isset($loan_all_setting_data['hide_total_extra_payments']) ? $loan_all_setting_data['hide_total_extra_payments'] : "";

    		$hide_save_time_extra_payments = isset($loan_all_setting_data['hide_save_time_extra_payments']) ? $loan_all_setting_data['hide_save_time_extra_payments'] : "";

    		$hide_save_interest_extra_payments = isset($loan_all_setting_data['hide_save_interest_extra_payments']) ? $loan_all_setting_data['hide_save_interest_extra_payments'] : ""; 

    		$interest_rates_adj_disable = isset($loan_all_setting_data['interest_rates_adj_disable']) ? $loan_all_setting_data['interest_rates_adj_disable'] : "";

    		/* stacked bar graph options */

		    $balance_border_color_graph = isset($loan_all_setting_data['balance_border_color_graph']) ? $loan_all_setting_data['balance_border_color_graph'] : "";
			$balance_point_background_color_graph = isset($loan_all_setting_data['balance_point_background_color_graph']) ? $loan_all_setting_data['balance_point_background_color_graph'] : "";
			$extra_payment_graph_color = isset($loan_all_setting_data['extra_payment_graph_color']) ? $loan_all_setting_data['extra_payment_graph_color'] : "";

    		/* summary pie chart options */

			$summary_chart_option = isset($loan_all_setting_data['summary_chart_option']) ? $loan_all_setting_data['summary_chart_option'] : "";			

			$summary_chart_label = isset($loan_all_setting_data['summary_chart_label']) ? $loan_all_setting_data['summary_chart_label'] : "";

			$summary_chart_principal_fill_color = isset($loan_all_setting_data['summary_chart_principal_fill_color']) ? $loan_all_setting_data['summary_chart_principal_fill_color'] : ""; 

			$summary_chart_interest_fill_color = isset($loan_all_setting_data['summary_chart_interest_fill_color']) ? $loan_all_setting_data['summary_chart_interest_fill_color'] : "";

			$summary_chart_ballon_payment_fill_color = isset($loan_all_setting_data['summary_chart_ballon_payment_fill_color']) ? $loan_all_setting_data['summary_chart_ballon_payment_fill_color'] : "";

			$summary_chart_down_payment_fill_color = isset($loan_all_setting_data['summary_chart_down_payment_fill_color']) ? $loan_all_setting_data['summary_chart_down_payment_fill_color'] : "";

			$summary_chart_extra_payment_fill_color = isset($loan_all_setting_data['summary_chart_extra_payment_fill_color']) ? $loan_all_setting_data['summary_chart_extra_payment_fill_color'] : "";


			//$repay_freq_per_field_label = ww_loan_repayment_frequency_calc_label();

			$repay_freq_per_field_label = array(
			    'Monthly'   => ! empty( $loan_all_setting_data['monthly_lbl'] ) ? $loan_all_setting_data['monthly_lbl'] . ' for ' : __( 'Monthly for ', 'loan-calculator-wp' ),
			    'Quarterly' => ! empty( $loan_all_setting_data['quarterly_lbl'] ) ? $loan_all_setting_data['quarterly_lbl'] . ' for ' : __( 'Quarterly for ', 'loan-calculator-wp' ),
			    'Yearly'    => ! empty( $loan_all_setting_data['yearly_lbl'] ) ? $loan_all_setting_data['yearly_lbl'] . ' for ' : __( 'Yearly for ', 'loan-calculator-wp' ),
			    'Weekly'    => ! empty( $loan_all_setting_data['weekly_lbl'] ) ? $loan_all_setting_data['weekly_lbl'] . ' for ' : __( 'Weekly for ', 'loan-calculator-wp' ),
			    'Fortnight' => ! empty( $loan_all_setting_data['fortnightly_lbl'] ) ? $loan_all_setting_data['fortnightly_lbl'] . ' for ' : __( 'Fortnightly for ', 'loan-calculator-wp' ),
			);

			// Setting data is passed in js file using Localize
			$setting_data = array(
				'loan_amount_min_value' =>  isset($loan_all_setting_data['loan_amount_min_value']) ? $loan_all_setting_data['loan_amount_min_value'] : "",
				'loan_amount_max_value'   => isset($loan_all_setting_data['loan_amount_max_value']) ? $loan_all_setting_data['loan_amount_max_value'] : "",
				'loan_term_min_value'      => isset($loan_all_setting_data['loan_term_min_value']) ? $loan_all_setting_data['loan_term_min_value'] : "",
				'loan_term_max_value' => isset($loan_all_setting_data['loan_term_max_value']) ? $loan_all_setting_data['loan_term_max_value'] : "",
				'monthly_rate' => isset($loan_all_setting_data['monthly_rate']) ? $loan_all_setting_data['monthly_rate'] : "",
				'application_fee' => isset($loan_all_setting_data['application_fee']) ? $loan_all_setting_data['application_fee'] : "",
				'back_ground_color' => isset($loan_all_setting_data['back_ground_color']) ? $loan_all_setting_data['back_ground_color'] : "",
				'interested_rate' => isset($loan_all_setting_data['interested_rate']) ? $loan_all_setting_data['interested_rate'] : "",
				'interest_rate_min_value' => isset($loan_all_setting_data['interest_rate_min_value']) ? $loan_all_setting_data['interest_rate_min_value'] : "",
				'interest_rate_max_value' => isset($loan_all_setting_data['interest_rate_max_value']) ? $loan_all_setting_data['interest_rate_max_value'] : "",
				'calculation_fee_setting_enable' => isset($loan_all_setting_data['calculation_fee_setting_enable']) ? $loan_all_setting_data['calculation_fee_setting_enable'] : "",
				'currency_symbols' => ww_loan_get_currency_symbol($ww_loan_currency),
				'remove_decimal_point' => isset($loan_all_setting_data['remove_decimal_point']) ? $loan_all_setting_data['remove_decimal_point'] : "",
				'month_label' => __('Month(s)', 'loan-calculator-wp'),
				'year_label' => __('Year(s)', 'loan-calculator-wp'),
				'interest_label' => __('Interest', 'loan-calculator-wp'),
				'principal_label' => __('Principal', 'loan-calculator-wp'),
				'default_balloon_amount' => isset($loan_all_setting_data['ballon_per']) ? $loan_all_setting_data['ballon_per'] : "",
				'disable_ballon_amt' => isset($loan_all_setting_data['disable_ballon_amt']) ? $loan_all_setting_data['disable_ballon_amt'] : "",
				'payment_mode_enable' => isset($loan_all_setting_data['payment_mode_enable']) ? $loan_all_setting_data['payment_mode_enable'] : "",
				'select_theme' => $select_theme,
				'regular_repayment_heading' => isset($loan_all_setting_data['regular_repayment_heading']) ? $loan_all_setting_data['regular_repayment_heading'] : "",
				'repay_freq_per_month_label' => $repay_freq_per_field_label['Monthly'],
				'repay_freq_per_quarter_label' => $repay_freq_per_field_label['Quarterly'],
				'repay_freq_per_year_label' => $repay_freq_per_field_label['Yearly'],
				'repay_freq_per_week_label' => $repay_freq_per_field_label['Weekly'],
				'repay_freq_per_fortnight_label' => $repay_freq_per_field_label['Fortnight'],
				'chart_types' => isset($loan_all_setting_data['chart_types']) ? $loan_all_setting_data['chart_types'] : "line",
				'down_payment_option' => $down_payment_option,
				'down_payment_mode' => $down_payment_mode,
				'down_payment_label_str' => __('Down Payment', 'loan-calculator-wp'),
				'extra_payment_option' => $extra_payment_option,
				'extra_payment_max_per' => $extra_payment_max_per,
				'hide_total_extra_payments' => $hide_total_extra_payments,
				'hide_save_time_extra_payments' => $hide_save_time_extra_payments,
				'hide_save_interest_extra_payments' => $hide_save_interest_extra_payments,
				'interest_rates_adj_disable' => $interest_rates_adj_disable,
				'remove_range_sliders' => isset($loan_all_setting_data['remove_range_sliders']) ? $loan_all_setting_data['remove_range_sliders'] : "",				
				'font_awesome_css_url' => WW_LOAN_CALCULATOR_URL . 'includes/css/all.min.css',
				'summary_chart_option' => $summary_chart_option,
				'extra_payment_label' => __('Extra Payment', 'loan-calculator-wp'),
				'total_interest_label' => __('Total Interest', 'loan-calculator-wp'),
				'ballon_amount_label' => __('Ballon Amount', 'loan-calculator-wp'),
				'balance_border_color_graph' => $balance_border_color_graph,
				'balance_point_background_color_graph' => $balance_point_background_color_graph,
				'extra_payment_graph_color' => $extra_payment_graph_color,
				'summary_chart_principal_fill_color' => $summary_chart_principal_fill_color,
				'summary_chart_interest_fill_color' => $summary_chart_interest_fill_color,
				'summary_chart_ballon_payment_fill_color' => $summary_chart_ballon_payment_fill_color,
				'summary_chart_down_payment_fill_color' => $summary_chart_down_payment_fill_color,
				'summary_chart_extra_payment_fill_color' => $summary_chart_extra_payment_fill_color,
				'down_payment_max_per' => $down_payment_max_per,

			);

			wp_localize_script('loan-calculator-frontend-script', 'setting_data', $setting_data);

			wp_enqueue_script('loan-calculator-frontend-script');
			wp_enqueue_script('loan-calculator-datalabels');
			wp_enqueue_script('loan-calculator-break-up-of-total-payment'); 
			wp_enqueue_script('loan-calculator-frequency-payment');
			wp_enqueue_script('loan-calculator-print-script');

			wp_enqueue_style('loan-calculator-print-style');

			// Output content based on the theme
			$html = '';
			if ($select_theme == 'new_theme') {
				ob_start();
				include(WW_LOAN_CALCULATOR_ADMIN . '/forms/theme-templates/new-theme/ww-loan-calculator-loan-new-theme-form.php');
				wp_enqueue_style('loan-calculator-new-theme-style');
				$html .= ob_get_clean();
			} else {
				ob_start();
				include(WW_LOAN_CALCULATOR_ADMIN . '/forms/theme-templates/default-theme/ww-loan-calculator-loan-default-theme-form.php');
				wp_enqueue_style('loan-calculator-frontend-style');
				$html .= ob_get_clean();
			}

			return $html;
		}

		/**
		 * Adding Hooks
		 *
		 * @package Loan Calculator
		 * @since 1.0.0
		 */
		function add_hooks()
		{
			// Add Calculator Shortcode
			add_shortcode('loan_calculator', array($this, 'ww_loan_calculator_shortcode_fn'));
		}
	}
} 
