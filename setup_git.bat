@echo off
REM Git Setup Script for Butchery POS
REM This script helps you set up Git and push to GitHub

echo ========================================
echo Butchery POS - Git Setup
echo ========================================
echo.

REM Check if Git is installed
where git >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Git is not installed!
    echo.
    echo Please install Git from: https://git-scm.com/download/win
    echo.
    pause
    exit /b 1
)

echo Git is installed...
echo.

REM Navigate to project directory
cd /d "%~dp0"

echo Current directory: %CD%
echo.

REM Check if already initialized
if exist .git (
    echo Git repository already initialized!
    echo.
    choice /C YN /M "Do you want to reinitialize"
    if errorlevel 2 goto :skip_init
    rmdir /s /q .git
)

REM Initialize Git
echo Initializing Git repository...
git init
echo.

:skip_init

REM Configure Git user (if not set)
echo Configuring Git user...
echo.
set /p GIT_NAME="Enter your name: "
set /p GIT_EMAIL="Enter your email: "

git config user.name "%GIT_NAME%"
git config user.email "%GIT_EMAIL%"

echo.
echo Git user configured:
git config user.name
git config user.email
echo.

REM Add files
echo Adding files to Git...
git add .
echo.

REM Show status
echo Files added. Status:
git status
echo.

REM Commit
set /p COMMIT_MSG="Enter commit message (or press Enter for default): "
if "%COMMIT_MSG%"=="" set COMMIT_MSG=Initial commit: Butchery POS System

git commit -m "%COMMIT_MSG%"
echo.

REM Add remote
echo.
echo ========================================
echo GitHub Repository Setup
echo ========================================
echo.
echo Please create a repository on GitHub first:
echo 1. Go to: https://github.com/new
echo 2. Create a new repository (e.g., 'butchery-pos')
echo 3. Copy the repository URL
echo.
set /p REPO_URL="Enter your GitHub repository URL: "

git remote remove origin 2>nul
git remote add origin %REPO_URL%

echo.
echo Remote added:
git remote -v
echo.

REM Rename branch to main
git branch -M main
echo.

REM Push to GitHub
echo ========================================
echo Pushing to GitHub...
echo ========================================
echo.
echo You will be prompted to login.
echo Use your GitHub username and Personal Access Token.
echo.
echo To create a token:
echo 1. Go to: https://github.com/settings/tokens
echo 2. Click "Generate new token (classic)"
echo 3. Select "repo" scope
echo 4. Copy the token and use it as password
echo.
pause

git push -u origin main

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ========================================
    echo SUCCESS!
    echo ========================================
    echo.
    echo Your project is now on GitHub!
    echo Repository: %REPO_URL%
    echo.
    echo To update in the future, use:
    echo   git add .
    echo   git commit -m "Your message"
    echo   git push
    echo.
) else (
    echo.
    echo ========================================
    echo Push failed!
    echo ========================================
    echo.
    echo Check:
    echo 1. You're logged in with correct credentials
    echo 2. Repository URL is correct
    echo 3. You're using Personal Access Token (not password)
    echo.
)

pause
