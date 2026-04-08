@extends('layouts.master')

@section('title','Dashboard')

@section('content')
<h2>Dashboard</h2>

<ul>
    <li>Total Courses: {{ $courses }}</li>
    <li>Total Students: {{ $students }}</li>
    <li>Total Revenue: {{ $revenue }}</li>
    <li>Top Course: {{ $topCourse->name ?? 'N/A' }} ({{ $topCourse->enrollments_count ?? 0 }} students)</li>
</ul>

<h3>Latest 5 Courses</h3>
<ul>
    @foreach($latestCourses as $course)
        <li>{{ $course->name }} - {{ $course->created_at->format('d/m/Y') }}</li>
    @endforeach
</ul>
@endsection
