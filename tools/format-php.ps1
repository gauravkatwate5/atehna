<#
format-php.ps1
Safe PHP formatting script for Windows PowerShell

What it does:
- Locates php.exe (from PATH or C:\xampp\php\php.exe)
- Finds all .php files under the given root (default: script folder's parent)
- Runs syntax check (php -l) and skips files that fail lint
- Replaces short open tags <? (not <?= and not <?php) with <?php
- Removes trailing whitespace on each line
- Removes closing ?> at EOF for pure-PHP files (heuristic)
- Ensures a single newline at EOF
- Writes a report to tools/format-report.txt

Usage:
powershell -ExecutionPolicy Bypass -File tools\format-php.ps1 -Root "c:\xampp\htdocs\test"
#>
param(
    [string]$Root = (Split-Path -Parent $PSScriptRoot),
    [string]$Report = "$PSScriptRoot\format-report.txt",
    [switch]$VerboseOutput
)

function Find-PhpExe {
    $phpCmd = (Get-Command php -ErrorAction SilentlyContinue)
    if ($phpCmd) { return $phpCmd.Source }
    $candidate = 'C:\\xampp\\php\\php.exe'
    if (Test-Path $candidate) { return $candidate }
    return $null
}

$PhpExe = Find-PhpExe
if (-not $PhpExe) {
    Write-Host "php.exe not found in PATH and not at C:\\xampp\\php\\php.exe. Please install PHP or adjust the script." -ForegroundColor Red
    exit 1
}

Write-Host "Using PHP: $PhpExe"
Write-Host "Scanning PHP files under: $Root"

# Prepare report
if (Test-Path $Report) { Remove-Item $Report -Force }
Add-Content -Path $Report -Value "PHP Formatting report - $(Get-Date)"
Add-Content -Path $Report -Value "Using PHP: $PhpExe`n"

# Collect files
$files = Get-ChildItem -Path $Root -Recurse -Include *.php -File -ErrorAction SilentlyContinue
Write-Host "Found $($files.Count) .php files"
Add-Content -Path $Report -Value "Found $($files.Count) .php files`n"

foreach ($f in $files) {
    $path = $f.FullName
    Write-Host "Processing: $path"

    # Quick lint check
    $lint = & "$PhpExe" -l "$path" 2>&1
    if ($LASTEXITCODE -ne 0) {
        Write-Warning "Skipping (syntax error): $path"
        Add-Content -Path $Report -Value "SKIP (syntax error): $path`n$lint`n"
        continue
    }

    try {
        $text = Get-Content -Raw -Encoding UTF8 -Path $path
    } catch {
        Write-Warning "Unable to read $path: $_"
        Add-Content -Path $Report -Value "ERROR (read): $path - $_`n"
        continue
    }

    $orig = $text

    # Normalize short open tags: replace '<?' not followed by 'php' or '=' with '<?php '
    $text = [System.Text.RegularExpressions.Regex]::Replace($text, '<\?(?!php|=)', '<?php ' , [System.Text.RegularExpressions.RegexOptions]::IgnoreCase)

    # Remove trailing whitespace on each line (spaces and tabs)
    $text = [System.Text.RegularExpressions.Regex]::Replace($text, '[ \t]+$','', [System.Text.RegularExpressions.RegexOptions]::Multiline)

    # Heuristic: if file starts with optional BOM/whitespace then <?php and contains a closing ?> only at the end (followed by whitespace/newlines), remove the final closing tag
    if ($text -match '^\s*<\?php' -and $text -match '\?>\s*$') {
        # remove the last '?>' and trailing whitespace/newlines
        $text = [System.Text.RegularExpressions.Regex]::Replace($text, '\?>\s*$','')
    }

    # Normalize line endings to Windows CRLF (optional - keep as-is if you prefer). We'll keep existing line endings but ensure one newline at EOF
    # Ensure single newline at EOF
    $text = $text -replace '([\r\n])+$',''  # trim trailing newlines
    $text = $text + "`r`n"

    if ($text -ne $orig) {
        try {
            Set-Content -Encoding UTF8 -NoNewline -Value $text -Path $path
            Add-Content -Path $Report -Value "UPDATED: $path"
            if ($VerboseOutput) { Write-Host "Updated: $path" -ForegroundColor Green }
        } catch {
            Write-Warning "Unable to write $path: $_"
            Add-Content -Path $Report -Value "ERROR (write): $path - $_`n"
            continue
        }

        # Re-lint to ensure we didn't break syntax
        $lint2 = & "$PhpExe" -l "$path" 2>&1
        if ($LASTEXITCODE -ne 0) {
            Write-Warning "File now has syntax error after formatting: $path"
            Add-Content -Path $Report -Value "SYNTAX ERROR AFTER FORMAT: $path`n$lint2`n"
        }
    } else {
        Add-Content -Path $Report -Value "UNCHANGED: $path"
    }
}

Write-Host "Formatting complete. Report: $Report" -ForegroundColor Cyan
