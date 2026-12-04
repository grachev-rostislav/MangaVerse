<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteCatalog extends Model
{
    protected $table = 'quote_catalog';
    protected $primaryKey = 'catalogId';
    public $timestamps = false;

    protected $fillable = ['userId', 'catalogName'];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    public function quotes()
    {
        return $this->belongsToMany(Quote::class, 'user_quote_catalog', 'catalogId', 'quoteId');
    }
}
