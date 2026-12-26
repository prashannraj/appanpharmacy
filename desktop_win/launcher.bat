@echo off
cd /d %~dp0
:: Appan Pharmacy Management System - Windows Desktop Launcher
:: Starts PHP built-in web server and opens in default browser

:: Find available port (start with 8345)
set PORT=8345
netstat -an | findstr :%PORT% >nul
if errorlevel 1 (
    set /a PORT+=1
    netstat -an | findstr :%PORT% >nul
    if errorlevel 1 (
        set PORT=8345
    )
)

:: Start PHP built-in web server
echo Starting Appan Pharmacy Management System on port %PORT%...
"%~dp0php.exe" -S 127.0.0.1:%PORT% -t .

:: Open default web browser
start http://127.0.0.1:%PORT%/

:: Wait
echo Press Ctrl+C to stop the server.
timeout /t 3600 >nul
