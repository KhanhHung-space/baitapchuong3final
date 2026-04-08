<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Course;

class Lesson extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'content',
        'video_url',
        'order',
    ];

    /**
     * Quan hệ: Bài học thuộc về một khóa học
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
