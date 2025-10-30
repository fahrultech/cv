<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
    <h1>Edit Work Experience</h1>
    <form action="<?= site_url('admin/work-experience/update/' . $job['id']) ?>" method="post"
          enctype="multipart/form-data">
        <div class="form-group">
            <label for="job_title">Job Title</label>
            <input type="text" name="job_title" id="job_title" class="form-control"
                   value="<?= esc($job['job_title']) ?>">
        </div>
        <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" name="company_name" id="company_name" class="form-control"
                   value="<?= esc($job['company_name']) ?>">
        </div>
        <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="text" name="start_date" id="start_date" class="form-control"
                   value="<?= esc($job['start_date']) ?>">
        </div>
        <div class="form-group">
            <label for="end_date">End Date</label>
            <input type="text" name="end_date" id="end_date" class="form-control"
                   value="<?= esc($job['end_date']) ?>">
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" id="location" class="form-control"
                   value="<?= esc($job['location']) ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control"
                      rows="5"><?= esc($job['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="tech_stack">Tech Stack</label>
            <input type="text" name="tech_stack" id="tech_stack" class="form-control"
                   value="<?= esc($job['tech_stack']) ?>">
        </div>
        <div class="form-group">
            <label for="logo">Logo</label>
            <input type="file" name="logo" id="logo" class="form-control">
            <?php if (!empty($job['logo'])): ?>
                <img src="<?= base_url($job['logo']) ?>" alt="<?= esc($job['company_name']) ?>" width="100" class="mt-2">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
<?= $this->endSection() ?>
