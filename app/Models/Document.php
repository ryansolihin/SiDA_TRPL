<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title', 'category_id', 'academic_year', 'description', 'file_path', 'uploaded_by', 'status'])]
class Document extends Model
{
    use HasFactory;

    // Status Constants
    public const STATUS_PENDING = 'menunggu';
    public const STATUS_APPROVED = 'diterima';
    public const STATUS_REVISION = 'perlu_revisi';
    public const STATUS_REJECTED = 'ditolak';

    public function category()
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function validations()
    {
        return $this->hasMany(DocumentValidation::class, 'document_id')->orderBy('created_at', 'desc');
    }

    public function latestValidation()
    {
        return $this->hasOne(DocumentValidation::class, 'document_id')->latestOfMany();
    }
}
