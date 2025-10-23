@echo off
REM Butchery POS Database Installation Script
REM This script automates the database creation process

echo ========================================
echo Butchery POS - Database Installation
echo ========================================
echo.

REM Check if MySQL is running
echo Checking if MySQL is running...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="1" (
    echo ERROR: MySQL is not running!
    echo Please start MySQL from XAMPP Control Panel first.
    echo.
    pause
    exit /b 1
)

echo MySQL is running...
echo.

REM Set MySQL path
set MYSQL_PATH=C:\xampp\mysql\bin
set DB_FILE=C:\xampp\htdocs\butchery pos\database.sql

echo Installing database...
echo.

REM Import the SQL file
"%MYSQL_PATH%\mysql.exe" -u root < "%DB_FILE%"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ========================================
    echo SUCCESS! Database installed successfully!
    echo ========================================
    echo.
    echo Database Name: butchery_pos
    echo Default Username: admin
    echo Default Password: admin123
    echo.
    echo You can now login at:
    echo http://localhost/butchery%%20pos/login.php
    echo.
) else (
    echo.
    echo ========================================
    echo ERROR! Database installation failed!
    echo ========================================
    echo.
    echo Please check:
    echo 1. MySQL is running in XAMPP
    echo 2. MySQL root user has no password (default)
    echo 3. The database.sql file exists
    echo.
)

echo.
pause
