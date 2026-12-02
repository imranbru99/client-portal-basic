<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalShare extends Model
{
    protected $table = 'portal_shares';

    protected $fillable = ['client', 'item', 'shared', 'shared_on'];

    protected $casts = ['shared' => 'boolean', 'shared_on' => 'date'];
}
