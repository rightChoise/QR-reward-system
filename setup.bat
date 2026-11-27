@echo off
cd /d "%~dp0"
where node >nul 2>&1 || (echo Install Node.js LTS first. & pause & exit /b 1)
if not exist .env copy .env.example .env
call npm install
if errorlevel 1 (echo Dependency installation failed. Check internet connection. & pause & exit /b 1)
echo Setup complete. Edit .env with your MySQL credentials before running start.bat.
notepad .env
pause
