<?php

namespace App\Models;

use Carbon\Carbon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'text_color',
        'bg_color',
        'team_id',
    ];

    //create a scope for easy access from any controller/everywhere
    public function scopePublished($query){
        $query->where('published_at','<=',Carbon::now());
    }

    //featured scope
    public function scopeFeatured($query){
        $query->where('featured',true);
    }

    public function author(){
       return $this->belongsTo(User::class,'user_id');
    }

    //Get categories relationship
    public function categories(){
        return $this->belongsToMany(Category::class);
     }

    //Date format by published_at
    protected $cast = [
        'published_at' => 'datetime'
    ];

    //readingTime calculation for get Excerpt to limit words in paragraph
    public function getExcerpt(){
        return Str::limit(strip_tags($this->body),150);
    }

    //readingTime calculation for post
    public function getReadingTime(){
        $mins = round(str_word_count($this->body) / 250 );

        return ($mins < 1) ? 1 :$mins;
    }

    // Post.php
    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }


}
