<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhoneBookDetailsModel extends Model
{
    protected $table = 'phone_book_details';

    protected $fillable = [
        'name',
        'username',
        'phone_number_one',
        'phone_number_two',
        'email'
    ];
    protected $casts = [
        'phone_number_one' =>'string',
        'phone_number_two' => 'string'
    ];
}
