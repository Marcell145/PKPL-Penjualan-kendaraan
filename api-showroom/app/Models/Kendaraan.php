<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Kendaraan extends Model
{
    use HasFactory;
    /**
* fillable
*
* @var array
*/
protected $fillable = [
    'tipe',
    'jenis',
    'nama',
    'harga',
    'image',
];
protected function image(): Attribute {
    return Attribute::make(
        get: fn ($value) => $value
            ? asset('storage/' . ltrim(preg_replace('#^(public/|storage/)#','', $value), '/'))
            : null
    );
}

}
