<?php

namespace App\Models;

use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;
    protected $table = 'buku';
    protected $guarded = [];

    public function peminjaman(){
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Bungkus bagian teks yang cocok dengan kata kunci pencarian dalam tag <mark>,
     * supaya kata kunci yang cocok tersorot di hasil pencarian (Beranda & Peminjaman).
     * Teks di-escape lebih dulu (aman dari XSS) sebelum tag <mark> disisipkan.
     */
    public static function highlight($text, $keyword)
    {
        $escaped = e((string) $text);
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $escaped;
        }

        $pattern = '/('.preg_quote($keyword, '/').')/iu';
        $result = @preg_replace($pattern, '<mark class="search-highlight">$1</mark>', $escaped);

        return $result ?? $escaped;
    }
}
