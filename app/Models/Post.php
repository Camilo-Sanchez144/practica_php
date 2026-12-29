<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Post extends Model
{
    use HasFactory;
    protected function casts():array{
        return [
            'published_at' => 'datetime',
        ];
    }

    //protected $table = 'posts';

    protected function title(): Attribute
    {
        return Attribute::make(
            //Mutador
            set: function($value){
                return strtolower($value);
            },
            //Accesor
            get:function($value)
            {
                return ucfirst($value);
            }
        );
    }
    protected function content(): Attribute
    {
        return Attribute::make(
            //Mutador
            set: function($value){
                return strtolower($value);
            },
            //Accesor
            get:function($value)
            {
                return ucfirst($value);
            }
        );
    }
    protected function category(): Attribute
    {
        return Attribute::make(
            //Mutador
            set: function($value){
                return strtolower($value);
            },
            //Accesor
            get:function($value)
            {
                return ucfirst($value);
            }
        );
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
    protected $fillable = [
        'title',
        'slug',
        'content',
        'category'
    ];
}
