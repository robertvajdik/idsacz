IDS ADVISORY WEBSITE
====================

Live website:  https://www.idsa.cz
Test website:  https://idsa.basketub.cz
Admin:         /admin

PHP 7.4 or newer, best 8.3 (mysqli, mbstring) and MariaDB. No framework, nothing to
build: edit a file and upload it.

Do not write passwords into this file and do not upload it to the server.
Everybody could read it there.


1. FOLDERS
----------
*.php              pages of the website (services.php, news.php, ...)
admin/             admin
php/               shared parts of the pages and all settings
languages/         texts of the pages, lang.cs.php and lang.en.php
layout/            styles (style.css), scripts (js/main.js) and plugins
images/            pictures
404.html, 500.html  pages for errors, switched on in the hosting admin
db/idsacz.sql      database: all tables and the first content


2. SETTINGS: php/config.php
---------------------------
The only file with settings. It contains passwords, so never send it to
anybody and never publish it. Each server needs its own values.

site_url               address of the website, also with a folder such as
                       https://idsa.cz/novy (the live website in the main
                       folder always uses https://www.idsa.cz)
db_...                 login to the database
smtp_auth              how to send e-mails:
                         php        PHP function mail()
                         password   mail server with a password
                         microsoft  Microsoft 365
                         none       mail server without a login
smtp_...               mail server, not used with "php"
mail_from              sender of all e-mails
contact_form_to        who receives messages from the contact form
microsoft_...          login to Microsoft 365, only for "microsoft"
recaptcha_...          Google robot check: keys, and true/false for
                       the login, contact form and news subscription

Test website: Cesky hosting allows only smtp_auth = php, and the sender
must be an existing mailbox on basketub.cz.
Live website: idsa.cz sends through Microsoft 365, so it needs a sender
on idsa.cz and other mail settings than the test website.


3. NEW INSTALLATION
-------------------
1. Import db/idsacz.sql in phpMyAdmin. You can repeat it at any time,
   it only adds what is missing.
2. Fill in php/config.php.
3. Upload the website (see part 4).
4. Create the first admin account on the command line of the server:
       php admin/create_admin.php <username>
5. Log in to /admin, open "Settings", "Mail test" and send an e-mail to yourself.
6. The web server needs write access to images/ (uploaded pictures)
   and to sitemap.xml.


4. UPLOADING
------------
- Turn off changing file names to lower case in the FTP program.
  The server sees ARIS.php and aris.php as two different files.
- Do not overwrite php/config.php on the server with values
  of the other server.
- Do not upload: db/, readme.txt, .git/, *.bak
- Do not copy sitemap.xml from the test website to the live one.
- After uploading check: homepage, one article, contact form,
  /admin and Mail test.


5. ADMIN (/admin)
-----------------
News          articles, and sending them by e-mail to subscribers
Subscribers   people who receive the news, import and export
People        our team on the page people.php
Contact       address, phone, e-mail and QR code on the website
Users         admin accounts
SEO           titles and descriptions for Google
Settings      Website: career page on or off, Google Analytics and codes
              Sitemap: list of pages for search engines
              Mail test: sends a test e-mail and shows the server's answer

Sending news: 10 e-mails at a time, with a pause of 3 minutes with
"php" and 20 seconds otherwise. Leave the page open until it is done.
If you close it, open it again and continue, nobody gets it twice.

Sitemap can be updated by cron, the link is on the Sitemap page.


6. HOW TO CHANGE
----------------
Menu                   php/menu.php (19 old pages have their own menu)
Texts                  languages/lang.cs.php and lang.en.php
Footer                 php/footer.php
Head of all pages      php/head.php
Google Tag Manager     php/gtm.php
Look                   layout/style.css, admin: admin/idsa-styles.css
Logo in e-mails        images/logo-email.png (PNG, not SVG)
Look of e-mails        admin/newsletter.php
Personal data          privacy.php

New page: copy a similar page, add its texts to both language files,
and its title and description to php/seo_defaults.php.

Addresses: the live website uses /cs/services and /en/services, the test
website services.php?lang=cs. Links are converted automatically.


7. WHEN SOMETHING DOES NOT WORK
-------------------------------
Error 500 on every page    a file is missing, or it has a different name
with news and in admin     (capital letters); or the database login in
                           php/config.php is wrong
"file ... is missing"      upload the folder php/phpmailer again
E-mail is not sent         open Mail test in the admin
E-mail ends in spam        the sender must be on a domain which allows
                           this server to send (SPF record in DNS)
"No route to host"         the hosting does not allow this mail server,
                           use smtp_auth = php
"Robot check failed"       add the domain to the key at
                           google.com/recaptcha/admin
Old look after a change    reload the page with Ctrl+F5

PHP errors are in the error log of the hosting. On Cesky hosting you must
switch it on first: client section, Webserver, PHP settings.
