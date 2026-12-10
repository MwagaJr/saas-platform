<?php

namespace App\Models;

/**
 * Tenant-scoped: queries only return rows for the active tenant (see BaseModel).
 */
class Payment extends BaseModel
{
    protected $fillable = [
        'tenant_id',
    ];
}
