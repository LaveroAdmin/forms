<?php

namespace LaveroAdmin\Admin\Forms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class WebForm extends Model
{
    public const CACHE_PREFIX = 'lavero_web_form_';

    protected $fillable = ['name', 'slug', 'fields', 'success_message', 'is_active'];
    protected $casts    = ['fields' => 'array', 'is_active' => 'boolean'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setConnection(config('admin.database.connection') ?: config('database.default'));
    }

    public static function findCachedBySlug(string $slug): ?self
    {
        try {
            return Cache::rememberForever(self::CACHE_PREFIX . $slug, function () use ($slug) {
                $instance = new static();
                if (!Schema::connection($instance->getConnectionName())->hasTable('web_forms')) {
                    return null;
                }
                return static::where('slug', $slug)->where('is_active', true)->first();
            });
        }
        catch (\Throwable) {
            return null;
        }
    }

    protected static function booted(): void
    {
        $flush = fn(self $m) => Cache::forget(self::CACHE_PREFIX . $m->slug);
        static::saved($flush);
        static::deleted($flush);
    }
}
