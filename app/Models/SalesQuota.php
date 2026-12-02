<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesQuota extends Model
{
    protected $table = 'sales_quotas';

    protected $fillable = ['month', 'target', 'in_hand', 'gap_note'];

    protected $casts = ['target' => 'decimal:2', 'in_hand' => 'decimal:2'];
}
