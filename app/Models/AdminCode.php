<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'created_by',
        'expires_at',
        'used_at',
        'used_by',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /**
     * Cek apakah kode masih valid
     */
    public function isValid()
    {
        return $this->used_at === null && $this->expires_at->isFuture();
    }

    /**
     * Tandai kode sebagai dipakai
     */
    public function markAsUsed($email)
    {
        $this->update([
            'used_at' => now(),
            'used_by' => $email,
        ]);
    }

    /**
     * Generate random kode
     */
    public static function generateCode()
    {
        $code = strtoupper(bin2hex(random_bytes(4))); // 8 karakter hex
        
        // Pastikan kode unik
        while (self::where('code', $code)->exists()) {
            $code = strtoupper(bin2hex(random_bytes(4)));
        }
        
        return $code;
    }
}
