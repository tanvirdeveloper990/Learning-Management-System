<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function commission()
    {
        return $this->hasOne(ProductCommision::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function subSubCategory()
    {
        return $this->belongsTo(SubSubCategory::class);
    }

    public function relatedProducts()
    {
        return $this->category
            ? $this->category->products()->where('id', '!=', $this->id)->get()
            : collect();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(CustomerReview::class, 'product_id')
                    ->where('status', 1)
                    ->latest();
    }

    // ================== COURSE RELATIONS ==================

    // Preparation category (আলাদা category_id column দিয়ে)
    public function preparationCategory()
    {
        return $this->belongsTo(Category::class, 'preparation_category_id');
    }

    // Instructor
    public function instructor()
    {
        return $this->belongsTo(Instructor::class, 'instructor_id');
    }

    public function isPurchasedBy($userId)
{
    if (!$userId) return false;

    return \App\Models\OrderItem::where('product_id', $this->id)
        ->whereHas('order', function ($q) use ($userId) {
            $q->where('user_id', $userId)->where('payment_status', 'paid');
        })
        ->exists();
}

    // Multi-year (many to many)
    public function years()
    {
        return $this->belongsToMany(Year::class, 'course_years', 'product_id', 'year_id');
    }

    // Lessons (course এর সব lesson)
    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'product_id')->orderBy('serial');
    }

    // Quizzes (course এর সব quiz)
    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'product_id')->orderBy('serial');
    }

    public function liveClasses()
    {
        return $this->hasMany(LiveClass::class, 'product_id')->orderBy('start_at');
    }

    // Scope for course type products only
    public function scopeCourse($query)
    {
        return $query->where('type', 'course');
    }
}