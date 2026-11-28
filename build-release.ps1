# Build an installable WordPress plugin ZIP with forward-slash entry paths.
# Usage: .\build-release.ps1

$ErrorActionPreference = 'Stop'

$pluginRoot = $PSScriptRoot
$pluginSlug = Split-Path $pluginRoot -Leaf
$releasesDir = Join-Path $pluginRoot 'releases'

if (-not (Test-Path $releasesDir)) {
    New-Item -ItemType Directory -Path $releasesDir | Out-Null
}

$stamp = Get-Date -Format 'yyyy-MM-dd-HHmmss'
$zipPath = Join-Path $releasesDir "$pluginSlug-$stamp.zip"

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$excludeDirs = @('.git', 'releases', '.cursor', 'node_modules', 'vendor', 'agent-transcripts')
$excludeFiles = @('.gitignore', '.env', 'auth.json', 'credentials.json', 'composer.lock', 'package-lock.json')

if (Test-Path $zipPath) {
    Remove-Item $zipPath -Force
}

$zip = [System.IO.Compression.ZipFile]::Open($zipPath, [System.IO.Compression.ZipArchiveMode]::Create)

try {
    $files = Get-ChildItem -Path $pluginRoot -Recurse -File | Where-Object {
        $rel = $_.FullName.Substring($pluginRoot.Length).TrimStart('\', '/')
        $parts = $rel -split '[\\/]'
        $top = $parts[0]

        if ($excludeDirs -contains $top) { return $false }
        if ($excludeFiles -contains $_.Name) { return $false }
        if ($_.Extension -eq '.zip') { return $false }
        if ($_.Name -like '.env*') { return $false }

        return $true
    }

    foreach ($file in $files) {
        $rel = $file.FullName.Substring($pluginRoot.Length).TrimStart('\', '/')
        $entryName = ($pluginSlug + '/' + ($rel -replace '\\', '/'))
        [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
            $zip,
            $file.FullName,
            $entryName,
            [System.IO.Compression.CompressionLevel]::Optimal
        ) | Out-Null
    }
}
finally {
    $zip.Dispose()
}

Write-Host "Created: $zipPath"
