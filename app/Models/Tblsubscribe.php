<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Mail\subscribeMail;
use Illuminate\Support\Facades\Mail;


class Tblsubscribe extends Model
{
    use HasFactory;

    protected $table = 'tbl_subscribe';


    protected $fillable = [
             
        'email'   
        
       
    ];
    public $timestamps = true;



    
    public static function boot() {

  

        parent::boot();

  

        static::created(function ($item) {

                

            $adminEmail = "ceylonsrilanka97@gmail.com";

            Mail::to($adminEmail)->send(new subscribeMail($item));

        });

    }

    
}
