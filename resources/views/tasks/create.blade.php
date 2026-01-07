@extends('layouts.app')
@section('title')
Tạo việc cần làm
@endsection
@section('content')
    <div class="container">
        <h2 class="mb-4">Tạo việc cần làm</h2>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
            <input type="hidden" name="status" value="to_do">
            <div class="mb-3">
                <label for="project_id" class="form-label">Dự án</label>

                <select name="project_id" class="form-select">
                    @foreach ($projects as $project)
                    {{$project_id}} - {{$project->id}}
                    {{ gettype($project_id) }} - {{ gettype($project->id) }}
                        <option value="{{ $project->id }}" {{ isset($project_id) && $project_id == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề</label>
                <input type="text" name="title" id="title" class="form-control" required>
                @error('title')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</la>
                <textarea name="description" id="description" class="form-control"></textarea>
                @error('description')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label for="due_date" class="form-label">Hạn chót</label>
                <input type="date" name="due_date" id="due_date" class="form-control">
                @error('due_date')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label for="priority" class="form-label">Mức độ ưu tiên</label>
                <select name="priority" id="priority" class="form-select" required>
                    <option value="low">Thấp</option>
                    <option value="medium">Trung bình</option>
                    <option value="high">Cao</option>
                </select>
                @error('priority')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Thêm việc cần làm</button>
        </form>

    </div>
@endsection
