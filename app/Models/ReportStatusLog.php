<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'old_status',
        'new_status',
        'changed_by',
        'changed_at',
    ];


    public $timestamps = false;

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
