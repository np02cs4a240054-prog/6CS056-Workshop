
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>

    <h1>Course Details</h1>

    <p><strong>Course ID:</strong> {{ $course->id }}</p>

    <p><strong>Name:</strong> {{ $course->name }}</p>

    <p><strong>Description:</strong> {{ $course->description }}</p>

    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>

    <p><strong>Fee:</strong> {{ $course->fee }}</p>

    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>

    <p>
        <strong>Status:</strong>
        {{ $course->is_active ? 'Active' : 'Inactive' }}
    </p>

    <p><strong>Created At:</strong> {{ $course->created_at }}</p>

    <p><strong>Updated At:</strong> {{ $course->updated_at }}</p>

    <br>

    <a href="/courses/{{ $course->id }}/edit">Edit Course</a>

    |

    <a href="/courses">Back to Courses</a>

</body>
</html>
