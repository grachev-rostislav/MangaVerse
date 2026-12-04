<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MangaCatalog extends Model
{
    protected $table = 'manga_catalog';
    protected $primaryKey = 'catalogId';
    public $timestamps = false;

    protected $fillable = ['userId', 'catalogName'];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    public function mangas()
    {
        return $this->belongsToMany(Manga::class, 'user_manga_catalog', 'catalogId', 'mangaId');
    }
}
