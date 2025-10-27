{{-- resources/views/students/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f3f6fa, #e9eef5);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: #2c3e50 !important;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .card {
            border-radius: 12px;
            overflow: hidden;
        }
        .card-header {
            background: #34495e;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .table thead {
            background: #2980b9;
            color: #fff;
        }
        .btn-primary-custom {
            background: #27ae60;
            border: none;
        }
        .btn-primary-custom:hover {
            background: #219150;
        }
        .btn-warning {
            background: #f39c12;
            border: none;
        }
        .btn-danger {
            background: #e74c3c;
            border: none;
        }
        .container {
            max-width: 1100px;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('students.index') }}">🎓 Student Management</a>
            <button class="btn btn-primary-custom" onclick="window.location.href=`{{ route('students.create') }}`">
                + Add Student
            </button>
        </div>
    </nav>

    <div class="container mt-5">

        {{-- Success / Error Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Students Card --}}
        <div class="card shadow-lg border-0">
            <div class="card-header">
                <h4 class="mb-0">📋 Students List</h4>
            </div>
            <div class="card-body p-4 bg-white">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Number</th>
                            <th>Last Name</th>
                            <th>First Name</th>
                            <th>MI</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Section</th> {{-- 👈 NEW --}}
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->studentNumber }}</td>
                                <td>{{ $student->lname }}</td>
                                <td>{{ $student->fname }}</td>
                                <td>{{ $student->mi }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->contactNumber }}</td>
                                <td>
                                    {{ $student->section?->name ?? '—' }} {{-- 👈 show section name, or dash if none --}}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this student?')">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
