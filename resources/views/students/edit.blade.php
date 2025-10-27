<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f3f6fa, #e9eef5);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: #2c3e50 !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .card {
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }
        .card-header {
            background: #34495e;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 15px 20px;
        }
        .card-body {
            background: #fff;
        }
        .form-label {
            font-weight: 600;
            color: #333;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #2980b9;
            box-shadow: 0 0 6px rgba(41, 128, 185, 0.3);
        }
        .btn {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-success {
            background: #27ae60;
            border: none;
        }
        .btn-success:hover {
            background: #219150;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #7f8c8d;
            border: none;
        }
        .btn-secondary:hover {
            background: #707b85;
            transform: translateY(-2px);
        }
        .alert {
            border-radius: 12px;
        }
        .container {
            max-width: 800px;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('students.index') }}">🎓 Student Management</a>
        </div>
    </nav>

    <div class="container mt-5">

        {{-- Error Messages --}}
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

        {{-- Edit Student Form --}}
        <div class="card shadow-lg">
            <div class="card-header">
                ✏️ Edit Student
            </div>
            <div class="card-body p-4">

                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Student Number</label>
                        <input type="text" name="studentNumber" value="{{ old('studentNumber', $student->studentNumber) }}" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="lname" value="{{ old('lname', $student->lname) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="fname" value="{{ old('fname', $student->fname) }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">MI</label>
                        <input type="text" name="mi" value="{{ old('mi', $student->mi) }}" class="form-control" maxlength="2">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contactNumber" value="{{ old('contactNumber', $student->contactNumber) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Section</label>
                        <select name="section_id" class="form-control" required>
                            @foreach ($sections as $section)
                                <option value="{{ $section->id }}" {{ $student->section_id == $section->id ? 'selected' : '' }}>
                                    {{ $section->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">⬅️ Back</a>
                        <button type="submit" class="btn btn-success">💾 Update</button>
                    </div>
                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
