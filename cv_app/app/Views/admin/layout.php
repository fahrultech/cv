<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="<?= site_url('admin') ?>">Admin Panel</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('admin/personal-details') ?>">Personal Details</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('admin/work-experience') ?>">Work Experience</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('admin/key-skills') ?>">Key Skills</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('admin/education') ?>">Education</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <?= $this->renderSection('content') ?>
</div>

</body>
</html>
