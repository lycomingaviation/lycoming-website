<?php
include_once 'api/assets/libs/class.database.php';
include_once 'api/assets/libs/class.session.php';
include_once 'api/assets/libs/functions.php';
include_once 'api/assets/libs/tables.config.php';
include_once 'api/assets/libs/class.commen.php';

global $database, $db;

?>

<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from themeim.com/demo/flynext/home by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 10 Aug 2025 02:42:04 GMT -->

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Lycoming Aviation</title>
    <meta name="description" content="Register for DGCA-approved aviation courses at Lycoming Aviation. Join CPL, Cabin Crew, and Ground Staff training in Chennai, Salem, and Coimbatore.">
    <meta name="keywords" content="Lycoming Aviation Registration, Join CPL Course, Cabin Crew Training, Ground Staff Training, Aviation Courses India, DGCA Approved Courses, Pilot Training Chennai, Salem, Coimbatore">
    <meta name="author" content="Lycoming Aviation">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= BASE_URL ?>register">

    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon-16x16.png" />

    <!-- Open Graph -->
    <meta property="og:title" content="Register | Lycoming Aviation">
    <meta property="og:description" content="Sign up for CPL, Cabin Crew, and Ground Staff courses at Lycoming Aviation. Expert mentorship in Chennai, Salem, and Coimbatore.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= BASE_URL ?>register">
    <meta property="og:image" content="<?= BASE_URL ?>assets/images/og-image.jpg">
    <meta property="og:locale" content="en_IN">


    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Register | Lycoming Aviation">
    <meta name="twitter:description" content="Enroll in CPL, Cabin Crew, and Ground Staff courses at Lycoming Aviation. Training in Chennai, Salem, and Coimbatore.">
    <meta name="twitter:image" content="<?= BASE_URL ?>assets/images/og-image.png">
    <meta name="twitter:site" content="@LycomingAviation">

    <!-- Sitemap -->
    <link rel="sitemap" type="application/xml" title="Sitemap" href="<?= BASE_URL ?>sitemap.xml">

    <!-- DNS Prefetch -->
    <link rel="dns-prefetch" href="https://www.facebook.com">
    <link rel="dns-prefetch" href="https://www.instagram.com">
    <link rel="dns-prefetch" href="https://www.linkedin.com">
    <link rel="dns-prefetch" href="https://www.twitter.com">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <!-- fontawesome css link -->
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <!-- bootstrap css link -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- favicon -->
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <!-- swipper css link -->
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <!-- lightcase css links -->
    <link rel="stylesheet" href="assets/css/lightcase.css">
    <!-- odometer css link -->
    <link rel="stylesheet" href="assets/css/odometer.css">
    <!-- line-awesome-icon css -->
    <link rel="stylesheet" href="assets/css/icomoon.css">
    <!-- line-awesome-icon css -->
    <link rel="stylesheet" href="assets/css/line-awesome.min.css">
    <!-- animate.css -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!-- aos.css -->
    <link rel="stylesheet" href="assets/css/aos.css">
    <!-- nice select css -->
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <!-- main style css link -->
    <link rel="stylesheet" href="assets/css/style.css">

  <style>
    .registration-form-section {
        background-color: #ffffff;
        position: relative;
    }

    .registration-form-section .form-container {
        padding: 40px;
        border-radius: 10px;
        margin: 0 auto;
    }

    .registration-form-section .section-title {
        margin-bottom: 30px;
        text-align: center;
    }

    .registration-form-section .section-title__tagline {
        color: #ff621f;
        font-size: 18px;
        font-weight: 500;
    }

    .registration-form-section .section-title__title {
        font-size: 36px;
        font-weight: 700;
        color: #1a1a1a;
        background: linear-gradient(90deg, #007bff, #00c4cc);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .registration-form-section .form-group {
        margin-bottom: 20px;
    }

    .registration-form-section .form-group label {
        font-weight: 500;
        color: #333;
        margin-bottom: 8px;
        display: block;
        font-size: 16px;
    }

    .registration-form-section .form-group input,
    .registration-form-section .form-group select,
    .registration-form-section .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s ease;
        background: #f8f9fa;
    }

    .registration-form-section .form-group input:focus,
    .registration-form-section .form-group select:focus,
    .registration-form-section .form-group textarea:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
    }

    .registration-form-section .form-group input[type="file"] {
        padding: 10px;
        border: none;
        background: transparent;
    }
@media only screen and (max-width: 1199px) {
    .banner-section .row {
        flex-direction: column;
    }
}
    .registration-form-section .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .registration-form-section .form-group .required {
        color: #ff0000;
    }

    .registration-form-section .form-group .note {
        font-size: 14px;
        color: #666;
        margin-top: 5px;
        display: block;
    }

    .registration-form-section .form-check {
        margin-bottom: 15px;
    }

    .registration-form-section .form-check-label {
        font-weight: 500;
        color: #333;
        margin-left: 10px;
    }

    .registration-form-section .blog-btn {
        color: #fff;
        padding: 12px 30px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        transition: transform 0.3s ease, background 0.3s ease;
        display: block;
        width: 100%;
        max-width: 200px;
        margin: 0 auto;
    }

    .registration-form-section .terms-conditions {
        margin-top: 20px;
        padding: 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 10px;
        max-height: 200px;
        overflow-y: auto;
        font-size: 14px;
        color: #444;
        border: 1px solid #ddd;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .registration-form-section .terms-conditions strong {
        color: #007bff;
    }

    .registration-form-section .terms-conditions ul {
        padding-left: 20px;
        list-style-type: disc;
    }

    .registration-form-section .form-check-input {
        width: 18px;
        height: 18px;
        margin-top: 3px;
    }

    .custome-section {
        padding: 150px;
    }

    @media (max-width: 767px) {
        .registration-form-section .form-container {
            padding: 20px;
        }

        .custome-section {
            padding: 10px !important;
        }

        .registration-form-section .section-title__title {
            font-size: 28px;
        }

        .registration-form-section .form-group input,
        .registration-form-section .form-group select,
        .registration-form-section .form-group textarea {
            font-size: 14px;
        }

        .registration-form-section .blog-btn {
            max-width: 100%;
        }

        /* ✅ FIX: Force correct stacking order */
        .get-flight-two__inner {
            display: flex;
            flex-direction: column !important;
        }

        .service-thumb {
            order: 1;
        }

        .registration-form-section {
            order: 2;
        }
    }

    .form-check {
        display: -webkit-inline-box;
    }
.nice-select{
    width:100% !important;
}
    /* Modal Styles */
    #termsModal .modal-content {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    #termsModal .modal-header {
        background: linear-gradient(90deg, #007bff, #00c4cc);
        color: #fff;
        border-bottom: none;
        padding: 20px;
        text-align: center;
    }

    #termsModal .modal-title {
        font-size: 24px;
        font-weight: 700;
        width: 100%;
    }

    #termsModal .modal-body {
        padding: 30px;
        max-height: 60vh;
        overflow-y: auto;
        background: #f8f9fa;
        font-size: 15px;
        line-height: 1.6;
        color: #333;
    }

    #termsModal .modal-body strong {
        color: #007bff;
        font-size: 18px;
        display: block;
        margin-top: 20px;
        margin-bottom: 10px;
    }

    #termsModal .modal-body p {
        margin-bottom: 15px;
    }

    #termsModal .modal-body ul {
        padding-left: 25px;
        list-style-type: disc;
        margin-bottom: 15px;
    }

    #termsModal .modal-body ul li {
        margin-bottom: 10px;
    }

    #termsModal .modal-footer {
        border-top: none;
        padding: 15px;
        justify-content: center;
    }

    #termsModal .btn-close-modal {
        background: linear-gradient(90deg, #007bff, #00c4cc);
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 5px;
        font-weight: 600;
        transition: transform 0.3s ease;
    }

    #termsModal .btn-close-modal:hover {
        transform: scale(1.05);
    }

    .terms-link {
        color: #007bff;
        text-decoration: underline;
        cursor: pointer;
    }

    .terms-link:hover {
        color: #0056b3;
    }
</style>

</head>

<body>


    <div class="page-wrapper">

<?php include_once 'includes/header.php' ?>


        <section class="banner-section custome-section">
            <!-- <div class="get-flight-two__shape-3 zoom-fade-2">
                <img src="assets/images/shapes/get-flight-two-shape-3.png" alt="">
            </div>
            <div class="get-flight-two__shape-4 float-bob-x">
                <img src="assets/images/shapes/get-flight-two-shape-4.png" alt="">
            </div> -->
            <div class="container">
                <div class="get-flight-two__content-box">
                    <!-- <div class="service-thumb text-center">
                        <img src="assets/images/plane.png" alt="plane">
                    </div> -->
                    <div class="get-flight-two__inner">
                        <!--<div class="service-thumb text-center">-->
                        <!--    <img src="assets/images/plane.png" alt="plane">-->
                        <!--</div>-->
                        <section class="registration-form-section">
                            <div class="container">
                                <div class="form-container">
                                    <div class="section-title">
                                        <span class="section-title__tagline">Lycoming Aviation Academy</span>
                                        <h2 class="section-title__title">Registration Form</h2>
                                        <p>Registration Fee: 2,000 INR + GST* (Non-refundable)<br>*Includes Candidate EGCA ID Registration and Class II Medicals Appointment</p>
                                    </div>
                                    <form id="contact_form" class="registration-form contact-form bg-light">
                                        <div class="row">
                                            <!-- Personal Information -->
                                            <div class="col-md-6 form-group">
                                                <label for="full-name">Name (CAPITAL) <span class="required">*</span></label>
                                                <input type="text" id="full-name" name="full-name" placeholder="First Name + Middle Name + Last Name" required>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="father-name">Father Name (CAPITAL) <span class="required">*</span></label>
                                                <input type="text" id="father-name" name="father-name" placeholder="Father's Name" required>
                                            </div>
                                            <div class="col-md-6 form-group">
    <label for="gender">Gender <span class="required">*</span></label>
    <select id="gender" name="gender" required>
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="others">Others</option>
    </select>
</div>

                                            <div class="col-md-6 form-group">
                                                <label for="address">Address <span class="required">*</span></label>
                                                <textarea id="address" name="address" placeholder="Your Address" required></textarea>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="city">City <span class="required">*</span></label>
                                                <input type="text" id="city" name="city" placeholder="Your City" required>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="state">State <span class="required">*</span></label>
                                                <input type="text" id="state" name="state" placeholder="Your State" required>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="postal-code">Postal Code <span class="required">*</span></label>
                                                <input type="text" id="postal-code" name="postal-code" placeholder="Your Postal Code" required>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="mobile">Mobile <span class="required">*</span></label>
                                                <input type="tel" id="mobile" name="mobile" placeholder="Your Mobile Number" required>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="email">Email <span class="required">*</span></label>
                                                <input type="email" id="email" name="email" placeholder="Your Email" required>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="dob">Date of Birth <span class="required">*</span></label>
                                                <input type="text" id="dob" name="dob" placeholder="dd/mm/yyyy" required>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="place-of-birth">Place of Birth</label>
                                                <input type="text" id="place-of-birth" name="place-of-birth" placeholder="Your Place of Birth">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label for="citizenship">Citizenship <span class="required">*</span></label>
                                                <input type="text" id="citizenship" name="citizenship" placeholder="Your Citizenship" required>
                                            </div>
                                            <!-- Academic History -->
                                            <div class="col-md-12 form-group" style="overflow:auto;">
                                                <label>Academic History <span class="required">*</span></label>
                                                <table class="table table-bordered" id="academic-table">
                                                    <thead>
                                                        <tr>
                                                            <th>School / College Name</th>
                                                            <th>Percentage</th>
                                                            <th>Passed Out Year</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><input type="text" name="school-college[]" placeholder="School or College Name" required></td>
                                                            <td><input type="text" name="percentage[]" placeholder="Your Percentage" required></td>
                                                            <td><input type="text" name="passed-out-year[]" placeholder="Year of Passing" required></td>
                                                            <td><button type="button" class="btn btn-danger remove-row">Remove</button></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <button type="button" class="btn btn-primary" id="add-row">Add Row</button>
                                            </div>
                                            <!-- Admission Information -->
                                            <div class="col-md-12 form-group">
                                                <label for="course">Which course are you looking for <span class="required">*</span></label>
                                                <select id="course" name="course" required>
                                                    <option value="">Select Course</option>
                                                    <option value="cpl">CPL</option>
                                                    <option value="ground-staff">Ground Staff</option>
                                                    <option value="cabin-crew">Cabin Crew</option>
                                                </select>
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label>When you prefer to start <span class="required">*</span></label>
                                                <div class="form-check">
                                                    <input type="radio" id="current-batch" name="start-preference" value="current-batch" required>
                                                    <label class="form-check-label" for="current-batch">Current Batch</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="radio" id="next-batch" name="start-preference" value="next-batch">
                                                    <label class="form-check-label" for="next-batch">Next Batch</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="radio" id="later" name="start-preference" value="later">
                                                    <label class="form-check-label" for="later">Later</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6 form-group">
                                                <label for="date">Date <span class="required">*</span></label>
                                                <input type="text" id="date" name="date" placeholder="dd/mm/yyyy" required>
                                            </div>
                                            <div class="col-md-12 form-group text-center">
                                                <div id="form-message" style="display: none;"></div>
                                                <button type="submit" class="btn--base mt-10">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </section>

                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>

        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Footer
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    </div>




    <!-- jquery -->
    <script src="assets/js/jquery.js"></script>
    <!-- bootstrap js -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- swipper js -->
    <script src="assets/js/swiper.min.js"></script>
    <!-- lightcase js-->
    <script src="assets/js/lightcase.js"></script>
    <!-- odometer js -->
    <script src="assets/js/odometer.min.js"></script>
    <!-- viewport js -->
    <script src="assets/js/viewport.jquery.js"></script>
    <!-- progress js -->
    <script src="assets/js/circle-progress.min.js"></script>
    <!-- aos js file -->
    <script src="assets/js/aos.js"></script>
    <!-- nice select js -->
    <script src="assets/js/jquery.nice-select.js"></script>
    <!-- main -->
    <script src="assets/js/main.js"></script>


    <!-- Add SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const validation = new window.JustValidate('#contact_form', {
                errorFieldCssClass: 'is-invalid',
                errorLabelCssClass: 'text-danger',
                focusInvalidField: true,
                validateBeforeSubmitting: true
            });
            document.getElementById('gender').addEventListener('change', function() {
                validation.revalidateField('#gender');
            });
            validation
                .addField('#full-name', [{
                        rule: 'required',
                        errorMessage: 'Name is required'
                    },
                    {
                        rule: 'minLength',
                        value: 3,
                        errorMessage: 'Name must be at least 3 characters'
                    }
                ])
                .addField('#father-name', [{
                    rule: 'required',
                    errorMessage: 'Father Name is required'
                }])
                .addField('#gender', [{
                    rule: 'required',
                    errorMessage: 'Gender is required'
                }])
                .addField('#address', [{
                    rule: 'required',
                    errorMessage: 'Address is required'
                }])
                .addField('#city', [{
                    rule: 'required',
                    errorMessage: 'City is required'
                }])
                .addField('#state', [{
                    rule: 'required',
                    errorMessage: 'State is required'
                }])
                .addField('#postal-code', [{
                        rule: 'required',
                        errorMessage: 'Postal Code is required'
                    },
                    {
                        rule: 'number',
                        errorMessage: 'Postal Code must be a number'
                    }
                ])
                .addField('#mobile', [{
                        rule: 'required',
                        errorMessage: 'Mobile is required'
                    },
                    {
                        rule: 'number',
                        errorMessage: 'Mobile must be a number'
                    },
                    {
                        rule: 'minLength',
                        value: 10,
                        errorMessage: 'Mobile must be at least 10 digits'
                    }
                ])
                .addField('#email', [{
                        rule: 'required',
                        errorMessage: 'Email is required'
                    },
                    {
                        rule: 'email',
                        errorMessage: 'Email is invalid'
                    }
                ])
                .addField('#dob', [{
                    rule: 'required',
                    errorMessage: 'Date of Birth is required'
                }])
                .addField('#citizenship', [{
                    rule: 'required',
                    errorMessage: 'Citizenship is required'
                }])
                .addField('#course', [{
                    rule: 'required',
                    errorMessage: 'Course selection is required'
                }])
                .addField('#date', [{
                    rule: 'required',
                    errorMessage: 'Date is required'
                }])
                .addRequiredGroup('input[name="start-preference"]', 'Please select when you prefer to start');
        });
    </script>

    <script>
        // Add and Remove Academic History Rows
        document.getElementById('add-row').addEventListener('click', function() {
            var table = document.getElementById('academic-table').getElementsByTagName('tbody')[0];
            var newRow = table.insertRow();
            newRow.innerHTML = `
            <td><input type="text" name="school-college[]" placeholder="School or College Name" required></td>
            <td><input type="text" name="percentage[]" placeholder="Your Percentage" required></td>
            <td><input type="text" name="passed-out-year[]" placeholder="Year of Passing" required></td>
            <td><button type="button" class="btn btn-danger remove-row">Remove</button></td>
        `;
            attachRemoveListeners();
        });

        function attachRemoveListeners() {
            var removeButtons = document.querySelectorAll('.remove-row');
            removeButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    this.closest('tr').remove();
                });
            });
        }

        attachRemoveListeners();

        // AJAX Form Submission
        document.getElementById('contact_form').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            var form = this;
            var formData = new FormData();

            // Collect single-value fields (excluding radio buttons to handle them separately)
            form.querySelectorAll('input:not([type="radio"]):not([name*="[]"]), select, textarea').forEach(function(input) {
                formData.append(input.name, input.value);
            });

            // Collect selected start-preference radio button value
            var startPreference = form.querySelector('input[name="start-preference"]:checked');
            if (startPreference) {
                formData.append('start-preference', startPreference.value);
            }

            // Collect academic history rows
            var academicRows = document.querySelectorAll('#academic-table tbody tr');
            var academicData = {
                'school-college': [],
                'percentage': [],
                'passed-out-year': []
            };
            academicRows.forEach(function(row) {
                academicData['school-college'].push(row.querySelector('input[name="school-college[]"]').value);
                academicData['percentage'].push(row.querySelector('input[name="percentage[]"]').value);
                academicData['passed-out-year'].push(row.querySelector('input[name="passed-out-year[]"]').value);
            });
            formData.append('academic_history', JSON.stringify(academicData));

            // Debug: Log form data to console
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
            }

            // AJAX request
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'registerAction.php', true);
            xhr.onreadystatechange = function() {
                var messageDiv = document.getElementById('form-message');
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            messageDiv.style.display = 'block';
                            if (response.success) {
                                messageDiv.className = 'alert alert-success';
                                messageDiv.textContent = response.message || 'Registration successful!';
                                form.reset(); // Reset form on success
                            } else {
                                messageDiv.className = 'alert alert-danger';
                                messageDiv.textContent = response.message || 'Registration failed. Please try again.';
                            }
                        } catch (e) {
                            messageDiv.style.display = 'block';
                            messageDiv.className = 'alert alert-danger';
                            messageDiv.textContent = 'Error processing response. Please try again.';
                        }
                    }
                }
            };
            xhr.send(formData);
        });
    </script>

</body>

</html>