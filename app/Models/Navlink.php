<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navlink extends Model
{
    protected $fillable = [
        'title',
        'url',
        'with_sublink',
        'sublinks',
        'status',
    ];

    protected $casts = [
        'with_sublink' => 'boolean',
        'sublinks'     => 'json',
    ];
}
