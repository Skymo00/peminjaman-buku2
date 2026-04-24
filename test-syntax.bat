@echo off
REM Test PHP syntax for all PHP files
echo Testing PHP Syntax...
echo.

setlocal enabledelayedexpansion
set error_count=0

for /r "app" %%F in (*.php) do (
    php -l "%%F" >nul 2>&1
    if !errorlevel! neq 0 (
        echo ERROR in %%F
        php -l "%%F"
        set /a error_count+=1
    )
)

for /r "app\Http\Controllers" %%F in (*.php) do (
    php -l "%%F" >nul 2>&1
    if !errorlevel! neq 0 (
        echo ERROR in %%F
        php -l "%%F"
        set /a error_count+=1
    )
)

echo.
echo Total Errors: !error_count!

if !error_count! equ 0 (
    echo All PHP files are syntactically correct!
)

endlocal
