<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profil extends Model
{
    use HasFactory;
    protected $fillable=['title','ket','thumbnail','content','link1','link2',];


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