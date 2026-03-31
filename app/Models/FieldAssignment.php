<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'team_leader',
        'team_member',
        'name',
        'equipment_description',
        'feedback_report',
        'status',
    ];


    // Convert team_member JSON string to array when retrieving data
    // public function getTeamMemberAttribute($value)
    // {
    //     return json_decode($value, true);
    // }

    public function getTeamMemberAttribute($value)
    {
        // Pastikan $value adalah string sebelum mendecode
        return is_string($value) ? json_decode($value, true) : (array) $value;
    }

    public function disasterReport()
    {
        return $this->belongsTo(DisasterReport::class, 'report_id');
    }

    public function teamLeader()
    {
        return $this->belongsTo(User::class, 'team_leader');
    }



    // public function getTeamMembersAttribute()
    // {
    //     $members = json_decode($this->team_member);
    //     return User::whereIn('id', $members)->pluck('name')->toArray();
    // }

    public function getTeamMembersAttribute()
    {
        // Dapatkan team_member, yang sudah didecode dengan aman
        $members = $this->team_member;

        // Pastikan $members adalah array sebelum menggunakan whereIn
        return is_array($members) ? User::whereIn('id', $members)->pluck('name')->toArray() : [];
    }
}
