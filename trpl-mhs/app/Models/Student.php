<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
    'nim',
    'nama',
    'prodi',
    'tanggal_lahir',
    'email',
    'alamat'
];
}
