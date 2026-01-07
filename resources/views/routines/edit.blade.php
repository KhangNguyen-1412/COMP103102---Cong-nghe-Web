@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4 shadow-sm p-3 rounded bg-white">Chỉnh sửa lịch thường nhật</h2>
        <div class="card border-0 shadow-sm m-auto" style="max-width: 600px;">
            <div class="card-body">
                <form action="{{ route('routines.update', $routine->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Tiêu đề</label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="{{ $routine->title }}" required>
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea name="description" id="description" class="form-control">{{ $routine->description }}</textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="frequency" class="form-label">Mức độ thường nhật</label>
                        <select name="frequency" id="frequency" class="form-select" required>
                            <option value="daily" {{ $routine->frequency == 'Hằng ngày' ? 'selected' : '' }}>Hằng ngày</option>
                            <option value="weekly" {{ $routine->frequency == 'Hằng tuần' ? 'selected' : '' }}>Hằng tuần</option>
                            <option value="monthly" {{ $routine->frequency == 'Hằng tháng' ? 'selected' : '' }}>Hằng tháng
                            </option>
                        </select>
                        @error('frequency')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3" id="days" style="{{ $routine->frequency == 'Hằng ngày' ? '' : 'display: none;' }}">
                        <label class="form-label">Chọn ngày</label>
                        @foreach (['Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy', 'Chủ nhật'] as $day)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="days[]" value="{{ $day }}"
                                    id="{{ $day }}"
                                    {{ in_array($day, json_decode($routine->days, true) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="{{ $day }}">{{ ucfirst($day) }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3" id="weeks"
                        style="{{ $routine->frequency == 'Hằng tuần' ? '' : 'display: none;' }}">
                        <label class="form-label">Chọn tuần</label>
                        @for ($i = 1; $i <= 52; $i++)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="weeks[]" value="{{ $i }}"
                                    id="week{{ $i }}"
                                    {{ in_array($i, json_decode($routine->weeks, true) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="week{{ $i }}">Tuần
                                    {{ $i }}</label>
                            </div>
                        @endfor
                    </div>
                    <div class="mb-3" id="months"
                        style="{{ $routine->frequency == 'Hằng tháng' ? '' : 'display: none;' }}">
                        <label class="form-label">Chọn tháng</label>
                        @foreach (['Tháng một', 'Tháng hai', 'Tháng ba', 'Tháng tư', 'Tháng năm', 'Tháng sáu', 'Tháng bảy', 'Tháng tám', 'Tháng chín', 'Tháng mười', 'Tháng mười một', 'Tháng mười hai'] as $index => $month)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="months[]" value="{{ $index + 1 }}"
                                    id="month{{ $index + 1 }}"
                                    {{ in_array($index + 1, json_decode($routine->months, true) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="month{{ $index + 1 }}">{{ $month }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <label for="start_time" class="form-label">Thời điểm bắt đầu</label>
                        <input type="time" name="start_time" id="start_time" class="form-control"
                            value="{{ $routine->start_time }}" required>
                        @error('start_time')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="end_time" class="form-label">Thời điểm kết thúc</label>
                        <input type="time" name="end_time" id="end_time" class="form-control"
                            value="{{ $routine->end_time }}" required>
                        @error('end_time')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật lịch thường nhật</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const frequencyElement = document.getElementById('frequency');
            const daysElement = document.getElementById('days');
            const weeksElement = document.getElementById('weeks');
            const monthsElement = document.getElementById('months');

            function updateVisibility() {
                const value = frequencyElement.value;
                daysElement.style.display = 'none';
                weeksElement.style.display = 'none';
                monthsElement.style.display = 'none';

                if (value === 'daily') {
                    daysElement.style.display = 'block';
                } else if (value === 'weekly') {
                    weeksElement.style.display = 'block';
                } else if (value === 'monthly') {
                    monthsElement.style.display = 'block';
                }
            }

            frequencyElement.addEventListener('change', updateVisibility);
            updateVisibility(); // Call on load to set initial visibility
        });
    </script>
@endsection
