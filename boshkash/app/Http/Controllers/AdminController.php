<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Field;
use App\Models\Booking;
use App\Models\User;

class AdminController extends Controller
{
    // Dashboard الأدمن
    public function dashboard()
    {
        $totalFields = Field::count();
        $totalBookings = Booking::count();
        $totalUsers = User::count();

        return view('admin.dashboard', compact('totalFields', 'totalBookings', 'totalUsers'));
    }

    // عرض كل الملاعب
    public function fields()
    {
        $fields = Field::all();
        return view('admin.fields.index', compact('fields'));
    }

    // نموذج إضافة ملعب جديد
    public function createField()
    {
        return view('admin.fields.create');
    }

    // حفظ ملعب جديد
    public function storeField(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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

    return redirect()->route('admin.fields')->with('success', 'Field added successfully!');
}
    // حذف ملعب
    public function deleteField($id)
    {
        $field = Field::findOrFail($id);
        $field->delete();
        return redirect()->route('admin.fields')->with('success', 'Field deleted successfully!');
    }

    // عرض كل الحجوزات
    public function bookings()
    {
        $bookings = Booking::with('field', 'user')->get();
        return view('admin.bookings', compact('bookings'));
    }
}
