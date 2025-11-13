<div class="row">
    <div class="col-12 col-sm-12 col-md-6 text-center">
        <img src="https://themigration.company/wp-content/uploads/2023/10/group-1000003281-65277d078d317.webp" alt="Hiring Image"
            class="img-fluid hiring_image_size language_image_size " width="400" height="200">
        <h2 class="language_heading text-center">Identify Language Level</h2>
        <p class="language_content text-start">We understand the language proficiency needs of the candidate based on the language skills needed for their intended jobs, requirements set by employers and the candidate’s current knowledge. We identify the language levels needed, often aligned with the Common European Framework of Reference for Languages (CEFR). For instance, most candidates might need to reach a B2 level to speak the language effectively in the workplace.</p>
    </div>
    <div class="col-12 col-sm-12 col-md-6">
        <div class="recritment_modal_steps_container">
            <div class="step_details_container" id="language_detail_container1">
                <div class="step_count">1</div>
                <div class="step_details">
                    <span class="step_sub_heading">Step 1</span>
                    <p class="step_title">Identify Language Level</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="step_details_container" id="language_detail_container2">
                <div class="step_count">2</div>
                <div class="step_details">
                    <span class="step_sub_heading">Step 2</span>
                    <p class="step_title">Customised Training Plan</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step_details_container" id="language_detail_container3">
                <div class="step_count">3</div>
                <div class="step_details">
                    <span class="step_sub_heading">Step 3</span>
                    <p class="step_title">Live Instructor Training & WhatsApp Bot</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="step_details_container" id="language_detail_container4">
                <div class="step_count">4</div>
                <div class="step_details">
                    <span class="step_sub_heading">Step 4</span>
                    <p class="step_title">Progress Tracking & Evaluation</p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="step_details_container step_details_last" id="language_detail_container5">
                <div class="step_count">5</div>
                <div class="step_details">
                    <span class="step_sub_heading">Step 5</span>
                    <p class="step_title">Exam Preparation & Certification</p>
                </div>
            </div>
        </div>
        <div class="recruitment_btn_contains">
            <a href="<?php echo get_home_url() . '/tmc-form'; ?>" class="btn_recruitment_btn">Corporate Enquiry</a>
            <a href="<?php echo get_home_url() . '/tmc-form'; ?>" class="btn_recruitment_btn">Individual Enquiry</a>
        </div>
    </div>
</div>
<script>
    jQuery(document).ready(function ($) {
        $(".step_details_container").on("mouseenter", function () {
            // You can perform any actions you want here
            var id = $(this).attr("id");
            if (id == "language_detail_container1") {
                $("img.language_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/group-1000003281-65277d078d317.webp");
                $("h2.language_heading").text("Identify Language Level");
                $("p.language_content").text("We understand the language proficiency needs of the candidate based on the language skills needed for their intended jobs, requirements set by employers and the candidate’s current knowledge. We identify the language levels needed, often aligned with the Common European Framework of Reference for Languages (CEFR). For instance, most candidates might need to reach a B2 level to speak the language effectively in the workplace.");
            }

            if (id == "language_detail_container2") {
                $("img.language_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki2-65277d0844c97.webp");
                $("h2.language_heading").text("Customised Training Plan");
                $("p.language_content").text(" We work with our training instructors to create a bespoke course plan for the candidates based on their language fluency needs. For corporate training, we customise the learning plan to be geared towards the client’s specific goals for language learning, for instance, intensive certification training, improving spoken language skills, etc.");
            }

            if (id == "language_detail_container3") {
                $("img.language_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki44-65277b361aa89.webp");
                $("h2.language_heading").text("Live Instructor Training & Whatsapp Bot");
                $("p.language_content").text("Candidates will begin their live, instructor-led language classes, supplemented by course material, access to recorded lectures, and our Whatsapp learning assistant bot.");
            }

            if (id == "language_detail_container4") {
                $("img.language_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafikiwe-65277d09d6762.webp");
                $("h2.language_heading").text("Progress Tracking & Evaluation");
                $("p.language_content").text("We’ll conduct regular assessments and an internal evaluation at the end of each language level to assess the candidate’s progress.");
            }

            if (id == "language_detail_container5") {
                $("img.language_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki4-65277d0911ec4.webp");
                $("h2.language_heading").text("Exam Preparation & Certification");
                $("p.language_content").text("Based on the requirements of the corporate client/candidate, our trainers will receive specialised exam preparation, helping them to successfully clear the international language exam/equivalent certificate that they need for their desired job. These are typically B1-B2 level international exams in the chosen language.");
            }
        });
    });
</script>