@echo off
REM Quick Git Update Script
REM Use this to quickly commit and push changes

echo ========================================
echo Butchery POS - Quick Git Update
echo ========================================
echo.

cd /d "%~dp0"

REM Check for changes
git status
echo.

REM Add all changes
echo Adding all changes...
git add .
echo.

REM Get commit message
set /p COMMIT_MSG="Enter commit message: "

if "%COMMIT_MSG%"=="" (
    echo ERROR: Commit message cannot be empty!
    pause
    exit /b 1
)

REM Commit
git commit -m "%COMMIT_MSG%"
echo.

REM Push
echo Pushing to GitHub...
git push

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ========================================
    echo SUCCESS! Changes pushed to GitHub
    echo ========================================
) else (
    echo.
    echo ========================================
    echo ERROR: Push failed
    echo ========================================
    echo.
    echo Try:
    echo   git pull
    echo   git push
)

echo.
pause
