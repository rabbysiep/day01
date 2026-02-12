<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fakultas extends Model
{
    use HasFactory;
    protected $fillable=['title','thumbnail','content','pesan','link1','link2','link3'];

    protected static function boot()
    {
        parent::boot();
        static::updating(function ($model){
            if($model->isDirty('thumbnail') && ($model->getOriginal('thumbnail')!==null)){
                Storage::disk('public')->delete($model->getOriginal('thumbnail'));
            }
        });
    }
}