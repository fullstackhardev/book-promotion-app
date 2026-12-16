<?php

namespace App\Models;

use Database\Factories\PromotionPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name', 'amount'])]
class PromotionPlan extends Model
{
    /** @use HasFactory<PromotionPlanFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }
}
