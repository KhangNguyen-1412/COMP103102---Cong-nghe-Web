@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center bg-white shadow-sm p-3 rounded mb-4">
            <h2>Lịch thường nhật sắp tới</h2>
            <a href="{{ route('routines.create') }}" class="btn btn-primary">Thêm lịch thường nhật</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h3>Lịch hằng ngày</h3>
                        <div class="kanban-column">
                            @forelse($upcomingDailyRoutines as $routine)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $routine->title }}</h5>
                                        <p class="card-text">{{ $routine->description }}</p>
                                        <p class="card-text"><strong>Ngày:</strong>
                                            {{ implode(', ', json_decode($routine->days, true) ?? []) }}</p>
                                        <p class="card-text"><strong>Thời điểm:</strong> {{ $routine->start_time }} -
                                            {{ $routine->end_time }}</p>
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('routines.edit', $routine->id) }}" class="btn btn-warning"><i
                                                    class="bi bi-pencil"></i></a>
                                            <form action="{{ route('routines.destroy', $routine->id) }}" method="POST"
                                                onsubmit="return confirm('Bạn có chắc muốn xóa lịch thường nhật ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p>Không có lịch thường nhật sắp tới.</p>
                            @endforelse
                            <div class="mt-3">
                                <a href="{{ route('routines.showDaily') }}" class="btn btn-secondary">Xem toàn bộ lịch hằng ngày</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h3>Lịch hằng tuần</h3>
                        <div class="kanban-column">
                            @forelse($upcomingWeeklyRoutines as $routine)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $routine->title }}</h5>
                                        <p class="card-text">{{ $routine->description }}</p>
                                        <p class="card-text"><strong>Tuần:</strong>
                                            {{ implode(', ', json_decode($routine->weeks, true) ?? []) }}</p>
                                        <p class="card-text"><strong>Thời gian:</strong> {{ $routine->start_time }} -
                                            {{ $routine->end_time }}</p>
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('routines.edit', $routine->id) }}"
                                                class="btn btn-warning">Chỉnh sửa</a>
                                            <form action="{{ route('routines.destroy', $routine->id) }}" method="POST"
                                                onsubmit="return confirm('Bạn có chắc muốn xóa lịch thường nhật ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Xóa</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p>Không có lịch thường nhật sắp tới.</p>
                            @endforelse
                            <div class="mt-3">
                                <a href="{{ route('routines.showWeekly') }}" class="btn btn-secondary">Xem toàn bộ lịch hằng tuần</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h3>Lịch hằng tháng</h3>
                        <div class="kanban-column">
                            @forelse($upcomingMonthlyRoutines as $routine)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $routine->title }}</h5>
                                        <p class="card-text">{{ $routine->description }}</p>
                                        <p class="card-text"><strong>Tháng:</strong>
                                            {{ implode(
                                                ', ',
                                                array_map(function ($month) {
                                                    return DateTime::createFromFormat('!m', $month)->format('F');
                                                }, json_decode($routine->months, true) ?? []),
                                            ) }}
                                        </p>
                                        <p class="card-text"><strong>Thời gian:</strong> {{ $routine->start_time }} -
                                            {{ $routine->end_time }}</p>
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('routines.edit', $routine->id) }}"
                                                class="btn btn-warning">Chỉnh sửa</a>
                                            <form action="{{ route('routines.destroy', $routine->id) }}" method="POST"
                                                onsubmit="return confirm('Bạn có chắc muốn xóa lịch thường nhật ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Xóa</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p>Không có lịch thường nhật sắp tới.</p>
                            @endforelse
                            <div class="mt-3">
                                <a href="{{ route('routines.showMonthly') }}" class="btn btn-secondary">Xem toàn bộ lịch hằng tháng</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
