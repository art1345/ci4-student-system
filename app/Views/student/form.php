<!DOCTYPE html> 
<html> 
<head> 
<title>Student Form</title> 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body class="container mt-4"> 
<h2>Student Form</h2> 
<form method="post" action="<?= isset($student) ? '/student/update/'.$student['id'] :  '/student/store' ?>"> 
<input type="text" name="name" placeholder="Name" 
value="<?= $student['name'] ?? '' ?>" class="form-control mb-2" required> 
<input type="email" name="email" placeholder="Email" 
value="<?= $student['email'] ?? '' ?>" class="form-control mb-2" required> 
<input type="text" name="course" placeholder="Course" 
value="<?= $student['course'] ?? '' ?>" class="form-control mb-2" required> <button class="btn btn-success">Save</button> 
</form> 
</body> 
</html>
