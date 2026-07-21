<?php
$name = $_POST ['name'];
$visitor_email = $_POST ['email'];
$business_name = $_POST ['business name'];
$business_address= $_POST ['business address'];
$business_structure= $_POST ['business_structure'];
$service= $_POST ['service'];
$software= $_POST ['software'];

$email_from = 'jessactg.com';

$email_subject = 'New Form Submission';

$email_body = "User Name: $name.\n".
                "User Email: $visitor_email.\n".
                "Business Name: $business_name.\n".
                "Business Adress: $business_address. \n".
                "Business Structure: $business_structure. \n"
                "Service: $service. \n"
                "Software: $software. \n";

$to = 'info@jessacctg.com';

$headers = "From: $email_from \r\n";

$headers .= "Reply-To: $visitor_email \r\n";

mail($to,$email_subject,$email_body,$headers);

header("Location: content.html")

?>