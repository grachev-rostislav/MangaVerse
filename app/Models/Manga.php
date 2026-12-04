<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manga extends Model
{
    use HasFactory;

    protected $table = 'manga';
    protected $primaryKey = 'mangaId';

    protected $fillable = [
        'name', 'description', 'image', 'author',
        'status', 'rejectionReason', 'createdBy', 'libUrl'
    ];

    public function alterNames()
    {
        return $this->belongsToMany(AlterName::class, 'manga_alter_name', 'mangaId', 'alterNameId');
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'manga_genre', 'mangaId', 'genreName');
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class, 'mangaId');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'createdBy');
    }

    public function catalogs()
    {
        return $this->belongsToMany(MangaCatalog::class, 'user_manga_catalog', 'mangaId', 'catalogId');
    }

}
