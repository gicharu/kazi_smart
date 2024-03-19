<?php
use app\models\Education;
use app\models\Experience;
use app\models\Profile;
use app\models\Resume;
use buttflattery\formwizard\FormWizard;

/** @var yii\web\View $this */


echo FormWizard::widget([
    'forceBsVersion' => FormWizard::BS_5,
    'steps' => [
        [
            'model' => new Profile(),
            'title' => 'Create Profile',
            'description' => 'Tell us more about yourself',
            // 'formInfoText' => 'The date fields(created_at, updated_at), and shoot_type, are disabled for this step by using the `disabled` option.',
            'fieldConfig' => [
                'except' => ['created_at', 'updated_at', 'user_id', 'profile_id'], // all fields except these will be added in the step
            ]
        ],
        [
            'model' => new Resume(),
            'title' => 'Create Resume',
            'description' => 'Add a summary about yourself and the skills you have',
            // 'formInfoText' => 'The date fields(created_at, updated_at), and shoot_type, are disabled for this step by using the `disabled` option.',
            'fieldConfig' => [
                'except' => ['created_at', 'updated_at', 'user_id', 'resume_id'], // all fields except these will be added in the step
            ]
        ],
        [
            'model' => new Experience(),
            'title' => 'Work Expericence',
            'description' => 'Highlights your career',
            'formInfoText' => 'Ensure the information given is truthful and accurate',
            'fieldConfig' => [
                'only' => ['created_at', 'updated_at', 'resume_id'], // only these field will be added in the step, rest all will be hidden/ignored.
            ]
        ],
        [
            'model' => new Education(),
            'title' => 'Education',
            'description' => 'Tell us where you went to school, start with the most recent',
            'formInfoText' => 'Ensure the information given is truthful and accurate',
            'fieldConfig' => [
                'only' => ['created_at', 'updated_at', 'resume_id'], // only these field will be added in the step, rest all will be hidden/ignored.
            ]
        ]
    ]
]);