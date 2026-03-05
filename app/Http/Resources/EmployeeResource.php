<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
{
    return [
        'id' => $this->id,
        'employee_id' => $this->emp_id,
        'name' => $this->name_english,
        'designation' => $this->designation->designation_name ?? null,
        'department' => $this->department->department_name ?? null,
        'status' => $this->status
    ];
}
}
