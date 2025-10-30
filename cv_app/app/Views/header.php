<!DOCTYPE html>
<html>
<head>
    <title><?= esc($title ?? 'Curriculum Vitae') ?></title>
    <meta name="viewport" content="width=device-width"/>
    <meta name="description" content="The Curriculum Vitae of Fahrul Rizal."/>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
          integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link type="text/css" rel="stylesheet" href="<?= base_url('style.css') ?>"/>
    <link href="http://fonts.googleapis.com/css?family=Rokkitt:400,700|Lato:400,300" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
</head>
<body id="top">
<div id="cv" class="instaFade">
    <div style="display: flex;" class="mainDetails">
        <div>
            <img width="120px" height="120px" src="<?= base_url('images/fahrul.jpeg') ?>" style="border-radius: 50%;"/>
        </div>
        <div id="name" style="margin-left: 40px; margin-top: 20px;">
            <h1 style="font-weight: 800;" class="quickFade delayTwo"><?= esc($personal_details['name'] ?? '') ?></h1>
            <h2 style="margin-top: 10px; font-weight: 800;"
                class="quickFade delayThree"><?= esc($personal_details['title'] ?? '') ?></h2>
        </div>
        <div id="contactDetails" style="margin-left: auto; margin-top: 20px;">
            <ul>
                <li>Location: <?= esc($personal_details['location'] ?? '') ?></li>
                <li>Email: <a href="mailto:<?= esc($personal_details['email'] ?? '') ?>"
                              target="_blank"><?= esc($personal_details['email'] ?? '') ?></a></li>
                <li>Mobile: <?= esc($personal_details['mobile'] ?? '') ?></li>
            </ul>
        </div>
    </div>
    <div id="mainArea" class="">
