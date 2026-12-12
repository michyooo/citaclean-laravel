<?php

namespace App\Filesystem;

use Aws\Middleware;
use Aws\S3\S3Client;
use Illuminate\Filesystem\AwsS3V3Adapter as LaravelS3Adapter;
use Illuminate\Support\Arr;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use League\Flysystem\AwsS3V3\PortableVisibilityConverter;
use League\Flysystem\Filesystem;
use League\Flysystem\PathPrefixing\PathPrefixedAdapter;
use League\Flysystem\ReadOnly\ReadOnlyFilesystemAdapter;
use Psr\Http\Message\RequestInterface;

class SupabaseS3Filesystem
{
    public function create(array $config): LaravelS3Adapter
    {
        $s3Config = array_filter([
            'version' => $config['version'] ?? 'latest',
            'region' => $config['region'] ?? null,
            'endpoint' => $config['endpoint'] ?? null,
            'use_path_style_endpoint' => $config['use_path_style_endpoint'] ?? true,
            'credentials' => $config['credentials'] ?? null,
            'handler' => $config['handler'] ?? null,
        ], fn ($value) => $value !== null);

        if (
            ! isset($s3Config['credentials'])
            && ! empty($config['key'])
            && ! empty($config['secret'])
        ) {
            $s3Config['credentials'] = Arr::only($config, [
                'key',
                'secret',
                'token',
            ]);
        }

        $client = new S3Client($s3Config);
        $client->getHandlerList()->appendBuild(
            Middleware::mapRequest(
                static fn (RequestInterface $request): RequestInterface => $request->withoutHeader('x-amz-acl')
            ),
            'supabase.remove-unsupported-acl'
        );

        $adapter = new AwsS3V3Adapter(
            $client,
            $config['bucket'],
            (string) ($config['root'] ?? ''),
            new PortableVisibilityConverter(
                $config['visibility'] ?? 'public'
            ),
            null,
            $config['options'] ?? [],
            $config['stream_reads'] ?? false
        );

        $filesystemAdapter = $adapter;

        if ($config['read-only'] ?? false) {
            $filesystemAdapter = new ReadOnlyFilesystemAdapter(
                $filesystemAdapter
            );
        }

        if (! empty($config['prefix'])) {
            $filesystemAdapter = new PathPrefixedAdapter(
                $filesystemAdapter,
                $config['prefix']
            );
        }

        $filesystem = new Filesystem(
            $filesystemAdapter,
            Arr::only($config, [
                'directory_visibility',
                'disable_asserts',
                'retain_visibility',
                'temporary_url',
                'url',
                'visibility',
            ])
        );

        return new LaravelS3Adapter(
            $filesystem,
            $adapter,
            $config,
            $client
        );
    }
}
