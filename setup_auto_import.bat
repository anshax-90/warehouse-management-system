@echo off
echo Setting up automated Excel import system...

REM Create necessary folders
if not exist "uploads\auto_import" mkdir "uploads\auto_import"
if not exist "uploads\processed" mkdir "uploads\processed"
if not exist "uploads\errors" mkdir "uploads\errors"
if not exist "logs" mkdir "logs"

echo Folders created successfully.

REM Test the auto-import system
echo Testing auto-import system...
php auto_import.php

echo.
echo Auto-import system setup complete!
echo.
echo To run automated imports:
echo 1. Place Excel files in: uploads\auto_import\
echo 2. Run: php auto_import_scheduler.php
echo 3. Or visit: http://localhost/warehouse/auto_import_dashboard.php
echo.
pause
