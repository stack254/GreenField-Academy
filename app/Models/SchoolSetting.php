<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class SchoolSetting extends Model
{
    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public static function current(): array
    {
        return array_replace(config('school.defaults'), static::query()->where('key', 'website')->first()?->value ?? []);
    }

    public static function availableGrades(): array
    {
        return array_values(array_intersect(config('school.grades'), static::current()['enabled_grades']));
    }
}
