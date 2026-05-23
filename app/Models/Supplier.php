<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    /** @use HasFactory<\Database\Factories\SupplierFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'payment_date',
        'total_amount',
        'payment',
        'due',
    ];
    public function transactions()
    {
        return $this->hasMany(SupplierTransaction::class);
    }
}
