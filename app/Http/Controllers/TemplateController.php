<?php

namespace App\Http\Controllers;

use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{

    public function index()
    {
        $templates = EmailTemplate::latest()->get();

        return view('user.templates.index', compact('templates'));
    }


    public function create()
    {
        return view('user.templates.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'subject' => 'required',
            'body' => 'required',
            'thumbnail' => 'nullable|image|max:5120', // 5MB
        ]);

        $data = $request->only('name', 'subject', 'body');

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('templates', 'public');
            $data['thumbnail'] = $path;
        }

        EmailTemplate::create($data);
        return redirect()->route('templates.index')->with('success', 'Template created successfully.');

       
    }



    public function edit(EmailTemplate $template)
    {
        

        return view('user.templates.edit', compact('template'));
    }


    public function update(Request $request, EmailTemplate $template)
    {

        $request->validate([
            'name' => 'required',
            'subject' => 'required',
            'body' => 'required',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'subject', 'body');

        if ($request->hasFile('thumbnail')) {
            
            if ($template->thumbnail) {
                Storage::disk('public')->delete($template->thumbnail);
            }
            $path = $request->file('thumbnail')->store('templates', 'public');
            $data['thumbnail'] = $path;
        }

        $template->update($data);
        return redirect()->route('templates.index')->with('success', 'Template updated.');
    }


    public function destroy(EmailTemplate $template)
    {
        if ($template->thumbnail) {
            Storage::disk('public')->delete($template->thumbnail);
        }
        $template->delete();
        return redirect()->route('templates.index')->with('success', 'Template deleted.');
    }
}
