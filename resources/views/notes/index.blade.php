@extends('layouts.app')
@section('title')
    Ghi chú
@endsection
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-white shadow-sm p-3 rounded mb-4">
        <h2>Ghi chú</h2>
        <a href="{{ route('notes.create') }}" class="btn btn-primary">Thêm ghi chú</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse($notes as $note)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $note->title }}</h5>
                        <p class="card-text">{{ Str::limit($note->content, 150) }}</p>
                        <p class="card-text"><strong>Ngày:</strong> {{ $note->date }}</p>
                        <p class="card-text"><strong>Thời điểm:</strong> {{ $note->time }}</p>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa ghi chú ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Xóa</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Không có ghi chú nào.</p>
        @endforelse
    </div>
</div>
@endsection
