<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Instructor;
use App\Models\Product;
use App\Models\Year;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view course')->only('index');
        $this->middleware('permission:create course')->only(['create', 'store']);
        $this->middleware('permission:edit course')->only(['edit', 'update']);
        $this->middleware('permission:delete course')->only('destroy');
    }

    public function index()
    {
        $courses = Product::course()
            ->with(['category', 'preparationCategory', 'instructor', 'years'])
            ->latest()
            ->paginate(10);

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        // type = course -> Category (Class)
        $classes = Category::where('type', 'course')->where('status', 1)->orderBy('serial')->get();

        // type = preparation -> Preparation Category
        $preparations = Category::where('type', 'preparation')->where('status', 1)->orderBy('serial')->get();

        $years = Year::where('status', 1)->orderBy('serial')->get();
        $instructors = Instructor::where('status', 1)->orderBy('first_name')->get();

        return view('admin.courses.create', compact('classes', 'preparations', 'years', 'instructors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'featured_image_1'        => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'short_description'       => 'required|string',
            'description'             => 'required|string',
            'regular_price'           => 'required|numeric|min:0',
            'sale_price'              => 'nullable|numeric|min:0|lt:regular_price',
            'category_id'             => 'required|exists:categories,id',        // Class
            'preparation_category_id' => 'required|exists:categories,id',        // Preparation
            'year_ids'                => 'required|array|min:1',
            'year_ids.*'              => 'exists:years,id',
            'instructor_id'           => 'required|exists:instructors,id',
            'pricing_type'            => 'required|in:free,paid',
            'status'                  => 'nullable|in:0,1',
        ]);

        $image = $request->hasFile('featured_image_1')
            ? ImageHelper::uploadImage($request->file('featured_image_1'))
            : null;

        $slug = Str::slug($request->name);
        // slug unique নিশ্চিত করা
        $originalSlug = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $course = Product::create([
            'name'                     => $request->name,
            'slug'                     => $slug,
            'type'                     => 'course',
            'featured_image_1'         => $image,
            'short_description'        => $request->short_description,
            'description'              => $request->description,
            'regular_price'            => $request->regular_price,
            'sale_price'               => $request->sale_price,
            'purchase_price'           => 0, // course এর জন্য প্রযোজ্য না, ডিফল্ট 0
            'sku'                      => 'COURSE-' . strtoupper(Str::random(8)),
            'category_id'              => $request->category_id,
            'preparation_category_id'  => $request->preparation_category_id,
            'instructor_id'            => $request->instructor_id,
            'pricing_type'            => $request->pricing_type,
            'status'                   => $request->status ?? 1,
        ]);

        // Multi-year sync
        $course->years()->sync($request->year_ids);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully!');
    }

    public function edit(Product $course)
    {
        $classes = Category::where('type', 'course')->where('status', 1)->orderBy('serial')->get();
        $preparations = Category::where('type', 'preparation')->where('status', 1)->orderBy('serial')->get();
        $years = Year::where('status', 1)->orderBy('serial')->get();
        $instructors = Instructor::where('status', 1)->orderBy('first_name')->get();

        $course->load('years');

        return view('admin.courses.edit', compact('course', 'classes', 'preparations', 'years', 'instructors'));
    }

    public function update(Request $request, Product $course)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'featured_image_1'        => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'short_description'       => 'required|string',
            'description'             => 'required|string',
            'regular_price'           => 'required|numeric|min:0',
            'sale_price'              => 'nullable|numeric|min:0|lt:regular_price',
            'category_id'             => 'required|exists:categories,id',
            'preparation_category_id' => 'required|exists:categories,id',
            'year_ids'                => 'required|array|min:1',
            'year_ids.*'              => 'exists:years,id',
            'instructor_id'           => 'required|exists:instructors,id',
            'pricing_type'            => 'required|in:free,paid',
            'status'                  => 'nullable|in:0,1',
        ]);

        $data = [
            'name'                     => $request->name,
            'slug'                     => Str::slug($request->name) . '-' . $course->id,
            'short_description'        => $request->short_description,
            'description'              => $request->description,
            'regular_price'            => $request->regular_price,
            'sale_price'               => $request->sale_price,
            'category_id'              => $request->category_id,
            'preparation_category_id'  => $request->preparation_category_id,
            'instructor_id'            => $request->instructor_id,
            'pricing_type'            => $request->pricing_type,
            'status'                   => $request->status ?? 1,
        ];

        if ($request->hasFile('featured_image_1')) {
            if ($course->featured_image_1) {
                Storage::disk('public')->delete($course->featured_image_1);
            }
            $data['featured_image_1'] = ImageHelper::uploadImage($request->file('featured_image_1'));
        }

        $course->update($data);

        // Multi-year sync (update)
        $course->years()->sync($request->year_ids);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully!');
    }

    public function destroy(Product $course)
    {
        // Featured image delete
        if ($course->featured_image_1 && Storage::disk('public')->exists($course->featured_image_1)) {
            Storage::disk('public')->delete($course->featured_image_1);
        }

        // Lesson -> Module -> ModuleFile সব delete (cascade করলেও ফাইল storage থেকে ম্যানুয়ালি সরাতে হবে)
        foreach ($course->lessons as $lesson) {
            foreach ($lesson->modules as $module) {
                foreach ($module->files as $file) {
                    if (Storage::disk('public')->exists($file->file_path)) {
                        Storage::disk('public')->delete($file->file_path);
                    }
                }
            }
        }

        // Product delete হলে DB migration এর cascade অনুযায়ী lessons/modules/module_files/quizzes/quiz_questions/quiz_options সব automatically delete হয়ে যাবে
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course and all related lessons/modules/quizzes deleted successfully!');
    }
}