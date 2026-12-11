<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    /** @use HasFactory<Pengaturan> */
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['kunci', 'nilai', 'tipe', 'grup'];
}
