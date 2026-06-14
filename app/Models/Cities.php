<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Resizable;
use TCG\Voyager\Traits\Translatable;


class Cities extends Model
{
    use Translatable, Resizable;

    protected $table = 'districts_or_cities';
    protected $translatable = ['name'];

}
