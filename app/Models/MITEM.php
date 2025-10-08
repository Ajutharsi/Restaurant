<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MITEM extends Model
{
    use HasFactory;

    
    protected $table = '_tbl_m_item';


    protected $fillable = [
        'Type',       
        'image' 
    ];

    public $timestamps = true;

    
    public function TItems()
    {
        return $this->hasMany(TITEM::class, 'mainId');
    }


}
