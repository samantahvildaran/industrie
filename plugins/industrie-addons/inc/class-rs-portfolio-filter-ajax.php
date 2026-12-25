<?php
defined( 'ABSPATH' ) || die();

class Rs_Portfolio_Filter_Ajax {

	const ACTION = 'rs_portfolio_filter';
	const NONCE  = 'rs_portfolio_filter_nonce';

	const STYLES = array( '1' );

	public static function init() {
		add_action( 'wp_ajax_' . self::ACTION, array( __CLASS__, 'handle' ) );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, array( __CLASS__, 'handle' ) );
	}

	public static function widget_dir() {
		return plugin_dir_path( dirname( __FILE__ ) ) . 'widgets/portfolio-filter/';
	}

	public static function render_pagination( $paged, $max_pages ) {
		if ( $max_pages < 2 ) {
			return '';
		}

		$paged = max( 1, min( (int) $paged, (int) $max_pages ) );
		$out   = '';

		if ( $paged > 1 ) {
			$out .= '<a class="prev page-numbers" href="#" data-page="' . esc_attr( $paged - 1 ) . '">&laquo;</a>';
		}

		$last = 0;

		for ( $i = 1; $i <= $max_pages; $i++ ) {
			$is_edge   = ( $i <= 1 || $i > $max_pages - 1 );
			$is_nearby = ( abs( $i - $paged ) <= 1 );

			if ( ! $is_edge && ! $is_nearby ) {
				continue;
			}

			if ( $last && $i - $last > 1 ) {
				$out .= '<span class="page-numbers dots">&hellip;</span>';
			}

			if ( $i === $paged ) {
				$out .= '<span aria-current="page" class="page-numbers current">' . esc_html( $i ) . '</span>';
			} else {
				$out .= '<a class="page-numbers" href="#" data-page="' . esc_attr( $i ) . '">' . esc_html( $i ) . '</a>';
			}

			$last = $i;
		}

		if ( $paged < $max_pages ) {
			$out .= '<a class="next page-numbers" href="#" data-page="' . esc_attr( $paged + 1 ) . '">&raquo;</a>';
		}

		return '<div class="nav-links">' . $out . '</div>';
	}

	protected static function get_widget_settings( $post_id, $widget_id ) {
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return null;
		}

		$document = \Elementor\Plugin::$instance->documents->get( $post_id );

		if ( ! $document ) {
			return null;
		}

		$element_data = self::find_element( $document->get_elements_data(), $widget_id );

		if ( ! $element_data ) {
			return null;
		}

		$widget = \Elementor\Plugin::$instance->elements_manager->create_element_instance( $element_data );

		return $widget ? $widget->get_settings_for_display() : null;
	}

	protected static function find_element( $elements, $widget_id ) {
		if ( ! is_array( $elements ) ) {
			return null;
		}

		foreach ( $elements as $element ) {
			if ( isset( $element['id'] ) && $element['id'] === $widget_id ) {
				return $element;
			}

			if ( ! empty( $element['elements'] ) ) {
				$found = self::find_element( $element['elements'], $widget_id );

				if ( $found ) {
					return $found;
				}
			}
		}

		return null;
	}

	protected static function fail( $message ) {
		wp_die( esc_html( $message ), '', array( 'response' => 400 ) );
	}

	public static function handle() {
		check_ajax_referer( self::NONCE, 'nonce' );

		$post_id   = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		$widget_id = isset( $_POST['widget_id'] ) ? sanitize_key( $_POST['widget_id'] ) : '';
		$category  = isset( $_POST['category'] ) ? sanitize_title( wp_unslash( $_POST['category'] ) ) : '';
		$paged     = isset( $_POST['paged'] ) ? absint( $_POST['paged'] ) : 1;

		if ( ! $post_id || ! $widget_id ) {
			self::fail( 'Missing post or widget id.' );
		}

		$settings = self::get_widget_settings( $post_id, $widget_id );

		if ( ! $settings ) {
			self::fail( 'Widget not found on this page.' );
		}

		if ( 'ajax' !== $settings['filter_type'] || ! in_array( (string) $settings['portfolio_grid_style'], self::STYLES, true ) ) {
			self::fail( 'Ajax filtering is not enabled for this widget.' );
		}

		$allowed = is_array( $settings['portfolio_category'] ) ? $settings['portfolio_category'] : array();

		if ( '' !== $category && ! in_array( $category, $allowed, true ) ) {
			self::fail( 'Category not available for this widget.' );
		}

		if ( '' !== $category ) {
			$settings['portfolio_category'] = array( $category );
		}

		$rs_ajax_paged = max( 1, $paged );

		// The partial echoes these directly; they must exist in this scope.
		$popup_port_title_color   = ! empty( $settings['popup_port_title_color'] ) ? 'style="color: ' . $settings['popup_port_title_color'] . '"' : '';
		$popup_port_content_color = ! empty( $settings['popup_port_content_color'] ) ? 'style="color: ' . $settings['popup_port_content_color'] . '"' : '';
		$popup_port_info_color    = ! empty( $settings['popup_port_info_color'] ) ? 'style="color: ' . $settings['popup_port_info_color'] . '"' : '';
		$popup_port_background    = ! empty( $settings['popup_port_background'] ) ? 'style="background: ' . $settings['popup_port_background'] . '"' : '';

		$best_wp = null;

		include self::widget_dir() . 'style1.php';

		if ( $best_wp instanceof WP_Query ) {
			echo self::render_pagination( $rs_ajax_paged, (int) $best_wp->max_num_pages );
		}

		wp_die();
	}
}

Rs_Portfolio_Filter_Ajax::init();
