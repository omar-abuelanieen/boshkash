<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Field; // مهم جدًا

class FieldController extends Controller
{
    // عرض كل الملاعب
    public function index()
    {
        $fields = Field::all(); // جلب كل الملاعب

        return view('fileds.index', compact('fields')); // إرسالها للـ view
    }

    // عرض نموذج إضافة ملعب
    public function create()
    {
        return view('fileds.create');
    }

    // حفظ ملعب جديد
    public function store(Request $request)
    {
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'location' => 'nullable|string|max:255',
        'price_per_hour' => 'nullable|numeric',
        'description' => 'nullable|string',
    ]);


    $imagePath = null;

    if($request->hasFile('image')){
        $imagePath = $request->file('image')->store('fields', 'public');
    }

    Field::create([
        'name' => $request->name,
        'image_url' => $imagePath,
        'location' => $request->location,
        'price_per_hour' => $request->price_per_hour,
        'description' => $request->description,
    ]);

    return redirect()->route('fields.index')->with('success', 'Field added successfully!');
}

        return redirect()->route('fields.index')->with('success', 'Field added successfully!');
    }
}
