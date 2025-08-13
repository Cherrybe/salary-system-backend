<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = ['name', 'email', 'salary_local', 'salary_euro', 'commission'];

    // ensure displayed_salary is always in api output
    protected $appends = ['displayed_salary'];

    public function getDisplayedSalaryAttribute()
    {
        return (float) $this->salary_euro + (float) $this->commission;
    }
}
