<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title'])]
class Status extends Model
{
    public const TITLES = ['новая', 'в работе', 'выполнена', 'отклонена'];
    public const NEW = 'новая';
    public const IN_WORK = 'в работе';
    public const DONE = 'выполнена';
    public const REJECTED = 'отклонена';

    protected static function booted(): void
    {
        static::addGlobalScope('order', fn (Builder $query) => $query->orderBy('id'));
    }

    /** @return HasMany<Repair, $this> */
    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }
}
