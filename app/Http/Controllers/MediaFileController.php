<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MediaFileController extends Controller
{
    public function serveImage(Request $request, string $path): Response
    {
        [$cleanPath, $decodedPath] = $this->sanitizePath($path, ['images/']);
        if ($cleanPath === null) {
            return $this->notFoundResponse();
        }

        // Also support raw path under images/ without stripping if needed
        $rawClean = ltrim(str_replace('\\', '/', $path), '/');
        $rawDecoded = urldecode($rawClean);

        $candidates = array_values(array_unique([
            base_path('public/images/' . $rawClean),
            base_path('public/images/' . $rawDecoded),
            public_path('images/' . $rawClean),
            public_path('images/' . $rawDecoded),
            base_path('public/images/' . $cleanPath),
            base_path('public/images/' . $decodedPath),
            public_path('images/' . $cleanPath),
            public_path('images/' . $decodedPath),
            storage_path('app/public/images/' . $rawClean),
            storage_path('app/public/images/' . $rawDecoded),
            storage_path('app/public/' . $rawClean),
            storage_path('app/public/' . $rawDecoded),
            storage_path('app/public/' . $cleanPath),
            storage_path('app/public/' . $decodedPath),
            storage_path('app/' . $rawClean),
            storage_path('app/' . $rawDecoded),
        ]));

        return $this->sendFromCandidates($request, $candidates);
    }

    public function serveStorage(Request $request, string $path): Response
    {
        [$cleanPath, $decodedPath] = $this->sanitizePath($path, ['storage/', 'storage-file/', 'public/']);
        if ($cleanPath === null) {
            return $this->notFoundResponse();
        }

        $candidates = [
            storage_path('app/public/' . $cleanPath),
            storage_path('app/public/' . $decodedPath),
            storage_path('app/public/images/' . $cleanPath),
            storage_path('app/public/images/' . $decodedPath),
            base_path('public/' . $cleanPath),
            base_path('public/' . $decodedPath),
            public_path($cleanPath),
            public_path($decodedPath),
        ];

        return $this->sendFromCandidates($request, $candidates);
    }

    public function serveStorageFile(Request $request, string $path): Response
    {
        [$cleanPath, $decodedPath] = $this->sanitizePath($path, ['storage-file/', 'storage/', 'public/']);
        if ($cleanPath === null) {
            return $this->notFoundResponse();
        }

        $candidates = [
            storage_path('app/public/' . $cleanPath),
            storage_path('app/public/' . $decodedPath),
            storage_path('app/public/images/' . $cleanPath),
            storage_path('app/public/images/' . $decodedPath),
            storage_path('app/private/' . $cleanPath),
            storage_path('app/private/' . $decodedPath),
            storage_path('app/' . $cleanPath),
            storage_path('app/' . $decodedPath),
            base_path('public/' . $cleanPath),
            base_path('public/' . $decodedPath),
            public_path($cleanPath),
            public_path($decodedPath),
        ];

        return $this->sendFromCandidates($request, $candidates);
    }

    private function sanitizePath(string $path, array $stripPrefixes = []): array
    {
        $raw = str_replace('\\', '/', $path);
        if (str_contains($raw, '..') || str_contains($raw, "\0")) {
            return [null, null];
        }

        $clean = ltrim($raw, '/');
        if (!empty($stripPrefixes)) {
            $quoted = array_map(fn ($p) => preg_quote($p, '#'), $stripPrefixes);
            $clean = preg_replace('#^(' . implode('|', $quoted) . ')+#', '', $clean);
        }

        $decoded = urldecode($clean);
        if ($clean === '' || str_contains($decoded, '..') || str_contains($decoded, "\0")) {
            return [null, null];
        }

        return [$clean, $decoded];
    }

    private function sendFromCandidates(Request $request, array $candidates): Response
    {
        $filePath = null;
        foreach ($candidates as $cand) {
            if (!empty($cand) && @is_file($cand)) {
                $filePath = $cand;
                break;
            }
        }

        if (!$filePath) {
            return $this->notFoundResponse();
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'svg'  => 'image/svg+xml',
            'bmp'  => 'image/bmp',
            'ico'  => 'image/x-icon',
            'avif' => 'image/avif',
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'mp4'  => 'video/mp4',
            'webm' => 'video/webm',
            'txt'  => 'text/plain; charset=UTF-8',
            'csv'  => 'text/csv; charset=UTF-8',
            'zip'  => 'application/zip',
        ];

        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
        $mtime = @filemtime($filePath) ?: time();
        $size = @filesize($filePath) ?: 0;
        $etag = '"' . md5($filePath . '|' . $mtime . '|' . $size) . '"';

        if ($request->header('If-None-Match') === $etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }

        $bytes = @file_get_contents($filePath);
        if ($bytes === false) {
            return $this->notFoundResponse();
        }

        $safeFilename = preg_replace('/[^\x20-\x7E]/', '_', str_replace(['"', '\\'], '', basename($filePath)));

        return response($bytes, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => (string) strlen($bytes),
            'Content-Disposition' => 'inline; filename="' . $safeFilename . '"',
            'Cache-Control' => 'public, max-age=31536000',
            'ETag' => $etag,
            'Last-Modified' => gmdate('D, d M Y H:i:s', $mtime) . ' GMT',
        ]);
    }

    private function notFoundResponse(): Response
    {
        return response('Not Found', 404, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }
}
