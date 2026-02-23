<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class mobilephone extends Model
{
  protected $table = "phone";
    protected $fillable = [
        'mbp_model',
        'mbp_cpu',
        'mbp_ram',
        'mbp_os',
        'mbp_brd_id'
    ];
    public function brand(): BelongsTo
    {
        return $this->belongsTo(brand::class, 'mbp_brd_id');
    }
}
