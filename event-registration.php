<?php
include_once 'api/assets/libs/class.database.php';
include_once 'api/assets/libs/functions.php';
include_once 'api/assets/libs/tables.config.php';
if (!defined('BASE_URL')) include_once 'api/assets/libs/db.config.php';
global $database, $db;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Event Registration | Aviation Event 2026 | Lycoming Aviation</title>
    <meta name="description" content="Register for Aviation Event 2026 at Lycoming Aviation Academy. Gain insights from industry leaders and explore career opportunities.">
    <link rel="canonical" href="<?= defined('BASE_URL') ? BASE_URL : '' ?>event-registration">

    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon-16x16.png" />
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <link rel="stylesheet" href="assets/css/lightcase.css">
    <link rel="stylesheet" href="assets/css/icomoon.css">
    <link rel="stylesheet" href="assets/css/line-awesome.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/aos.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .event-registration-page { padding-bottom: 80px; }
        .event-registration-page .banner-section { min-height: 280px; }
        .event-registration-page .intro-block {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 40px;
            border-left: 4px solid #007bff;
        }
        .event-registration-page .intro-block h2 { font-size: 1.5rem; margin-bottom: 12px; color: #1a1a1a; }
        .event-registration-page .intro-block ul { margin: 0; padding-left: 20px; color: #444; }
        .event-registration-page .intro-block li { margin-bottom: 8px; }
        .event-registration-page .required-note { color: #dc3545; font-size: 0.9rem; margin-bottom: 24px; }
        .event-registration-page .form-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            padding: 28px 32px;
            margin-bottom: 28px;
            border: 1px solid #eee;
        }
        .event-registration-page .form-card h3 {
            font-size: 1.2rem;
            color: #1a1a1a;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #007bff;
        }
        .event-registration-page .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: block;
            font-size: 0.95rem;
        }
        .event-registration-page .form--control,
        .event-registration-page .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .event-registration-page .form--control:focus,
        .event-registration-page .form-control:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.15);
        }
        .event-registration-page textarea.form--control,
        .event-registration-page textarea.form-control { min-height: 100px; resize: vertical; }
        .event-registration-page .form-check-wrap { display: flex; flex-wrap: wrap; gap: 12px 24px; }
        .event-registration-page .form-check-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .event-registration-page .form-check-item input { width: 18px; height: 18px; margin: 0; cursor: pointer; }
        .event-registration-page .scale-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 8px;
        }
        .event-registration-page .scale-row label.scale-opt {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            padding: 8px 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            transition: border-color 0.2s, background 0.2s;
        }
        .event-registration-page .scale-row label.scale-opt:hover { border-color: #007bff; background: #f8f9fa; }
        .event-registration-page .scale-row input:checked + span { font-weight: 700; color: #007bff; }
        .event-registration-page .scale-row label.scale-opt:has(input:checked) { border-color: #007bff; background: #e7f1ff; }
        .event-registration-page .conditional-field { display: none; }
        .event-registration-page .conditional-field.show { display: block; }
        .event-registration-page .payment-card {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 12px;
            padding: 24px;
            margin: 20px 0;
            border: 1px solid #cbd5e1;
        }
        .event-registration-page .payment-card h4 { font-size: 1.1rem; margin-bottom: 12px; color: #0f172a; }
        .event-registration-page .bank-details {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-top: 16px;
            font-size: 0.95rem;
            line-height: 1.7;
            border: 1px solid #e2e8f0;
        }
        .event-registration-page .bank-details strong { color: #0f172a; }
        .event-registration-page .file-upload-wrap {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 24px;
            text-align: center;
            background: #f8fafc;
            transition: border-color 0.2s, background 0.2s;
        }
        .event-registration-page .file-upload-wrap:hover { border-color: #007bff; background: #f0f7ff; }
        .event-registration-page .file-upload-wrap input[type="file"] { font-size: 0.95rem; }
        .event-registration-page .file-note { font-size: 0.85rem; color: #64748b; margin-top: 8px; }
        .event-registration-page .btn--base { padding: 14px 36px; font-size: 1rem; font-weight: 600; }
        @media (max-width: 767px) {
            .event-registration-page .form-card { padding: 20px; }
            .event-registration-page .scale-row { flex-direction: column; align-items: flex-start; }
        }
        /* Duplicate registration SweetAlert modal */
        .swal-duplicate-popup {
            max-width: 480px !important;
            border-radius: 16px !important;
            padding: 32px 24px !important;
        }
    </style>
</head>
<body>
    <div class="page-wrapper event-registration-page">
<?php include_once 'includes/header.php'; ?>

        <section class="banner-section inner-banner-section bg-overlay-black bg_img" data-background="assets/images/bg/inner-bg.png">
            <div class="container-fluid">
                <div class="row justify-content-center align-items-center">
                    <div class="col-xl-12 text-center">
                        <div class="banner-content">
                            <h1 class="title">AVIATION Event 2026</h1>
                            <div class="breadcrumb-area">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="home">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Event Registration</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-section ptb-120">
            <div class="container">
                <p class="required-note">All questions marked with <span class="text-danger">*</span> are required.</p>

                <form id="event_registration_form" action="eventRegistrationAction.php" method="post">
                    <input type="hidden" name="page" value="event-registration">
                    <input type="hidden" name="registration_id" id="registration_id_field" value="">
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" value="">
                    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id" value="">
                    <input type="hidden" name="razorpay_signature" id="razorpay_signature" value="">


                    <!-- Image 1: Basic Info -->
                    <div class="form-card">
                        <div class="row">
                            <div class="col-12 form-group">
                                <label>Name (Capital) <span class="text-danger">*</span></label>
                                <input type="text" class="form--control" name="name_capital" placeholder="Your answer" required>
                            </div>
                            <div class="col-12 form-group">
                                <label>E-mail <span class="text-danger">*</span></label>
                                <input type="email" class="form--control" name="email" placeholder="Your answer" required>
                            </div>
                            <div class="col-12 form-group">
                                <label>Qualification <span class="text-danger">*</span></label>
                                <input type="text" class="form--control" name="qualification" placeholder="Your answer" required>
                            </div>
                            <div class="col-12 form-group">
                                <label>Contact Number <span class="text-danger">*</span></label>
                                <input type="text" class="form--control" name="contact_number" placeholder="Your answer" required>
                            </div>
                            <div class="col-12 form-group">
                                <label>Location <span class="text-danger">*</span></label>
                                <input type="text" class="form--control" name="location" placeholder="Your answer" required>
                            </div>
                        </div>
                    </div>

                    <!-- Image 2: Education & Career -->
                    <div class="form-card">
                        <div class="row">
                            <div class="col-12 form-group">
                                <label>In 12th <span class="text-danger">*</span></label>
                                <div class="form-check-wrap">
                                    <label class="form-check-item"><input type="radio" name="in_12th" value="YES" required> YES</label>
                                    <label class="form-check-item"><input type="radio" name="in_12th" value="NO"> NO</label>
                                    <label class="form-check-item"><input type="radio" name="in_12th" value="OTHERS"> OTHERS</label>
                                </div>
                            </div>
                            <div class="col-12 form-group">
                                <label>WHAT ARE YOU LOOKING FOR? <span class="text-danger">*</span></label>
                                <div class="form-check-wrap">
                                    <label class="form-check-item"><input type="radio" name="looking_for" value="COMPLETE CPL(PILOT) PROCESS" required> COMPLETE CPL(PILOT) PROCESS</label>
                                    <label class="form-check-item"><input type="radio" name="looking_for" value="GROUND STAFF"> GROUND STAFF</label>
                                    <label class="form-check-item"><input type="radio" name="looking_for" value="CABIN CREW"> CABIN CREW</label>
                                    <label class="form-check-item"><input type="radio" name="looking_for" value="OTHER AVIATION JOBS"> OTHER AVIATION JOBS</label>
                                </div>
                            </div>
                            <div class="col-12 form-group">
                                <label>Rate your knowledge about CPL PROCESS, If you are looking Pilot as your carrier</label>
                                <div class="scale-row">
<?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <label class="scale-opt"><input type="radio" name="cpl_knowledge_rating" value="<?= $i ?>"> <span><?= $i ?></span></label>
<?php endfor; ?>
                                </div>
                                <a href="#" class="clear-rating small text-muted" data-target="cpl_knowledge_rating">Clear selection</a>
                            </div>
                        </div>
                    </div>

                    <!-- Image 3: Knowledge & Experience -->
                    <div class="form-card">
                        <div class="row">
                            <div class="col-12 form-group">
                                <label>Rate your knowledge about CABIN CREW, If you are looking for Ground handler in Aviation</label>
                                <div class="scale-row">
<?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <label class="scale-opt"><input type="radio" name="cabin_crew_knowledge_rating" value="<?= $i ?>"> <span><?= $i ?></span></label>
<?php endfor; ?>
                                </div>
                            </div>
                            <div class="col-12 form-group">
                                <label>Rate your knowledge about GROUND STAFF, If you are looking for Ground handler in Aviation</label>
                                <div class="scale-row">
<?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <label class="scale-opt"><input type="radio" name="ground_staff_knowledge_rating" value="<?= $i ?>"> <span><?= $i ?></span></label>
<?php endfor; ?>
                                </div>
                            </div>
                            <div class="col-12 form-group">
                                <label>Why do you want to participate in this aviation event?</label>
                                <textarea class="form--control" name="why_participate" placeholder="Your answer" rows="3"></textarea>
                            </div>
                            <div class="col-12 form-group">
                                <label>Do you have any previous experience or interest in aviation? <span class="text-danger">*</span></label>
                                <div class="form-check-wrap">
                                    <label class="form-check-item"><input type="radio" name="previous_experience" value="Yes" required> Yes</label>
                                    <label class="form-check-item"><input type="radio" name="previous_experience" value="No"> No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Image 4: Guest & Event -->
                    <div class="form-card">
                        <div class="row">
                            <div class="col-12 form-group">
                                <label>Add on GUEST (1), Relationship to Student <span class="text-danger">*</span></label>
                                <p class="small text-muted mb-2"><strong>Note:</strong> This event is exclusive to students and their parents. Each participant will be provided with a pass for themselves and ONE GUEST. No additional guests will be permitted.</p>
                                <div class="form-check-wrap">
                                    <label class="form-check-item"><input type="radio" name="guest_relationship" value="PARENTS" required> PARENTS</label>
                                    <label class="form-check-item"><input type="radio" name="guest_relationship" value="GAURDIAN"> GAURDIAN</label>
                                    <label class="form-check-item"><input type="radio" name="guest_relationship" value="FRIENDS"> FRIENDS</label>
                                    <label class="form-check-item"><input type="radio" name="guest_relationship" value="NO GUEST"> NO GUEST</label>
                                </div>
                            </div>
                            <div class="col-12 form-group">
                                <label>How come you know about this event ? <span class="text-danger">*</span></label>
                                <div class="form-check-wrap">
                                    <label class="form-check-item"><input type="checkbox" name="how_know_event[]" value="Instagram"> Instagram</label>
                                    <label class="form-check-item"><input type="checkbox" name="how_know_event[]" value="Youtube"> Youtube</label>
                                    <label class="form-check-item"><input type="checkbox" name="how_know_event[]" value="Facebook"> Facebook</label>
                                    <label class="form-check-item"><input type="checkbox" name="how_know_event[]" value="X"> X</label>
                                </div>
                            </div>
                            <div class="col-12 form-group">
                                <label>Did you get a chance to attend the 2024 aviation event held in Salem by Lycoming, titled 'We Are Here for a Reason'? <span class="text-danger">*</span></label>
                                <div class="form-check-wrap">
                                    <label class="form-check-item"><input type="radio" name="attended_2024_event" value="Yes" required> Yes</label>
                                    <label class="form-check-item"><input type="radio" name="attended_2024_event" value="No"> No</label>
                                </div>
                            </div>
                        </div>
                    </div>

<?php /* Payment Details Section - Commented - using Razorpay instead
                    <div class="form-card">
                        <h3><i class="fas fa-credit-card mr-2"></i> Payment Details</h3>
                        <p class="font-weight-bold mb-2"><strong>NOTE:</strong> TO SHOW YOUR ENCOURAGEMENT WE REQUEST YOU TO PAY RS - 199/-(FOOD INCLUDED). ONCE PAYMENT RECEIVED THE TICKET WILL BE SENT TO YOUR REGISTERED MAIL</p>
                        <p class="font-weight-bold mb-3"><strong>KINDLY ATTACH THE SCREENSHOT OF THE PAYMENT BELOW</strong></p>
                        <div class="payment-card d-flex flex-wrap align-items-start gap-4">
                            <div class="bank-details flex-grow-1">
                                <strong>LYCOMING AVIATION ACADEMY</strong> <small class="text-muted">BANK ACCOUNT DETAILS</small><br><br>
                                <strong>ACCOUNT TRANSFER</strong><br>
                                ACCOUNT NO: 42327020843<br>
                                IFSC: SBIN0063210<br>
                                BRANCH: OMALUR TOWN<br>
                                UPI ID: LYCOMINGG@SBI
                            </div>
                            <div class="qr-placeholder bg-light border rounded p-3 text-center" style="min-width: 140px;">
                                <small class="text-muted d-block mb-2">QR Code</small>
                                <div class="bg-white border rounded p-2 d-inline-block" style="width: 100px; height: 100px;"></div>
                            </div>
                        </div>
                        <p class="small text-muted mt-3 mb-3"><strong>Note:</strong> Students must send a screenshot of the payment to <strong>8925850808</strong> or <strong>info@lycomingaviation.com</strong> and get an invoice within 6 hours of payment to avoid payment confusion.</p>
                        <div class="form-group">
                            <label>Upload payment screenshot <span class="text-danger">*</span></label>
                            <div class="file-upload-wrap">
                                <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required>
                                <p class="file-note mb-0">Upload 1 supported file: PDF or image. Max 10 MB.</p>
                            </div>
                        </div>
                        <div class="form-group mt-4">
                            <label>"If you have completed the payment, kindly reply with YES. If not, please feel free to share any queries you may have." <span class="text-danger">*</span></label>
                            <textarea class="form--control" name="payment_confirmation" placeholder="Your answer" rows="3" required></textarea>
                        </div>
                    </div>
                    */ ?>
                    <!-- Payment: Rs 299 via Razorpay - redirects to payment gateway on Submit -->
                    <div class="form-card">
                        <p class="font-weight-bold mb-0"><strong>NOTE:</strong> Registration fee is <strong>Rs 299</strong> (FOOD INCLUDED). After filling the form, click Submit to proceed to secure payment via Razorpay. Once payment is received, the ticket will be sent to your registered email.</p>
                    </div>

                    <div class="d-flex flex-wrap gap-2 pt-3">
                        <button type="submit" class="btn--base">Submit</button>
                        <a href="#" class="btn btn-outline-secondary clear-form-btn">Clear form</a>
                    </div>
                    <p class="mt-3 small text-muted">Never submit passwords through this form.</p>
                </form>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>
    </div>

    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Clear selection for rating fields
            document.querySelectorAll('.clear-rating').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    var target = this.getAttribute('data-target');
                    var radios = document.querySelectorAll('input[name="' + target + '"]');
                    radios.forEach(function(r) { r.checked = false; });
                });
            });
            // Clear form button
            var clearBtn = document.querySelector('.clear-form-btn');
            if (clearBtn) {
                clearBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('event_registration_form').reset();
                });
            }
            var form = document.getElementById('event_registration_form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var howKnow = document.querySelectorAll('input[name="how_know_event[]"]:checked');
                if (howKnow.length === 0) {
                    Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select at least one option for "How come you know about this event?"' });
                    return;
                }
                var nameEl    = form.querySelector('[name="name_capital"]');
                var emailEl   = form.querySelector('[name="email"]');
                var contactEl = form.querySelector('[name="contact_number"]');
                var submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Saving...'; }

                // ── STEP 1: Save form data to DB (payment_status = pending) ──
                var formData = new FormData(form);
                fetch('save_registration.php', { method: 'POST', body: formData })
                    .then(function(r) { return r.json(); })
                    .then(function(saveData) {
                        if (!saveData.success) {
                            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit'; }
                            if (saveData.error_code === 'duplicate') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Already Registered!',
                                    html:
                                        '<p style="color:#444;font-size:15px;margin-bottom:16px;">' +
                                        'Your <strong>' + (saveData.which || 'email or mobile number') + '</strong> ' +
                                        'is already registered for the <strong>Aviation Event 2026</strong>.' +
                                        '</p>' +
                                        '<p style="color:#666;font-size:14px;margin-bottom:20px;">' +
                                        'If you believe this is a mistake or need help, please contact our support team.' +
                                        '</p>' +
                                        '<div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">' +
                                        '<a href="https://wa.me/918925850808?text=' + encodeURIComponent('Hi, I need help with my Aviation Event 2026 registration.') + '" ' +
                                        'target="_blank" ' +
                                        'style="display:inline-flex;align-items:center;gap:8px;background:#25D366;color:#fff;text-decoration:none;padding:10px 20px;border-radius:8px;font-weight:600;font-size:14px;">' +
                                        '📱 WhatsApp Support' +
                                        '</a>' +
                                        '<a href="mailto:info@lycomingaviation.com?subject=Registration%20Issue&body=Hi%2C%20I%20need%20help%20with%20my%event%20registration." ' +
                                        'style="display:inline-flex;align-items:center;gap:8px;background:#6a3de8;color:#fff;text-decoration:none;padding:10px 20px;border-radius:8px;font-weight:600;font-size:14px;">' +
                                        '✉️ Email Support' +
                                        '</a>' +
                                        '</div>',
                                    showConfirmButton: false,
                                    showCloseButton: true,
                                    allowOutsideClick: true,
                                    customClass: { popup: 'swal-duplicate-popup' }
                                });
                            } else {
                                Swal.fire({ icon: 'error', title: 'Error', text: saveData.error || 'Failed to save registration. Please try again.' });
                            }
                            return;
                        }

                        var registrationId = saveData.registration_id;
                        if (submitBtn) submitBtn.textContent = 'Opening Payment...';

                        // ── STEP 2: Create Razorpay order ────────────────────
                        var orderFormData = new FormData();
                        orderFormData.append('registration_id', registrationId);
                        fetch('create_razorpay_order.php', { method: 'POST', body: orderFormData })
                            .then(function(r) { return r.json(); })
                            .then(function(data) {
                                if (!data.success) {
                                    if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit'; }
                                    Swal.fire({ icon: 'error', title: 'Error', text: data.error || 'Failed to create payment order.' });
                                    return;
                                }

                                // ── STEP 3: Open Razorpay ─────────────────────
                                var options = {
                                    key: data.key_id,
                                    amount: data.amount,
                                    currency: 'INR',
                                    name: 'Lycoming Aviation Academy',
                                    description: 'Aviation Event 2026 Registration - Rs 299',
                                    order_id: data.order_id,
                                    prefill: {
                                        name:    nameEl    ? nameEl.value    : '',
                                        email:   emailEl   ? emailEl.value   : '',
                                        contact: contactEl ? contactEl.value : ''
                                    },
                                    handler: function(response) {
                                        // Payment success — post details to action
                                        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                                        document.getElementById('razorpay_order_id').value   = response.razorpay_order_id;
                                        document.getElementById('razorpay_signature').value  = response.razorpay_signature;
                                        document.getElementById('registration_id_field').value = registrationId;
                                        if (submitBtn) submitBtn.textContent = 'Processing...';
                                        form.submit();
                                    }
                                };
                                var rzp = new Razorpay(options);
                                rzp.on('payment.failed', function() {
                                    if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit'; }
                                    Swal.fire({ icon: 'error', title: 'Payment Failed', text: 'Please try again.' });
                                });
                                rzp.open();
                            })
                            .catch(function() {
                                if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit'; }
                                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to connect. Please try again.' });
                            });
                    })
                    .catch(function() {
                        if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit'; }
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to connect. Please try again.' });
                    });
            });
            // URL params success/error
            var params = new URLSearchParams(window.location.search);
            if (params.get('success')) {
                Swal.fire({ icon: 'success', title: 'Success!', text: 'Your registration has been submitted successfully.' }).then(function() { window.history.replaceState({}, document.title, window.location.pathname); });
            } else if (params.get('error')) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again.' }).then(function() { window.history.replaceState({}, document.title, window.location.pathname); });
            }
        });
    </script>
</body>
</html>
