<?php

namespace LaveroAdmin\Admin\Forms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebFormSubmission extends Model
{
    protected $fillable = ['form_id', 'payload', 'status', 'ip', 'note'];
    protected $casts    = ['payload' => 'array'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setConnection(config('admin.database.connection') ?: config('database.default'));
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(WebForm::class, 'form_id');
    }
}
