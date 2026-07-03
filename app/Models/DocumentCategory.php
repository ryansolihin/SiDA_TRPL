<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'description'])]
class DocumentCategory extends Model
{
    use HasFactory;

    public function documents()
    {
        return $this->hasMany(Document::class, 'category_id');
    }
}
