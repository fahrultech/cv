<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Work Experience</h1>
    <a href="<?= site_url('admin/work-experience/new') ?>" class="btn btn-primary mb-3">Add New</a>
    <table class="table">
        <thead>
        <tr>
            <th>Job Title</th>
            <th>Company Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($experience as $job): ?>
            <tr>
                <td><?= esc($job['job_title']) ?></td>
                <td><?= esc($job['company_name']) ?></td>
                <td>
                    <a href="<?= site_url('admin/work-experience/edit/' . $job['id']) ?>"
                       class="btn btn-sm btn-primary">Edit</a>
                    <form action="<?= site_url('admin/work-experience/delete/' . $job['id']) ?>" method="post"
                          style="display: inline-block;">
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this item?')">Delete
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>
