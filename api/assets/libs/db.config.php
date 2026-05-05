<?php
	define( 'DB_SERVER', getenv('DB_SERVER') ?: 'localhost' );
	define( 'DB_USER',   getenv('DB_USER')   ?: 'root' );
	define( 'DB_PASS',   getenv('DB_PASS')   ?: '' );
	define( 'DB_NAME',   getenv('DB_NAME')   ?: 'lycoming' );
	define( 'DB_PORT',   (int)(getenv('DB_PORT') ?: 3306) );
	define( 'DB_PREFIX', 'tbl_' );
	define( 'JWT_SECRET_KEY', getenv('JWT_SECRET_KEY') ?: 'KgWebitebulitEducation&ComplexKey#With@256Bits1234567890' );
	define( 'IMAGE_BASE_PATH', getenv('IMAGE_BASE_PATH') ?: 'http://localhost/pro/lycoming/lycoming-website/api/uploads/' );
	define( 'BASE_URL',        getenv('BASE_URL')        ?: 'http://localhost/pro/lycoming/lycoming-website/' );

	// Razorpay (add your Key ID and Key Secret from https://dashboard.razorpay.com/app/keys)
	define( 'RAZORPAY_KEY_ID', 'rzp_test_SI3QjWpvnTZJ12' );
	define( 'RAZORPAY_KEY_SECRET', '3p5Y5wL4rubG25M8I4BJFB8V' );
	define( 'RAZORPAY_EVENT_FEE', 29900 ); // Rs 299 in paise

	// SMTP (PHPMailer) - for sending registration confirmation emails
	define( 'SMTP_HOST', 'smtp.gmail.com' );
	define( 'SMTP_PORT', 587 );
	// define( 'SMTP_USER', 'elamathiraj2001@gmail.com' );
	// define( 'SMTP_PASS', 'kwqcpcxdmrlucxxp' );
	define( 'SMTP_USER', 'lycomingaviation@gmail.com' );
	define( 'SMTP_PASS', 'xiatehepkjjsdttb' );
	define( 'SMTP_FROM_EMAIL', 'lycomingaviation@gmail.com' );
	define( 'SMTP_FROM_NAME', 'Lycoming Aviation' );

	// Event details (for boarding pass ticket)
	define( 'EVENT_NAME', 'Aviation Seminar 2026' );
	define( 'EVENT_ORG', 'LYCOMING AVIATION ACADEMY' );
	define( 'EVENT_DATE', '12/04/2026' );
	define( 'EVENT_TIME', '9:00 AM' );
	define( 'EVENT_VENUE', 'Anna Centenary Auditorium, Chennai' );
	define( 'EVENT_LOCATION', 'https://maps.app.goo.gl/D7zcSvu222gGevtdA' );
	
	// define( 'DB_SERVER', 'localhost' );
	// define( 'DB_USER', 'sdwftlmzs_lycoming_webite' );
	// define( 'DB_PASS', 'Zera@201' );
	// define( 'DB_NAME', 'sdwftlmzs_lycoming_webite' );
	// define( 'DB_PREFIX', 'tbl_' ); 
	// define( 'JWT_SECRET_KEY', 'aserflying&ComplexKey#With@256Bits1234567890' );
	// define( 'IMAGE_BASE_PATH', 'https://lycomingaviation.com/api/uploads/' );
	// define( 'BASE_URL', 'https://lycomingaviation.com/' );

// 	define( 'DB_SERVER', 'localhost' );
// 	define( 'DB_USER', 'root' );
// 	define( 'DB_PASS', '' );
// 	define( 'DB_NAME', 'jmj-api' );
// 	define( 'DB_PREFIX', 'tbl_' ); 
// 	define( 'JWT_SECRET_KEY', 'KgWebitebulitEducation&ComplexKey#With@256Bits1234567890' );
// 	define( 'IMAGE_BASE_PATH', 'https://localhost/api/uploads/' );
// define( 'BASE_URL', 'https://jmjhousing.zerame.com/' );

?>