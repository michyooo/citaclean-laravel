<?php

namespace Tests\Feature;

use Aws\Command;
use Aws\Result;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\RequestInterface;
use Tests\TestCase;

class SupabaseS3FilesystemTest extends TestCase
{
    #[Test]
    public function uploaded_objects_do_not_send_unsupported_acl_headers(): void
    {
        $requestHeaders = [];

        $this->app['config']->set('filesystems.disks.supabase-test', [
            'driver' => 'supabase-s3',
            'key' => 'test-key',
            'secret' => 'test-secret',
            'region' => 'us-east-1',
            'bucket' => 'test-bucket',
            'endpoint' => 'http://localhost:9000',
            'use_path_style_endpoint' => true,
            'visibility' => 'public',
            'throw' => true,
            'handler' => static function (
                Command $command,
                RequestInterface $request
            ) use (&$requestHeaders) {
                $requestHeaders = $request->getHeaders();

                return Create::promiseFor(
                    new Result(['ETag' => '"test-etag"'])
                );
            },
        ]);

        Storage::forgetDisk('supabase-test');

        $this->assertTrue(
            Storage::disk('supabase-test')->put(
                'laporan/foto.jpg',
                'test image'
            )
        );
        $this->assertNotEmpty($requestHeaders);
        $this->assertArrayNotHasKey(
            'x-amz-acl',
            array_change_key_case($requestHeaders, CASE_LOWER)
        );
    }
}
