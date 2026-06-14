<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Resizable;
use TCG\Voyager\Traits\Translatable;


class Industry extends Model
{
    use Translatable, Resizable;

    protected $table = 'industry';
    protected $translatable = ['name'];

}
