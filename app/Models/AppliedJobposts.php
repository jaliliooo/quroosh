<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Resizable;



class AppliedJobposts extends Model
{
    use  Resizable;

    protected $table = 'applied_jobposts';


}
