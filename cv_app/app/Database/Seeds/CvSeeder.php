<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CvSeeder extends Seeder
{
    public function run()
    {
        // Personal Details
        $this->db->table('personal_details')->insert([
            'name' => 'Fahrul Rizal',
            'title' => 'Fullstack Web Developer',
            'location' => 'Malang, Indonesia',
            'email' => 'fahrultech@gmail.com',
            'mobile' => '+6281231779970',
            'summary' => 'Seasoned Fullstack Web Developer with over 12 years of experience in building and maintaining complex web applications and systems across diverse industries, including AI, e-commerce, and B2B/B2C platforms. Proficient in front-end and back-end technologies such as React, Django, Node.js, and PHP, with a strong focus on delivering robust, scalable, and user-friendly solutions. Seeking a challenging role where I can leverage my technical expertise, leadership skills, and passion for innovation to drive impactful digital transformation and growth.',
        ]);

        // Work Experience
        $work_experience = [
            [
                'job_title' => 'Independent / Freelance AI Developer',
                'company_name' => '',
                'start_date' => 'July 2025',
                'end_date' => 'Present',
                'location' => '',
                'description' => 'Currently working on self-initiated projects and freelance focused on Large Language Models (LLMs), generative media, and AI automation tools.',
                'tech_stack' => 'LangChain · GPT-4 · LLaMA · DeepSeek · Ollama · LM Studio · Stable Diffusion · ComfyUI · GPT Engineer · Replit · FaceFusion',
                'logo' => null,
            ],
            [
                'job_title' => 'Fullstack Web Developer - Contractor',
                'company_name' => 'Korea Electronic Certification Authority, Inc(Crosscert)',
                'start_date' => 'April 2025',
                'end_date' => 'June 2025',
                'location' => 'Seoul, Korea (Remote)',
                'description' => 'Worked on building CertManager, a certificate management system for handling SSL/TLS lifecycle, integrating deeply with DigiCert’s API to streamline ordering, issuing, and managing digital certificates.',
                'tech_stack' => 'Frontend: HTML, CSS, React / Next.Js, Backend: Django, Django Rest Framework, Database: PostgreSQL',
                'logo' => 'images/cc_01.png',
            ],
        ];
        $this->db->table('work_experience')->insertBatch($work_experience);

        // Key Skills
        $key_skills = [
            [
                'category' => 'Progamming Language',
                'skills' => 'Python,PHP,Javascript,Typescript',
            ],
            [
                'category' => 'Framework',
                'skills' => 'Django,Flask,Laravel,CodeIgniter,ReactJs,NextJs',
            ],
            [
                'category' => 'Database',
                'skills' => 'PostgreSQL,MySQL,MongoDB',
            ],
        ];
        $this->db->table('key_skills')->insertBatch($key_skills);

        // Education
        $this->db->table('education')->insert([
            'institution' => 'Sepuluh Nopember Institut Of Technology',
            'degree' => 'Diploma III, Industrial Electrical',
            'date_range' => '2001-2004',
        ]);
    }
}
