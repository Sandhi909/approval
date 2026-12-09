<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrVerification extends Model
{
    protected $fillable = ['approval_request_id', 'token', 'short_code', 'document_hash', 'issued_at', 'revoked_at'];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $verification) {
            if (! $verification->short_code) {
                $verification->short_code = static::generateShortCode();
            }
        });
    }

    public function request()
    {
        return $this->belongsTo(ApprovalRequest::class, 'approval_request_id');
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null || $this->request?->isRevoked();
    }

    /**
     * A short, less dense payload keeps the printed QR scannable at 15 mm.
     * The canonical APP_URL is used so a QR printed from localhost still
     * points to the real public address. Existing full-token URLs keep working.
     */
    public function verificationUrl(): string
    {
        $path = $this->short_code
            ? '/v/'.$this->short_code
            : '/verify/'.$this->token;

        $base = rtrim((string) config('app.url'), '/');

        return $base !== '' ? $base.$path : url($path);
    }

    public static function generateShortCode(): string
    {
        do {
            $code = bin2hex(random_bytes(5)); // 10 hex characters
        } while (static::where('short_code', $code)->exists());

        return $code;
    }
}
