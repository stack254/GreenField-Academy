<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['reference', 'guardian_name', 'email', 'phone', 'grade', 'entry_year', 'term', 'message', 'status', 'staff_notes', 'consented_at', 'privacy_version'])]
class AdmissionEnquiry extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'contacted', 'closed'];

    protected function casts(): array
    {
        return ['consented_at' => 'datetime', 'entry_year' => 'integer', 'term' => 'integer'];
    }
}
