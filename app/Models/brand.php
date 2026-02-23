<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class brand extends Model

{
    protected $table = "brand";
    protected $fillable = ["brd_name"];

    public function monbilephone()
    {
        return $this->hasMany(mobilephone::class, 'mbp_brd_id');
    }
}
