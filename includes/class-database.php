<?php
/**
 * Database operations handler.
 *
 * Provides a clean interface for all database operations.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 * @since      1.0.0
 */

/**
 * Database operations handler class.
 *
 * Handles all database interactions with proper sanitization,
 * caching, and error handling.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 */
class SiteBoost_Database {

	/**
	 * Get table name with WordPress prefix.
	 *
	 * @since  1.0.0
	 * @param  string $table Table name without prefix.
	 * @return string Full table name with prefix.
	 */
	public static function get_table_name( $table ) {
		global $wpdb;
		return $wpdb->prefix . 'siteboost_' . $table;
	}

	/**
	 * Get a setting value.
	 *
	 * @since  1.0.0
	 * @param  string $key     Setting key.
	 * @param  mixed  $default Default value if setting doesn't exist.
	 * @return mixed Setting value or default.
	 */
	public static function get_setting( $key, $default = null ) {
		global $wpdb;

		$table = self::get_table_name( 'settings' );

		// Try to get from cache first.
		$cache_key = 'siteboost_setting_' . $key;
		$value     = wp_cache_get( $cache_key, 'siteboost' );

		if ( false === $value ) {
			$result = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT setting_value, setting_type FROM {$table} WHERE setting_key = %s",
					$key
				)
			);

			if ( $result ) {
				$value = self::unserialize_value( $result->setting_value, $result->setting_type );
				wp_cache_set( $cache_key, $value, 'siteboost', 3600 );
			} else {
				$value = $default;
			}
		}

		return $value;
	}

	/**
	 * Set a setting value.
	 *
	 * @since  1.0.0
	 * @param  string $key    Setting key.
	 * @param  mixed  $value  Setting value.
	 * @param  string $module Module name.
	 * @param  string $type   Value type (string, int, bool, array, object).
	 * @return bool True on success, false on failure.
	 */
	public static function set_setting( $key, $value, $module = 'general', $type = 'string' ) {
		global $wpdb;

		$table = self::get_table_name( 'settings' );

		// Serialize value based on type.
		$serialized_value = self::serialize_value( $value, $type );

		// Insert or update.
		$result = $wpdb->replace(
			$table,
			array(
				'setting_key'   => $key,
				'setting_value' => $serialized_value,
				'setting_type'  => $type,
				'module'        => $module,
				'autoload'      => 1,
			),
			array( '%s', '%s', '%s', '%s', '%d' )
		);

		// Clear cache.
		wp_cache_delete( 'siteboost_setting_' . $key, 'siteboost' );

		return false !== $result;
	}

	/**
	 * Delete a setting.
	 *
	 * @since  1.0.0
	 * @param  string $key Setting key.
	 * @return bool True on success, false on failure.
	 */
	public static function delete_setting( $key ) {
		global $wpdb;

		$table = self::get_table_name( 'settings' );

		$result = $wpdb->delete(
			$table,
			array( 'setting_key' => $key ),
			array( '%s' )
		);

		// Clear cache.
		wp_cache_delete( 'siteboost_setting_' . $key, 'siteboost' );

		return false !== $result;
	}

	/**
	 * Get all settings for a module.
	 *
	 * @since  1.0.0
	 * @param  string $module Module name.
	 * @return array Array of settings.
	 */
	public static function get_module_settings( $module ) {
		global $wpdb;

		$table = self::get_table_name( 'settings' );

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT setting_key, setting_value, setting_type FROM {$table} WHERE module = %s",
				$module
			)
		);

		$settings = array();
		foreach ( $results as $row ) {
			$settings[ $row->setting_key ] = self::unserialize_value( $row->setting_value, $row->setting_type );
		}

		return $settings;
	}

	/**
	 * Serialize value based on type.
	 *
	 * @since  1.0.0
	 * @access private
	 * @param  mixed  $value Value to serialize.
	 * @param  string $type  Value type.
	 * @return string Serialized value.
	 */
	private static function serialize_value( $value, $type ) {
		switch ( $type ) {
			case 'bool':
			case 'boolean':
				return $value ? '1' : '0';

			case 'int':
			case 'integer':
				return (string) intval( $value );

			case 'array':
			case 'object':
				return wp_json_encode( $value );

			default:
				return (string) $value;
		}
	}

	/**
	 * Unserialize value based on type.
	 *
	 * @since  1.0.0
	 * @access private
	 * @param  string $value Serialized value.
	 * @param  string $type  Value type.
	 * @return mixed Unserialized value.
	 */
	private static function unserialize_value( $value, $type ) {
		switch ( $type ) {
			case 'bool':
			case 'boolean':
				return '1' === $value || 'true' === strtolower( $value );

			case 'int':
			case 'integer':
				return intval( $value );

			case 'array':
			case 'object':
				return json_decode( $value, true );

			default:
				return $value;
		}
	}

	/**
	 * Get cache value.
	 *
	 * @since  1.0.0
	 * @param  string $key   Cache key.
	 * @param  string $group Cache group.
	 * @return mixed|false Cache value or false if not found/expired.
	 */
	public static function get_cache( $key, $group = 'default' ) {
		global $wpdb;

		$table = self::get_table_name( 'cache' );

		$result = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT cache_value, expires_at FROM {$table} 
				WHERE cache_key = %s AND cache_group = %s",
				$key,
				$group
			)
		);

		if ( ! $result ) {
			return false;
		}

		// Check if expired.
		if ( $result->expires_at && strtotime( $result->expires_at ) < time() ) {
			self::delete_cache( $key, $group );
			return false;
		}

		return maybe_unserialize( $result->cache_value );
	}

	/**
	 * Set cache value.
	 *
	 * @since  1.0.0
	 * @param  string $key        Cache key.
	 * @param  mixed  $value      Cache value.
	 * @param  string $group      Cache group.
	 * @param  int    $expiration Expiration time in seconds (0 = never expires).
	 * @return bool True on success, false on failure.
	 */
	public static function set_cache( $key, $value, $group = 'default', $expiration = 0 ) {
		global $wpdb;

		$table = self::get_table_name( 'cache' );

		$expires_at = null;
		if ( $expiration > 0 ) {
			$expires_at = gmdate( 'Y-m-d H:i:s', time() + $expiration );
		}

		$result = $wpdb->replace(
			$table,
			array(
				'cache_key'   => $key,
				'cache_value' => maybe_serialize( $value ),
				'cache_group' => $group,
				'expires_at'  => $expires_at,
			),
			array( '%s', '%s', '%s', '%s' )
		);

		return false !== $result;
	}

	/**
	 * Delete cache value.
	 *
	 * @since  1.0.0
	 * @param  string $key   Cache key.
	 * @param  string $group Cache group.
	 * @return bool True on success, false on failure.
	 */
	public static function delete_cache( $key, $group = 'default' ) {
		global $wpdb;

		$table = self::get_table_name( 'cache' );

		$result = $wpdb->delete(
			$table,
			array(
				'cache_key'   => $key,
				'cache_group' => $group,
			),
			array( '%s', '%s' )
		);

		return false !== $result;
	}

	/**
	 * Clear all cache for a group.
	 *
	 * @since  1.0.0
	 * @param  string $group Cache group.
	 * @return bool True on success, false on failure.
	 */
	public static function clear_cache_group( $group = 'default' ) {
		global $wpdb;

		$table = self::get_table_name( 'cache' );

		$result = $wpdb->delete(
			$table,
			array( 'cache_group' => $group ),
			array( '%s' )
		);

		return false !== $result;
	}

	/**
	 * Delete expired cache entries.
	 *
	 * @since  1.0.0
	 * @return int Number of deleted entries.
	 */
	public static function cleanup_expired_cache() {
		global $wpdb;

		$table = self::get_table_name( 'cache' );

		$deleted = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$table} WHERE expires_at IS NOT NULL AND expires_at < %s",
				current_time( 'mysql' )
			)
		);

		return $deleted;
	}
}
