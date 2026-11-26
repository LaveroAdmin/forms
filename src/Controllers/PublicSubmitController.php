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
        foreach ((array)$form->fields as $f) {
            if (!empty($f['name']) && !empty($f['required'])) {
                $rules[$f['name']] = $f['type'] === 'email' ? 'required|email' : 'required';
            }
        }
        if (!empty($rules)) {
            $request->validate($rules);
        }

        $payload = $request->except(['_token', '_hp_website']);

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
