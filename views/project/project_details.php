<?php include '../../controllers/ProjectController.php'; ?>

<!DOCTYPE html>
<html>
<head>

<title>Project Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include '../partials/header.php'; ?>

<div class="container mt-5">

<h2><?php echo $project['name']; ?></h2>

<p><?php echo $project['description']; ?></p>

<h4 class="mt-4">Task Board</h4>

<div class="row">

<div class="col-md-3">
<h5>To Do</h5>

<?php while($task = $tasks->fetch_assoc()): ?>

<?php if($task['status'] == 'todo'): ?>

<div class="card mb-2">
<div class="card-body">

<strong><?php echo $task['title']; ?></strong>

<p><?php echo $task['priority']; ?></p>

</div>
</div>

<?php endif; ?>

<?php endwhile; ?>

</div>

</div>

</div>

</body>
</html>
