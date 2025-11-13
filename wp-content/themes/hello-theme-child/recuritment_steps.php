<div class="row">
    <div class="col-12 col-sm-12 col-md-6">
        <div class="recruitment_modal_image_text">
            <div class="recritment_modal_steps_container">
                <div class="step_details_container step_details_container_recur_1" id="step_details_container_recur_1">
                    <div class="step_count">1</div>
                    <div class="step_details">
                        <span class="step_sub_heading">Step 1</span>
                        <p class="step_title">Client Requirement</p>
                        <p class="step_desc">Collect employer details and job description</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="step_details_container step_details_container_recur_2" id="step_details_container_recur_2">
                    <div class="step_count">2</div>
                    <div class="step_details">
                        <span class="step_sub_heading">Step 2</span>
                        <p class="step_title">Candidate Search</p>
                        <p class="step_desc">Receive & sort resumes based on clear filters & client specifications</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="step_details_container step_details_container_recur_3" id="step_details_container_recur_3">
                    <div class="step_count">3</div>
                    <div class="step_details">
                        <span class="step_sub_heading">Step 3</span>
                        <p class="step_title">Screening & Shortlisting.</p>
                        <p class="step_desc">Present shortlisted candidates' resumes to the client for
                            selection/rejection</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="step_details_container step_details_container_recur_4" id="step_details_container_recur_4">
                    <div class="step_count">4</div>
                    <div class="step_details">
                        <span class="step_sub_heading">Step 4</span>
                        <p class="step_title">Selection</p>
                        <p class="step_desc">Candidate confirmation and Employment Contract</p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="step_details_container step_details_last step_details_container_recur_5"
                    id="step_details_container_recur_5">
                    <div class="step_count">5</div>
                    <div class="step_details">
                        <span class="step_sub_heading">Step 5</span>
                        <p class="step_title">Language Training</p>
                        <p class="step_desc">Preparing them to clear the International exam for the requisite levels</p>
                    </div>
                </div>
            </div>
            <div class="recruitment_btn_contains">
                <a href="<?php echo get_home_url() . '/tmc-form'; ?>" class="btn_recruitment_btn">Corporate Enquiry</a>
                <a href="<?php echo get_home_url() . '/tmc-form'; ?>" class="btn_recruitment_btn">Candidate Enquiry</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 text-center">
        <img src="https://themigration.company/wp-content/uploads/2023/10/rafiki12-65277b357251e.webp" alt="Hiring Image"
            class="img-fluid hiring_image_size recuritment_image_size" width="400" height="200">
        <h2 class="requirement_heading text-center">Client Requirement</h2>
        <p class="requirement_content text-start">In this first step, we work closely with clients to understand their
            hiring needs. We then create a comprehensive job description outlining the role, qualifications, timeline
            and other details about the job opening.</p>
    </div>
</div>

<script>
    jQuery(document).ready(function ($) {
        $(".step_details_container").on("mouseenter", function () {
            // You can perform any actions you want here
            var id = $(this).attr("id");
            if (id == "step_details_container_recur_1") {
                $("img.recuritment_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki12-65277b357251e.webp");
                $("h2.requirement_heading").text("Client Requirement");
                $("p.requirement_content").text("In this first step, we work closely with clients to understand their hiring needs. We then create a comprehensive job description outlining the role, qualifications, timeline and other details about the job opening.");
            }

            if (id == "step_details_container_recur_2") {
                $("img.recuritment_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki33-65277b362d45d.webp");
                $("h2.requirement_heading").text("Candidate Search");
                $("p.requirement_content").text("Once the job description is finalised, we circulate it through various channels and search through our internal database to filter the best profiles for the client’s specific requirements.");
            }

            if (id == "step_details_container_recur_3") {
                $("img.recuritment_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki555-65277b36bea86.webp");
                $("h2.requirement_heading").text("Screening & Shortlisting");
                $("p.requirement_content").text("Through our streamlined screening process, we’ll match the most promising candidate with the client, highlighting how the candidate’s qualifications and skills align with the job requirements.");
            }

            if (id == "step_details_container_recur_4") {
                $("img.hiring_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki334-65277b37a1a68.webp");
                $("h2.requirement_heading").text("Selection");
                $("p.requirement_content").text("Once the client has been selected, we facilitate the candidate’s confirmation, salary negotiation, and employment contract preparation for a successful job hire!");
            }

            if (id == "step_details_container_recur_5") {
                $("img.hiring_image_size").attr("src","https://themigration.company/wp-content/uploads/2023/10/rafiki44-65277b361aa89.webp");
                $("h2.requirement_heading").text("Language Training");
                $("p.requirement_content").text("As an add-on service, we coordinate with the client to identify the language level required for the job roles; candidates begin their language training, preparing them to clear the International exam for the requisite levels.");
            }
        });
    });
</script>