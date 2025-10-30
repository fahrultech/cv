<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Education</h1>
    <a href="<?= site_url('admin/education/new') ?>" class="btn btn-primary mb-3">Add New</a>
    <table class="table">
        <thead>
        <tr>
            <th>Institution</th>
            <th>Degree</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($education as $edu): ?>
            <tr>
                <td><?= esc($edu['institution']) ?></td>
                <td><?= esc($edu['degree']) ?></td>
                <td>
                    <a href="<?= site_url('admin/education/edit/' . $edu['id']) ?>"
                       class="btn btn-sm btn-primary">Edit</a>
                    <form action="<?= site_url('admin/education/delete/' . $edu['id']) ?>" method="post"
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
