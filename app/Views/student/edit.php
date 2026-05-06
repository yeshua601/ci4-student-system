<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <form action="/student/update/<?= $student['id'] ?>" method="post">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= $student['name'] ?>" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $student['email'] ?>" required><br><br>
        
        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?= $student['phone'] ?>"><br><br>
        
        <label>Course:</label><br>
        <input type="text" name="course" value="<?= $student['course'] ?>"><br><br>
        
        <button type="submit">Update</button>
        <a href="/student">Cancel</a>
    </form>
</body>
</html>