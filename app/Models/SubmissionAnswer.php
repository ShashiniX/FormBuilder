<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionAnswer extends Model {
    protected $fillable = ['submission_id','form_field_id','value'];
    public function field() { return $this->belongsTo(FormField::class, 'form_field_id'); }
    public function submission() { return $this->belongsTo(Submission::class); }
}

