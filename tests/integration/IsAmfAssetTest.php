<?php
/**
 * Tests for is_amf_asset() and the plugin loading.
 */

use AssetManagerFramework\ProviderRegistry;

use function AssetManagerFramework\is_amf_asset;

class IsAmfAssetTest extends WP_UnitTestCase {

	public function test_attachment_named_amf_is_an_amf_asset() {
		$id = self::factory()->attachment->create( [ 'post_name' => 'amf-123' ] );

		$this->assertTrue( is_amf_asset( get_post( $id ) ) );
	}

	public function test_other_attachment_is_not_an_amf_asset() {
		$id = self::factory()->attachment->create( [ 'post_name' => 'photo' ] );

		$this->assertFalse( is_amf_asset( get_post( $id ) ) );
	}

	public function test_null_is_not_an_amf_asset() {
		$this->assertFalse( is_amf_asset( null ) );
	}

	public function test_local_provider_is_registered_once_plugins_are_loaded() {
		$this->assertSame( 'local', ProviderRegistry::instance()->get( 'local' )->get_id() );
	}
}
