<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanBarang extends Model
{
    protected $table = 'stock_requests';

    protected $fillable = [
        'item_id', 'employee_id', 'reviewed_by', 'handed_over_by', 'quantity',
        'reason', 'status', 'review_note', 'reviewed_at', 'handed_over_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'reviewed_at' => 'datetime',
            'handed_over_at' => 'datetime',
        ];
    }

    public function barang(): BelongsTo { return $this->belongsTo(Barang::class, 'item_id'); }
    public function karyawan(): BelongsTo { return $this->belongsTo(User::class, 'employee_id'); }
    public function pemeriksa(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function penyerah(): BelongsTo { return $this->belongsTo(User::class, 'handed_over_by'); }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'completed' => 'Selesai / Diserahkan',
            default => 'Menunggu persetujuan',
        };
    }
}
