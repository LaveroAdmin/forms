<?php

namespace LaveroAdmin\Admin\Forms\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use LaveroAdmin\Admin\Forms\Models\WebForm;
use LaveroAdmin\Admin\Forms\Models\WebFormSubmission;

class PublicSubmitController extends Controller
{
    public function submit(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $form = WebForm::findCachedBySlug($slug);
        if (!$form) {
            abort(404);
        }

        // Honeypot spam check
        if ($request->filled('_hp_website')) {
            return $request->expectsJson()
                ? response()->json(['status' => true, 'message' => $form->success_message ?: 'OK'])
                : back()->with('success', $form->success_message ?: 'OK');
        }

        $rules = [];
        $allowedNames = [];
        foreach ((array) $form->fields as $f) {
            $fieldName = (string) ($f['name'] ?? '');
            if ($fieldName === '') {
                continue;
            }
            $allowedNames[] = $fieldName;
            $fieldType = (string) ($f['type'] ?? 'text');
            $fieldRules = [];
            $fieldRules[] = !empty($f['required']) ? 'required' : 'nullable';
            if ($fieldType === 'email') {
                $fieldRules[] = 'email';
                $fieldRules[] = 'max:255';
            } elseif ($fieldType === 'number') {
                $fieldRules[] = 'numeric';
            } elseif ($fieldType === 'url') {
                $fieldRules[] = 'url';
                $fieldRules[] = 'max:2048';
            } else {
                $fieldRules[] = 'max:10000';
            }
            $rules[$fieldName] = $fieldRules;
        }

        if (!empty($rules)) {
            $validated = $request->validate($rules);
            $payload = array_intersect_key($validated, array_flip($allowedNames));
        } else {
            $payload = [];
        }

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_UNICODE);
        if ($encodedPayload === false || strlen($encodedPayload) > 65536) {
            return $request->expectsJson()
                ? response()->json(['status' => false, 'message' => 'Submission payload is too large.'], 422)
                : back()->withErrors(['payload' => 'Submission payload is too large.']);
        }

        WebFormSubmission::create([
            'form_id' => $form->id,
            'payload' => $payload,
            'status'  => 'new',
            'ip'      => $request->ip(),
        ]);

        $msg = $form->success_message ?: 'Submitted!';

        return $request->expectsJson()
            ? response()->json(['status' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }
}
