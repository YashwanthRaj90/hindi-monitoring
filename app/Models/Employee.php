<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_id',
        'name_english',
        'name_hindi',
        'designation_id',
        'date_of_birth',
        'highest_education',
        'highest_hindi_qualification',
        'knowledge_level_id',
        'knowledge_source',
        'status',
        'category'
    ];

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function knowledgeLevel()
    {
        return $this->belongsTo(KnowledgeLevel::class);
    }

    public function trainings()
    {
        return $this->belongsToMany(Training::class,'employee_trainings');
    }
    public function department()
{
    return $this->belongsTo(Department::class);
}

public function courses()
{
    return $this->belongsToMany(HindiCourse::class, 'employee_courses');
}
}