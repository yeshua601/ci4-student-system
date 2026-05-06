<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>
    <h1>Student Management System</h1>
    <a href="/student/create">Add New Student</a>
    <table border="1" cellpadding="10">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Actions</th</tr>
        </thead>
        <tbody>
        <?php foreach($students as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['name'] ?></td>
            <td><?= $s['email'] ?></td>
            <td><?= $s['phone'] ?></td>
            <td><?= $s['course'] ?></td>
            <td>
                <a href="/student/edit/<?= $s['id'] ?>">Edit</a>
                <a href="/student/delete/<?= $s['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>