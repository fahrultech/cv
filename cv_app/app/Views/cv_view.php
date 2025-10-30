<?= $this->include('header') ?>

<section style="margin-bottom: 30px;">
    <article style="display: flex;">
        <div class="sectionTitle" style="width: 25%; margin-right: 20px;">
            <h1>Professional Summary</h1>
        </div>
        <div style="text-align: justify; border: none;" class="sectionContent">
            <p><?= esc($personal_details['summary'] ?? '') ?></p>
        </div>
    </article>
    <div class="clear"></div>
</section>

<section style="display: flex;">
    <div class="sectionTitle" style="width: 25%; margin-right: 20px;">
        <h1>Work Experience</h1>
    </div>
    <div class="sectionContent">
        <?php if (!empty($work_experience)): ?>
            <?php foreach ($work_experience as $job): ?>
                <article class="crosscert">
                    <div class="company">
                        <?php if (!empty($job['logo'])): ?>
                            <img width="35px" height="35px" style="margin-right: 7px;" src="<?= base_url($job['logo']) ?>"
                                 alt="<?= esc($job['company_name']) ?>"/>
                        <?php endif; ?>
                        <div class="company-detail">
                            <h2 style="margin-bottom: 10px;"><?= esc($job['job_title']) ?></h2>
                            <h5 class="company-name"><?= esc($job['company_name']) ?></h5>
                            <p style="margin-bottom: 10px;" class="subDetails"><?= esc($job['start_date']) ?>
                                - <?= esc($job['end_date']) ?></p>
                            <p class="location"><?= esc($job['location']) ?></p>
                        </div>
                    </div>
                    <div class="job-description" style="margin-bottom: 20px">
                        <p><?= esc($job['description']) ?></p>
                        <p class="first">Tech Stack:</p>
                        <p><?= esc($job['tech_stack']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<section style="display: flex;">
    <div class="sectionTitle" style="width: 25%;">
        <h1>Key Skills</h1>
    </div>
    <div style="margin-top: -16px;" class="sectionContent">
        <div>
            <table class="table table-borderless table-condensed">
                <thead>
                <tr>
                    <?php if (!empty($key_skills)): ?>
                        <?php foreach ($key_skills as $skill_category): ?>
                            <th style="padding-left: 0;padding-bottom: 5px; width: 33.33%;"><?= esc($skill_category['category']) ?></th>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <?php if (!empty($key_skills)): ?>
                        <?php foreach ($key_skills as $skill_category): ?>
                            <td>
                                <?php
                                $skills = explode(',', $skill_category['skills']);
                                foreach ($skills as $skill) {
                                    echo '<i class="fa fa-check-circle list-checkmark"></i>' . esc(trim($skill)) . '<br>';
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section style="display: flex;">
    <div class="sectionTitle" style="width: 25%;">
        <h1>Education</h1>
    </div>
    <div class="sectionContent">
        <?php if (!empty($education)): ?>
            <?php foreach ($education as $edu): ?>
                <article style="display: flex;">
                    <div class="content">
                        <h2 style="font-weight: 600;"><?= esc($edu['institution']) ?></h2>
                        <h2 style="font-size:1.3em; margin-top:3px"><?= esc($edu['degree']) ?></h2>
                        <p style="margin-top:5px;" class="subDetails"><?= esc($edu['date_range']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?= $this->include('footer') ?>
