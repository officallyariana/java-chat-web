$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot

# Check required software
Get-Command java, javac, php -ErrorAction Stop | Out-Null

# Check occupied ports
foreach ($port in @(5555, 8081, 8000)) {
    if (Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue) {
        throw "Port $port is already in use. Stop the existing server."
    }
}

# Compile Java
New-Item -ItemType Directory -Force out | Out-Null
javac -encoding UTF-8 -d out (Get-ChildItem .\src\*.java).FullName

if ($LASTEXITCODE -ne 0) {
    throw "Java compilation failed."
}

# Generate shared security secret
$bytes = New-Object byte[] 32
$rng = [System.Security.Cryptography.RandomNumberGenerator]::Create()
$rng.GetBytes($bytes)
$rng.Dispose()

$env:CHAT_WEB_SECRET = [Convert]::ToBase64String($bytes)

Write-Host "Security secret configured." -ForegroundColor Green

# Start ChatServer
Start-Process powershell.exe -WorkingDirectory $PSScriptRoot -ArgumentList '-NoExit','-Command','java -cp out ChatServer'

# Start WebSocketBridge
Start-Process powershell.exe -WorkingDirectory $PSScriptRoot -ArgumentList '-NoExit','-Command','java -cp out WebSocketBridge'

# Start PHP
Write-Host "Website: http://127.0.0.1:8000" -ForegroundColor Green
php -S 127.0.0.1:8000 -t web
