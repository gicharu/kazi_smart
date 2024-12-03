<?php
/**
 * @var $profile Profile
 * @var $resume Resume
 * @var $experienceModel Experience | Experience[]
 * @var $educationModel  Education | Education[]
 */

use app\components\ZHtml;
use app\models\Education;
use app\models\Experience;
use app\models\Profile;
use app\models\Resume;
use buttflattery\formwizard\FormWizard;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\JsExpression;

/** @var yii\web\View $this */
$this->title = 'My Profile';
//$profile = new Profile();
//$experienceModel = new Experience();
echo FormWizard::widget([
    'forceBsVersion' => FormWizard::BS_5,
//    'enablePersistence' => true,
//    'showStepURLhash' => true,
    'useURLhash' => true,
    'editMode' => true,
//    'formOptions'=>[
//        'id'=>'profile-form',
//        'enableClientValidation'=>true,
//    ],
    'steps' => [
        [
            'model' => $profile,
            'title' => 'Create Profile',
            'description' => 'Tell us more about yourself',
            // 'formInfoText' => 'The date fields(created_at, updated_at), and shoot_type, are disabled for this step by using the `disabled` option.',
            'fieldConfig' => [
                // 'gender' => [
                //     'options' => [
                //         'type' => 'dropdown',
                //         'itemsList' => ZHtml::enumItem($profile, 'gender'),
                //         'prompt' => 'Select Gender'
                //     ]
                // ],
                'except' => ['created_at', 'first_name', 'surname', 'updated_at', 'user_id', 'profile_id'], // all fields except these will be added in the step
            ]
        ],
        [
            'model' => $resume,
            'title' => 'Create Resume',
            'description' => 'Tell us more about your skills',
            // 'formInfoText' => 'The date fields(created_at, updated_at), and shoot_type, are disabled for this step by using the `disabled` option.',
            'fieldConfig' => [
                'summary' => [
                    'options' => [
                        'type' => 'textarea',
                        //         'itemsList' => ZHtml::enumItem($profile, 'gender'),
                        //         'prompt' => 'Select Gender'
                    ]
                ],

                'skills' => [
                    'widget' => Select2::class,
                    'options' => [
                        'data' => $resume->skillArray,
                        'options' => [
                            'multiple' => true,
                            'placeholder' => ' Search for skills ...',

                        ],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'debug' => true,
                            'minimumInputLength' => 3,
                            'language' => [
                                'errorLoading' => new JsExpression("function () { return 'Waiting for skills...'; }"),
                            ],
                            'ajax' => [
                                'url' => Url::to(['skills/skills-list']),
                                'dataType' => 'json',
                                'data' => new JsExpression('function(params) { return {q:params.term}; }')
                            ],
                            'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                            'templateResult' => new JsExpression('function(skill) { console.log(skill); return skill.text; }'),
                            'templateSelection' => new JsExpression('function (skill) { return skill.text; }'),
                        ],
                    ],

                ],
                'can_relocate' => [
                    'labelOptions' => [
                        'label' => 'Are you willing to relocate?',
                    ],
                    'options' => [
                        'type' => 'dropdown',
                        'itemsList' => ['yes' => 'Yes', 'no' => 'No'],
                        'prompt' => 'Select Option',
                    ]
                ],
                'has_experience' => [
                    'labelOptions' => [
                        'label' => 'How many years of working experience do you have?',
                    ],
                    'options' => [
                        'type' => 'dropdown',
                        'itemsList' => [
                            '1-2 years' => '1-2 Years',
                            '3+ years' => '3+ Years',
                            '4+ years' => '4+ Years',
                            '5+ years' => '5+ Years',
                            '7+ years' => '7+ Years',

                        ],
                        'prompt' => 'Select Option',
                    ]
                ],
                'has_education' => [
                    'labelOptions' => [
                        'label' => 'What is your highest level of education?',
                    ],
                    'options' => [
                        'type' => 'dropdown',
                        'itemsList' => [
                            'primary school' => 'Primary School',
                            'secondary school' => 'Secondary School',
                            'certificate level' => 'Certificate Level',
                            'diploma level' => 'Diploma Level',
                            'bachelors degree' => 'Bachelors Degree',
                            'masters degree' => 'Masters Degree'

                        ],
                        'prompt' => 'Select Option',
                    ]
                ],
                'except' => ['created_at', 'updated_at', 'user_id', 'resume_id'], // all fields except these will be added in the step

            ],

        ],
        [
            'model' => is_array($experienceModel) ? $experienceModel : [$experienceModel],
            'title' => 'Work Experience',
            'description' => 'Tell us more about your work',
            'type' => FormWizard::STEP_TYPE_TABULAR,
            'formInfoText' => 'Ensure the information given is truthful and accurate',
            'fieldConfig' => [
                  
                'organization_name' => [
                    'labelOptions' => [
                        'label' => 'Company Name',
                    ]
                ],

                'from' => [
                    'widget' => DatePicker::class, //widget class name
                    'options' => [ // you will pass the widget options here
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'placeholder' => 'From date',
                            'class' => 'form-control'
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd-mm-yyyy',
                        ],

                    ],
                    'tabularEvents' => [
                        'afterInsert' => "function(event,params){
            let element=$(this).find('.field-experience-'+params.rowIndex+'-from > .krajee-datepicker');
            element.removeClass(\"hasDatepicker\");
            element.kvDatepicker({\"format\":\"dd-mm-yyyy\"});
        }"
                    ]
                ],

                'to' => [
                    'widget' => DatePicker::class, //widget class name
//                    'labelOptions' => [
//                        'label' => false
//                    ],
                    'options' => [ // you will pass the widget options here
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'placeholder' => 'To date',
                            'class' => 'form-control'
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd-mm-yyyy'
                        ],
                    ],
                    'tabularEvents' => [
                        'afterInsert' => "function(event,params){
            let element=$(this).find('.field-experience-'+params.rowIndex+'-to > .krajee-datepicker');
            element.removeClass(\"hasDatepicker\");
            element.kvDatepicker({\"format\":\"dd-mm-yyyy\"});
        }"
                    ]
                ],
                'skills' => [
                    'widget' => Select2::class,
                    'options' => [
                        // TODO: optimize this
                        'data' => ArrayHelper::map(\app\models\SkillsTags::find()->asArray()->all(), 'id', 'name'),
                        'options' => [
                            'multiple' => true,
                            'placeholder' => ' Search for skills ...',

                        ],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'minimumInputLength' => 3,
                            'language' => [
                                'errorLoading' => new JsExpression("function () { return 'Waiting for skills...'; }"),
                            ],
                            'debug' => true,
                            'ajax' => [
                                'url' => Url::to(['skills/skills-list']),
                                'dataType' => 'json',
                                'data' => new JsExpression('function(params) { return {q:params.term}; }')
                            ],
                            'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                            'templateResult' => new JsExpression('function(skill) { return skill.text; }'),
                            'templateSelection' => new JsExpression('function (skill) { return skill.text; }'),
                        ],
                    ],
                    'tabularEvents' => [
                        'beforeClone' => "function(event, params){
                                let element = $(this);
                                element.select2('destroy');
                            }",
                        "afterClone" => "function(event, params){
                                let element = $(this);
                                let elementId = element.attr('id');
                                let dataKrajee = eval(element.data('krajee-select2'));
                                let dataSelect2Options = element.data('s2-options');
                                $.when(element.select2(dataKrajee)).done(initS2Loading(elementId, dataSelect2Options));
                            }",
                        "afterInsert" => "function(event,params){
                                let selectElement = $(this).find('.field-experience-'+params.rowIndex+'-skills > select');
                                let dataKrajee = eval(selectElement.data('krajee-select2'));

                                //update the dataset attribute to the
                                if (typeof selectElement[0].dataset.select2Id !== 'undefined') {
    
                                    //get the old dataset which has the old id of the input the select2 is bind to 
                                    let oldDataSelect2Id = selectElement[0].dataset.select2Id;
    
                                    //delete the old dataset
                                    delete selectElement[0].dataset.select2Id;
    
                                    //add the new dataselect pointing to the new id of the cloned element
                                    let newDataSelect2Id = oldDataSelect2Id.replace(
                                          /\-([\d]+)\-/,
                                          '-' + parseInt(params.rowIndex) + '-'
                                    );

                                    //add the new dataset with the new cloned input id 
                                    selectElement[0].dataset.select2Id= newDataSelect2Id;
                                }
                                selectElement.select2(dataKrajee);
                            }"
                    ]

                ],
                'except' => ['created_at', 'updated_at', 'resume_id', 'experience_id'],
            ]
        ],
        [
            'model' => is_array($educationModel) ? $educationModel : [$educationModel],
            'title' => 'Education',
            'type' => FormWizard::STEP_TYPE_TABULAR,
            'description' => 'Tell us more about your studies',
            'formInfoText' => 'Only tertiary institutions please',
            'fieldConfig' => [
                'institution_id' => [
                    'widget' => Select2::class,
                    'label' => 'Institution',
                    'options' => [
                        'data' => ArrayHelper::map(\app\models\Institution::find()->asArray()->all(), 'id', 'name'),
                        'options' => [
                            'multiple' => false,
                            'placeholder' => ' Search for college / university ...',

                        ],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'minimumInputLength' => 3,
                            'language' => [
                                'errorLoading' => new JsExpression("function () { return 'Waiting for institution...'; }"),
                            ],
                            'ajax' => [
                                'url' => Url::to(['institution/list']),
                                'dataType' => 'json',
                                'data' => new JsExpression('function(params) { return {q:params.term}; }')
                            ],
                            'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
                            'templateResult' => new JsExpression('function(skill) { return skill.text; }'),
                            'templateSelection' => new JsExpression('function (skill) { return skill.text; }'),
                        ],
                    ],
                    'tabularEvents' => [
                        'beforeClone' => "function(event, params){
                                let element = $(this);
                                element.select2('destroy');
                            }",
                        "afterClone" => "function(event, params){
                                let element = $(this);
                                let elementId = element.attr('id');
                                let dataKrajee = eval(element.data('krajee-select2'));
                                let dataSelect2Options = element.data('s2-options');
                                $.when(element.select2(dataKrajee)).done(initS2Loading(elementId, dataSelect2Options));
                            }",
                        "afterInsert" => "function(event,params){
                                let selectElement = $(this).find('.field-education-'+params.rowIndex+'-institution_id > select');
                                let dataKrajee = eval(selectElement.data('krajee-select2'));

                                //update the dataset attribute to the
                                if (typeof selectElement[0].dataset.select2Id !== 'undefined') {
    
                                    //get the old dataset which has the old id of the input the select2 is bind to 
                                    let oldDataSelect2Id = selectElement[0].dataset.select2Id;
    
                                    //delete the old dataset
                                    delete selectElement[0].dataset.select2Id;
    
                                    //add the new dataselect pointing to the new id of the cloned element
                                    let newDataSelect2Id = oldDataSelect2Id.replace(
                                          /\-([\d]+)\-/,
                                          '-' + parseInt(params.rowIndex) + '-'
                                    );

                                    //add the new dataset with the new cloned input id 
                                    selectElement[0].dataset.select2Id= newDataSelect2Id;
                                }
                                selectElement.select2(dataKrajee);
                            }"

                    ],

                ],
                'from' => [
                    'widget' => DatePicker::class, //widget class name
                    'options' => [ // you will pass the widget options here
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'placeholder' => 'From date',
                            // 'id' => 'my-datepicker',
                            'class' => 'form-control'
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd-mm-yyyy'
                        ],

                    ],
                    'tabularEvents' => [
                        'afterInsert' => "function(event,params){
            let element=$(this).find('.field-education-'+params.rowIndex+'-from > .krajee-datepicker');
            element.removeClass(\"hasDatepicker\");
            element.kvDatepicker({\"format\":\"dd-mm-yyyy\"});
        }"
                    ]

                ],

                'to' => [
                    'widget' => DatePicker::class, //widget class name
                    'options' => [ // you will pass the widget options here
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'placeholder' => 'To date',
                            // 'id' => 'my-datepicker',
                            'class' => 'form-control'
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd-mm-yyyy'
                        ],
                    ],
                    'tabularEvents' => [
                        'afterInsert' => "function(event,params){
            let element=$(this).find('.field-education-'+params.rowIndex+'-to > .krajee-datepicker');
            element.removeClass(\"hasDatepicker\");
            element.kvDatepicker({\"dateFormat\":\"dd-mm-yyyy\"});
        }"
                    ]
                ],
                'level' => [
                    'labelOptions' => [
                        'label' => 'Certification level',
                    ],
                    'options' => [
                        'type' => 'dropdown',
                        'itemsList' => [
                            'certificate' => 'Certificate Level',
                            'diploma' => 'Diploma Level',
                            'bachelors degree' => 'Bachelors Degree',
                            'masters degree' => 'Masters Degree'
                        ],
                        'prompt' => 'Select level',
                    ]

                ],
                'except' => ['created_at', 'updated_at', 'resume_id', 'experience_id', 'education_id'],
            ]
        ]
    ]
]);