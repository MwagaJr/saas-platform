<?php

namespace App\Models;

/**
 * Tenant-scoped: queries only return customers of the active tenant (see BaseModel).
 */
class Customer extends BaseModel
{
    protected $fillable = [
        'tenant_id',
        'name',
        'email',
    ];
}
