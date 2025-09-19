<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model {
    protected $fillable = ['form_id','type','label','required','position'];
    protected $casts = ['required' => 'boolean'];

    public function form() { return $this->belongsTo(Form::class); }
    public function options() { return $this->hasMany(FormFieldOption::class)->orderBy('position'); }
}
