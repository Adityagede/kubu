param(
    [string] $Php = 'php',
    [ValidateRange(1024, 65535)] [int] $Port = 8313,
    [ValidateRange(1024, 65535)] [int] $ApiPort = 8314,
    [switch] $Background
)

$ErrorActionPreference = 'Stop'
$phpPath = (Get-Command $Php -CommandType Application).Source
$router = Join-Path $PSScriptRoot 'vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'
$demoApi = Join-Path $PSScriptRoot 'tests/Fixtures/guestpro-demo.php'
if (!(Test-Path -LiteralPath $router)) {
    throw 'Pasang dependensi Composer terlebih dahulu.'
}
if ($Port -eq $ApiPort) {
    throw 'Port situs dan API demo harus berbeda.'
}
$listeners = [System.Net.NetworkInformation.IPGlobalProperties]::GetIPGlobalProperties().GetActiveTcpListeners()
if ($listeners.Port -contains $Port -or $listeners.Port -contains $ApiPort) {
    throw "Port $Port atau $ApiPort sudah digunakan. Pilih port lain melalui -Port dan -ApiPort."
}

$siteUrl = "http://127.0.0.1:$Port"
$apiUrl = "http://127.0.0.1:$ApiPort"
$phpOptions = @()
if (!(& $phpPath -m | Select-String '^gd$')) {
    $phpOptions = @('-d', 'extension=gd')
}

$demoAppKey = New-Object byte[] 32
$keyGenerator = [System.Security.Cryptography.RandomNumberGenerator]::Create()
try {
    $keyGenerator.GetBytes($demoAppKey)
} finally {
    $keyGenerator.Dispose()
}

$settings = @{
    APP_ENV = 'local'
    APP_DEBUG = 'false'
    APP_URL = $siteUrl
    APP_KEY = 'base64:' + [Convert]::ToBase64String($demoAppKey)
    ASSET_URL = $siteUrl
    CACHE_STORE = 'array'
    SESSION_DRIVER = 'file'
    SESSION_COOKIE = ('kubutropis_demo_'+$Port)
    SESSION_SECURE_COOKIE = 'false'
    QUEUE_CONNECTION = 'sync'
    GUESTPRO_DEMO = 'true'
    THEME = 'smooth_and_solid'
    MERCHANT_ID = 'demo'
    API_CACHE_DETIK = '0'
    BASE_API_URL = "$apiUrl/"
    BASE_BOOKING_URL = $apiUrl
    BE_APP_URL = "$apiUrl/"
    BE_MERCHANT_CODE = 'demo'
    BE_BASE_URL = "$apiUrl/"
    BE_BASE_API = "$apiUrl/"
    BE_COMPANY_CODE = 'demo'
    COMPANY_ID = 'demo'
    USE_INWEBSITE_BOOKING = 'false'
    KUBUTROPIS_DEMO_SITE = $siteUrl
    APP_CONFIG_CACHE = (Join-Path $PSScriptRoot "storage/framework/demo-$Port-config.php")
}
$previous = @{}
$apiProcess = $null
$appProcess = $null
$leaveRunning = $false
$logs = Join-Path $PSScriptRoot 'storage/logs'
try {
    try {
        foreach ($name in $settings.Keys) {
            $previous[$name] = [Environment]::GetEnvironmentVariable($name, 'Process')
            [Environment]::SetEnvironmentVariable($name, $settings[$name], 'Process')
        }

        $apiProcess = Start-Process -FilePath $phpPath -ArgumentList @('-S', "127.0.0.1:$ApiPort", ('"'+$demoApi+'"')) -WorkingDirectory (Split-Path $demoApi) -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $logs "demo-api-$ApiPort.out.log") -RedirectStandardError (Join-Path $logs "demo-api-$ApiPort.err.log")
        $appProcess = Start-Process -FilePath $phpPath -ArgumentList ($phpOptions + @('-S', "127.0.0.1:$Port", ('"'+$router+'"'))) -WorkingDirectory (Join-Path $PSScriptRoot 'public') -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $logs "demo-site-$Port.out.log") -RedirectStandardError (Join-Path $logs "demo-site-$Port.err.log")
    } finally {
        foreach ($name in $previous.Keys) {
            [Environment]::SetEnvironmentVariable($name, $previous[$name], 'Process')
        }
    }

    Write-Host "Demo Kubu Tropis: $siteUrl"
    Write-Host "PID situs: $($appProcess.Id) | PID API: $($apiProcess.Id)"
    if ($Background) {
        $leaveRunning = $true
    } else {
        Write-Host 'Tekan Ctrl+C untuk berhenti.'
        Wait-Process -InputObject $appProcess
    }
} finally {
    if (!$leaveRunning) {
        foreach ($demoProcess in @($appProcess, $apiProcess)) {
            if ($demoProcess -and !$demoProcess.HasExited) {
                Stop-Process -InputObject $demoProcess
            }
        }
    }
}
