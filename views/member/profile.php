<?php
include __DIR__ . '/../../controllers/ProfileController.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-body">

            <h3>My Profile</h3>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Profile updated successfully
                </div>
            <?php endif; ?>

            <form  action="/member/controllers/ProfileController.php"
      method="POST"
      enctype="multipart/form-data">>

                <!-- NAME -->
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
                </div>

                <!-- PROFILE IMAGE -->
                <div class="mb-3">
                    <label>Profile Picture</label>
                    <input type="file" name="profile_pic" class="form-control">
                </div>

                <?php if (!empty($user['profile_pic'])): ?>
                    <img src="../../uploads/profile/<?php echo $user['profile_pic']; ?>"
                         width="120"
                         class="mb-3 rounded">
                <?php endif; ?>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password"
                           name="new_password"
                           class="form-control">
                </div>

                <button class="btn btn-primary">
                    Update Profile
                </button>

            </form>

        </div>
    </div>

</div>


</body>
</html>