<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $table = 'quote';
    protected $primaryKey = 'quoteId';

    protected $fillable = [
        'mangaId', 'heroName', 'text',
        'status', 'rejectionReason', 'createdBy',
    ];

    public function manga()
    {
        return $this->belongsTo(Manga::class, 'mangaId');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'quote_tag', 'quoteId', 'tagName');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'createdBy');
    }

    public function catalogs()
    {
        return $this->belongsToMany(QuoteCatalog::class, 'user_quote_catalog', 'quoteId', 'catalogId');
    }

}
