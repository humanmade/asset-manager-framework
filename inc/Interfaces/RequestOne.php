<?php
/**
 * RequestOne interface.
 *
 * @package asset-manager-framework
 */

declare( strict_types=1 );

namespace AssetManagerFramework\Interfaces;

use AssetManagerFramework\Media;
use Exception;

interface RequestOne {

	/**
	 * Fetches a single media item from the provider.
	 *
	 * Typically an implementation of this method will perform a remote request to a media provider service,
	 * process the result, and return a single Media item.
	 *
	 * @param string $id The provider's ID for the item, without the `amf-` prefix.
	 * @throws Exception Thrown if the item cannot be found or an unrecoverable error occurs.
	 * @return Media The media item.
	 */
	public function request_one( string $id ) : Media;

}
