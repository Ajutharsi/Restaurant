<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TITEM extends Model
{
    use HasFactory;

    
    protected $table = '_tbl_t_item';
    protected $fillable = [
        'mainId',
        'name',
        'price',
        'image'
       

    ];
    public $timestamps = true;

    
    public function menu()
    {
        return $this->belongsTo(MITEM::class, 'mainId'); 
    }

    public function TOrder()
    {
        return $this->hasMany(SubOrder::class, 'ItemId');
    }

}
