<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Edit Education</h1>
    <form action="<?= site_url('admin/education/update/' . $edu['id']) ?>" method="post">
        <div class="form-group">
            <label for="institution">Institution</label>
            <input type="text" name="institution" id="institution" class="form-control"
                   value="<?= esc($edu['institution']) ?>">
        </div>
        <div class="form-group">
            <label for="degree">Degree</label>
            <input type="text" name="degree" id="degree" class="form-control"
                   value="<?= esc($edu['degree']) ?>">
        </div>
        <div class="form-group">
            <label for="date_range">Date Range</label>
            <input type="text" name="date_range" id="date_range" class="form-control"
                   value="<?= esc($edu['date_range']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
<?= $this->endSection() ?>
