<?php
// All settings of the website: database, mail and Google reCAPTCHA.
// Contains passwords. After changing the mail, check it in the admin under "Mail test".
return [
    // Database. For the other server, switch the // marks between the two groups
    'db_host'           => '127.0.0.1',
    'db_user'           => 'basketubcz010',
    'db_password'       => 'V8TRG2CV',
    'db_name'           => 'basketubcz09',

    // 'db_host'           => 'localhost',
    // 'db_user'           => 'idsacz',
    // 'db_password'       => 'p57b_kYvebg.87Diwt',
    // 'db_name'           => 'idsacz',

    // Mail server
    'smtp_host'         => 'smtp.office365.com',
    'smtp_port'         => 587,
    'smtp_secure'       => 'tls',           // 'tls' (port 587), 'ssl' (port 465) or '' (none)

    // How to log in: 'password', 'microsoft' (OAuth, see below) or 'none'
    'smtp_auth'         => 'password',
    'smtp_username'     => 'robert.vajdik@idsa.cz',   // the mailbox; needed for 'microsoft' too
    'smtp_password'     => 'ace_8421',   // only for 'password'

    // Sender of all e-mails
    'mail_from'         => 'info@idsa.cz',
    'mail_from_name'    => 'IDS Advisory',

    // Microsoft OAuth, only for 'microsoft'. From the app registration in entra.microsoft.com
    'microsoft_tenant_id'     => '',        // Directory (tenant) ID
    'microsoft_client_id'     => '',        // Application (client) ID
    'microsoft_client_secret' => '',        // Value of the client secret, not its ID

    // Google reCAPTCHA v3. Every domain of the website must be listed for the key
    // at google.com/recaptcha/admin, otherwise the forms and the login do not work there.
    'recaptcha_login'    => false,           // protect the login to /adm; false switches it off
    'recaptcha_newsletter' => false,         // protect the news subscription in the footer
    'recaptcha_site_key' => '6LegBq4oAAAAAJa1uBoVIHb4PQ-Wr0b2q9-AvivK',
    'recaptcha_secret'  => '6LegBq4oAAAAAJnEJXP3A3m3y08oa_Pe68li0JZ5',
];
