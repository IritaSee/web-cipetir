<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'year',
    'month',
    'total_population',
    'total_kk',
    'male_population',
    'female_population',
    'total_dusun',
    'total_rt',
    'age_0_5',
    'age_6_12',
    'age_13_17',
    'age_18_58',
    'age_59_plus',
])]
class Stat extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
            'total_population' => 'integer',
            'total_kk' => 'integer',
            'male_population' => 'integer',
            'female_population' => 'integer',
            'total_dusun' => 'integer',
            'total_rt' => 'integer',
            'age_0_5' => 'integer',
            'age_6_12' => 'integer',
            'age_13_17' => 'integer',
            'age_18_58' => 'integer',
            'age_59_plus' => 'integer',
        ];
    }
}
