<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected  $fillable = ['category_id','title','slug','firstImage','image1','image2','image3','image4','image5','image6','description','location','price','propertyType',
    'status','area','bed','baths','garage','city','state','country'];

    public function category() {
        return $this->belongsTo(Category::class);
    }
    public function tags() {
        return $this->belongsToMany(Tag::class);
    }
}
