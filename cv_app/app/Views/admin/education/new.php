<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Add New Education</h1>
    <form action="<?= site_url('admin/education/create') ?>" method="post">
        <div class="form-group">
            <label for="institution">Institution</label>
            <input type="text" name="institution" id="institution" class="form-control">
        </div>
        <div class="form-group">
            <label for="degree">Degree</label>
            <input type="text" name="degree" id="degree" class="form-control">
        </div>
        <div class="form-group">
            <label for="date_range">Date Range</label>
            <input type="text" name="date_range" id="date_range" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
<?= $this->endSection() ?>
