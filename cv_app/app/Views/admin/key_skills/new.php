<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Add New Key Skill</h1>
    <form action="<?= site_url('admin/key-skills/create') ?>" method="post">
        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" name="category" id="category" class="form-control">
        </div>
        <div class="form-group">
            <label for="skills">Skills (comma-separated)</label>
            <input type="text" name="skills" id="skills" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
<?= $this->endSection() ?>
