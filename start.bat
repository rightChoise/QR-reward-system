@echo off
cd /d "%~dp0"
if not exist .env (echo Run setup.bat first. & pause & exit /b 1)
call npm start
pause
