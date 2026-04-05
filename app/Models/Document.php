<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'type',
        'original_name',
        'file_path',
        'file_size',
        'mime_type'
    ];

    // Relationship dengan Team
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    // Get file URL
    public function getUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    // Get human readable file size
    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Get document type label
    public function getTypeLabelAttribute()
    {
        $labels = [
            'surat_tugas' => 'Surat Tugas',
            'kta_idcard' => 'KTA/ID Card SIAMO',
            'foto_peserta' => 'Foto Peserta',
            'data_anggota' => 'Data Anggota',
            'bukti_pembayaran' => 'Bukti Pembayaran'
        ];

        return $labels[$this->type] ?? $this->type;
    }

    // Delete file when model is deleted
    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($document) {
            if (Storage::exists($document->file_path)) {
                Storage::delete($document->file_path);
            }
        });
    }
}