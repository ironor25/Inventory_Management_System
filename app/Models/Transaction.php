<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    //
    protected $fillable = [
        'product_id',
        'type',
        'qty',
        'transaction_date'
    ];

    public function product(){
        return  $this->belongsTo(Product::class);
    }

}
