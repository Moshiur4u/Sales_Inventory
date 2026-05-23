<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierTransaction extends Model
{
    protected $fillable = [
        'supplier_id',
        'employee_id',
        'transaction_date',
        'total_amount',
        'paid_amount',
        'due_amount',
        'transaction_type',
        'notes',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
