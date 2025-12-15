<?php
$path = realpath(__DIR__ . "/../");
require_once("$path/Database/DatabaseConnection.php");
require_once("$path/Model/model.php");
require_once("$path/Model/specialties.php");
require_once("$path/Repositories/SpecialtiesRepo.php");
$specRepo = new SpecialtiesRepository(DatabaseConnection::getInstance());
$sepec = $specRepo->getAll();
$today = date("d M, Y");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collapsible Content via Navbar Brand</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style/contact.css">
    <link rel="stylesheet" href="../style/DatePicker.css">
    <!-- Include Flatpickr CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .logo {
            font-style: italic;
        }

        #nav {
            margin-top: 90px !important;
            margin-bottom: 20px;
        }

        .main-content {
            margin-top: 105px;
        }

        #logo1 {
            font-size: 29px;
            font-weight: bold;
        }

        .combined-sections {
            margin: 20px 0px;
            height: auto !important;
            padding-right: calc(var(--bs-gutter-x) * 0) !important;
            padding-left: calc(var(--bs-gutter-x) * 0) !important;
        }

        .dropdown-menu {
            --bs-dropdown-link-hover-bg: none !important;
        }

        .dropdown-menu:hover {
            --bs-dropdown-link-hover-bg: none !important;
        }

        /* some resets */
        * {
            padding: 0;
            margin: 0;

            -webkit-box-sizing: border-box;
            box-sizing: border-box;

            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            font-size: 10px;
        }

        body {
            font-size: 1.6rem;
            line-height: 1.6;
            overflow-x: hidden;
            font-family: var(--poppins-font);
        }

        img {
            width: 100%;
            display: block;
        }

        ul {
            list-style: none;
        }

        a {
            text-decoration: none;
            color: var(--dark-color);
        }

        body {
            background-color: var(--primary-bg);
        }



        .container-fluid .h {
            height: 100px;
        }

        .header-info .info-item {
            font-size: 15px;
        }

        .logo img {

            margin-bottom: 30px;
        }

        nav {
            background-color: #a7e0f2;
        }

        nav .nav-link {
            color: black !important;
            font-size: 18px;
        }

        nav .dropdown-item {
            color: black !important;
            font-size: 16px;
        }

        nav .dropdown-menu {
            background-color: #a7e0f2;
            width: auto;
            /* Set width to auto to fit content */
            max-width: 200px;
            /* Optional: limit max width */
            left: 50%;
            /* Center the dropdown menu */
            transform: translateX(-50%);
            /* Adjust position to center */
        }

        /* Center text in dropdown items */
        .dropdown-menu .dropdown-item {
            display: flex;
            /* Use flexbox for centering */
            justify-content: center;
            /* Center the text horizontally */
            align-items: center;
            /* Center the text vertically */
            color: black !important;
            /* Ensure text color is black */
            padding: 10px 10px;
            /* Add padding for better spacing */
        }

        nav ul li {
            margin: 5px 30px;
            margin-left: 40px;
            /* Remove left margin */
        }


        nav .dropdown-menu {
            background-color: #a7e0f2;
            width: auto;
            /* Set width to auto to fit content */
            max-width: 200px;
            /* Optional: limit max width */
            left: 60%;
            /* Center the dropdown menu */
            transform: translateX(-10%);
            /* Adjust position to center */
        }

        .dropdown-menu .dropdown-item {
            display: flex;
            justify-content: flex-start;
            margin-left: -50px;
            color: black !important;
            padding: 10px 50px;
        }

        /* Remove blue focus color */
        .navbar .dropdown-menu .dropdown-item:focus {
            background-color: transparent;
            color: inherit;

        }


        nav ul li a {
            color: black;
            /* Normal text color */
            text-decoration: none;
            /* Remove underline from links */
            font-size: 18px;
            /* Set font size */
        }

        /* Hover effect for navigation links */
        nav ul li a:hover {
            text-decoration: underline;
            /* Optional: Underline on hover */
        }

        .header-info .header-info {
            margin-right: 20px;
        }

        #search-bar {
            width: 200px;
        }

        #search {
            background-color: white;

        }

        #search:hover {

            color: #000 !important;
        }

        /* Basic styling for icons */
        .search-icon,
        .phone-icon,
        .email-icon {
            transition: all 0.3s ease-in-out;
            color: #000;
            /* Default icon color */
        }


        /* Hover effect for the search icon */
        .search-icon:hover {
            color: #007bff;
            /* Change color on hover */
            transform: scale(1.2);
            /* Slightly increase size */
        }

        /* Hover effect for the phone icon */
        .phone-icon:hover {
            color: #28a745;
            /* Change color to green */
            transform: scale(1.2);
            /* Slightly increase size */
        }

        /* Hover effect for the email icon */
        .email-icon:hover {
            color: #dc3545;
            /* Change color to red */
            transform: scale(1.2);
            /* Slightly increase size */
        }

        /* Hover effect for the calendar icon */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .navbar .navbar-toggler {
            padding: 0.5rem 1rem;
            /* Increase padding for a larger button */
            border: none;
            /* Remove border for a cleaner look */
            font-size: 1.2rem;
            /* Increase font size for better visibility */
        }

        .navbar .navbar-toggler-icon {
            width: 30px;
            /* Increase the width of the icon */
            height: 30px;
            /* Increase the height of the icon */
            background-size: 30px 30px;
            /* Adjust the background size */
        }

        /* Optional: Add hover effect for better interaction */
        .navbar .navbar-toggler:hover {
            background-color: rgba(0, 0, 0, 0.1);
            /* Slight background color on hover */
            border-radius: 5px;
            /* Rounded corners */
        }


        /* General Contact Section Styling */
        .contact-section {
            background-color: #1f4037;
            height: 150vh;
            background-image: url('../images/Lovepik_com-401764710-hospital-background-1-1024x592.webp');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            margin-top: 150px;
        }

        .contact-card {
            background-color: rgba(135, 206, 235, 0.5);
            /* Light Sky Blue with 50% opacity */
            padding: 20px;
            max-width: 1200px;
            /* increased width */
            width: 90%;
            /* takes full width of the parent container */
            border-radius: 12px;
            color: #ffffff;
            display: flex;
            gap: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .form-container {
            flex: 1.5;
            /* Larger relative width for the form section */
            margin-right: 20px;
        }

        .info-container {
            flex: 1;
            /* Smaller width for the contact details */
        }

        .contact-title {
            font-size: 3rem;
            font-weight: bold;
            color: #ffffff;
            margin: 0 auto;
            margin-bottom: 1.5rem;
        }

        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .form-label,
        .form-control,
        .btn-primary {
            color: #ffffff;
        }

        .form-container .form-label {
            font-weight: bold;
            color: #ffffff;
            opacity: 0.8;
            font-size: 2.4rem;
            /* Increase label text size */
        }

        .form-container .form-control {
            background-color: rgba(135, 206, 250, 0.5);
            /* Sky Blue with 50% opacity */
            border: none;
            color: #ffffff;
            padding: 15px;
            /* Adjust padding for larger input fields */
            border-radius: 8px;
            font-size: 2rem;
            /* Slightly larger text in input fields */
            transition: background-color 0.3s, transform 0.2s;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            /* Deep shadow effect */
        }


        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.9);
            /* Almost white with slight transparency */

            border: none;
            box-shadow: none;
            transform: scale(1.02);
        }

        .btn.btn-primary {
            background-color: #66d4ff;
            border: none;
            color: #1f4037;
            font-weight: bold;
            height: 50px;
            border-radius: 8px;
            padding: 10px 30px;
            font-size: 1.5rem;
            /* Ensure this is being applied */
            transition: background-color 0.3s, transform 0.2s;
        }


        .btn-primary:hover {
            background-color: #4db3a2;
            transform: scale(1.05);
        }

        /* Contact Icons and Details */
        .contact-icons a {
            color: #668aff;
            font-size: 1.5rem;
            transition: color 0.3s, transform 0.2s;
        }

        .contact-icons a:hover {
            color: #4db3a2;
            transform: scale(1.1);
        }

        .contact-details p {
            margin: 1rem 0;
            line-height: 1.3;
        }


        .info-container {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            max-width: 300px;

        }

        .contact-details {
            line-height: 70%;
            color: #060202;
            font-size: 2.2rem;
            margin-bottom: 150px;
        }

        .contact-details p {
            margin: 0;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
        }

        .contact-details p:last-child {
            border-bottom: none;
        }

        .contact-details strong {
            display: block;
            margin-bottom: 20px;
            font-weight: bold;
            color: #192a6c;
        }

        .contact-icons a {
            font-size: 2.5rem;
            color: #fff;
            transition: color 0.3s;
        }

        .contact-icons a:hover {
            color: #66ffcc;
        }

        /* Responsive styling for screens up to 1149px */
        @media (max-width: 1149px) {

            /* Adjust navbar width */
            #nav .navbar-collapse {
                min-width: 85%;
            }

            /* Navbar items alignment */
            nav ul li {
                margin: 5px 0;
            }

            nav ul li a {
                color: black;
                /* Default text color */
                font-size: 16px;
                text-align: left;
            }

            /* Dropdown menu adjustments */
            nav .dropdown-menu {
                max-width: 100%;
                left: 10%;
                transform: translateX(0);
            }

            .dropdown-menu .dropdown-item {
                justify-content: flex-start;
                margin-left: 0;
                padding: 8px 16px;
            }

            /* Adjust search bar */
            #search-bar {
                width: 80%;
                font-size: 0.9rem;
            }

            #search {
                padding: 0.3rem 0.5rem;
            }

            .phone-icon,
            .email-icon {
                font-size: 20px;
            }

            /* Responsive margin for icons */
            .search-icon,
            .phone-icon,
            .email-icon {
                margin-right: 10px;
            }
        }

        /* Remove blue focus color */
        .navbar .dropdown-menu .dropdown-item:focus {
            background-color: transparent;
            color: inherit;
        }

        /* Hover effects for navigation links */
        nav ul li a:hover {
            text-decoration: underline;
        }

        #search {
            background-color: white;
        }

        #search:hover {
            color: #000 !important;
        }

        /* Icon styling and hover effects */
        .search-icon,
        .phone-icon,
        .email-icon {
            transition: all 0.3s ease-in-out;
            color: #000;
        }

        .search-icon:hover {
            color: #007bff;
            transform: scale(1.2);
        }

        .phone-icon:hover {
            color: #28a745;
            transform: scale(1.2);
        }

        .email-icon:hover {
            color: #dc3545;
            transform: scale(1.2);
        }

        .find-doctor-section {
            margin-top: 200px;
            text-align: center;

        }

        .find-doctor-section h3 {
            color: #007bff;
            font-weight: bold;
        }

        .form-select {
            font-size: 1.5rem !important;
        }

        .custom-divider {
            width: 40px;
            height: 4px;
            background-color: skyblue;
            margin: 0 auto 20px auto;
        }

        .dropdown-btn,
        .search-btn {
            min-width: 200px;
        }

        .search-btn {
            font-size: 1.5rem !important;
            background-color: #f0ad4e !important;
            color: white !important;
            border: none !important;
        }

        .padding-x-3-3 {
            padding-left: 3.7rem !important;
            padding-right: 3.7rem !important;
        }


        .align-items-center {
            -ms-flex-align: center !important;
            align-items: center !important;
        }

        .doctor-img img {
            border-radius: 10px;
            object-fit: cover;
            width: 81px;
            height: 81px;
            min-width: 100px;
            min-height: 100px;
        }

        .doctor-img img {
            border-radius: 50% !important;
        }

        .doc-info-left {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            width: 100%;
        }

        .card {
            border-radius: 20px;
            border: 1px solid #f0f0f0;
            margin-bottom: 1.875rem;
            background: #FFFFFF;
            /* box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.04), 0px 0px 2px rgba(0, 0, 0, 0.06), 0px 0px 1px rgba(0, 0, 0, 0.04); */
            border-radius: 20px;
        }

        .pl-0 {
            padding-left: 0 !important;
        }

        .doctor-widget .doc-name {
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 3px;
        }

        .mmfont {
            font .card {
                border-radius: 20px;
            }

            .card {
                border: 1px solid #f0f0f0;
                margin-bottom: 1.875rem;
                background: #FFFFFF;
                /* box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.04), 0px 0px 2px rgba(0, 0, 0, 0.06), 0px 0px 1px rgba(0, 0, 0, 0.04); */
                border-radius: 20px;
            }
        }

        .doc-speciality {
            font-size: 14px;
            color: #757575;
            margin-bottom: 15px;
        }

        /* General Footer Styles */
        footer {
            margin-top: 100px;
            font-size: 10px;
            background-color: #333;
            color: #fff;
            padding: 20px 0;
            text-align: center;
            font-family: Arial, sans-serif;

        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            flex-wrap: wrap;
        }

        .footer-left,
        .footer-center,
        .footer-right {
            flex: 1;
            margin: 10px;
        }

        .footer-left h2,
        .footer-center h2,
        .footer-right h2 {
            font-size: 2.1rem;
        }

        .footer-left p,
        .footer-right p {
            font-size: 1.8rem;
        }

        .footer-center ul {
            list-style: none;
            padding: 0;
        }

        .footer-center ul li {
            margin-bottom: 10px;
        }

        .footer-center ul li a {
            color: #fff;
            font-size: 1.6rem;
            text-decoration: none;
        }

        .footer-center ul li a:hover {
            text-decoration: underline;
        }

        .map iframe {
            width: 100%;
            height: auto;
            border: none;
        }


        .footer-icons {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .footer-icons .copyright {

            font-size: 1.5rem;
        }

        .footer-icons a {
            color: #fff;
            font-size: 1.5rem;
        }

        .footer-icons .fa-telegram:hover {
            color: rgb(74, 149, 240);
        }

        .footer-icons .fa-facebook-messenger:hover {
            color: rgb(14, 53, 245);
        }



        /* Additional styles for the form */
        .form-group {
            margin-bottom: 1rem;
            /* Adjust margin for form groups */
        }

        .form-control {
            border-radius: 8px;
            /* Rounded input fields */
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-body {
            padding: 30px;
        }

        .hidden {
            display: none;
        }

        .data-input {
            /* font-family: 'CircularStd' !important; */
            font-style: normal;
            font-weight: 400;
            line-height: 20px;
            letter-spacing: 0.14em;
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            box-sizing: border-box;
            border-radius: 15px !important;
            font-size: 16px !important;
            width: 150px;
            color: #000000 !important;
            padding: 8px 30px !important;
            letter-spacing: 0.09em !important;
            width: 250px;
            cursor: pointer;
            text-align: center;
        }

        .icon {
            width: 25px;
            height: 25px;
        }

        .date-img {
            position: absolute;
            top: 8px;
            left: 40px;
        }

        .time-slot,
        .day-slot {
            background-color: #e9f2ff;
            border-radius: 10px;
            padding: 15px;
        }

        .schedule-date-range {
            font-weight: 600;
            margin-left: 480px;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .day-slot ul,
        .time-slot ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 10px;
            /* justify-content: space-around; */
        }

        .card-title {
            font-size: 20px !important;
            font-weight: bold;
            margin-left: 10px;
            margin-top: 10px;
        }

        .day-slot li {
            color: #4db3a2;
        }

        .day-slot li,
        .time-slot li {
            width: 220px;
            font-size: 15px;
            text-align: center;
            padding: 10px;
            cursor: pointer;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .time-slot li a {
            text-decoration: none;
            color: #333;
        }

        .time-slot li:hover {
            background-color: #4db3a2;
        }

        .schedule-time a {
            display: block;
            padding: 10px;
            background-color: #fff;
            border-radius: 10px;
            color: #333;
            text-decoration: none;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s;
        }

        .schedule-time a:hover {
            background-color: #2563EB;
            color: #fff;
        }

        .clinic-direction {
            font-weight: bold;
            color: #2563EB;
        }

        /* Responsive adjustments */

        @media (max-width: 1149px) {

            nav ul li {
                margin: 5px 20px;
                margin-left: 10px;
                /* Remove left margin */

            }

            nav .dropdown-menu {
                background-color: #a7e0f2;
                width: auto;
                /* Set width to auto to fit content */
                max-width: 150px;
                /* Optional: limit max width */
                left: 70%;
                /* Center the dropdown menu */
                transform: translateX(-10%);
                /* Adjust position to center */
            }

            #search-bar {
                width: 80%;
            }

            footer {

                margin-top: 0px;
                width: auto;
            }


        }

        @media (max-width: 1024px) {

            #emergency {
                height: 170px;
            }

            #emergency p {
                margin-top: 10px;
                line-height: 1.3em;
                font-size: 14.9px;
                font: bold;
            }

            footer {
                margin-top: 80px;
            }

            .form-control {
                font-size: 0.9rem;
                /* Smaller font size for inputs */
            }

        }

        @media (max-width: 800px) {

            footer {
                margin-top: 250px;
                width: auto;
            }
        }

        @media (max-width: 768px) {

            footer {
                width: auto;
                margin-top: 1100px;
            }

            .footer-container {
                flex-direction: column;
                align-items: center;
            }

            .footer-left,
            .footer-center,
            .footer-right {
                margin-bottom: 20px;
                text-align: center;
            }

            .map iframe {
                width: 100%;
                height: 200px;
            }

            .footer-icons {
                flex-direction: column;
                gap: 10px;
            }

        }

        @media (max-width: 486px) {

            footer {
                width: auto;


            }
        }

        /* Media Queries */
        @media(min-width: 450px) {
            .logo img {
                size: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="warp">
        <header>
            <div class="container-fluid header fixed-top  bg-white w-100 m-0">
                <div class="d-flex  justify-content-between h align-items-center">
                    <div class="logo d-flex align-items-center">
                        <img src="../images/cross.webp" alt="Logo" style="height: 35px; width: 30px; margin-right: 0px;">
                        <h1 class="m-0" id="logo1">Healthy Life</h1>
                    </div>

                    <div class="header-info d-flex">
                        <div class="info-item d-flex align-items-center me-3">
                            <i class="fa fa-phone me-2 animated-icon" style="font-size:25px"></i>
                            <p><b>EMERGENCY</b><br>09-755 512 445</p>
                        </div>
                        <div class="info-item d-flex align-items-center me-3">
                            <i class="fa fa-clock me-2 animated-icon" style="font-size:25px"></i>
                            <p><b>WORK HOUR</b><br>24 HOURS</p>
                        </div>

                    </div>
                </div>
            </div>
        </header>

        <nav class="navbar fixed-top  navbar-expand-lg" id="nav">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon "></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-2 ">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="../index_final.html">Home</a>
                        </li>

                        <!-- About with Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                About
                            </a>
                            <ul class="dropdown-menu m-0 color-none" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item d-lg-block" href="#">New & Event</a></li>
                                <li><a class="dropdown-item" href="#">Health Practial</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">FAQ</a>
                        </li>
                        <!-- Language Dropdown with Flags -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Language
                            </a>
                            <ul class="dropdown-menu m-0 color-none" aria-labelledby="languageDropdown">
                                <li><a class="dropdown-item" href="#"><img src="./images/usa_flag1png.png" alt="USA"
                                            class="me-2" style="width:20px;"> English</a></li>
                                <li><a class="dropdown-item" href="#"><img src="./images/myanmar_flagpng.png"
                                            alt="Myanmar" class="me-2" style="width:20px;"> Myanmar</a></li>


                            </ul>
                        </li>

                    </ul>
                    <!-- Search bar with icon -->
                    <form class="d-flex" role="search">
                        <input class="form-control me-2" id="search-bar" type="search" placeholder="Search"
                            aria-label="Search">
                        <button class="btn btn-outline-success " id="search" type="submit">Search</button>
                        <i class="fa fa-phone ms-3 phone-icon" style="font-size:24px"></i>
                        <i class="fa fa-envelope ms-3 email-icon" style="font-size:24px"></i>
                    </form>
                </div>
            </div>
        </nav>
    </div>
    <main>

        <div class="container find-doctor-section">
            <h3>FIND DOCTOR</h3>
            <div class="custom-divider"></div>
            <div class="row justify-content-center">
                <div class="col-md-3 mb-3">
                    <select class="form-select dropdown-btn" id="specialty" name="specialty" aria-label="Select Speciality">
                        <option selected>Select Speciality</option>
                        <?php foreach ($sepec as $s) : ?>
                            <option id="specialty_id" value="<?= $s->id ?>"><?= $s->specialty_name  ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <select class="form-select dropdown-btn" id="doctor" name="doctor" aria-label="Select Doctor">
                        <option selected>Select Doctor</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <button type="button" onclick="searchDoctor()"
                        class="btn search-btn w-100">Search</button>
                </div>
            </div>
        </div>

        <div id="DrInfo">
            <div class="doctor-widget justify-content-lg-start justify-content-md-start justify-content-center">
                <div class="doc-info-left align-items-lg-start align-items-md-start align-items-center">
                    <div class="doctor-img mr-lg-4 mr-md-4 mr-0" id="docImg">
                    </div>
                    <div class="doc-info-cont d-flex flex-column justify-content-center pl-lg-4 pl-md-4 pl-0 mt-2">
                        <h4 id="docName" class="doc-name"></h4>
                        <p id="docSpecialty" class="doc-speciality mt-1 mmfont"></p>
                        <div class="d-flex flex-row align-items-center justify-content-lg-start justify-content-md-start justify-content-center">
                            <div class="black-circle"></div>
                            <div id="additionalInfo" class="ml-2 mmfont" style="white-space:nowrap;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="card">
                <div class="card-body hidden" id="card_body">
                    <h5 class="card-title mb-4">Select Date & Time</h5>
                    <div class="position-relative">
                        <div class="div_date" onclick="showCalendar()">
                            <img src="../images/calendar.png" class="icon date-img" style="left:22px !important;">
                            <input type="text" readonly class="datetimepicker data-input"
                                id="txt_doctordate_11" placeholder="Select Date" autocomplete="off"
                                style="min-height:40px; max-height:40px; border:1px solid #E2E8F0; box-shadow:rgba(100, 100, 111, 0.1) 0px 7px 29px 0px;">
                        </div>
                    </div>

                    <!-- Schedule Header -->
                    <div class="schedule-header d-flex justify-content-between align-items-center">
                        <span class="schedule-date-range" id="schedule-date-range"></span>
                        <div>
                            <img src="https://cdn-icons-png.flaticon.com/512/892/892324.png" style="cursor:pointer; width:20px;" alt="Previous">
                            <img src="https://cdn-icons-png.flaticon.com/512/892/892346.png" style="cursor:pointer; width:20px;" alt="Next">
                        </div>
                    </div>

                    <!-- Day Slots -->
                    <div class="day-slot mt-3">
                        <ul id="day-slots"></ul>
                    </div>

                    <!-- Time Slots -->
                    <div class="time-slot mt-4">
                        <ul id="time-slots"></ul>
                    </div>

                    <p class="clinic-direction mt-3">* Please click on the available booking time</p>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <div class="footer-container">
            <div class="footer-left">
                <div class="footer-letter">
                    <h2>LOGO Hospital Name</h2>
                    <p>Leading the way in medical excellence with trusted and compassionate care,<br>ensuring the
                        highest standards of treatment for your well-being.</p>
                </div>
            </div>
            <div class="footer-center">
                <h2>IMPORTANT LINKS</h2>
                <ul>
                    <li><a href="#">APPOINTMENT</a></li>
                    <li><a href="#">SERVICE</a></li>
                    <li><a href="#">ABOUT US</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-right">
                <h2>Contact Us</h2>
                <p>Call: 09235888200</p>
                <p>E-mail: <a href="mailto:EPDAcademy@gmail.com">EPDAcademy@gmail.com</a></p>
                <p>Address: Bahan, Yuzana Tower</p>
                <div class="map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15277.629479075264!2d96.14424743157556!3d16.806134985116298!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ed3dbd488633%3A0x1e0ee7ac1788094c!2sYUZANA%20TOWER!5e0!3m2!1sen!2smm!4v1721320210397!5m2!1sen!2smm"
                        width="230" height="150" style="border:1px; margin-right: 300px; color: whitesmoke;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        <hr>
        <div class="footer-icons">
            <p class="copyright">&copy;2024 All Rights Reserved To Hospital Name</p>
            <a href="#"><i class="fab fa-telegram"></i></a>
            <a href="#"><i class="fab fa-facebook-messenger"></i></a>
            <a href="#"><i class="fas fa-envelope"></i></a>
        </div>
    </footer>
    <!-- Add Bootstrap CSS and JS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <script>
        function searchDoctor() {
            let doctorId = document.getElementById("doctor").value;
            let specialtyId = document.getElementById("specialty").value;
            let docImgDiv = document.getElementById("docImg");

            fetch(`../PhpFuncz/getDoctorInfo.php?doctor_id=${doctorId}&specialty_id=${specialtyId}`)
                .then(response => response.json())
                .then(data => {
                    docImgDiv.innerHTML = `<img src="../images/doctorma.svg" alt="Doctor Image">`;
                    document.getElementById("docName").innerText = data.name;
                    document.getElementById("docSpecialty").innerText = data.specialty;
                    document.getElementById("card_body").classList.remove("hidden");
                })
                .catch(error => console.error('Error:', error));
        }
    </script>


    <script>
        document.getElementById('specialty').addEventListener('change', function() {
            const specialtyId = this.value;

            // Check if a specialty is selected
            if (specialtyId) {
                fetchDoctors(specialtyId);
            }
        });

        function fetchDoctors(specialtyId) {
            // Perform the AJAX request
            fetch('../PhpFuncz/getDoctors.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        specialty_id: specialtyId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const doctorSelect = document.getElementById('doctor');
                    doctorSelect.innerHTML = '<option value="">Select Doctor</option>'; // Clear previous options

                    // Populate with new options
                    data.forEach(doctor => {
                        const option = document.createElement('option');
                        option.value = doctor.id;
                        option.textContent = doctor.name;
                        doctorSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error:', error));
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set today’s date as the default value in the input
            const dateInput = document.getElementById('txt_doctordate_11');

            const today = new Date();
            const formattedToday = today.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
            dateInput.value = formattedToday;

            // Initialize the schedule with today’s date on page load
            updateSchedule();
        });


        // Initialize Flatpickr on the input field
        function showCalendar() {
            const dateInput = document.getElementById('txt_doctordate_11');
            const dateDisplay = document.getElementById('schedule-date-range');

            if (!dateInput._flatpickr) {
                flatpickr(dateInput, {
                    dateFormat: "d M, Y",
                    defaultDate: "today",
                    allowInput: false,
                    onChange: function(selectedDates, dateStr) {
                        dateInput.value = dateStr;
                        dateDisplay.innerHTML = dateStr;
                        dateDisplay.value = dateStr;
                        updateSchedule();
                    }
                });
            }

            dateInput._flatpickr.open();
        }

        function updateSchedule() {
            const scheduleRange = document.getElementById("schedule-date-range");
            const daySlots = document.getElementById("day-slots");
            const timeSlots = document.getElementById("time-slots");

            const selectedDate = document.getElementById('txt_doctordate_11').value;

            // Parse the selected date and set it as the base date for calculations
            const [day, month, year] = selectedDate.split(" ");
            const today = new Date(`${month} ${day}, ${year}`);

            // Display the selected date in the range
            scheduleRange.textContent = today.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });

            daySlots.innerHTML = "";
            timeSlots.innerHTML = ""; // Clear previous time slots

            for (let i = 0; i < 5; i++) {
                // Create a new date object based on today's date
                const currentDate = new Date(today);
                currentDate.setDate(today.getDate() + i);

                const dayName = currentDate.toLocaleDateString('en-GB', {
                    weekday: 'short'
                });
                const dayNumber = currentDate.toLocaleDateString('en-GB', {
                    day: '2-digit'
                });

                const listItem = document.createElement("li");
                listItem.innerHTML = `<span>${dayName}</span><span class="slot-date" value="${dayNumber}">${dayNumber}</span>`;

                daySlots.appendChild(listItem);

                // Fetch available time slots for the current date
                displayTimeSlots(currentDate);
            }
        }

        function displayTimeSlots(date) {
            const timeSlots = document.getElementById("time-slots");
            const doctorId = document.getElementById('doctor').value;
            if (!timeSlots) {
                console.error('Element with ID "time-slots" not found.');
                return;
            }

            timeSlots.innerHTML = ""; // Clear existing time slots

            // Format the date as "YYYY-MM-DD" for the backend
            const formattedDate = date.toLocaleDateString('en-CA'); // "YYYY-MM-DD" format

            // Fetch available times and handle the response
            getAvailableTimesForDate(formattedDate)
                .then(availableTimes => {
                    if (Array.isArray(availableTimes) && availableTimes.length > 0) {
                        availableTimes.forEach(time => {
                            const timeItem = document.createElement("li");
                            timeItem.innerHTML = `<a href="appointment.php?doctor_id=${doctorId}&date=${formattedDate}&time=${time}">${time}</a>`;
                            timeSlots.appendChild(timeItem);
                        });
                    } else {
                        const timeItem = document.createElement("li");
                        timeItem.innerHTML = `<a href="#">No available times.</a>`;
                        timeSlots.appendChild(timeItem);
                    }
                })
                .catch(error => {
                    console.error('Error fetching available times:', error);
                });
        }

        function getAvailableTimesForDate(formattedDate) {
            const doctorId = document.getElementById('doctor').value;

            // Fetch available times from the backend with the formatted date
            return fetch(`../PhpFuncz/getDoctorAvailability.php?doctor_id=${doctorId}&date=${formattedDate}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .catch(error => {
                    console.error('Failed to fetch available times:', error);
                    throw error;
                });
        }
    </script>
</body>

</html>