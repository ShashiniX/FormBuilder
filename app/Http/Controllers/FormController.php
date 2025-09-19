<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Form;

class FormController extends Controller {
    public function index() {
        return Form::withCount('submissions')->get();
    }

    public function show(Form $form) {
        $form->load('fields.options');
        return $form;
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'fields' => 'array',
        ]);
        $form = Form::create(['title' => $data['title']]);

        if (!empty($request->fields)) {
            foreach ($request->fields as $pos => $f) {
                $field = $form->fields()->create([
                    'type' => $f['type'],
                    'label' => $f['label'],
                    'required' => !empty($f['required']),
                    'position' => $pos
                ]);
                if (in_array($f['type'], ['checkbox','radio']) && !empty($f['options'])) {
                    foreach ($f['options'] as $optPos => $opt) {
                        $field->options()->create([
                            'label' => $opt['label'],
                            'value' => $opt['value'] ?? $opt['label'],
                            'position' => $optPos
                        ]);
                    }
                }
            }
        }

        return response($form->load('fields.options'), 201);
    }

    public function update(Request $request, Form $form) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'fields' => 'array',
        ]);
        $form->update(['title' => $data['title']]);
        // easiest: delete existing fields and recreate (keeps code simple for test)
        $form->fields()->delete();

        if (!empty($request->fields)) {
            foreach ($request->fields as $pos => $f) {
                $field = $form->fields()->create([
                    'type' => $f['type'],
                    'label' => $f['label'],
                    'required' => !empty($f['required']),
                    'position' => $pos
                ]);
                if (in_array($f['type'], ['checkbox','radio']) && !empty($f['options'])) {
                    foreach ($f['options'] as $optPos => $opt) {
                        $field->options()->create([
                            'label' => $opt['label'],
                            'value' => $opt['value'] ?? $opt['label'],
                            'position' => $optPos
                        ]);
                    }
                }
            }
        }

        return $form->load('fields.options');
    }

    public function destroy(Form $form) {
        $form->delete();
        return response()->noContent();
    }
}
