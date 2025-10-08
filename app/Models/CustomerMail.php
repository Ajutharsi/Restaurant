<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerMail extends Model
{
    use HasFactory;

    protected $table = '_tbl_customer_mail';


    protected $fillable = [
        'email'      
       
    ];

    public $timestamps = true;

    
}
