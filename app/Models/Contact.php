<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'firstname',
        'secondname',
        'email',
        'message',
    ];

    public function user(){
        return $this->belongsTo(Contact::class); 
    }
}