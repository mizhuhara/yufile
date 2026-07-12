<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessingHistory extends Model
{
    protected $table = 'processing_history';

    protected $fillable = [
        'user_id',
        'tool_name',
        'tool_category',
        'input_file_name',
        'output_file_name',
        'output_file_path',
        'input_file_size',
        'output_file_size',
        'status',
        'error_message',
        'ip_address',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'success';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    public function getCompressionRatio(): float
    {
        if (!$this->input_file_size || !$this->output_file_size) {
            return 0;
        }
        return (1 - ($this->output_file_size / $this->input_file_size)) * 100;
    }
}
