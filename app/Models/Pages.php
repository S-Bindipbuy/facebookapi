<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pages extends Model
{
    protected $table = "pages";
    protected $guarded = [];
    public function getfbuser(){
        return $this->belongsTo(Pages::class);

    }
    protected $hidden = ["token"];
}
