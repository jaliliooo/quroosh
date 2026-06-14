<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Resizable;
use TCG\Voyager\Traits\Translatable;


class Jobpost extends Model
{
    use Translatable, Resizable;

    protected $table = 'job_post';
    protected $translatable = ['jobtitle', 'description'];

}
