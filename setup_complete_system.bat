@echo off
echo ========================================
echo    COMPLETE AUTO SYSTEM SETUP
echo ========================================
echo.

REM Create all necessary folders
echo Creating folders...
if not exist "uploads\auto_import" mkdir "uploads\auto_import"
if not exist "uploads\processed" mkdir "uploads\processed"
if not exist "uploads\errors" mkdir "uploads\errors"
if not exist "reports\excel" mkdir "reports\excel"
if not exist "logs" mkdir "logs"

echo Folders created successfully.

REM Test complete system
echo Testing complete auto system...
php complete_auto_system.php

echo.
echo ========================================
echo    SETUP COMPLETE!
echo ========================================
echo.
echo Your warehouse now has:
echo  - Automatic Excel Import
echo  - Automatic Excel Reports  
echo  - Complete Dashboard
echo  - No Manual Intervention Needed!
echo.
echo HOW TO USE:
echo 1. Place Excel files in: uploads\auto_import\
echo 2. System automatically processes them
echo 3. Reports are generated automatically
echo 4. Visit: http://localhost/warehouse/complete_auto_system.php
echo.
echo For scheduled automation:
echo - Windows Task: php complete_auto_system.php
echo - Cron Job: */5 * * * * php complete_auto_system.php
echo.
pause
