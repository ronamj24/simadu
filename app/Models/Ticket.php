<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'ticket_code', 'reporter_name', 'reporter_contact',
        'agency_name', 'priority', 'title', 'description', 'attachment', 'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function logs()
    {
        return $this->hasMany(TicketLog::class)->latest();
    }
}
