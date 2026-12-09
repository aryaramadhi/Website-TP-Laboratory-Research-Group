<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MediaFile extends Model
{
    protected $table = 'media_files';

    protected $fillable = [
        'path',
        'mime_type',
        'size',
        'contents',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    /**
     * Ensure the media_files table exists (safe for migrations and unmigrated deployments).
     */
    public static function ensureTableExists(): void
    {
        if (Schema::hasTable('media_files')) {
            return;
        }

        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size');
            $table->longText('contents');
            $table->timestamps();
        });
    }

    /**
     * Store or update an uploaded file's binary contents in the database.
     */
    public static function storeContent(string $path, string $mimeType, string $rawContents): self
    {
        $attributes = [
            'mime_type' => $mimeType !== '' ? $mimeType : 'application/octet-stream',
            'size' => strlen($rawContents),
            'contents' => base64_encode($rawContents),
        ];

        try {
            return static::updateOrCreate(['path' => $path], $attributes);
        } catch (QueryException $e) {
            static::ensureTableExists();

            return static::updateOrCreate(['path' => $path], $attributes);
        }
    }

    /**
     * Find a stored media file by its relative path without failing if the table is absent.
     */
    public static function findByPath(string $path): ?self
    {
        try {
            return static::where('path', $path)->first();
        } catch (QueryException $e) {
            return null;
        }
    }

    /**
     * Delete a stored media file by its relative path without failing if the table is absent.
     */
    public static function deleteByPath(string $path): void
    {
        try {
            static::where('path', $path)->delete();
        } catch (QueryException $e) {
            // Table may not exist yet in environments before migrations run.
        }
    }
}
