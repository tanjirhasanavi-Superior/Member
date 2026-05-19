<?php
/* SAFE FALLBACK */
$tasks = $tasks ?? [];

/* GROUP TASKS */
$grouped = [
    'todo' => [],
    'in_progress' => [],
    'review' => [],
    'done' => []
];

foreach ($tasks as $t) {
    $grouped[$t['status']][] = $t;
}
?>

<!doctype html>
<html>
<head>
    <title>Kanban Board</title>

    <style>
        body { font-family: Arial; }

        .board {
            display: flex;
            gap: 15px;
        }

        .column {
            width: 25%;
            background: #f4f4f4;
            padding: 10px;
            min-height: 400px;
            border-radius: 10px;
        }

        .task {
            background: white;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            cursor: grab;
        }

        .todo { border-left: 5px solid gray; }
        .in_progress { border-left: 5px solid orange; }
        .review { border-left: 5px solid purple; }
        .done { border-left: 5px solid green; }
    </style>
</head>

<body>

<h2>Kanban Board</h2>

<div class="board">

    <div class="column" data-status="todo">
        <h3>To Do</h3>
        <?php foreach ($grouped['todo'] as $t): ?>
            <div class="task todo" data-id="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['title']) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="column" data-status="in_progress">
        <h3>In Progress</h3>
        <?php foreach ($grouped['in_progress'] as $t): ?>
            <div class="task in_progress" data-id="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['title']) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="column" data-status="review">
        <h3>Review</h3>
        <?php foreach ($grouped['review'] as $t): ?>
            <div class="task review" data-id="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['title']) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="column" data-status="done">
        <h3>Done</h3>
        <?php foreach ($grouped['done'] as $t): ?>
            <div class="task done" data-id="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['title']) ?>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>