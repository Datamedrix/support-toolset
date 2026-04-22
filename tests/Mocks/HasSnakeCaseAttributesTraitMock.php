<?php

declare(strict_types=1);

namespace DMX\Support\Tests\Mocks;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use DMX\Support\Database\Eloquent\Models\Concerns\HasSnakeCaseAttributes;

class HasSnakeCaseAttributesTraitMock extends EloquentModel
{
    use HasSnakeCaseAttributes;

    /**
     * {@inheritdoc}
     */
    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'email',
        'display_name',
        'created_at',
        'updated_at',
    ];

    /**
     * {@inheritdoc}
     */
    protected $casts = [
        'id' => 'integer',
        'first_name' => 'string',
        'last_name' => 'string',
        'email' => 'string',
        'display_name' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Intentionally void mutator (implicit null return) to reproduce the Laravel 13
     * setMutatedAttributeValue() null-forwarding issue that previously broke the
     * HasSnakeCaseAttributes trait's `: self` return-type contract.
     *
     * @param mixed $value
     */
    public function setDisplayNameAttribute($value): void
    {
        $this->attributes['display_name'] = is_string($value) ? strtoupper($value) : $value;
    }
}
