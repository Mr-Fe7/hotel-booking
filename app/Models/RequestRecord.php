<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestRecord extends Model
{
    protected $table = 'bookings';

    protected $fillable = ['user_id', 'item_id', 'item_title', 'status', 'check_in', 'nights'];

    public const STATUSES = ['Подтверждено', 'Заселён', 'Завершено', 'Отменено'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
