@extends('layouts.app')
@section('title')
    {{ $project->name }} - Chi tiết dự án
@endsection
@section('content')
    <div class="container">
        <h2 class="mb-4 shadow-sm p-3 rounded bg-white text-center"> {{ $project->name }}</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="row">
            <div class="col-md-7">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $project->name }}</h5>
                        <p class="card-text">{{ $project->description }}</p>
                        <p class="card-text"><strong>Ngày bắt đầu:</strong>
                            {{ \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') }}</p>
                        <p class="card-text"><strong>Ngày kết thúc:</strong>
                            {{ \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') }}</p>
                        <p class="card-text"><strong>Tình trạng:</strong>
                            {{ $project->status == 'Chưa thực hiện' ? 'Chưa thực hiện' : ($project->status == 'Đang thực hiện' ? 'Đang thực hiện' : 'Hoàn tất') }}
                        </p>
                        <p class="card-text"><strong>Kinh phí:</strong> {{ $project->budget }}Đ</p>

                        <h5 class="mt-4">Tiến độ dự án</h5>
                        @php
                            $totalTasks = $project->tasks->count();
                            $completedTasks = $project->tasks->where('status', 'Hoàn tất')->count();
                            $progress = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
                        @endphp
                        <div class="progress mb-4">
                            <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;"
                                aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                                {{ round($progress) }}%</div>
                        </div>

                        <a href="{{ route('projects.index') }}" class="btn btn-secondary mt-3">Trở lại trang dự án</a>
                    </div>
                </div>
            </div>
            <h5 class="mt-4">Danh sách công việc</h5>
            @if ($project->tasks->count())
                <ul class="list-group">
                @foreach ($project->tasks as $task)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $task->title }}</strong>
                        <div class="small text-muted">{{ $task->description }}</div>
                        <div class="small">
                            <span class="badge bg-info text-dark">Hạn: {{ \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') }}</span>
                            <span class="badge bg-secondary">{{ ucfirst($task->priority) }}</span>
                            <span class="badge bg-{{ $task->status === 'Hoàn tất' ? 'success' : 'warning' }}">
                                {{ $task->status }}
                            </span>
                        </div>
                    </div>
                <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary">Xem</a>
                    </li>
                @endforeach
                </ul>
            @else
                <p class="text-muted">Dự án này chưa có công việc nào.</p>
            @endif

            <div class="col-md-5">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title"> Thành viên nhóm </h5>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#addMemberModal"> <i class="bi bi-plus-circle"></i> </button>
                        </div>

                        <div class="row">
                            @foreach ($teamMembers as $user)
                                <div class="col-12">
                                    <div class="card mb-3">
                                        <div class="row g-0">
                                            <div class="col-md-12">
                                                <div class="card-body">
                                                    <p class="card-title fw-bolder">{{ $user->name }}</p>
                                                    <p class="card-text">{{ $user->email }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addMemberModalLabel">Thêm thành viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('projects.addMember')}}" method="POST">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $project->id }}">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Chọn người dùng</label>
                            <select class="form-select" name="user_id" id="">
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                            <button type="submit" class="btn btn-primary">Thêm thành viên</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
