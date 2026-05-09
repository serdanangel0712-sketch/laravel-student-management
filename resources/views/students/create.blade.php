<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <h2>Add New Student</h2>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <input type="text" name="student_id" placeholder="Student ID" class="form-control mb-2" required>
        <input type="text" name="full_name" placeholder="Full Name" class="form-control mb-2" required>
        <input type="text" name="course" placeholder="Course" class="form-control mb-2" required>
        <input type="number" name="year_level" placeholder="Year Level" class="form-control mb-2" required>
        <input type="email" name="email_address" placeholder="Email Address" class="form-control mb-2" required>
        <button type="submit" class="btn btn-success">Save Student</button>
    </form>
</div>