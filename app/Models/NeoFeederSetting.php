<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NeoFeederSetting extends Model
{
    protected $table = 'neo_feeder_settings';

    protected $fillable = [
        'url',
        'username',
        'password',
        'timeout',
        'page_size',
        'allow_insecure_http',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'username' => 'encrypted',
            'password' => 'encrypted',
            'timeout' => 'integer',
            'page_size' => 'integer',
            'allow_insecure_http' => 'boolean',
            'active' => 'boolean',
        ];
    }
}
