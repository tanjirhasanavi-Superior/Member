<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Member Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container mt-4">

    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Member'); ?></h3>

 
    <h4 class="mt-4">Projects</h4>

    <?php if (isset($projects) && $projects && $projects->num_rows > 0): ?>

        <div class="row">

            <?php while ($project = $projects->fetch_assoc()): ?>

                <div class="col-md-4">

                    <div class="card shadow-sm mb-3">

                 <div class="card-body">
                      <h5>
                          <?php echo htmlspecialchars($project['name']); ?>
                    </h5>
                 <p>
                <?php echo htmlspecialchars($project['description'] ?? 'No description'); ?>
                            </p>

                      <a href="../project/project_details.php?id=<?php echo $project['id']; ?>"
                         class="btn btn-primary btn-sm">
                                View Project
                       </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-warning">
            No projects assigned to you.
        </div>

    <?php endif; ?>


  
    <h4 class="mt-4">My Tasks</h4>

    <?php if (isset($tasks) && $tasks && $tasks->num_rows > 0): ?>

        <ul class="list-group">

            <?php while ($task = $tasks->fetch_assoc()): ?>

                <li class="list-group-item">

            <strong><?php echo htmlspecialchars($task['title']); ?></strong>

          <br>

                    <small>
               Status:
                <span class="badge bg-info">
                    <?php echo htmlspecialchars($task['status']); ?>
                 </span>
            </small>

                </li>

            <?php endwhile; ?>

        </ul>

    <?php else: ?>

        <div class="alert alert-info">
            No tasks assigned to you.
        </div>

    <?php endif; ?>


</div>

</body>
</html>