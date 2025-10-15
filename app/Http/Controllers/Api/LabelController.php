<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Label;
use Illuminate\Http\Request;

class LabelController extends Controller
{
    public function index()
    {
        return Label::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:labels,name',
            'color' => 'nullable|string|max:20',
        ]);

        $label = Label::create($validated);

        return response()->json($label, 201);
    }

    public function show(Label $label)
    {
        return $label;
    }

    public function update(Request $request, Label $label)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:50|unique:labels,name,' . $label->id,
            'color' => 'nullable|string|max:20',
        ]);

        $label->update($validated);

        return response()->json($label);
    }

    public function destroy(Label $label)
    {
        $label->delete();

        return response()->json(null, 204);
    }
}
