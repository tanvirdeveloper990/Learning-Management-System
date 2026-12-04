<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view instructor')->only('index');
        $this->middleware('permission:create instructor')->only(['create', 'store']);
        $this->middleware('permission:edit instructor')->only(['edit', 'update']);
        $this->middleware('permission:delete instructor')->only('destroy');
    }

    public function index()
    {
        $instructors = Instructor::latest()->paginate(10);
        return view('admin.instructors.index', compact('instructors'));
    }

    public function create()
    {
        return view('admin.instructors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'          => 'required|string|max:255',
            'last_name'           => 'required|string|max:255',
            'email'               => 'required|email|unique:instructors,email',
            'password'            => 'required|string|min:6',
            'professional_title'  => 'required|string|max:255',
            'area_code'           => 'nullable|string|max:20',
            'phone_number'        => 'required|string|max:20',
            'address'             => 'required|string|max:255',
            'postal_code'         => 'required|string|max:20',
            'country'             => 'nullable|string|max:100',
            'state'               => 'nullable|string|max:100',
            'city'                => 'nullable|string|max:100',
            'gender'              => 'required|in:male,female,other',
            'facebook'            => 'required|url',
            'twitter'             => 'nullable|url',
            'linkedin'            => 'nullable|url',
            'pinterest'           => 'nullable|url',
            'about'               => 'required|string',
            'image'               => 'nullable',
            'status'              => 'nullable|in:0,1',
        ]);

        $image = $request->hasFile('image') ? ImageHelper::uploadImage($request->file('image')) : null;

        Instructor::create([
            'first_name'         => $request->first_name,
            'last_name'          => $request->last_name,
            'email'              => $request->email,
            'password'           => Hash::make($request->password),
            'professional_title' => $request->professional_title,
            'area_code'          => $request->area_code,
            'phone_number'       => $request->phone_number,
            'address'            => $request->address,
            'postal_code'        => $request->postal_code,
            'country'            => $request->country,
            'state'              => $request->state,
            'city'               => $request->city,
            'gender'             => $request->gender,
            'facebook'           => $request->facebook,
            'twitter'            => $request->twitter,
            'linkedin'           => $request->linkedin,
            'pinterest'          => $request->pinterest,
            'about'              => $request->about,
            'image'              => $image,
            'status'             => $request->status ?? 1,
        ]);

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor created successfully!');
    }

    public function edit(Instructor $instructor)
    {
        return view('admin.instructors.edit', compact('instructor'));
    }

    public function update(Request $request, Instructor $instructor)
    {
        $request->validate([
            'first_name'          => 'required|string|max:255',
            'last_name'           => 'required|string|max:255',
            'email'               => 'required|email|unique:instructors,email,' . $instructor->id,
            'password'            => 'nullable|string|min:6',
            'professional_title'  => 'required|string|max:255',
            'area_code'           => 'nullable|string|max:20',
            'phone_number'        => 'required|string|max:20',
            'address'             => 'required|string|max:255',
            'postal_code'         => 'required|string|max:20',
            'country'             => 'nullable|string|max:100',
            'state'               => 'nullable|string|max:100',
            'city'                => 'nullable|string|max:100',
            'gender'              => 'required|in:male,female,other',
            'facebook'            => 'required|url',
            'twitter'             => 'nullable|url',
            'linkedin'            => 'nullable|url',
            'pinterest'           => 'nullable|url',
            'about'               => 'required|string',
            'image'               => 'nullable',
            'status'              => 'nullable|in:0,1',
        ]);

        $data = $request->except(['password', 'image']);
        $data['status'] = $request->status ?? 1;

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            if ($instructor->image) {
                Storage::disk('public')->delete($instructor->image);
            }
            $data['image'] = ImageHelper::uploadImage($request->file('image'));
        }

        $instructor->update($data);

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor updated successfully!');
    }

    public function destroy(Instructor $instructor)
    {
        if ($instructor->image && Storage::disk('public')->exists($instructor->image)) {
            Storage::disk('public')->delete($instructor->image);
        }

        $instructor->delete();

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor deleted successfully!');
    }
}