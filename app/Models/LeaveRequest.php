<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $table = 'leave_requests';

    protected $fillable = ['person', 'kind', 'days', 'approved'];

    protected $casts = ['approved' => 'boolean'];
}
