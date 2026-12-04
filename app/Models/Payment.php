<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    public function paidPaymentSchedules(): HasMany
    {
        return $this->hasMany(PaidPaymentSchedule::class);
    }
}
