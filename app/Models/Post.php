<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table ='post'; 
    //Only because i wasnt able to follow naming convention
    //Database name should be lowercase and plural to link to model that is named in singular but first letter uppercase
    
    protected $fillable = ['title', 'body', 'user_id'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
