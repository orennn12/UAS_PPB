<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'id_member',
        'nama',
        'alamat',
        'kota',
        'kodepos',
        'email',
        'hp',
    ];

    /**
     * Auto-generate id_member secara sekuensial (M001, M002, dst)
     * setiap kali member baru dibuat.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Member $member) {
            // Hanya generate jika id_member belum diset
            if (empty($member->id_member)) {
                $member->id_member = self::generateIdMember();
            }
        });
    }

    /**
     * Generate id_member berikutnya secara sekuensial.
     * Contoh: M001, M002, ..., M099, M100
     */
    public static function generateIdMember(): string
    {
        // Ambil id_member terakhir yang ada
        $last = self::orderByDesc('id')->value('id_member');

        if (!$last) {
            // Belum ada member sama sekali, mulai dari M001
            return 'M001';
        }

        // Ambil angka dari id_member terakhir (M001 → 1)
        $number = (int) substr($last, 1);

        // Increment dan format dengan leading zeros (3 digit)
        return 'M' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Relasi: member dimiliki oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
