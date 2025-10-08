<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainOrder extends Model
{
    use HasFactory;

     
    protected $table = '_tbl_main_order';


    protected $fillable = [
        'date',       
        'total',
        'ReferenceNo',
        'order_type'
    ];

    public $timestamps = true;

    

    public function SubOrder()
    {
        return $this->hasMany(SubOrder::class, 'MOrderId');
    }



}
