<?php
/**
 * Contains code for the parcel point block integration class
 *
 * @package     LaPoste\LaPosteProExpeditionsWoocommerce\Shipping_Method\Parcel_Point
 */

namespace LaPoste\LaPosteProExpeditionsWoocommerce\Shipping_Method\Parcel_Point;

use Automattic\WooCommerce\Blocks\Integrations\IntegrationInterface;
use LaPoste\LaPosteProExpeditionsWoocommerce\Util\Auth_Util;
use LaPoste\LaPosteProExpeditionsWoocommerce\Util\Shipping_Api_Util;
use LaPoste\LaPosteProExpeditionsWoocommerce\Util\Configuration_Util;
use LaPoste\LaPosteProExpeditionsWoocommerce\Util\Frontend_Util;

/**
 * Controller class.
 *
 * Handles setter and getter for parcel points.
 */
class Parcel_Point_Block_Integration implements IntegrationInterface {

	/**
	 * Map script tags.
	 *
	 * @var string[]
	 */
	private $map_scripts = array(
		'laposteproexp_polyfills',
		'laposteproexp_maplibre_gl',
		'laposteproexp_shipping',
	);

	/**
	 * Map style tags.
	 *
	 * @var string[]
	 */
	private $map_styles = array(
		'laposteproexp_maplibre_gl',
		'laposteproexp_parcel_point'
	);

	/**
	 * Initializer block scripts.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_scripts' ), PHP_INT_MAX );
		add_filter( 'script_loader_tag', array( $this, 'tag_script' ), 10, 2 );
		add_filter( 'style_loader_tag', array( $this, 'tag_style' ), 10, 2 );
	}

	/**
	 * The name of the integration.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'la-poste-pro-expeditions-woocommerce-parcel-point';
	}

	/**
	 * Dequeue scripts when not needed.
	 */
	public function dequeue_scripts() {
		if ( ! Frontend_Util::is_plugin_required_on_page() ) {
			foreach ( $this->map_scripts as $script ) {
				wp_dequeue_script( $script );
			}
			foreach ( $this->map_styles as $style ) {
				wp_dequeue_style( $style );
			}
		}
	}

	/**
	 * Filter map script tags.
	 *
	 * @param string $tag    script tag.
	 * @param string $handle script handle name.
	 */
	public function tag_script( $tag, $handle ) {
		$result = $tag;
		if ( ! Frontend_Util::is_plugin_required_on_page() && in_array( $handle, $this->map_scripts, true ) ) {
			$result = '';
		}
		return $result;
	}

	/**
	 * Filter map style tags.
	 *
	 * @param string $tag    script tag.
	 * @param string $handle script handle name.
	 */
	public function tag_style( $tag, $handle ) {
		$result = $tag;
		if ( ! Frontend_Util::is_plugin_required_on_page() && in_array( $handle, $this->map_styles, true ) ) {
			$result = '';
		}
		return $result;
	}

	/**
	 * When called invokes any initialization/setup for the integration.
	 */
	public function initialize() {

		$assets_path = plugins_url( 'la-poste-pro-expeditions-woocommerce/LaPoste/LaPosteProExpeditionsWoocommerce/assets', 'la-poste-pro-expeditions-woocommerce.php' );

		wp_enqueue_script( 'laposteproexp_polyfills', $assets_path . '/js/polyfills.min.js', array(), '2.0.3', false );
		wp_enqueue_script( 'laposteproexp_maplibre_gl', $assets_path . '/js/maplibre-gl.js', array(), '2.0.3', false );
		wp_enqueue_script( 'laposteproexp_shipping', $assets_path . '/js/parcel-point.min.js', array( 'jquery-core', 'wp-hooks', 'wp-i18n', 'wc-settings' ), '2.0.3', array( 'in_footer' => true ) );
		wp_enqueue_style( 'laposteproexp_maplibre_gl', $assets_path . '/css/maplibre-gl.min.css', array(), '2.0.3' );
		wp_enqueue_style( 'laposteproexp_parcel_point', $assets_path . '/css/parcel-point.css', array(), '2.0.3' );
		wp_localize_script( 'laposteproexp_shipping', 'translations', Frontend_Util::get_map_translations() );

		// Je n'ai pas trouvé de docs de wp_set_script_translations n'utilisant pas les traductions en dur en 3ème paramètre.
		// Je laisse quand même vu que ça a fonctionné au moins une fois.
		if ( function_exists( 'wp_set_script_translations' ) ) {
			wp_set_script_translations( 'laposteproexp_translation', 'la-poste-pro-expeditions-woocommerce' );
		}

		// frontend data injection for legacy scripts.
		Frontend_Util::inject_inline_data( 'laposteproexp_shipping', 'laposteproexpData', $this->get_script_data() );
	}

	/**
	 * Returns an array of script handles to enqueue in the frontend context.
	 *
	 * @return string[]
	 */
	public function get_script_handles() {
		return array(
			'laposteproexp_polyfills',
			'laposteproexp_maplibre_gl',
			'laposteproexp_shipping'
		);
	}

	/**
	 * Returns an array of script handles to enqueue in the editor context.
	 *
	 * @return string[]
	 */
	public function get_editor_script_handles() {
		return array();
	}

	/**
	 * An array of key, value pairs of data made available to the block on the client side.
	 *
	 * @return array
	 */
	public function get_script_data() {
		return Frontend_Util::get_frontend_data();
	}

	/**
	 * Files are reloaded when changed.
	 *
	 * @param string $file Local path to the file.
	 * @return string The cache buster value to use for the given file.
	 */
	protected function get_file_version( $file ) {
		return filemtime( $file );
	}
}
