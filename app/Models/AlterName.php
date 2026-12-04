<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlterName extends Model
{
    use HasFactory;

    protected $table = 'alter_name';
    protected $primaryKey = 'alterNameId';
    public $timestamps = false;

    protected $fillable = ['alterName'];

    public function mangas()
    {
        return $this->belongsToMany(Manga::class, 'manga_alter_name', 'alterNameId', 'mangaId');
    }
}
