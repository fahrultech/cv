<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Key Skills</h1>
    <a href="<?= site_url('admin/key-skills/new') ?>" class="btn btn-primary mb-3">Add New</a>
    <table class="table">
        <thead>
        <tr>
            <th>Category</th>
            <th>Skills</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($skills as $skill): ?>
            <tr>
                <td><?= esc($skill['category']) ?></td>
                <td><?= esc($skill['skills']) ?></td>
                <td>
                    <a href="<?= site_url('admin/key-skills/edit/' . $skill['id']) ?>"
                       class="btn btn-sm btn-primary">Edit</a>
                    <form action="<?= site_url('admin/key-skills/delete/' . $skill['id']) ?>" method="post"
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
