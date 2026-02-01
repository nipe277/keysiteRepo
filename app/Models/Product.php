<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'uuid'; // Assuming 'uuid' is the PK
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'full_name',
        'group_id',
        'kind_id',
        'code',
        'article',
        'unit',
        'vat_rate',
        'image',
        'description',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->{$model->getKeyName()} = (string) Str::uuid();
        });
    }
}
