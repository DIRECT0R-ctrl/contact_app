<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    potected $fillable = ['group_id', 'name', 'email', 'phone'];

    public function group(): belognsTo
    {
        return this->belongsTo(Group:class);
    }
}
