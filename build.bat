@echo off
echo Library Management System - Build Script
echo ======================================

if "%1"=="clean" (
    echo Cleaning project...
    if exist target rmdir /s /q target
    echo Clean complete.
    goto end
)

if "%1"=="compile" (
    echo Compiling Java sources...
    if not exist target mkdir target
    if not exist target\classes mkdir target\classes

    REM Compile Java files
    javac -cp "lib/*" -d target\classes src\main\java\com\library\*.java

    if %errorlevel% neq 0 (
        echo Compilation failed!
        goto end
    )
    echo Compilation successful.
    goto end
)

if "%1"=="package" (
    echo Creating WAR file...
    call :compile
    if %errorlevel% neq 0 goto end

    REM Create WEB-INF structure in target
    if not exist target\library-management-1.0-SNAPSHOT mkdir target\library-management-1.0-SNAPSHOT
    if not exist target\library-management-1.0-SNAPSHOT\WEB-INF mkdir target\library-management-1.0-SNAPSHOT\WEB-INF

    REM Copy webapp files
    xcopy src\main\webapp\* target\library-management-1.0-SNAPSHOT\ /s /e /y /i

    REM Copy compiled classes
    if not exist target\library-management-1.0-SNAPSHOT\WEB-INF\classes mkdir target\library-management-1.0-SNAPSHOT\WEB-INF\classes
    xcopy target\classes\* target\library-management-1.0-SNAPSHOT\WEB-INF\classes\ /s /e /y

    REM Create WAR file (actually a ZIP for simplicity)
    cd target
    powershell "Compress-Archive -Path library-management-1.0-SNAPSHOT -DestinationPath library-management-1.0-SNAPSHOT.war"
    cd ..

    echo WAR file created: target\library-management-1.0-SNAPSHOT.war
    goto end
)

echo Usage: build.bat [clean^|compile^|package]
echo   clean   - Remove build artifacts
echo   compile - Compile Java sources
echo   package - Create deployable WAR file
goto end

:compile
echo Compiling Java sources...
if not exist target mkdir target
if not exist target\classes mkdir target\classes

REM Add required JARs to classpath (you may need to download these)
REM For now, this is a basic compilation - you may need to adjust classpath
javac -d target\classes src\main\java\com\library\*.java 2>nul
if %errorlevel% neq 0 (
    echo Compilation failed! Please ensure servlet-api.jar and mysql-connector-java.jar are in lib\ folder
    exit /b 1
)
echo Compilation successful.
goto :eof

:end