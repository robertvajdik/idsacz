<?php
// All settings of the website: database, mail and Google reCAPTCHA.
// Contains passwords. After changing the mail, check it in the admin under "Settings", "Mail test".
return [
    // Address of the website, also with a folder: https://idsa.cz/novy. All links, e-mails and shared pictures lead there.
    // The live website in the main folder of www.idsa.cz always uses https://www.idsa.cz
    'site_url'          => 'https://idsa.basketub.cz',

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
    'smtp_host'         => 'smtp.cesky-hosting.cz',
    'smtp_port'         => 587,
    'smtp_secure'       => 'tls',           // 'tls' (port 587), 'ssl' (port 465) or '' (none)

    // How to send: 'php' = with the PHP function mail(), the settings of the mail server are not used,
    // or through the mail server with the login 'password', 'microsoft' (OAuth, see below) or 'none'.
    // Český hosting (idsa.basketub.cz) allows only 'php'.
    'smtp_auth'         => 'php',
    'smtp_username'     => 'newsidsa@basketub.cz',   // the mailbox; needed for 'microsoft' too
    'smtp_password'     => '2P7oZfqRfgf6',   // only for 'password'

    // Sender of all e-mails. With 'php' it must be an existing mailbox on the domain of the website
    'mail_from'         => 'newsidsa@basketub.cz',
    // 'mail_from'         => 'info@idsa.cz',
    'mail_from_name'    => 'IDS Advisory',

    // Who receives the messages from the contact form
    'contact_form_to'   => 'info@idsa.cz',

    // Microsoft OAuth, only for 'microsoft'. From the app registration in entra.microsoft.com
    'microsoft_tenant_id'     => '',        // Directory (tenant) ID
    'microsoft_client_id'     => '',        // Application (client) ID
    'microsoft_client_secret' => '',        // Value of the client secret, not its ID

    // Google reCAPTCHA v3. Every domain of the website must be listed for the key
    // at google.com/recaptcha/admin, otherwise the forms and the login do not work there.
    'recaptcha_login'    => false,           // protect the login to /admin; false switches it off
    'recaptcha_contact'  => false,            // protect the contact form
    'recaptcha_newsletter' => false,         // protect the news subscription in the footer
    'recaptcha_site_key' => '6LegBq4oAAAAAJa1uBoVIHb4PQ-Wr0b2q9-AvivK',
    'recaptcha_secret'  => '6LegBq4oAAAAAJnEJXP3A3m3y08oa_Pe68li0JZ5',
];
