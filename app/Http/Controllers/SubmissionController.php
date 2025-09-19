<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Form; 
use App\Models\Submission;

class SubmissionController extends Controller {
    // list submissions for a form (simple list with created_at)
    public function index(Form $form) {
        return $form->submissions()->select('id','created_at')->orderBy('created_at','desc')->get();
    }

    public function store(Request $request, Form $form) {
        // Load fields
        $fields = $form->fields()->with('options')->get();

        // Validate request based on form fields
        $rules = [];
        foreach ($fields as $field) {
            $key = "answers.{$field->id}"; // answers is object keyed by field id
            switch ($field->type) {
                case 'text':
                case 'textarea':
                    $rules[$key] = $field->required ? 'required|string' : 'nullable|string';
                    break;
                case 'radio':
                    $allowed = $field->options->pluck('value')->toArray();
                    $rules[$key] = $field->required ? ['required', Rule::in($allowed)] : ['nullable', Rule::in($allowed)];
                    break;
                case 'checkbox':
                    // expect array of values
                    $allowed = $field->options->pluck('value')->toArray();
                    $rules["{$key}"] = $field->required ? 'required|array|min:1' : 'nullable|array';
                    $rules["{$key}.*"] = ['string', Rule::in($allowed)];
                    break;
                default:
                    break;
            }
        }

        $validated = $request->validate($rules);

        // Save submission
        $submission = $form->submissions()->create();

        // Save answers
        foreach ($fields as $field) {
            $val = data_get($validated, "answers.{$field->id}", null);
            if ($field->type === 'checkbox' && is_array($val)) {
                $valueToSave = json_encode(array_values($val));
            } else {
                $valueToSave = is_null($val) ? null : (string) $val;
            }

            $submission->answers()->create([
                'form_field_id' => $field->id,
                'value' => $valueToSave
            ]);
        }

        return response()->json(['success' => true, 'submission_id' => $submission->id], 201);
    }

    public function show(Form $form, Submission $submission) {
        $submission->load('answers.field.options'); // make field available
        // transform answers to friendly shape
        $answers = $submission->answers->map(function($a){
            $value = $a->value;
            // try decode json (for checkboxes)
            $decoded = json_decode($value, true);
            if (is_array($decoded)) $value = $decoded;
            return [
                'field_id' => $a->form_field_id,
                'field_label' => $a->field->label ?? null,
                'field_type' => $a->field->type ?? null,
                'value' => $value
            ];
        });
        return [
            'id' => $submission->id,
            'created_at' => $submission->created_at,
            'answers' => $answers
        ];
    }
}
