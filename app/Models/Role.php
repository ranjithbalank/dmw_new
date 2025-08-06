<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name', 'unit_id', 'department_id'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class); // adjust if your model is named differently
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Scopes
    public function scopeGlobal($query)
    {
        return $query->whereNull('unit_id')->whereNull('department_id');
    }

    public function scopeForUnit($query, $unitId)
    {
        return $query->where('unit_id', $unitId)->whereNull('department_id');
    }

    public function scopeForDepartment($query, $unitId, $departmentId)
    {
        return $query->where('unit_id', $unitId)->where('department_id', $departmentId);
    }
}
