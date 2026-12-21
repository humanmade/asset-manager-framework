<?php

class ImageDownsizeTest extends WP_UnitTestCase {

	public function test_classic_editor_uses_the_intermediate_url_once() {
		$url = 'https://example.test/images/original.jpg';
		$medium = 'https://example.test/images/medium.jpg';
		$id = wp_insert_attachment( [
			'post_name' => 'amf-example',
			'post_title' => 'Image',
			'post_status' => 'inherit',
			'post_mime_type' => 'image/jpeg',
			'guid' => $url,
		] );
		update_post_meta( $id, '_amf_provider', 'local' );
		update_post_meta( $id, '_amf_source_url', $url );
		wp_update_attachment_metadata( $id, [
			'file' => $url,
			'width' => 800,
			'height' => 600,
			'sizes' => [
				'medium' => [
					'file' => $medium,
					'width' => 300,
					'height' => 225,
					'mime-type' => 'image/jpeg',
				],
			],
		] );

		$this->assertSame( [ $medium, 300, 225, true ], image_downsize( $id, 'medium' ) );
		$this->assertStringContainsString( 'src="' . $medium . '"', get_image_tag( $id, '', '', 'none', 'medium' ) );
		$this->assertSame( [ $url, 800, 600, false ], image_downsize( $id, 'full' ) );
	}
}
