<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Campaign extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'target_amount', 'deadline']) // Kolom yang mau dipantau 
            ->logOnlyDirty() // Hanya catat jika ada perubahan data
            ->dontSubmitEmptyLogs();
    }
    protected $fillable = [
        'user_id', 'title', 'slug', 'description', 
        'target_amount', 'deadline', 'status', 'image'
    ];

    // Relasi: Campaign milik satu User (Creator)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Campaign punya banyak Donasi
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * LOGIKA KOMPLEKS 1: Kalkulasi Stok/Total Dinamis 
     * Menghitung total donasi yang berstatus 'paid' saja.
     * Cara panggil: $campaign->total_collected
     */
    public function getTotalCollectedAttribute()
    {
        return $this->donations()
                    ->where('status', 'paid')
                    ->sum('amount');
    }

    // Hitung persentase terkumpul otomatis
    public function getPercentageAttribute()
    {
        if ($this->target_amount <= 0) return 0;
        return ($this->total_collected / $this->target_amount) * 100;
    }
}
