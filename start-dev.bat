@echo off
cd /d C:\projects\srsbsns-contact-assessment

set PATH=C:\php85;%PATH%

echo Using PHP:
php -v

echo.
echo Starting Symfony assessment app at http://127.0.0.1:8001
php -S 127.0.0.1:8001 -t public