<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubOrder extends Model
{
    use HasFactory;

    protected $table = '_tbl_sub_order';
    protected $fillable = [
        'MOrderId',
        'ItemId',
        'Quantity',
        'SubTotal'
       

    ];
    public $timestamps = true;

    public function menu()
    {
        return $this->belongsTo(MainOrder::class, 'MOrderId'); 
    }

    public function TItem()
    {
        return $this->belongsTo(TITEM::class, 'ItemId'); 
    }
}
