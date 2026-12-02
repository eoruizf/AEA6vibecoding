<?php

namespace App\Http\Controllers\Concerns;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

trait StoresFiles
{
    protected function storeFiles(Request $request, string $field, string $dir): array
    {
        $paths = [];

        try {
            foreach ((array) $request->file($field, []) as $file) {
                $path = $file->store($dir, 'public');

                if (! is_string($path)) {
                    throw new RuntimeException('Unable to store uploaded media file.');
                }

                $paths[] = $path;
            }
        } catch (Throwable $exception) {
            $this->deleteFiles($paths);

            throw $exception;
        }

        return $paths;
    }

    protected function deleteFiles(array|string|null $paths): void
    {
        foreach ((array) $paths as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    protected function storeFile(Request $request, string $field, string $dir): ?string
    {
        $file = $request->file($field);
        $path = $file ? $file->store($dir, 'public') : null;

        if ($path === false) {
            throw new RuntimeException('Unable to store uploaded media file.');
        }

        return $path;
    }

    protected function withStoredFiles(array|string|null $paths, Closure $persist): mixed
    {
        try {
            $result = $persist();

            if ($result === false) {
                throw new RuntimeException('Unable to persist uploaded media record.');
            }

            return $result;
        } catch (Throwable $exception) {
            $this->deleteFiles($paths);

            throw $exception;
        }
    }
}
