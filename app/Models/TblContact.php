<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class TblContact extends Model
{
    use HasFactory;

    

    protected $table = 'tbl_contact';


    protected $fillable = [
        'name',       
        'email',      
        'subject',
        'message'  
       
    ];
    public $timestamps = true;

    
    public static function boot() {

  

        parent::boot();

  

        static::created(function ($item) {

                

            $adminEmail = "ceylonsrilanka97@gmail.com";

            Mail::to($adminEmail)->send(new ContactMail($item));

        });

    }
}
