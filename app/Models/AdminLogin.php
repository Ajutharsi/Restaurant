<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminLogin extends Model
{
    use HasFactory;
    
    protected $table = '_tbl_admin_login';


    protected $fillable = [
        'username',       
        'password',      
    ];
    public $timestamps = true;

}
