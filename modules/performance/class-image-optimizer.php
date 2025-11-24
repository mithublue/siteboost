<?php
/**
 * Image Optimizer Module
 *
 * Handles lazy loading of images for better performance.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/performance
 * @since      1.0.0
 */

/**
 * Image Optimizer class.
 *
 * Adds lazy loading attributes to images in content.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/performance
 */
class SiteBoost_Image_Optimizer {

	/**
	 * Add lazy loading to images in content.
	 *
	 * @since  1.0.0
	 * @param  string $content Post content.
	 * @return string Modified content with lazy loading.
	 */
	public function add_lazy_loading( $content ) {
		// Don't process if in admin or feed.
		if ( is_admin() || is_feed() ) {
			return $content;
		}

		// Add loading="lazy" to all images.
		$content = preg_replace(
			'/<img((?![^>]*loading=)[^>]*)>/i',
			'<img$1 loading="lazy">',
			$content
		);

		return $content;
	}
}
