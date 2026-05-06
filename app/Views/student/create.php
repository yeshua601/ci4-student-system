<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h1>Add New Student</h1>
    <form action="/student/store" method="post">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Phone:</label><br>
        <input type="text" name="phone"><br><br>
        
        <label>Course:</label><br>
        <input type="text" name="course"><br><br>
        
        <button type="submit">Save</button>
        <a href="/student">Cancel</a>
    </form>
</body>
</html>