jQuery('.slider-imageslist1').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 1000,
});

jQuery('.slide_home_page_data').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 5000,
    arrows: true,
    responsive: [
        {
            breakpoint: 1024,
            settings: {
                arrows: false,
            }
        },
        {
            breakpoint: 767,
            settings: {
                arrows: false,
            }
        },
        {
            breakpoint: 480,
            settings: {
                arrows: false,
            }
        }
    ]
});

jQuery('.award_images_slider').slick({
    infinite: true,
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 1000,
    dots: false,
    arrows: false,
    responsive: [
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1,
                infinite: true,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
                infinite: true,
            }
        }
    ]
});

jQuery('.partner_logo').slick({
    infinite: true,
    slidesToShow: 5,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 1000,
    dots: false,
    arrows: false,
    responsive: [
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1,
                infinite: true,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
                infinite: true,
            }
        }
    ]
});

jQuery('.pravasi_img_slider').slick({
    dots: false,
    infinite: true,
    speed: 500,
    fade: true,
    cssEase: 'linear',
    autoplay: true,
    autoplaySpeed: 1000,
    dots: false,
    arrows: false,
});

jQuery(document).ready(function () {
    const currentPath = window.location.pathname;
    jQuery('.nav-link').each(function () {
        const href = $(this).attr('href');
        if (currentPath === href) {
            jQuery(this).addClass('active');
        }
    });
});

// Tab view logic
jQuery(document).ready(function () {
    // Initialize the current tab index
    var currentTabIndex = 0;

    // Show the initial tab
    showTab(currentTabIndex);

    // Previous button click event
    jQuery("#prevBtn").click(function () {
        if (currentTabIndex > 0) {
            currentTabIndex--;
            showTab(currentTabIndex);
        }
    });

    // Next button click event
    jQuery("#nextBtn").click(function () {
        if (currentTabIndex < jQuery(".we_offer_tab_btn").length - 1) {
            currentTabIndex++;
            showTab(currentTabIndex);
        }
    });

    // Function to show the specified tab
    function showTab(index) {
        jQuery(".we_offer_tab_btn").removeClass("active");
        jQuery(".tab-pane").removeClass("show active");

        jQuery(jQuery(".we_offer_tab_btn")[index]).addClass("active");
        jQuery(jQuery(".tab-pane")[index]).addClass("show active");
    }
});


jQuery(document).ready(function () {
    jQuery("#subscribe-form").submit(function (event) {
        // event.preventDefault(); // Prevent the default form submission
        // Simulate form submission success (replace this with actual form submission code)
        var isSuccess = true; // Replace with your actual success condition

        if (isSuccess) {
            alert("Thank you for subscribing to our newsletter!");
            // You can also perform any other actions here upon successful submission
        } else {
            // Handle submission failure if needed
        }
    });
});