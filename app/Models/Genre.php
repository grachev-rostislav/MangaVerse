<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    protected $table = 'genre';
    protected $primaryKey = 'genreName';
    public $incrementing = false;   // ключ строковый, не автоинкремент
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['genreName'];

    public function mangas()
    {
        return $this->belongsToMany(Manga::class, 'manga_genre', 'genreName', 'mangaId');
    }
}
