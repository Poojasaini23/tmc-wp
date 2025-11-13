<?php

/**
 * Template Name: Migration Company Form
 */
get_header();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
<style>
    div.depend_corporate_form,
    div.depend_individual_form {
        display: none;
    }

    div.healthcare_recruitment_sol_extra,
    div.corporate_group_lang_extra {
        display: none;
    }

    div.individual_career_opportunities_extra,
    div.individual_group_lang_extra {
        display: none;
    }

    div.specific_language {
        display: none;
    }

    span.number_step {
        background-color: #898279;
        width: 30px;
        height: 30px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50px;
        color: #fff
    }

    div.tmc_form_step_data:after {
        content: "";
        width: 545px;
        height: 2px;
        position: absolute;
        background-color: #C8C8C8;
        left: 352px;
    }

    div.tmc_form_step_data {
        position: relative;
        z-index: 1;
    }

    div.step_text_label_progress {
        display: flex;
        justify-content: end;
    }

    .progress_bar_steps {
        background-color: #F4F5F7;
        width: 100px;
        height: 5px;
        position: relative;
        z-index: 0;
    }

    div.step_text_label_progress p {
        margin: 3px 0px;
    }

    .progress_bar_steps:before {
        content: "";
        height: 5px;
        width: 10px;
        background-color: #898279;
        position: absolute;
    }

    input[type='text']:focus,
    input[type='radio']:focus,
    input[type='checkbox']:focus {
        box-shadow: none;
    }

    input[type='radio']:checked,
    input[type='checkbox']:checked {
        background-color: #898279;
        border-color: #898279;
    }

    div.tmc_form_step_data1,
    div.tmc_form_step_data2 {
        cursor: pointer;
    }

    .tmc_form_container {
        box-shadow: 4px 7px 31px 0px rgba(0, 0, 0, 0.07);
        padding: 45px;
        border-radius: 15px;
    }

    h5 {
        margin: 20px 0px;
    }

    .phone_number_containes>div {
        width: 100%;
    }

    .individual_specific_language {
        display: none;
    }

    button.btn_dsp_submit {
        background-color: #898279 !important;
        border: 0px !important;
    }

    div.tmc_form_step_data1,
    div.tmc_form_step_data2 {
        gap: 4px;
    }

    @media screen and (max-width:1600px) {
        div.tmc_form_step_data:after {
            content: "";
            width: 550px;
            height: 2px;
            position: absolute;
            background-color: #C8C8C8;
            left: 350px;
        }
    }

    @media screen and (max-width: 1350px) {
        div.tmc_form_step_data:after {
            width: 450px;
            left: 310px;
        }
    }

    @media screen and (max-width: 1150px) {
        div.tmc_form_step_data:after {
            width: 350px;
            left: 270px;
        }
    }

    @media screen and (max-width: 960px) {
        div.tmc_form_step_data:after {
            width: 220px;
            left: 215px;
        }
    }

    @media screen and (max-width: 767px) {
        div.tmc_form_step_data:after {
            width: 150px;
            left: 160px;
        }
    }

    @media screen and (max-width: 515px) {
        div.tmc_form_step_data:after {
            width: 130px;
        }
    }

    @media screen and (max-width: 474px) {
        div.tmc_form_step_data:after {
            width: 120px;
            left: 140px;
        }

        div.step_text_label_progress {
            display: block;
            margin-top: 15px;
        }
    }

    @media screen and (max-width: 395px) {
        div.tmc_form_step_data:after {
            display: none;
        }
    }
</style>
<section class="py-5 migration_company_form">
    <div class="container">
        <div class="row">
            <div class="tmc_form_container">
                <div class="row my-3">
                    <div class="col-6 d-flex justify-content-center align-items-center tmc_form_step_data1 tmc_form_step_data">
                        <span class="number_step">1</span>
                        <span class="name_step">Step 1</span>
                    </div>

                    <div class="col-6 d-flex justify-content-center align-items-center tmc_form_step_data2">
                        <span class="number_step">2</span>
                        <span class="name_step">Step 2</span>
                    </div>
                </div>
                <form action="" method="post" id="tmc_form_data">
                    <div class="phase1a hide_form_data">
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6 step_text_label">
                                <p class="emp_form_sub_heading mb-1">Step 01</p>
                                <h4 class="my-0">Enquiry Form for Corporates and Individuals</h4>
                            </div>
                            <div class="col-12 col-sm-6 col-md-6 step_text_label_progress">
                                <div>
                                    <p class="emp_form_sub_heading">Progression</p>
                                    <div class="progress_bar_steps"></div>
                                    <p class="progree_count">1% Complete</p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label for="fname" class="form-label">First name</label>
                                    <input type="text" class="form-control" id="fname" placeholder="First name" name="fname">
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label for="lname" class="form-label">Last name</label>
                                    <input type="text" class="form-control" id="lname" placeholder="Last name" name="lname">
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="email" placeholder="Enter Email" name="email">
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label for="phno" class="form-label">Phone number</label>
                                    <div class="phone_number_containes">
                                        <input type="tel" id="phone-number" name="phone_number" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <p class="mb-1">Are you a :</p>
                                <div class="d-flex">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="areyou_a" id="corporate_type" value="Corporate">
                                        <label class="form-check-label" for="corporate_type">
                                            Corporate
                                        </label>
                                    </div>
                                    <div class="form-check mx-3">
                                        <input class="form-check-input" type="radio" name="areyou_a" id="candidate_type" value="Candidate">
                                        <label class="form-check-label" for="candidate_type">
                                            Candidate
                                        </label>
                                    </div>
                                </div>

                            </div>
                            <div class="mb-3 display_form_buttons">
                                <button type="button" class="btn btn-secondary float-end px-4 btn_color btn_dsp_submit" id="caledly_btn" next_page="phase1a">Save & Continue</button>
                            </div>
                        </div>
                    </div>

                    <div class="depend_corporate_form hide_form_data">
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 step_text_label">
                                <p class="emp_form_sub_heading mb-3">Step 02</p>
                                <h4 class="my-0">Enquiry Form for Corporate</h4>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 step_text_label_progress">
                                <div>
                                    <p class="emp_form_sub_heading">Progression</p>
                                    <div class="progress_bar_steps"></div>
                                    <p class="progree_count">50% Complete</p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        <h5 class="py-3">Corporate Form</h5>
                        <div class="row">
                            <div class="mb-3">
                                <label for="company_name" class="form-label">Company Name</label>
                                <input type="text" class="form-control" id="company_name" placeholder="Enter Company Name" name="company_name">
                            </div>
                            <div>
                                <p class="mb-1">Enquiry For:</p>
                                <div class="d-flex">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="corporate_enquiry_form" id="healthcare_solution" value="Healthcare Recruitment Solutions">
                                        <label class="form-check-label" for="healthcare_solution">
                                            Healthcare Recruitment Solutions
                                        </label>
                                    </div>
                                    <div class="form-check mx-3">
                                        <input class="form-check-input" type="checkbox" name="corporate_enquiry_form" id="corporate_training" value="Group Language Training">
                                        <label class="form-check-label" for="corporate_training">
                                            Corporate Group Language Training
                                        </label>
                                    </div>
                                </div>
                                <small>(please feel free to select both options and provide additional information for each in the same form.)</small>
                            </div>
                            <div class="healthcare_recruitment_sol_extra hide_extra">
                                <div class="col-12 my-3">
                                    <label for="country_employment" class="form-label">Country of Employment</label>
                                    <input type="text" class="form-control" id="country_employment" placeholder="Enter Country of Employment" name="country_employment">
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="corporate_ message" class="form-label">Message</label>
                                    <textarea class="form-control" id="corporate_ message" name="corporate_message" rows="4"></textarea>
                                </div>
                            </div>
                            <div class="corporate_group_lang_extra hide_extra">
                                <div class="row">
                                    <div class="col-12 mt-3">
                                        <p class="mb-1">Which language are you looking for training in</p>
                                        <select class="form-select mb-3" name="corporate_select_language">
                                            <option selected>Select Language</option>
                                            <option value="French">French</option>
                                            <option value="German">German</option>
                                            <option value="Japanese">Japanese</option>
                                            <option value="Spanish">Spanish</option>
                                            <option value="Korean">Korean</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="specific_language">
                                        <input type="text" class="form-control" id="specific_language" placeholder="Enter Specific Language" name="specific_language">
                                    </div>
                                    <div class="col-12 mt-3">
                                        <p class="mb-1">What level of language training are you looking for</p>
                                        <select class="form-select" name="corporate_select_language_level">
                                            <option selected>Select Level</option>
                                            <option value="Beginer">Beginner</option>
                                            <option value="Intermediate">Intermediate</option>
                                            <option value="Advanced">Advanced</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="my-5">
                                <button type="button" class="btn btn-secondary float-end px-4 btn_color calendy_btn_url btn_dsp_submit">Save &
                                    Continue</button>
                            </div>
                        </div>
                    </div>

                    <div class="depend_individual_form hide_form_data">
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 step_text_label">
                                <p class="emp_form_sub_heading  mb-1">Step 02</p>
                                <h4 class="my-0">Enquiry Form for Individuals</h4>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 step_text_label_progress">
                                <div>
                                    <p class="emp_form_sub_heading">Progression</p>
                                    <div class="progress_bar_steps"></div>
                                    <p class="progree_count">50% Complete</p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="row">
                            <div>
                                <p class="mb-1">Enquiry For:</p>
                                <div class="d-flex mb-0">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="individual_enquiry" id="individual_career_opportunities" value="Career Opportunities">
                                        <label class="form-check-label" for="individual_career_opportunities">
                                            Career Opportunities
                                        </label>
                                    </div>
                                    <div class="form-check mx-3">
                                        <input class="form-check-input" type="checkbox" name="individual_enquiry" id="language_training" value="Language Training">
                                        <label class="form-check-label" for="language_training">
                                            Language Training
                                        </label>
                                    </div>
                                </div>
                                <small>(please feel free to select both options and provide additional information for each in the same form.)</small>
                            </div>
                            <div class="individual_career_opportunities_extra hide_extra">
                                <div class="col-12 mb-3">
                                    <label for="work_experience" class="form-label">Work Experience</label>
                                    <input type="text" class="form-control" name="work_experience" id="work_experience" placeholder="Work Experience">
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="highest_education_qualification" class="form-label">Highest Education
                                        Qualification</label>
                                    <input type="text" class="form-control" name="highest_education" id="highest_education_qualification" placeholder="Highest Education Qualification">
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="upload_resume">Upload your Resume/CV</label>
                                    <input type="file" name="upload_resume" id="upload_resume" class="form-control">
                                </div>
                            </div>

                            <div class="individual_group_lang_extra hide_extra">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <p class="mb-1">Which language are you looking to learn</p>
                                        <select class="form-select mb-3" name="individual_select_language">
                                            <option selected>Select Language</option>
                                            <option value="French">French</option>
                                            <option value="German">German</option>
                                            <option value="Japanese">Japanese</option>
                                            <option value="Spanish">Spanish</option>
                                            <option value="Korean">Korean</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <div class="individual_specific_language mb-3">
                                            <input type="text" class="form-control" id="individual_specific_language" placeholder="Enter Specific Language" name="individual_specific_language">
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <p class="mb-1">What level of language training are you looking for</p>
                                        <select class="form-select mb-3" name="individual_select_language_level">
                                            <option selected>Select Level</option>
                                            <option value="Beginer">Beginner</option>
                                            <option value="Intermediate">Intermediate</option>
                                            <option value="Advanced">Advanced</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="language_goal">What is your learning goal?</label>
                                        <div class="row">
                                            <div class="col-12 col-sm-12 col-md-6">
                                                <div class="form-check form-check-inline mb-2">
                                                    <input class="form-check-input" type="checkbox" id="fluent_speak" name="learning_goal" value="Speaking Fluency">
                                                    <label class="form-check-label" for="fluent_speak">Speaking
                                                        Fluency</label>
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-12 col-md-6">
                                                <div class="form-check form-check-inline mb-2">
                                                    <input class="form-check-input" type="checkbox" id="professional_communication" name="learning_goal" value="Professional Communication">
                                                    <label class="form-check-label" for="professional_communication">Professional
                                                        Communication</label>
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-12 col-md-6">
                                                <div class="form-check form-check-inline mb-2">
                                                    <input class="form-check-input" type="checkbox" id="writing_skills" name="learning_goal" value="Writing/Translation skills">
                                                    <label class="form-check-label" for="writing_skills">Writing/Translation skills</label>
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-12 col-md-6">
                                                <div class="form-check form-check-inline mb-2">
                                                    <input class="form-check-input" type="checkbox" id="overall_language" name="learning_goal" value="Overall Language Proficiency">
                                                    <label class="form-check-label" for="overall_language">Overall
                                                        Language Proficiency</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="my-5">
                                <button type="button" class="btn btn-secondary float-end px-4 btn_color calendy_btn_url btn_dsp_submit">Save &
                                    Continue</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>




<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $formData = json_decode($input, true);

    if (isset($formData['tmc_form_data_updated'])) {
        $formDataUpdated = $formData['tmc_form_data_updated'];

        // Process form data (e.g., save to database)
        // ...

        // Prepare email content
        $to = 'symentix.pooja@gmail.com'; // Replace with your email
        $from = 'wordpress@themigration.company';
        $subject = 'Form Submission';
        $headers = 'From: $from ' . "\r\n" .
            'Reply-To: no-reply@example.com' . "\r\n" .
            'X-Mailer: PHP/' . phpversion();

        $message = "Form Data:\n\n";
        foreach ($formDataUpdated as $key => $value) {
            $message .= "$key: $value\n";
        }

        // Send email
        if (mail($to, $subject, $message, $headers)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send email.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Form data is missing.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
















<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone-number");
    var telInput = window.intlTelInput(input, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
        separateDialCode: true,
        initialCountry: "auto",
        hiddenInput: "phone",
        geoIpLookup: function(callback) {
            $.get('https://ipinfo.io', function() {}, "jsonp").always(function(resp) {
                var countryCode = (resp && resp.country) ? resp.country : "tr";
                callback(countryCode);
            });
        },
    });

    input.addEventListener("input", function() {
        // Get the selected country data and extract the dial code
        const selectedCountryData = telInput.getSelectedCountryData();
        const dialCode = selectedCountryData.dialCode;
        var dialcode_number = "+" + dialCode + " " + input.value;
        localStorage.setItem("phone_number", dialcode_number);
    });



    jQuery(document).on("click", "#caledly_btn", function(e) {
        e.preventDefault();
        var are_you_a = localStorage.getItem("areyou_a");
        if (are_you_a == "Corporate") {
            jQuery("div.phase1a").hide();
            jQuery("div.depend_corporate_form").show();
        }

        if (are_you_a == "Candidate") {
            jQuery("div.phase1a").hide();
            jQuery("div.depend_individual_form").show();
        }
    });

    $('input[name="corporate_enquiry_form"][type="checkbox"]').on("change", function(e) {
        e.preventDefault();
        var value = $(this).val();

        // Check if both checkboxes are checked
        var healthcareRecruitmentChecked = $('input[name="corporate_enquiry_form"][value="Healthcare Recruitment Solutions"]:checked').length > 0;
        var groupLanguageTrainingChecked = $('input[name="corporate_enquiry_form"][value="Group Language Training"]:checked').length > 0;


        if (healthcareRecruitmentChecked && groupLanguageTrainingChecked) {
            // Show the additional option here
            $("div.healthcare_recruitment_sol_extra").show();
            $("div.corporate_group_lang_extra").show();
        } else if (healthcareRecruitmentChecked) {
            $("div.healthcare_recruitment_sol_extra").show();
            $("div.corporate_group_lang_extra").hide();
        } else if (groupLanguageTrainingChecked) {
            $("div.corporate_group_lang_extra").show();
            $("div.healthcare_recruitment_sol_extra").hide();
        } else {
            $("div.corporate_group_lang_extra").hide();
            $("div.healthcare_recruitment_sol_extra").hide();
        }
    });

    $('input[name="individual_enquiry"][type="checkbox"]').on("change", function(e) {
        e.preventDefault();
        var careerOpportunitiesChecked = $('input[name="individual_enquiry"][value="Career Opportunities"]:checked').length > 0;
        var languageTrainingChecked = $('input[name="individual_enquiry"][value="Language Training"]:checked').length > 0;

        var value = $(this).val();

        if (careerOpportunitiesChecked && languageTrainingChecked) {
            // Show the additional option here
            $("div.individual_group_lang_extra").show();
            $("div.individual_career_opportunities_extra").show();
        } else if (careerOpportunitiesChecked) {
            $("div.individual_career_opportunities_extra").show();
            $("div.individual_group_lang_extra").hide();
        } else if (languageTrainingChecked) {
            $("div.individual_career_opportunities_extra").hide();
            $("div.individual_group_lang_extra").show();
        } else {
            $("div.individual_group_lang_extra").hide();
            $("div.individual_career_opportunities_extra").hide();
        }
        // alert(value);
    });

    $('select[name="corporate_select_language"]').on("change", function(e) {
        e.preventDefault();
        var select_val = $(this).val();
        if (select_val == "Other") {
            $("div.specific_language").show();
        }

        if (select_val != "Other") {
            $("div.specific_language").hide();
            jQuery("#specific_language").val("");
        }
    });

    $('select[name="individual_select_language"]').on("change", function(e) {
        e.preventDefault();
        var select_val = $(this).val();
        if (select_val == "Other") {
            $("div.individual_specific_language ").show();
        }

        if (select_val != "Other") {
            $("div.individual_specific_language ").hide();
            jQuery("#individual_specific_language ").val("");
        }
    });

    tmc_form_data = [];

    jQuery('input[type="text"], input[type="radio"], textarea').on("change", function() {
        localStorage.setItem($(this).attr("name"), $(this).val());
        var name_attr = $(this).attr("name");
        var val_attr = $(this).val();

        tmc_form_data.push({
            key: name_attr,
            value: val_attr
        });
    });

    $(document).ready(function() {
        var file_upload_url = [];

        function handleFileUpload(inputId) {
            $(inputId).on('change', function() {
                var file_data = $(this).prop('files')[0];
                var keyname = $(this).attr("name");

                // Check if a file was selected
                if (!file_data) {
                    return;
                }

                // Check file type (accept only PDF)
                if (file_data.type !== 'application/pdf') {
                    alert('Please select a PDF file.');
                    // Clear the file input field
                    $(this).val('');
                    return;
                }

                // Check file size (limit to 5MB)
                if (file_data.size > 5 * 1024 * 1024) { // 5MB in bytes
                    alert('File size should be less than 5MB.');
                    // Clear the file input field
                    $(this).val('');
                    return;
                }

                var form_data = new FormData();
                form_data.append(inputId, file_data);



                $.ajax({
                    url: '/wp-json/custom/v1/upload', // Change the URL to your API endpoint
                    method: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // Handle success response here
                        // console.log(response);
                        localStorage.setItem("upload_resume", response.file_url);

                        tmc_form_data["upload_resume"] = response.file_url;
                        // console.log(file_upload_url);
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        // Handle error here
                        console.error(xhr, textStatus, errorThrown);
                    }
                });
            });
        }

        // Call the function for each file input field
        handleFileUpload('#upload_resume');
    });

    $(document).on("click", "button.calendy_btn_url", function(e) {
        e.preventDefault();
        $.each($("#tmc_form_data").serializeArray(), function(index, field) {
            // Check if the field has a value and is not empty
            // Check if the field is an array (e.g., checkboxes)
            if (tmc_form_data[field.name]) {
                tmc_form_data[field.name] += ", " + field.value;
            } else {
                tmc_form_data[field.name] = field.value;
            }
        });

        var formData = {}
        formData['upload_resume'] = localStorage.getItem("upload_resume");

        $.each($("#tmc_form_data").serializeArray(), function(index, field) {
            // formData[field.name] = field.value;
            // Check if the field is an array (e.g., checkboxes)
            if (formData[field.name]) {
                formData[field.name] += ", " + field.value;
            } else {
                formData[field.name] = field.value;
            }
        });
        $.each(tmc_form_data, function(index, item) {
            formData[item.key] = item.value
        });



        // $.ajax({
        //     url: '/wp-json/custom/v1/tmc-form', // Adjust the URL based on your namespace and endpoint
        //     type: 'POST',
        //     dataType: 'json',
        //     data: {
        //         tmc_form_data_updated: formData,
        //     },
        //     success: function(response) {
        //         console.log(response);
        //         var are_you_a = localStorage.getItem("areyou_a");
        //         if (are_you_a == "Corporate") {
        //             alert("Redirecting to you calendly");
        //             setTimeout(function() {
        //                 window.location.href = "https://calendar.app.google/zawV8XzbKagvDZQC8";
        //             }, 1000);
        //         } else {
        //             setTimeout(function() {
        //                 window.location.href = window.location.origin + "/form_submitted_successfully/";
        //             }, 1000);
        //         }
        //         // Add any additional actions you want to perform on success
        //     },
        //     error: function(error) {
        //         console.error(error);
        //         // Handle errors here
        //     }
        // });




        $.ajax({
            url: '/wp-json/custom/v1/tmc-form', // Adjust the URL based on your namespace and endpoint
            type: 'POST',
            dataType: 'json',
            data: {
                tmc_form_data_updated: formData,
            },
            success: function(response) {
                console.log(response);
                var are_you_a = localStorage.getItem("areyou_a");
                if (are_you_a == "Corporate") {
                    alert("Redirecting to you calendly");
                    setTimeout(function() {
                        window.location.href = "https://calendar.app.google/zawV8XzbKagvDZQC8";
                    }, 1000);
                } else {
                    // setTimeout(function() {
                    //     window.location.href = window.location.origin + "/form_submitted_successfully/";
                    // }, 1000);
                    console.log('Form Submit Successfully');
                }
                if (response.status === 'success') {
                    console.log('Email sent successfully.');
                } else {
                    console.error('Failed to send email: ' + response.message);
                }
            },
            error: function(error) {
                console.error(error);
                // Handle errors here
            }
        });











        console.log("Data");
        console.log(tmc_form_data_updated);
    });

    jQuery(document).on("click", "div.tmc_form_step_data1", function() {
        jQuery("div.phase1a").show();
        jQuery("div.depend_corporate_form").hide();
        jQuery("div.depend_individual_form").hide();
    });
</script>
<?php
get_footer();
