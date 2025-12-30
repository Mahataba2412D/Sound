<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    use HasFactory;

    protected $table = 'Register';
    protected $primaryKey = 'Unique_id';

    protected $fillable = [
        'User_name',
        'user_address',
        'User_contect',
        'User_email',
        'user_password',
        'user_role',
    ];
}
