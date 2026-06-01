<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role extends Model
{
    // deklarasikan nama tabel
    protected $table = 'roles';
    //deklarasikan nama field tabel
    protected $fillable = [
        'name'
    ];

    //connect relasi ke tabel user

    public function User(){
        return $this->hasMany(User::class);
    }
}
