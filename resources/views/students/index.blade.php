@extends('layouts.app')

@section('title', 'Danh sách sinh viên')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Danh sách sinh viên</h1>
            <p class="text-muted mb-0">Thêm, tìm kiếm, sắp xếp và phân trang dữ liệu sinh viên.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    Thêm sinh viên
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ request()->url() }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Tên sinh viên</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Nhập tên sinh viên"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="major" class="form-label">Ngành</label>
                            <input
                                type="text"
                                id="major"
                                name="major"
                                class="form-control @error('major') is-invalid @enderror"
                                value="{{ old('major') }}"
                                placeholder="Ví dụ: Công nghệ thông tin"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Nhập email"
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Lưu sinh viên</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <form action="{{ request()->url() }}" method="GET" class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label for="search" class="form-label">Tìm kiếm theo tên</label>
                            <input
                                type="text"
                                id="search"
                                name="search"
                                class="form-control"
                                value="{{ $search }}"
                                placeholder="Nhập tên cần tìm"
                            >
                        </div>

                        <div class="col-md-3">
                            <label for="sort" class="form-label">Sắp xếp</label>
                            <select id="sort" name="sort" class="form-select">
                                <option value="asc" {{ $sort === 'asc' ? 'selected' : '' }}>A → Z</option>
                                <option value="desc" {{ $sort === 'desc' ? 'selected' : '' }}>Z → A</option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary w-100">Lọc</button>
                            <a href="{{ request()->url() }}" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tên</th>
                                    <th>Ngành</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $student)
                                    <tr>
                                        <td>{{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $student->major }}</td>
                                        <td>{{ $student->email }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Chưa có sinh viên phù hợp.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
