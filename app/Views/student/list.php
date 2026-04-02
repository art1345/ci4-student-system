<!DOCTYPE html> 
<html> 
<head> 
<title>Students</title> 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body class="container mt-4">

<h2>Student List</h2>

<form method="get" class="mb-3">
    <input type="text" name="search" placeholder="search" class="form-control">
</form>

<a href="/students/create" class="btn btn-primary mb-3">Add Student</a>

<table class="table table=bordered table=striped">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= $s['name'] ?></td>
        <td><?= $s['email'] ?></td>
        <td><?= $s['course'] ?></td>
        <td>
            <a href="/students/edit/<?= $s['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="/students/delete/<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?= $pager->links() ?>
</body>
</html>


