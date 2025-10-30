<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Edit Personal Details</h1>
    <form action="<?= site_url('admin/personal-details/update') ?>" method="post">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control"
                   value="<?= esc($details['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control"
                   value="<?= esc($details['title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" id="location" class="form-control"
                   value="<?= esc($details['location'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control"
                   value="<?= esc($details['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="mobile">Mobile</label>
            <input type="text" name="mobile" id="mobile" class="form-control"
                   value="<?= esc($details['mobile'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="summary">Summary</label>
            <textarea name="summary" id="summary" class="form-control"
                      rows="5"><?= esc($details['summary'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
<?= $this->endSection() ?>
