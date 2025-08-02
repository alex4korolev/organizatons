<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationPhone extends Model
{
    /** @use HasFactory<\Database\Factories\OrganizationPhoneFactory> */
    use HasFactory;

    /**
     * @var bool
     */
    public $timestamps = false;
}
