<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kontak extends Model
{

    use HasFactory;
    protected $fillable=['judul1','judul2','thumbnail','alamat','email','nomor_hp','link1','link2','link3','link4'];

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