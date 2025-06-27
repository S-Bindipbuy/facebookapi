<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class AccountFacebook extends Model
{
    protected $table = "facebookaccount";
    protected $guarded = [];
    public function getuser(){
        return $this->belongsTo(User::class);

    }
    protected function casts(): array
    {
        return [
            'token' => 'hashed',
        ];
    }
}
