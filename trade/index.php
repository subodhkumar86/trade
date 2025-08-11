<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeFinder - India's No. 1 Trade Finder</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts - Inter and Manrope -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Manrope', sans-serif; /* Set Manrope as default for entire body */
            background-color: #0F0F0F; /* Dark background matching screenshots */
            color: #E0E0E0; /* Light text color */
            overflow-x: hidden; /* Prevent horizontal scroll on some elements */
        }

        .bann_gradient {
            background: linear-gradient(90deg, #FDCB38 0%, #FF9900 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: animateGradient 5s ease infinite;
        }

        @keyframes animateGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .main_header_text {
            font-size: 3.5rem; /* Adjust as needed */
            line-height: 1.1;
            font-weight: 800;
        }

        .homepagebutton {
            border-radius: 10px;
            padding: 1rem 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2); /* Added subtle shadow */
        }

        .homepagebutton.login:hover {
            transform: translateY(-3px);
            box-shadow: #3C7EF1 0px 5px 20px 2px;
        }

        .homepagebutton.buynow:hover {
            background-color: #3C7EF1;
            color: #FFFFFF;
            box-shadow: #3C7EF1 0px 5px 20px 2px;
        }

        .reelCard {
            min-width: 250px;
            height: 380px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            background-color: #232323;
            display: flex;
            flex-direction: column;
            justify-content: flex-end; /* Align content to bottom */
            align-items: center;
            padding: 0; /* Remove padding from card itself to allow overlay to control it */
            box-shadow: 0 10px 25px rgba(0,0,0,0.4); /* Added deeper shadow */
        }

        .reelCard .video-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .reelCard video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .reelCard .reel-content-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 1rem; /* Padding inside the overlay */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            z-index: 2; /* Above video */
            background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0)); /* Gradient overlay */
            padding-top: 4rem; /* Extend gradient upwards */
        }

        .reelCard .titleText {
            color: #E0E0E0;
            text-align: center;
            font-size: 18px;
            line-height: 30px;
            max-width: 180px;
            font-weight: 600;
            margin-bottom: 0.5rem; /* Space between title and logo */
        }

        .reelCard .img_logo {
            background-color: #232323;
            padding: 0.5rem;
            border-radius: 5px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.3);
            z-index: 3; /* Ensure it's above video and text */
        }
        .reelCard .img_logo img {
            width: 50px;
            height: 50px;
        }

        /* Hide scrollbar for Webkit browsers (Chrome, Safari) */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge, and Firefox */
        .hide-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }

        .article-container {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 5rem;
            padding: 2rem;
            background-color: #1A1A1A;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4); /* Consistent shadow */
        }

        .article-container.article-rev {
            flex-direction: row-reverse;
        }

        .article-img1 img {
            max-width: 500px;
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .article-content h5 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #FDCB38; /* Highlight color for headings */
            margin-bottom: 1rem;
        }

        .article-content .points div {
            font-size: 1.625rem; /* 26px */
            font-weight: 700;
            color: #CEDFDF;
            margin-bottom: 1rem;
        }

        .service_text {
            background-color: #232323;
            padding: 25px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3); /* Added shadow */
            transition: transform 0.2s ease-in-out;
        }

        .service_text:hover {
            transform: translateY(-5px);
        }

        .service_text div:first-child {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .service_text h3 {
            color: #99B1BC;
            font-size: 18px;
            font-weight: 800;
        }

        .service_text p {
            color: #B1B1B1;
            font-weight: 700;
            font-size: 16px;
        }

        /* Pricing Section Specific Styles */
        .plan_container {
            background-color: #232323;
            border-radius: 20px;
            padding: 2rem; /* Adjusted padding */
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 700px; /* Increased width for two-column layout */
            max-width: 95%; /* Ensure responsiveness */
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            border: 2px solid #FDCB38; /* Highlight for Diamond plan */
            box-shadow: 0 0 30px rgba(253, 204, 56, 0.4);
        }

        .plan_container .limitedOffer {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translate(-50%, -50%); /* Center horizontally and move up */
            background-color: #FDCB38;
            color: #000;
            font-weight: bold;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-size: 0.875rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            z-index: 10;
        }

        .pricing-card-top-content {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Two columns */
            gap: 2rem;
            width: 100%;
            padding-top: 2rem; /* Space for the "Limited Offer" tag */
            padding-bottom: 2rem; /* Add padding to the bottom of the top content */
        }

        .pricing-features-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-right: 1rem;
        }

        .pricing-details-right {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative; /* For diamond image positioning */
        }

        .pricing-details-right .plan_text {
            font-size: 2.5rem;
            font-weight: 900;
            color: #FDCB38;
            margin-bottom: 0.5rem;
        }

        .pricing-details-right .price-info {
            margin-bottom: 1rem;
        }

        .pricing-details-right .price-label {
            font-size: 14px;
            color: #CECECE;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .pricing-details-right .price {
            font-size: 3rem;
            font-weight: 900;
            color: #E0E0E0;
        }

        .pricing-details-right .validity {
            font-size: 1.2rem;
            color: #E0E0E0;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .pricing-details-right .validity span {
            background-color: #80B5E6;
            color: #000000;
            border-radius: 5px;
            padding: 0.3rem 0.6rem;
            font-weight: 900;
            font-size: 1rem;
        }

        .pricing-details-right .buyNow {
            background-color: #3C7EF1;
            color: #FFFFFF;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.2rem;
            cursor: pointer;
            width: 80%; /* Adjusted width */
            max-width: 250px; /* Max width for button */
            text-align: center;
            margin-top: 1.5rem;
            box-shadow: #3C7EF1 0px 0px 15px 1px;
            transition: all 0.3s ease;
        }

        .pricing-details-right .buyNow:hover {
            transform: translateY(-3px);
            box-shadow: #3C7EF1 0px 5px 20px 2px;
        }

        .pricing-details-right .plan_img {
            position: absolute;
            top: 0;
            right: 0;
            width: 170px; /* Original size */
            height: 170px;
            transform: translate(30%, -30%); /* Move out slightly */
            z-index: 1; /* Behind text */
            opacity: 0.6; /* Slight transparency */
        }
        .pricing-details-right .plan_img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .tradeFinderFeatures-item {
            border: 1px solid #777777;
            border-radius: 10px;
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 10px; /* Padding for the item */
            background-color: #2A2A2A; /* Slightly lighter background for features */
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            transition: transform 0.2s ease-in-out;
            gap: 15px; /* Space between icon and text */
        }

        .tradeFinderFeatures-item:hover {
            transform: translateX(5px);
        }

        .tradeFinderFeatures-item .icon-wrapper {
            padding: 10px;
            border-radius: 8px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0; /* Prevent icon from shrinking */
        }
        .tradeFinderFeatures-item .icon-wrapper img {
            width: 40px;
            height: 40px;
        }
        .tradeFinderFeatures-item .feature-text {
            font-size: 18px;
            font-weight: 500;
            color: #E0E0E0;
        }

        .bottom-pricing-content {
            margin-top: 2rem;
            width: 100%;
            text-align: center;
            padding-top: 1rem;
            border-top: 2px solid rgba(125, 125, 125, 0.27);
        }

        .bottom-pricing-content .how-to-use-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: #CECECE;
            margin-bottom: 1.5rem;
        }

        .bottom-pricing-content .unlock-everything-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #E0E0E0;
            margin-bottom: 1rem;
        }

        .bottom-pricing-content #services_list {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); /* Adjusted for better spacing */
            gap: 15px;
            justify-items: start; /* Align items to start */
            text-align: left; /* Align text within items */
        }

        .bottom-pricing-content #services_list div {
            font-size: 1rem;
            font-weight: 500;
            color: #D3D3D3;
            display: flex;
            align-items: center;
            gap: 10px;
        }


        /* General sections below pricing */
        .flat-accordion2 {
            background-color: #232323;
            border-radius: 10px;
            margin-bottom: 1rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .toggle-title {
            padding: 1.5rem;
            cursor: pointer;
            font-size: 1.25rem;
            font-weight: 700;
            color: #E0E0E0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s ease;
        }

        .toggle-title:hover {
            background-color: #2A2A2A;
        }

        .toggle-title::after {
            content: '+';
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .flat-toggle2.active .toggle-title::after {
            content: '-';
            transform: rotate(180deg);
        }

        .toggle-content {
            padding: 0 1.5rem 1.5rem;
            color: #B1B1B1;
            font-size: 1rem;
            line-height: 1.6;
            display: none; /* Hidden by default */
        }

        .tf-card-box {
            background-color: #232323;
            border: 1px solid rgba(125, 125, 125, 0.27);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3); /* Added shadow */
            transition: transform 0.2s ease-in-out;
        }

        .tf-card-box:hover {
            transform: translateY(-5px);
        }

        .tf-card-box .author {
            display: flex;
            align-items: center;
            padding: 1rem;
        }

        .tf-card-box .author .avatar img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
        }

        .tf-card-box .author .info h6 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #E0E0E0;
        }

        .tf-card-box .card-media p {
            padding: 0 1rem 1rem;
            color: #B1B1B1;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Custom styles for Media Presence section */
        .our-media-presence {
            display: flex;
            flex-direction: column;
            gap: 50px; /* Space between media rows */
        }

        .our-media-presence .media1,
        .our-media-presence .media2 {
            display: flex;
            flex-wrap: wrap; /* Allow items to wrap */
            gap: 30px; /* Space between individual media logos */
            justify-content: center; /* Center logos horizontally */
            align-items: center;
            width: 100%; /* Ensure they take full width for wrapping */
        }

        .our-media-presence .tf-author-box {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #232323; /* Dark background for logos */
            padding: 10px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            transition: transform 0.2s ease-in-out;
        }

        .our-media-presence .tf-author-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.5); /* Enhanced shadow on hover */
        }

        .our-media-presence .tf-author-box img {
            filter: brightness(0.8); /* Slightly dim default for dark background */
            transition: filter 0.2s ease-in-out;
        }

        .our-media-presence .tf-author-box:hover img {
            filter: brightness(1); /* Full brightness on hover */
        }

        /* Specific styles for light/dark theme images, if needed for complex themes */
        .dark-theme-img { display: block; }
        .light-theme-img { display: none; }
        /* Add JS to toggle these based on theme if full theme switching is implemented */


        /* Custom styles for Broker section */
        .broker_container {
            margin: 100px auto;
        }

        .brokers_content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 2rem; /* Adjusted for consistent responsive spacing */
        }

        .brokers_content .text-left {
            font-size: 4rem; /* 64px */
            line-height: 1.25; /* 80px */
            font-weight: 700;
            flex-basis: 50%; /* Take half width on larger screens */
            min-width: 300px; /* Ensure text doesn't get too small */
        }

        #broker_images {
            flex-basis: 40%; /* Take remaining width */
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            min-height: 350px; /* Ensure space for the circle */
        }

        .broker_circle {
            border: 1px solid #555555;
            border-radius: 50%;
            width: 350px;
            height: 350px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 0 30px rgba(0,0,0,0.5); /* Added shadow to the circle */
        }

        .brokers_ani {
            position: absolute;
            background-color: #FFFFFF; /* White background for broker logos */
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
            width: 100px; /* Fixed size for broker logos */
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: brokerPulse 2s infinite alternate; /* Simple pulse animation */
        }

        .brokers_ani img {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
        }

        .brokers_ani1 { top: 25%; left: -10%; animation-delay: 0s; }
        .brokers_ani2 { top: 12%; right: -5%; animation-delay: 0.5s; }
        .brokers_ani3 { bottom: -10%; left: 45%; animation-delay: 1s; }

        .brokers_tradegini {
            position: absolute;
            bottom: 40%;
            left: 40%;
            border-radius: 50%;
            background-color: #3C7EF1; /* TradeFinder logo background */
            padding: 10px;
            width: 70px;
            height: 70px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
        }

        .brokers_tradegini img {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
        }

        .blackDot {
            position: absolute;
            background: #555555;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            animation: dotFade 3s infinite alternate;
        }

        .blackDot:nth-child(1) { bottom: 15%; left: 8%; animation-delay: 0s; }
        .blackDot:nth-child(2) { top: -2%; left: 35%; animation-delay: 1s; }
        .blackDot:nth-child(3) { bottom: 25%; right: 2%; animation-delay: 2s; }

        @keyframes brokerPulse {
            0% { transform: scale(1); }
            100% { transform: scale(1.05); }
        }

        @keyframes dotFade {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .main_header_text {
                font-size: 2.5rem;
            }
            .article-container {
                flex-direction: column;
            }
            .article-container.article-rev {
                flex-direction: column;
            }
            .article-content {
                text-align: center;
            }
            .article-content h5 {
                text-align: center !important;
                width: 100% !important;
            }
            .article-content .points div {
                justify-content: center;
            }
            .services_content {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)) !important;
            }
            #pricing_box {
                flex-direction: column;
                align-items: center;
            }
            .plan_container {
                width: 90%;
                margin-bottom: 2rem;
                min-height: auto; /* Allow height to adjust */
            }
            .pricing-card-top-content {
                grid-template-columns: 1fr; /* Stack columns on smaller screens */
                gap: 1rem;
                padding-top: 3rem; /* More space for limited offer */
            }
            .pricing-details-right .plan_img {
                position: relative; /* Make it flow with content */
                transform: none; /* Remove transform */
                margin-bottom: 1rem;
            }
            .plan_container .plan_img { /* Adjust for smaller screens */
                width: 100px;
                height: 100px;
            }
            .plan_container .limitedOffer {
                top: -15px; /* Adjust position for smaller screens */
            }
            .plan_container #plan_inner_content {
                padding-right: 0;
                align-items: center;
                text-align: center;
            }
            .testimonial-container .swiper-slide,
            .testimonial-container1 .swiper-slide {
                width: 90% !important; /* Make testimonials wider on smaller screens */
            }
            .brokers_content {
                flex-direction: column;
                text-align: center;
                gap: 50px;
            }
            .brokers_content .text-left {
                font-size: 3rem; /* Adjust font size for smaller screens */
                line-height: 1.2;
                flex-basis: auto;
            }
            #broker_images {
                flex-basis: auto;
                min-height: 280px; /* Adjust min-height for smaller circle */
            }
            .our-media-presence {
                gap: 30px;
            }
            .our-media-presence .media1,
            .our-media-presence .media2 {
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .main_header_text {
                font-size: 2rem;
            }
            #login23_content {
                grid-template-columns: 1fr !important;
            }
            .mob-base-wrp {
                height: 300px; /* Adjust height for mobile mockup container */
            }
            .two-mob {
                position: relative;
                width: 100%;
                height: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .two-mob img.first-mobile,
            .two-mob img.second-mobile {
                position: absolute;
                width: 45%; /* Adjust width to fit two images side-by-side */
                height: 100%;
                object-fit: contain; /* Ensure images are fully visible */
                top: 0;
            }
            .two-mob img.first-mobile {
                left: 5%; /* Adjust positioning */
            }
            .two-mob img.second-mobile {
                right: 5%; /* Adjust positioning */
            }
            .mobile_base {
                position: absolute;
                bottom: -20px; /* Adjust to sit below phones */
                width: 100%;
                left: 0;
                display: flex;
                justify-content: center;
            }
            .mobile_base img {
                width: 80%; /* Adjust size of the base image */
                height: auto;
            }
            .newloginpage23 {
                width: 90% !important;
            }
            .reelCard {
                min-width: unset;
                width: 90%;
            }
            .article-img1 img {
                max-width: 100%;
            }
            .article-content h5 {
                font-size: 2rem;
            }
            .article-content .points div {
                font-size: 1.2rem;
            }
            .service_text {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            .service_text div:first-child {
                margin-bottom: 10px;
            }
            .brokers_content .text-left {
                font-size: 2.5rem;
            }
            .broker_circle {
                width: 280px;
                height: 280px;
            }
            .brokers_ani {
                width: 80px;
                height: 80px;
            }
            .brokers_tradegini {
                width: 60px;
                height: 60px;
            }
            .blackDot {
                width: 15px;
                height: 15px;
            }
            .our-media-presence .tf-author-box {
                padding: 8px 15px;
            }
            .our-media-presence .tf-author-box img {
                width: 120px; /* Smaller logo sizes on mobile */
                height: auto;
            }
            .pricing-details-right .plan_img {
                width: 120px; /* Adjust size for mobile */
                height: 120px;
            }
        }

        /* Modal specific styles */
        .login-modal-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999; /* Ensure it's on top of other content */
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .login-modal-container.show {
            opacity: 1;
            visibility: visible;
        }

        .loginModal {
            background-color: #FFFFFF; /* Solid white background */
            border-radius: 25px;
            color: #000;
            box-shadow: 0 12px 15px 0 rgba(0,0,0,.25);
            margin: 1.2rem;
            padding: 2rem; /* Adjusted padding for a smaller look */
            position: relative;
            overflow-y: auto;
            animation-fill-mode: forwards!important;
            animation: modal-in 300ms ease 0s 1 normal none running;
            max-width: 380px; /* Adjusted max-width to make it smaller */
            width: 90%; /* Responsive width */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        @keyframes modal-in {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .loginModal h2 {
            font-size: 1.6rem; /* Slightly smaller heading */
            font-weight: 800; /* Bolder heading */
            margin-bottom: 1rem; /* More space below heading */
            color: #333; /* Darker color for better contrast */
        }

        .loginModal .loginModalContent {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px; /* Adjusted gap between elements */
            padding: 0.5rem 0; /* Adjusted padding */
            width: 100%; /* Take full width of modal */
        }

        .loginModal .tf-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px; /* Slightly smaller gap for icons */
            padding: 0.6rem 1.2rem; /* Adjusted padding for buttons */
            border-radius: 8px; /* More rounded corners */
            font-weight: 600; /* Bolder text */
            cursor: pointer;
            transition: all 0.3s ease;
            width: 90%; /* Make buttons wider */
            max-width: 200px; /* Max width for consistency */
            box-sizing: border-box;
            font-size: 0.95rem; /* Slightly smaller font size */
        }

        .loginModal .tf-button img {
            width: 20px; /* Slightly smaller icons */
            height: 20px;
            object-fit: contain;
        }

        .loginModal .tf-button.style-1 {
            background-color: #ffffff; /* White background for buttons */
            color: #222; /* Darker text for contrast */
            border: 1px solid #c0c0c0; /* Subtle border */
            box-shadow: 0 3px 8px rgba(0,0,0,0.08); /* Softer shadow */
        }

        .loginModal .tf-button.style-1:hover {
            background-color: #f5f5f5;
            box-shadow: 0 5px 12px rgba(0,0,0,0.12); /* Slightly more pronounced shadow on hover */
            transform: translateY(-1px); /* Slight lift effect */
        }

        .loginModal p {
            color: #555; /* Darker grey for body text */
            margin: 0.8rem 0; /* Adjusted margin for spacing */
        }

        .loginModal p.text-center {
            font-size: 12px; /* Adjusted font size */
            font-weight: 600; /* Bolder */
            margin-bottom: 0.8rem; /* Space below "SignIn with your Broker Account" */
        }

        .loginModal .broker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(70px, 1fr)); /* Responsive grid */
            gap: 8px; /* Adjusted gap between broker items */
            margin-top: 0.8rem;
            width: 90%; /* Adjust width of the grid */
            max-width: 300px; /* Max width for grid */
        }

        .loginModal .broker-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.7rem; /* Adjusted padding */
            border: 1px solid #e0e0e0; /* Lighter border */
            border-radius: 8px; /* More rounded corners */
            gap: 5px; /* Space between logo and text */
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: #ffffff; /* White background for broker items */
            color: #333;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06); /* Softer shadow */
        }

        .loginModal .broker-item:hover {
            background-color: #f0f0f0;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
            transform: translateY(-1px);
        }

        .loginModal .broker-item img {
            width: 22px; /* Smaller broker logos */
            height: 22px;
            object-fit: contain;
        }

        .loginModal .broker-item div {
            font-size: 12px; /* Slightly smaller font size */
            font-weight: 600; /* Bolder text */
        }

        .loginModalBottom {
            margin-top: 1.2rem; /* More space at the bottom */
            padding-top: 0.7rem; /* Padding above bottom content */
            border-top: 1px solid #eee; /* Light separator line */
            width: 100%;
        }

        .loginModalBottom p {
            font-size: 11px; /* Adjusted font size */
            color: #555; /* Darker color for bottom text */
        }

        .loginModal .widget-social ul {
            justify-content: center; /* Center social icons */
            margin-top: 0.7rem; /* More space above social icons */
        }

        .loginModal .widget-social a {
            background: #e0e0e0; /* Lighter background for social icons */
            color: #333; /* Darker color for social icons */
        }

        .loginModal .widget-social a:hover {
            background: #d0d0d0; /* Darker on hover */
        }

        .react-responsive-modal-closeButton {
            position: absolute;
            top: 8px; /* Adjusted position */
            right: 8px; /* Adjusted position */
            border: none;
            background: none;
            cursor: pointer;
            padding: 5px; /* Smaller clickable area */
            border-radius: 50%;
            transition: background-color 0.2s ease;
            color: #555; /* Dark color for close button */
        }

        .react-responsive-modal-closeButton:hover {
            background-color: rgba(0, 0, 0, 0.1);
            color: #333;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="bg-[#1A1A1A] text-white p-4 shadow-lg">
        <div class="themesflat-container mx-auto max-w-7xl flex justify-between items-center">
            <div class="flex items-center">
                <!-- Updated logo structure for header -->
                <a href="/" rel="home" class="flex items-center gap-2">
                    <img src="./assets/images/logo/logo_black.svg" alt="logo" class="max-h-10 h-auto block">
                    <img title="TradeFinder Logo" alt="logo" loading="lazy" width="175" height="72" decoding="async" class="dark-theme-img" src="./assets/images/logo/tradefinder_black.svg" style="color: transparent; max-width: 175px;">
                </a>
            </div>
            <nav class="hidden md:flex space-x-6">
                <a href="#" class="hover:text-yellow-400 transition-colors">Home</a>
                <a href="#" class="hover:text-yellow-400 transition-colors">Features</a>
                <a href="#" class="hover:text-yellow-400 transition-colors">Pricing</a>
                <a href="#" class="hover:text-yellow-400 transition-colors">Testimonials</a>
                <a href="#" class="hover:text-yellow-400 transition-colors">Contact</a>
            </nav>
            <div class="hidden md:flex space-x-4">
                <button class="homepagebutton login bg-blue-500 text-white shadow-blue-500/50 hover:shadow-blue-500/80 font-semibold text-sm flex items-center justify-center gap-1 py-2 px-4" id="headerLoginBtn">
                    <svg viewBox="0 0 900 1000" fill="currentColor" height="18" width="18"><path d="M800 50c28 0 51.667 9.667 71 29s29 43 29 71v700c0 26.667-9.667 50-29 70s-43 30-71 30H350c-26.667 0-49.667-10-69-30s-29-43.333-29-70V750h98v100h450V150H350v150h-98V150c0-28 9.667-51.667 29-71s42.333-29 69-29h450M450 720V600H0V450h450V330l200 194-200 196"></path></svg>
                    Login
                </button>
                <button class="homepagebutton buynow border-2 border-blue-500 text-blue-500 hover:text-white font-extrabold text-sm bg-transparent hover:bg-blue-500">
                    Buy Now
                </button>
            </div>
            <button class="md:hidden text-white text-2xl">☰</button>
        </div>
    </header>

    <!-- Hero Section -->
    <div class="themesflat-container h-75 pt-5 w-full flex justify-center items-center newloginpage23">
        <div class="h-full w-full max-w-7xl px-4 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center" id="login23_container">
            <!-- Left Content -->
            <div class="flex justify-center items-center lg:items-start lg:justify-start text-center lg:text-left">
                <div id="headerdiv" class="w-full max-w-lg">
                    <h1 class="main_header_text">India’s<label class="inline-block w-auto bann_gradient animate-text"><span class="text-outs">&nbsp;No. 1</span><span class="text-ins">&nbsp;</span></label><br> Trade Finder</h1>
                    <div class="mt-5" id="textCenter952">
                        <h4 class="mt-3 flex items-center justify-center lg:justify-start">
                            <img title="Find Best Trades" alt="2" loading="lazy" width="35" height="35" decoding="async" class="mr-3" src="./assets/tg_icons/2.png" style="color: transparent;"> Find Best Trades In Live Market
                        </h4>
                        <h4 class="mt-3 flex items-center justify-center lg:justify-start">
                            <img title="Accurately Enter & Exit" alt="2" loading="lazy" width="35" height="35" decoding="async" class="mr-3" src="./assets/tg_icons/3.png" style="color: transparent;"> Accurately Enter &amp; Exit Trade
                        </h4>
                        <h4 class="mt-3 flex items-center justify-center lg:justify-start">
                            <img title="Use Small Capital" alt="2" loading="lazy" width="30" height="30" decoding="async" class="mr-3" src="./assets/tg_icons/4.png" style="color: transparent;"> Use Small Capital Efficiently
                        </h4>
                    </div>
                    <div class="flex flex-col sm:flex-row mt-5 pt-3 items-center justify-center lg:justify-start login23_btns gap-6">
                        <button class="homepagebutton login bg-blue-500 text-white shadow-blue-500/50 hover:shadow-blue-500/80 font-semibold text-base tracking-wide flex items-center justify-center gap-2" id="heroLoginBtn">
                            <svg viewBox="0 0 900 1000" fill="currentColor" height="22" width="22"><path d="M800 50c28 0 51.667 9.667 71 29s29 43 29 71v700c0 26.667-9.667 50-29 70s-43 30-71 30H350c-26.667 0-49.667-10-69-30s-29-43.333-29-70V750h98v100h450V150H350v150h-98V150c0-28 9.667-51.667 29-71s42.333-29 69-29h450M450 720V600H0V450h450V330l200 194-200 196"></path></svg>
                            Login Now
                        </button>
                        <button class="homepagebutton buynow border-2 border-blue-500 text-blue-500 hover:text-white font-extrabold text-base tracking-wide bg-transparent hover:bg-blue-500">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
            <!-- Right Image/Mobile Mockup Content -->
            <div class="flex justify-center items-center h-full">
                <div style="height: 90%;" class="flex flex-col items-center justify-center">
                    <div class="mob-base-wrp relative w-full h-full">
                        <div class="two-mob relative w-full h-full flex justify-center items-center">
                            <!-- Desktop images, hidden on small screens -->
                            <img title="Desktop Left Image" alt="Desktop Image 1" loading="lazy" width="400" height="300" decoding="async" class="first-mob first-desktop absolute top-0 left-0 w-1/2 h-full object-contain hidden lg:block" src="./assets/newloginpage/left_image.png" style="color: transparent;">
                            <img title="Desktop Right Image" alt="Desktop Image 2" loading="lazy" width="450" height="300" decoding="async" class="second-mob second-desktop absolute top-0 right-0 w-1/2 h-full object-contain hidden lg:block" src="./assets/newloginpage/right_image.png" style="color: transparent;">

                            <!-- Mobile images, shown on small screens, hidden on large screens -->
                            <img title="Mobile Left Image" alt="Mobile Image 1" loading="lazy" width="300" height="300" decoding="async" class="first-mob first-mobile absolute top-0 left-0 w-1/2 h-full object-contain lg:hidden" src="./assets/newloginpage/left_image_new.png" style="color: transparent;">
                            <img title="Mobile Right Image" alt="Mobile Image 2" loading="lazy" width="350" height="300" decoding="async" class="second-mob second-mobile absolute top-0 right-0 w-1/2 h-full object-contain lg:hidden" src="./assets/newloginpage/right_image_new.png" style="color: transparent;">
                        </div>
                        <div class="mobile_base absolute bottom-0 left-0 w-full flex justify-center">
                            <img title="Mobile base" alt="Mobile Base" loading="lazy" width="400" height="200" decoding="async" class="desktop-base w-full h-auto object-contain" src="./assets/newloginpage/base.png" style="color: transparent;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Reel Section -->
    <div class="flex justify-center">
        <div class="px-4 w-full" id="reelVideoSection" style="margin: 100px 0px; max-width: 1200px;">
            <div class="flex items-center gap-5 overflow-x-auto pb-4 hide-scrollbar">
                <!-- Video Reel Cards - Duplicated for seamless loop -->
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">Power Of<br>Swing Trading</div>
                            <div class="img_logo">
                                <img title="Power Of" alt="Power Of" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">Biggest Intraday<br>Profit</div>
                            <div class="img_logo">
                                <img title="Biggest Intraday" alt="Biggest Intraday" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">Trading with<br>90% Accuracy</div>
                            <div class="img_logo">
                                <img title="Trading with" alt="Trading with" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">50k Trading<br>Challenge</div>
                            <div class="img_logo">
                                <img title="50k Trading" alt="50k Trading" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Duplicated content for seamless loop -->
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">Power Of<br>Swing Trading</div>
                            <div class="img_logo">
                                <img title="Power Of" alt="Power Of" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">Biggest Intraday<br>Profit</div>
                            <div class="img_logo">
                                <img title="Biggest Intraday" alt="Biggest Intraday" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">Trading with<br>90% Accuracy</div>
                            <div class="img_logo">
                                <img title="Trading with" alt="Trading with" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0 snap-none min-w-[250px] w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <div class="reelCard">
                        <div class="video-wrapper">
                            <video preload="auto" autoplay="" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" src="https://www.w3schools.com/tags/movie.mp4"></video>
                        </div>
                        <div class="reel-content-overlay">
                            <div class="titleText">50k Trading<br>Challenge</div>
                            <div class="img_logo">
                                <img title="50k Trading" alt="50k Trading" loading="lazy" width="50" height="50" decoding="async" src="https://placehold.co/50x50/3C7EF1/FFFFFF?text=TG" style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center w-full justify-center mt-5 gap-5">
                <!-- Navigation Arrows (simplified, will not function as Swiper nav) -->
                <button class="w-fit cursor-pointer text-gray-600 hover:text-gray-400">
                    <svg viewBox="0 0 24 24" width="35px" height="35px"><path fill="currentColor" fill-rule="evenodd" d="M12 1.25C6.063 1.25 1.25 6.063 1.25 12S6.063 22.75 12 22.75S22.75 17.937 22.75 12S17.937 1.25 12 1.25m-1.03 14.78l-3.5-3.5a.75.75 0 0 1 0-1.06l3.5-3.5a.75.75 0 1 1 1.06 1.06l-2.22 2.22H16a.75.75 0 0 1 0 1.5H9.81l2.22 2.22a.75.75 0 1 1-1.06 1.06" clip-rule="evenodd"></path></svg>
                </button>
                <button class="w-fit cursor-pointer text-gray-600 hover:text-gray-400">
                    <svg viewBox="0 0 24 24" width="35px" height="35px"><path fill="currentColor" fill-rule="evenodd" d="M12 1.25C6.063 1.25 1.25 6.063 1.25 12S6.063 22.75 12 22.75S22.75 17.937 22.75 12S17.937 1.25 12 1.25m1.03 6.72l3.5 3.5a.75.75 0 0 1 0 1.06l-3.5 3.5a.75.75 0 1 1-1.06-1.06l2.22-2.22H8a.75.75 0 0 1 0-1.5h6.19l-2.22-2.22a.75.75 0 0 1 1.06-1.06" clip-rule="evenodd"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Everything A Trader Needs Section -->
    <div id="loginpage23_everything" class="bg-[#0F0F0F] relative pt-12">
        <div class="themesflat-container w-full max-w-7xl mx-auto px-4">
            <div class="heading-section mb-10">
                <h2 class="tf-title w-full text-center mb-5 text-4xl font-bold" id="h1heading">Everything A Trader Needs</h2>
            </div>
            <div>
                <!-- Option Apex -->
                <div class="flex flex-col lg:flex-row gap-8 article-container" id="money-flux">
                    <div class="backgroundBorde relative flex justify-center items-center w-full lg:w-1/2">
                        <div class="article-img1 flex justify-center">
                            <img title="Option Apex Chart" alt="Charts" loading="lazy" width="500" height="500" decoding="async" src="./assets/newloginpage/apex.png" style="color: transparent;">
                        </div>
                    </div>
                    <div class="flex-grow article-content w-full lg:w-1/2">
                        <div class="flex items-center flex-col lg:items-start lg:text-left">
                            <h5 class="my-4 text-left">Option Apex</h5>
                            <div class="mt-5 w-full points">
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Track big player positions
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/2.png" style="color: transparent;"> Identify The True Trend
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Time your Entry - Exit
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Option Clock -->
                <div class="flex flex-col lg:flex-row article-rev gap-8 article-container" id="analysis">
                    <div class="flex-grow article-content w-full lg:w-1/2">
                        <div class="flex items-center flex-col lg:items-start lg:text-left">
                            <h5 class="my-4 text-left">Option Clock</h5>
                            <div class="mt-5 points">
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Avoid False Breakout
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Increase Trading Accuracy
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Hold Winning Trades
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="backgroundBorde relative flex justify-center items-center w-full lg:w-1/2">
                        <div class="article-img1 flex justify-center">
                            <img title="Option Clock Chart" alt="Charts" loading="lazy" width="500" height="500" decoding="async" src="./assets/newloginpage/clock.png" style="color: transparent;">
                        </div>
                    </div>
                </div>

                <!-- Swing Spectrum -->
                <div class="flex flex-col lg:flex-row gap-8 article-container" id="swing-center">
                    <div class="backgroundBorde relative flex justify-center items-center w-full lg:w-1/2">
                        <div class="article-img1 flex justify-center">
                            <img title="Swing Spectrum Chart" alt="Charts" loading="lazy" width="500" height="500" decoding="async" src="./assets/newloginpage/swing.png" style="color: transparent;">
                        </div>
                    </div>
                    <div class="flex-grow article-content w-full lg:w-1/2">
                        <div class="flex items-center flex-col lg:items-start lg:text-left">
                            <h5 class="my-4 text-left">Swing Spectrum</h5>
                            <div class="mt-5 w-full points">
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Find BO Stocks
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Find Reversal Stocks
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Get Broader Market Trend
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Insider Strategy -->
                <div class="flex flex-col lg:flex-row article-rev gap-8 article-container" id="pro-setup">
                    <div class="flex-grow article-content w-full lg:w-1/2">
                        <div class="flex items-center flex-col lg:items-start lg:text-left">
                            <h5 class="my-4 text-left">Insider Strategy</h5>
                            <div class="mt-5 points">
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Premium Backtested Strategies
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Defined Entry Exit Criteria
                                </div>
                                <div class="mb-4 flex items-center gap-4">
                                    <img title="tick" alt="tick" loading="lazy" width="30" height="30" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;"> Trade without confusion
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="backgroundBorde relative flex justify-center items-center w-full lg:w-1/2">
                        <div class="article-img1 flex justify-center">
                            <img title="Insider Strategy Chart" alt="Charts" loading="lazy" width="500" height="500" decoding="async" src="./assets/newloginpage/insider.png" style="color: transparent;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Choose TradeFinder Section -->
    <div class="themesflat-container pt-12 w-full max-w-7xl mx-auto px-4">
        <div id="whychooseTG" class="mt-24">
            <div class="heading-section">
                <h2 class="tf-title w-full mb-4 text-center text-4xl font-bold">Why Choose TradeFinder ?</h2>
            </div>
        </div>
        <div class="mt-12 pt-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 services_content">
            <!-- Service Item 1 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-gradient-to-b from-green-600 to-green-900">
                    <img title="journal" alt="journal" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/journal-m.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Trading Journal</h3>
                    <p class="pt-2">Record trades, improve &amp; became profitable.</p>
                </div>
            </div>
            <!-- Service Item 2 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-[#1B2A3B]">
                    <img title="market_pulse" alt="market_pulse" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/market_pulse.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Market Pulse</h3>
                    <p class="pt-2">Find hot stocks in Live Market</p>
                </div>
            </div>
            <!-- Service Item 3 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-gradient-to-b from-purple-600 to-purple-900">
                    <img title="fiii-dii" alt="fiii-dii" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/fii-dii-m.png" style="color: transparent;">
                </div>
                <div>
                    <h3>FII-DII Data</h3>
                    <p class="pt-2">Insights into FIIs and DIIs positioning.</p>
                </div>
            </div>
            <!-- Service Item 4 -->
            <div class="flex items-center service_text watchlist">
                <div class="p-2 bg-gradient-to-b from-blue-700 to-blue-900">
                    <img title="watchlist" alt="watchlist" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/watchlist-m.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Watchlist</h3>
                    <p class="pt-2">Monitor stocks with custom watchlist.</p>
                </div>
            </div>
            <!-- Service Item 5 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-gradient-to-b from-cyan-600 to-cyan-900">
                    <img title="calendar" alt="calendar" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/calendar-m.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Calendar</h3>
                    <p class="pt-2">Use calendar to spot market volatility.</p>
                </div>
            </div>
            <!-- Service Item 6 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-gradient-to-b from-green-600 to-green-900">
                    <img title="calculator" alt="calculator" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/calculator-m.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Calculator</h3>
                    <p class="pt-2">Manage risk &amp; position with our custom calculators</p>
                </div>
            </div>
            <!-- Service Item 7 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-[#344E6D]">
                    <img title="tutor" alt="tutor" loading="lazy" width="40" height="40" decoding="async" src="./assets//homepage/tutor.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Trade Tutor</h3>
                    <p class="pt-2">A complete guide &amp; tutorial of all TradeFinder features</p>
                </div>
            </div>
            <!-- Service Item 8 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-gradient-to-b from-purple-600 to-purple-900">
                    <img title="games" alt="games" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/games-m.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Games</h3>
                    <p class="pt-2">Real-world trading simulation toolkit.</p>
                </div>
            </div>
            <!-- Service Item 9 -->
            <div class="flex items-center service_text">
                <div class="p-2 bg-gradient-to-b from-blue-700 to-blue-900">
                    <img title="index_mover" alt="index_mover" loading="lazy" width="40" height="40" decoding="async" src="./assets/homepage/index_mover.png" style="color: transparent;">
                </div>
                <div>
                    <h3>Index Mover</h3>
                    <p class="pt-2">See which stocks move the index.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pricing Section -->
    <div id="loginpage_2" class="py-24">
        <div id="pricing">
            <div class="section3 mt-24">
                <div class="flex justify-center w-full" id="login_price">
                    <div class="w-full p-5 max-w-6xl" id="login_inner_price">
                        <h2 class="text-center mb-10 text-4xl font-bold priceHeading3 chnge">Don’t Just Trade. Dominate !</h2>
                        <div class="flex flex-wrap justify-center pt-5 gap-8" id="pricing_box">
                            <!-- Diamond Plan -->
                            <div class="plan_container diamond">
                                <div class="limitedOffer">
                                    Limited Offer
                                </div>
                                <div class="pricing-card-top-content">
                                    <div class="pricing-features-left">
                                        <div class="tradeFinderFeatures-item">
                                            <div class="icon-wrapper" style="background: rgba(253, 204, 56, 0.38);">
                                                <img title="Get Instant Access" alt="8" loading="lazy" width="40" height="40" decoding="async" src="./assets/tg_icons/91.png" style="color: transparent;">
                                            </div>
                                            <div class="feature-text">Get Instant Access Now</div>
                                        </div>
                                        <div class="tradeFinderFeatures-item">
                                            <div class="icon-wrapper" style="background: rgba(170, 171, 235, 0.38);">
                                                <img title="Watch Tutorials" alt="7" loading="lazy" width="40" height="40" decoding="async" src="./assets/tg_icons/92.png" style="color: transparent;">
                                            </div>
                                            <div class="feature-text">Watch Tutorials Inside</div>
                                        </div>
                                        <div class="tradeFinderFeatures-item">
                                            <div class="icon-wrapper" style="background: rgba(208, 47, 48, 0.38);">
                                                <img title="View All Strategies" alt="6" loading="lazy" width="40" height="40" decoding="async" src="./assets/tg_icons/93.png" style="color: transparent;">
                                            </div>
                                            <div class="feature-text">View All Strategies </div>
                                        </div>
                                        <div class="tradeFinderFeatures-item">
                                            <div class="icon-wrapper" style="background: rgba(14, 163, 88, 0.38);">
                                                <img title="Prepare For Tomorrow" alt="9" loading="lazy" width="40" height="40" decoding="async" src="./assets/tg_icons/94.png" style="color: transparent;">
                                            </div>
                                            <div class="feature-text">Prepare For Tomorrow</div>
                                        </div>
                                    </div>
                                    <div class="pricing-details-right">
                                        <div class="plan_img">
                                            <img title="diamond icon" alt="diamond" loading="lazy" width="170" height="170" decoding="async" src="./assets/tg_icons/diamond.png" style="color: transparent;">
                                        </div>
                                        <h4 class="plan_text">DIAMOND</h4>
                                        <div class="price-info">
                                            <div class="price-label">Total</div>
                                            <h2 class="price">₹ 4,999</h2>
                                        </div>
                                        <div class="validity">Validity = 6 MONTHS <span class="ml-2 p-2 bg-blue-300 text-black rounded-md font-extrabold text-base"> + 6 MONTHS FREE </span></div>
                                        <button class="buyNow">
                                            Buy Now
                                        </button>
                                    </div>
                                </div>
                                <div class="bottom-pricing-content">
                                    <h4 class="how-to-use-text">
                                        <div class="pb-2 border-b-2 border-current w-fit mx-auto">How to Use / Instruction Video included inside</div>
                                    </h4>
                                    <h3 class="unlock-everything-title">Unlock Everything:</h3>
                                    <div class="w-full items-center grid grid-cols-2 sm:grid-cols-3 gap-4 justify-items-start mt-4" id="services_list">
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Trading Journal</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">FII - DII Scanner</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Delivery Scanner</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Games</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">TradeStream Live</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Watchlist</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Calendar</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Calculator</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Market Pulse</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Insider Strategy</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Sector Scope</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Swing Spectrum</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Option Clock</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Option Apex</div>
                                        <div class="flex justify-start items-center gap-2"><img title="pricing-tick" alt="pricing-tick" loading="lazy" width="24" height="24" decoding="async" src="./assets/tg_icons/1.png" style="color: transparent;">Trade Tutor</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="wrapper-content py-24">
        <div class="inner-content">
            <div class="tf-section-2 wrap-accordion">
                <div class="themesflat-container w-full max-w-7xl mx-auto px-4" id="themesflat-container-faq-1">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mt-12 heading-section" id="FAQheading-1">
                                <h2 class="tf-title pb-4 text-center w-full text-4xl font-extrabold">Frequently Asked Questions</h2>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 mt-6">
                        <!-- FAQ Item 1 -->
                        <div class="flat-accordion2">
                            <div class="flat-toggle2">
                                <h6 class="toggle-title">1. Is TradeFinder available on mobile devices?</h6>
                                <div class="toggle-content">
                                    <p>Yes, TradeFinder is a web-based platform. It can work from any browser. You can use it on mobile, computer, laptop, tablet, iPhone, iPad, Blackberry devices as well.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 2 -->
                        <div class="flat-accordion2">
                            <div class="flat-toggle2">
                                <h6 class="toggle-title">2. Does TradeFinder offer educational resources for beginners?</h6>
                                <div class="toggle-content">
                                    <p>Yes, we offer a variety of educational resources, including built-in tutorials to help beginners get started.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 3 -->
                        <div class="flat-accordion2">
                            <div class="flat-toggle2">
                                <h6 class="toggle-title">3. What is TradeFinder?</h6>
                                <div class="toggle-content">
                                    <p>TradeFinder is an advanced trading platform which helps you find the best trades in live market based on smart money flow and premium strategies.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 4 -->
                        <div class="flat-accordion2">
                            <div class="flat-toggle2">
                                <h6 class="toggle-title">4. Who can use TradeFinder?</h6>
                                <div class="toggle-content">
                                    <p>TradeFinder is designed for both novice and experienced traders, offering features that cater to various trading styles and strategies.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 5 -->
                        <div class="flat-accordion2">
                            <div the="flat-toggle2">
                                <h6 class="toggle-title">5. How does TradeFinder differentiate itself from other trading platforms?</h6>
                                <div class="toggle-content">
                                    <p>TradeFinder stands out for its advanced scanners which are made by pro traders with real-time experience. It is built by traders for traders.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 6 -->
                        <div class="flat-accordion2">
                            <div class="flat-toggle2">
                                <h6 class="toggle-title">6. Are there any additional costs or fees for using TradeFinder?</h6>
                                <div class="toggle-content">
                                    <p>The costs are outlined in our subscription plans. There are no hidden fees.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonial Section -->
    <div id="testimonial" class="py-12">
        <div id="testimonal">
            <div class="tf-section featured-item style-bottom" style="padding-top: 60px; padding-bottom: 0px; margin-bottom: 50px;">
                <div class="row px-4 mx-auto max-w-7xl">
                    <div class="col-md-12">
                        <div class="themesflat-container">
                            <div class="heading-section pb-0">
                                <h2 class="tf-title text-4xl font-bold">What our users Say</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 px-0 overflow-x-hidden">
                        <!-- Testimonial Row 1 (Simplified Swiper effect via overflow-x-auto) -->
                        <div class="flex gap-4 pt-0 overflow-x-auto pb-4 hide-scrollbar testimonial-row-1">
                            <!-- Testimonial Card 1 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="./assets/test/10.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Nehal</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>TradeFinder is a magical tool I mean option clock is the best segment for an option trader, thanks for making such advanced tools for traders. #tradingmadesimple #tradingnowprofitable</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Card 2 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="./assets/test/11.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Vikram Dhule</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>By far the best tool to pick right trades in live market. Now I can do Job and trading side by side. Thanks TradeFinder team to develop such tool. It will really help to all part time traders like us</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Card 3 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="./assets/test/12.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Preetam S</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>Sir I’m college student and from long time I’m in search of such tool which can help me to find momentum stocks in less time and then I can easily trade and made money. #tradingmadesimple</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Card 4 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="./assets/test/14.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Shivam Bhoir</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>TradeFinder changed my trading game! Now I can easily understand where the big players stand in Nifty BankNifty options. It’s like having a secret weapon in the market. Best tool for option buyers. Kudos Team TradeFinder</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Testimonial Row 2 (Simplified Swiper effect via overflow-x-auto) -->
                        <div class="flex gap-4 pt-0 overflow-x-auto pb-4 hide-scrollbar testimonial-row-2">
                            <!-- Testimonial Card 1 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="./assets/test/15.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Pooja T</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>I am swing trader, Swing spectrum in TradeFinder really helped me to pick the correct stocks for it. Currently on 9 trades winning streak, all thanks to TradeFinder.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Card 2 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="./assets/test/13.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Bhushan</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>I am scalper and I used to fear trading in options due0 to my bad experience, but now I am confident and able to spot correct trades using Option Apex. </p>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Card 3 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="/assets/test/16.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Nikhil</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>+10k in just 2 trade days, TradeFinder is fire. After using TradeFinder I realized , picking right trades is 50% game. #tradingmadesimple</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Card 4 -->
                            <div class="flex-shrink-0 snap-none w-full sm:w-[353px]">
                                <div class="tf-card-box style-1 mb-0">
                                    <div class="author flex items-center p-3">
                                        <div class="avatar">
                                            <img title="Image" alt="Image" loading="lazy" width="50" height="50" decoding="async" src="./assets/test/17.png" style="color: transparent;">
                                        </div>
                                        <div class="info flex justify-between items-center w-full">
                                            <div><h6>Kapil Shah</h6></div>
                                        </div>
                                    </div>
                                    <div class="card-media">
                                        <p>As a office person, I only trade in first 2 hours. TradeFinder really helped me to calm myself and show the best trading opportunities available in live market and now am getting consistent results.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Media Presence Section -->
    <div class="tf-section seller py-12">
        <div class="themesflat-container w-full max-w-7xl mx-auto px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="heading-section">
                        <h2 class="tf-title w-full text-center pb-8 text-4xl font-bold">Our Media Presence</h2>
                    </div>
                </div>
                <div class="col-md-12 flex flex-col lg:flex-row items-center">
                    <div class="w-full lg:w-1/2 my-5 p-2 px-0">
                        <div class="our-media-presence h-full flex flex-col items-center justify-center">
                            <div class="media1 flex items-center justify-center flex-wrap gap-8">
                                <a target="_blank" rel="noopener" class="tf-author-box style-3 text-center" href="https://www.aninews.in/news/business/tradefinderin-find-best-trades-in-live-market20241209125135/">
                                    <img title="ANI News" alt="Media" loading="lazy" width="160" height="40" decoding="async" class="avatar dark-theme-img" src="./assets/media/ani_black.png" style="color: transparent;">
                                    <img title="ANI News White" alt="Media" loading="lazy" width="160" height="40" decoding="async" class="avatar light-theme-img" src="https://placehold.co/160x40/FFFFFF/0F0F0F?text=ANI+News" style="color: transparent;">
                                </a>
                                <a target="_blank" rel="noopener" class="tf-author-box style-3 text-center" href="https://theprint.in/ani-press-releases/tradefinder-in-find-best-trades-in-live-market/2394456/">
                                    <img title="The Print" alt="Media" loading="lazy" width="160" height="40" decoding="async" class="avatar" src="./assets/media/bs.png" style="color: transparent;">
                                </a>
                                <a target="_blank" rel="noopener" class="tf-author-box style-3 text-center" href="https://www.lokmattimes.com/business/tradefinderin-find-best-trades-in-live-market/">
                                    <img title="Lokmat Times" alt="Media" loading="lazy" width="160" height="60" decoding="async" class="avatar" src="https://placehold.co/160x60/0F0F0F/FFFFFF?text=Lokmat" style="color: transparent;">
                                </a>
                                <a target="_blank" rel="noopener" class="tf-author-box style-3 flex justify-center" href="https://www.livemint.com/brand-stories/tradefinderin-use-small-capital-efficiently-in-trading-11733725644118.html">
                                    <img title="Livemint" alt="Media" loading="lazy" width="160" height="49" decoding="async" class="avatar dark-theme-img" src="./assets/media/hindustan-dark.png" style="color: transparent;">
                                    <img title="Livemint White" alt="Media" loading="lazy" width="160" height="49" decoding="async" class="avatar light-theme-img" src="https://placehold.co/160x49/FFFFFF/0F0F0F?text=Livemint" style="color: transparent;">
                                </a>
                            </div>
                            <div class="media2 flex items-center justify-center flex-wrap gap-8">
                                <a target="_blank" rel="noopener" class="tf-author-box style-3 flex justify-center" href="https://www.hindustantimes.com/brand-stories/tradefinderin-use-small-capital-efficiently-in-trading-101733724639027.html">
                                    <img title="Hindustan Times Dark" alt="Media" loading="lazy" width="200" height="49" decoding="async" class="avatar dark-theme-img" src="./assets/media/livemint_black.png" style="color: transparent;">
                                    <img title="Hindustan Times Light" alt="Media" loading="lazy" width="180" height="49" decoding="async" class="avatar light-theme-img" src="https://placehold.co/180x49/FFFFFF/0F0F0F?text=Hindustan+Times" style="color: transparent;">
                                </a>
                                <a target="_blank" rel="noopener" class="tf-author-box style-3 text-center" href="https://www.hindustantimes.com/brand-stories/tradefinderin-use-small-capital-efficiently-in-trading-101733724639027.html">
                                    <img title="Business Standard" alt="Media" loading="lazy" width="160" height="40" decoding="async" class="avatar" src="./assets/media/lokmat.png" style="color: transparent;">
                                </a>
                                <a target="_blank" rel="noopener" class="tf-author-box style-3 text-center" href="https://www.zeebiz.com/agencies/tradefinderin-master-entry-exit-in-market-331944">
                                    <img title="Zee Business" alt="Media" loading="lazy" width="160" height="40" decoding="async" class="avatar" src="./assets/media/print.png" style="color: transparent;">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 flex justify-center mt-8 lg:mt-0">
                        <img title="World Map" alt="map" loading="lazy" width="500" height="100" decoding="async" class="dark-theme-img w-full max-w-full" src="./assets/newloginpage/map.png" style="color: transparent;">
                        <img title="World Map Light" alt="map" loading="lazy" width="500" height="100" decoding="async" class="light-theme-img w-full max-w-full" src="https://placehold.co/500x100/FFFFFF/1A1A1A?text=World+Map" style="color: transparent;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trusted Brokers Section -->
    <div class="pt-5 themesflat-container broker_container w-full max-w-7xl mx-auto px-4">
        <div class="mt-5 pt-5 flex flex-col lg:flex-row justify-between items-center brokers_content">
            <div class="text-center lg:text-left text-5xl md:text-6xl font-bold mb-10 lg:mb-0">
                We work with <br>India’s most trusted <br>brokers
            </div>
            <div id="broker_images" class="relative">
                <div class="broker_circle">
                    <div>
                        <div class="brokers_ani brokers_ani1">
                            <img title="Dhan Logo" alt="" loading="lazy" width="100" height="100" decoding="async" src="./assets/images/logo/dhan_logo.webp" style="color: transparent; border-radius: 50%;">
                        </div>
                        <div class="brokers_ani brokers_ani2" style="background: rgb(255, 255, 255);">
                            <img title="Angel One Logo" alt="" loading="lazy" width="100" height="100" decoding="async" class="p-4" src="./assets/images/logo/angel_one.png" style="color: transparent;">
                        </div>
                        <div class="brokers_ani brokers_ani3">
                            <img title="Fyers Logo" alt="" loading="lazy" width="100" height="100" decoding="async" src="./assets/images/logo/fyers_logo.png" style="color: transparent; border-radius: 50%;">
                        </div>
                        <div class="brokers_tradegini">
                            <img title="TradeGini Logo" alt="" loading="lazy" width="70" height="70" decoding="async" src="./assets/images/logo/logo.png" style="color: transparent; border-radius: 50%;">
                        </div>
                        <div class="blackDot"></div>
                        <div class="blackDot"></div>
                        <div class="blackDot"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Section (New Content) -->
    <footer id="footer" class="bg-[#0d0d0d] text-[#ccc] p-10">
        <div class="themesflat-container max-w-7xl mx-auto">
            <div class="footer-content flex flex-wrap justify-between gap-10">
                <div class="widget-logo flex-1 min-w-[250px]">
                    <div class="logo-footer mb-5">
                        <a href="/" rel="home" class="flex items-center gap-2">
                            <!-- Main logo image -->
                            <img src="./assets/images/logo/logo_black.svg" alt="logo" class="max-h-10 h-auto block">
                            <!-- TradeFinder text logo - using provided image paths -->
                            <img title="TradeFinder Logo" alt="logo" loading="lazy" width="175" height="72" decoding="async" class="dark-theme-img mr-3" srcset="" src="./assets/images/logo/tradefinder_black-30b13ff3d6b998.svg" style="color: transparent; max-width: 175px;">
                            <img title="TradeFinder Logo White" alt="logo" loading="lazy" width="175" height="72" decoding="async" class="light-theme-img mr-3" srcset="https://placehold.co/175x72/FFFFFF/0F0F0F?text=TradeFinder" src="https://placehold.co/175x72/FFFFFF/0F0F0F?text=TradeFinder" style="color: transparent; max-width: 175px;">
                        </a>
                    </div>
                    <ul>
                        <li class="flex items-center mb-2 text-sm"><i class="fa-solid fa-location-dot text-white min-w-[20px] mr-2"></i> Kashimira, Thane, Thane, MH, 401107</li>
                        <li class="flex items-center mb-2 text-sm"><i class="fa-solid fa-phone text-white min-w-[20px] mr-2"></i> +91 79778 78134</li>
                        <li class="flex items-center mb-2 text-sm"><i class="fa-solid fa-envelope text-white min-w-[20px] mr-2"></i> supt.tradefinder@gmail.com</li>
                    </ul>
                </div>

                <div class="widget-menu flex-1 min-w-[150px]">
                    <h5 class="text-base text-white mb-4 font-bold">Terms Of Use</h5>
                    <ul class="list-none p-0 m-0">
                        <li class="mb-2"><a href="/disclaimer" class="text-[#ccc] text-sm no-underline hover:text-blue-500">Disclaimer</a></li>
                        <li class="mb-2"><a href="/refund-policy" class="text-[#ccc] text-sm no-underline hover:text-blue-500">Refund Policy</a></li>
                        <li class="mb-2"><a href="/disclosures" class="text-[#ccc] text-sm no-underline hover:text-blue-500">Disclosures</a></li>
                        <li class="mb-2"><a href="/terms-and-condition" class="text-[#ccc] text-sm no-underline hover:text-blue-500">Terms & Conditions</a></li>
                        <li class="mb-2"><a href="/privacy-policy" class="text-[#ccc] text-sm no-underline hover:text-blue-500">Privacy Policy</a></li>
                    </ul>
                </div>

                <div class="widget-menu flex-1 min-w-[150px]">
                    <h5 class="text-base text-white mb-4 font-bold">Company</h5>
                    <ul class="list-none p-0 m-0">
                        <li class="mb-2"><a href="/about-us" class="text-[#ccc] text-sm no-underline hover:text-blue-500">About us</a></li>
                        <li class="mb-2"><a href="/contact-us" class="text-[#ccc] text-sm no-underline hover:text-blue-500">Contact us</a></li>
                        <li class="mb-2"><a href="/faq" class="text-[#ccc] text-sm no-underline hover:text-blue-500">FAQ</a></li>
                        <li class="mb-2"><a href="/status" class="text-[#ccc] text-sm no-underline hover:text-blue-500">Status</a></li>
                    </ul>
                </div>

                <div class="widget-last flex-1 min-w-[150px]">
                    <h5 class="text-base text-white mb-4 font-bold">Join the community</h5>
                    <div class="widget-social">
                        <ul class="flex gap-2 list-none p-0 m-0">
                            <li><a href="https://insta.openinapp.co/rf16r" class="flex items-center justify-center w-10 h-10 rounded-full bg-[#1a1a1a] text-white text-lg transition-colors hover:bg-blue-500"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="https://telegram.openinapp.co/6v6xf" class="flex items-center justify-center w-10 h-10 rounded-full bg-[#1a1a1a] text-white text-lg transition-colors hover:bg-blue-500"><i class="fab fa-telegram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footerContent mt-10 text-sm leading-relaxed text-[#ccc]">
                <h4 class="text-white text-lg mb-4">About TradeFinder</h4>
                <p>We are forever bullish on India and are much confident that India will become $20 trillion Economy in next 20 years. We believe that stock market offers the best wealth creation platform for all of India’s traders and investors.</p>
                <div class="mt-4" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;">However, trading platforms in India have largely stagnated over the last decade, not keeping pace with the evolving savvy of today’s traders and investors. In an age fueled by technological leaps, there’s a growing demand for a trading platform that matches the modern trader’s intellect and agility.</div>
                <div class="mt-4" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;">Enter TradeFinder. Our mission is simple: to empower your trading journey, to ensure you trade smart, and to connect you with India’s booming market potential. TradeFinder is about elevating your trading experience with cutting-edge features designed for India’s ambitious traders.</div>
                <div class="mt-4" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;">We are doing so by giving you access to not just one but 6 products within the TradeFinder ecosystem:</div>
                <ul class="list-disc pl-5 mt-4">
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Option Clock:</strong> It lets you select a particular time frame within the market day and reveals the exact moves made by major players in the options market. This insight is crucial for traders focusing on options buying and selling.</li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Option Apex:</strong> It offers a candle-by-candle analysis of how positions are being built in the options market throughout the trading day. For intraday options traders, this is invaluable. It allows you to align your trades with the prevailing market sentiment, increasing your accuracy drastically.</li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Market Pulse:</strong> It identifies stocks where the big players are actively building positions, prime candidates for intraday trading.</li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Insider Strategy:</strong> It analyze stocks based on proven market structures, by tracking price movement, volume growth, and open interest growth, ideal for those aiming for high reward trades.</li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Sector Scope:</strong> Perfect for traders aiming for high-profit trades with pinpoint accuracy, "Sector Scope" gives you the insights on finding which sectors are driving the market’s momentum and, within them, which specific stocks are where big players are building positions.</li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Swing Spectrum:</strong> Stocks that are not just moving, but breaking barriers and signaling the onset of new trends and momentum, Ideal for traders looking to capitalize on medium-term market movements.</li>
                </ul>
                <div class="mt-4" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;">This means that with TradeFinder, you’ll be able to start</div>
                <ul class="list-disc pl-5 mt-4">
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Intraday Trading</strong></li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Scalping Trading</strong></li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>BTST</strong></li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Swing Trading</strong></li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Option Buying</strong></li>
                    <li class="mt-3" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><strong>Option Selling</strong></li>
                </ul>
                <div class="mt-4" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;">TradeFinder is growing rapidly because of the love we receive from SuperTraders and Investors who acknowledge that the platform is innovating for them, building super useful features that help them to trade accurately in stock market to trading F&amp;O like a pro and much more.</div>
                <div class="mt-4" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;">While we are growing, we will always remember why we started building in the first place - you. Our user-first approach will always be at the heart of our philosophy. Come join us on this incredible journey!</div>
                <div class="mt-4" style="font-size: 14px; font-family: manrope; line-height: 22px; font-weight: 600;"><b>Note: </b>As a policy we do not give stock tips or recommendations and have not authorized anyone to give this on behalf of us. If you know anyone claiming to be a part of TradeFinder or our associate companies or partners and offering such services, please report us on supt.tradefinder@gmail.com</div>
            </div>

            <div class="footer-bottom mt-10 pt-5 border-t border-[#222] flex flex-wrap justify-between items-center text-sm text-[#999]">
                <p>© 2025 TradeFinder. All Rights Reserved</p>
                <div class="made-with flex items-center gap-1 text-sm">Made with <span class="text-red-500">❤</span> in <img class="flag-icon w-[18px] h-[18px]" src="./assets/images/logo/india_flag.png" alt="IN"></div>
            </div>
        </div>
    </footer>

    <!-- Login Modal Structure -->
    <div id="loginModal" class="login-modal-container">
        <div class="loginModal" role="dialog" aria-modal="true" data-testid="modal" tabindex="-1">
            <div class="p-4 loginModalContent" style="overflow: hidden;">
                <div class="mb-4"><h2>Welcome!</h2></div>
                <div class="flex items-center py-3" style="flex-direction: column; gap: 5px;">
                    <div class="tf-button style-1 h50 w190 mb-2">
                        <img title="" alt="Google" loading="lazy" width="25" height="25" decoding="async" src="https://placehold.co/64x64/E0E0E0/000000?text=👤" style="color: transparent;">
                        <span>Guest Login</span>
                    </div>
                    <div class="tf-button style-1 h50 w190">
                        <img title="" alt="Google" loading="lazy" width="20" height="20" decoding="async" src="https://placehold.co/48x48/E0E0E0/000000?text=G" style="color: transparent;">
                        <span>User Login</span>
                    </div>
                    <p style="font-size: 16px; font-weight: 600;">or</p>
                    <p class="text-center mb-2" style="font-size: 14px; font-weight: 600;">SignIn with your Broker Account</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;" class="broker-grid">
                        <div class="flex p-3 justify-center items-center w-100 broker-item" style="flex-direction: column; width: fit-content; border: 1px solid rgb(17, 17, 17); border-radius: 5px; gap: 10px; cursor: pointer;">
                            <img alt="Dhan" loading="lazy" width="23" height="23" decoding="async" src="https://placehold.co/48x48/E0E0E0/000000?text=D" style="color: transparent;">
                            <div style="font-size: 14px; font-weight: 600;">Dhan</div>
                        </div>
                        <div class="flex p-3 justify-center items-center w-100 broker-item" style="flex-direction: column; width: fit-content; border: 1px solid rgb(17, 17, 17); border-radius: 5px; gap: 10px; cursor: pointer;">
                            <img title="" alt="Fyers" loading="lazy" width="25" height="25" decoding="async" src="https://placehold.co/64x64/E0E0E0/000000?text=F" style="color: transparent;">
                            <div style="font-size: 14px; font-weight: 600;">Fyers</div>
                        </div>
                        <div class="flex p-3 justify-center items-center w-100 broker-item" style="flex-direction: column; width: fit-content; border: 1px solid rgb(17, 17, 17); border-radius: 5px; gap: 10px; cursor: pointer;">
                            <img title="" alt="AngelOne" loading="lazy" width="25" height="25" decoding="async" src="https://placehold.co/64x64/E0E0E0/000000?text=A" style="color: transparent;">
                            <div style="font-size: 14px; font-weight: 600;">AngelOne</div>
                        </div>
                    </div>
                </div>
                <div class="mt-0 text-center loginModalBottom">
                    <p style="font-size: 13px; color: rgb(17, 17, 17);">(For Users Only)</p>
                    <div class="widget-social">
                        <ul class="flex justify-center">
                            <li><a class="icon-insta" href="https://insta.openinapp.co/rf16r" class="flex items-center justify-center w-10 h-10 rounded-full bg-[#1a1a1a] text-white text-lg transition-colors hover:bg-blue-500"><i class="fab fa-instagram"></i></a></li>
                            <li><a class="telegram" href="https://telegram.openinapp.co/6v6xf" class="flex items-center justify-center w-10 h-10 rounded-full bg-[#1a1a1a] text-white text-lg transition-colors hover:bg-blue-500"><i class="fab fa-telegram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <button class="react-responsive-modal-closeButton" data-testid="close-button" id="closeModalBtn">
                <svg width="28" height="28" viewBox="0 0 36 36" data-testid="close-icon"><path d="M28.5 9.62L26.38 7.5 18 15.88 9.62 7.5 7.5 9.62 15.88 18 7.5 26.38l2.12 2.12L18 20.12l8.38 8.38 2.12-2.12L20.12 18z"></path></svg>
            </button>
        </div>
    </div>

    <script>
        // Basic JavaScript for FAQ Accordion (Optional: for toggle functionality)
        document.addEventListener('DOMContentLoaded', () => {
            const toggles = document.querySelectorAll('.flat-accordion2');

            toggles.forEach(toggle => {
                const title = toggle.querySelector('.toggle-title');
                const content = toggle.querySelector('.toggle-content');

                title.addEventListener('click', () => {
                    // Close other open toggles (optional behavior)
                    toggles.forEach(otherToggle => {
                        if (otherToggle !== toggle && otherToggle.classList.contains('active')) {
                            otherToggle.classList.remove('active');
                            otherToggle.querySelector('.toggle-content').style.display = 'none';
                        }
                    });

                    // Toggle current one
                    if (toggle.classList.contains('active')) {
                        toggle.classList.remove('active');
                        content.style.display = 'none';
                    } else {
                        toggle.classList.add('active');
                        content.style.display = 'block';
                    }
                });
            });

            // Function to setup auto-scrolling for horizontal sections
            function setupAutoScroll(containerSelector, scrollSpeed = 1) {
                const container = document.querySelector(containerSelector);
                if (!container) return;

                let scrollInterval;
                let isPaused = false;

                // Clone children to create a seamless loop
                const children = Array.from(container.children);
                children.forEach(child => {
                    container.appendChild(child.cloneNode(true));
                });

                const startScrolling = () => {
                    if (isPaused) return;
                    scrollInterval = setInterval(() => {
                        // Check if scroll position is at the end of the original content
                        // This logic needs to be slightly adjusted for duplicated content
                        if (container.scrollLeft >= container.scrollWidth / 2) {
                            // Reset to the start of the cloned content to create an infinite loop
                            container.scrollLeft = 0;
                        } else {
                            container.scrollLeft += scrollSpeed;
                        }
                    }, 20); // Adjust interval for smoother/faster scroll
                };

                const stopScrolling = () => {
                    clearInterval(scrollInterval);
                };

                container.addEventListener('mouseenter', () => {
                    isPaused = true;
                    stopScrolling();
                });

                container.addEventListener('mouseleave', () => {
                    isPaused = false;
                    startScrolling();
                });

                // Start scrolling initially
                startScrolling();
            }

            // Call for video reels
            setupAutoScroll('#reelVideoSection .flex.items-center.gap-5', 1);

            // Call for testimonial rows (assuming they have unique classes or can be selected)
            setupAutoScroll('#testimonial .testimonial-row-1', 1);
            setupAutoScroll('#testimonial .testimonial-row-2', 1);

            // Modal Logic
            const loginModal = document.getElementById('loginModal');
            const headerLoginBtn = document.getElementById('headerLoginBtn');
            const heroLoginBtn = document.getElementById('heroLoginBtn');
            const closeModalBtn = document.getElementById('closeModalBtn');

            function openLoginModal() {
                loginModal.classList.add('show');
                document.body.style.overflow = 'hidden'; // Prevent scrolling background
            }

            function closeLoginModal() {
                loginModal.classList.remove('show');
                document.body.style.overflow = ''; // Restore scrolling
            }

            if (headerLoginBtn) {
                headerLoginBtn.addEventListener('click', openLoginModal);
            }
            if (heroLoginBtn) {
                heroLoginBtn.addEventListener('click', openLoginModal);
            }
            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', closeLoginModal);
            }

            // Close modal when clicking outside the modal content
            loginModal.addEventListener('click', (event) => {
                if (event.target === loginModal) {
                    closeLoginModal();
                }
            });

        });
    </script>
</body>
</html>
