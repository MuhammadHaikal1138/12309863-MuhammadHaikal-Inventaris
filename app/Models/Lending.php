<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = [
        'item_id',
        'qty',
        'person_name',
        // 'staff_name',
        'description',
        'receiver_name',
        'date',
        'is_returned',
        'borrowed_by',
        'returned_by',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrowed_by');
    }

    public function returnReceiver()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }
}