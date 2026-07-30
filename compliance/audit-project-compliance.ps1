param(
    [Parameter(Mandatory)]
    [string]$ProjectPath,
    [string]$ReportPath
)

<#
.SYNOPSIS
    Pre-release compliance audit that checks a project against
    regulations-standards.md and compliance-guidance.md.

.DESCRIPTION
    Scans the project for the required compliance artifacts, validates
    that every regulation/standard requirement is tagged [OWN], [ADOPT],
    or [N/A], and outputs a report of gaps, risks, and remediation steps.

    Exit code: 0 = pass, 1 = gaps found (non-blocking), 2 = critical gaps.
#>

$ErrorActionPreference = "Stop"

# ----------------------------------------------------------------------
# Paths
# ----------------------------------------------------------------------
$scriptDir   = Split-Path -Parent $PSCommandPath
$standards   = Join-Path $scriptDir "regulations-standards.md"
$guidance    = Join-Path $scriptDir "compliance-guidance.md"
$readme      = Join-Path $ProjectPath "README.md"
$compliance  = Join-Path $ProjectPath "COMPLIANCE.md"

if (-not $ReportPath) {
    $ReportPath = Join-Path $ProjectPath "audit-report.md"
}

# ----------------------------------------------------------------------
# Load the canonical requirement list from regulations-standards.md
# ----------------------------------------------------------------------
function Get-CanonicalRequirements {
    param([string]$Path)
    $content = Get-Content -Path $Path -Raw
    $requirements = @()

    $currentCategory = ""
    $currentSub = ""
    foreach ($line in $content -split "`n") {
        if ($line -match "^## (.+)") {
            $currentCategory = $Matches[1].Trim()
            $currentSub = ""
        } elseif ($line -match "^### (.+)") {
            $currentSub = $Matches[1].Trim()
        } elseif ($line -match "^\s*-\s+\*\*(.+?)\*\*") {
            $reqName = $Matches[1].Trim()
            $desc = ($line -replace "^\s*-\s+\*\*$reqName\*\*\s*—\s*", "").Trim()
            if (-not $desc) { $desc = $reqName }
            $requirements += [PSCustomObject]@{
                Category     = $currentCategory
                SubCategory  = $currentSub
                Requirement  = $reqName
                Description  = $desc
                SourceLine   = $line.Trim()
            }
        }
    }
    return $requirements
}

# ----------------------------------------------------------------------
# Parse the project's compliance matrix (COMPLIANCE.md)
# ----------------------------------------------------------------------
function Get-ProjectMatrix {
    param([string]$Path)
    if (-not (Test-Path $Path)) { return $null }

    $content = Get-Content -Path $Path -Raw
    $matrix = @()
    $inTable = $false

    foreach ($line in $content -split "`n") {
        if ($line -match "^\|.*\|.*\|.*\|") {
            # Skip header/separator rows
            if ($line -match "^\|[\s-]+\|") { continue }
            if ($line -match "^\|\s*(Requirement|Tag|Notes?)\s*\|") { continue }
            $inTable = $true
            $parts = $line -split "\|" | ForEach-Object { $_.Trim() }
            if ($parts.Count -ge 3) {
                $matrix += [PSCustomObject]@{
                    Requirement = "$($parts[1])"
                    Tag         = "$($parts[2])"
                    Notes       = if ($parts.Count -ge 4) { "$($parts[3])" } else { "" }
                }
            }
        } else {
            if ($inTable) { break }  # assume single table
        }
    }
    return $matrix
}

# ----------------------------------------------------------------------
# Get context from README
# ----------------------------------------------------------------------
function Get-ProjectContext {
    param([string]$Path)
    if (-not (Test-Path $Path)) { return "Unknown" }
    $content = Get-Content -Path $Path -Raw
    if ($content -match "Compliance Context:\s*(.+)") {
        return $Matches[1].Trim()
    }
    return "Not declared"
}

# ----------------------------------------------------------------------
# Audit logic
# ----------------------------------------------------------------------
Write-Host "== Pre-Release Compliance Audit ==" -ForegroundColor Cyan
Write-Host "Project : $ProjectPath"
Write-Host ""

# --- Load requirements ---
if (-not (Test-Path $standards)) {
    Write-Error "regulations-standards.md not found alongside this script."
    exit 2
}
$canonical = Get-CanonicalRequirements -Path $standards
Write-Host "Found $($canonical.Count) requirements in regulations-standards.md" -ForegroundColor Gray

# --- Read project artifacts ---
$ctx = Get-ProjectContext -Path $readme
Write-Host "Context : $ctx" -ForegroundColor Yellow

$matrix = Get-ProjectMatrix -Path $compliance
if ($matrix) {
    Write-Host "COMPLIANCE.md found with $($matrix.Count) entries" -ForegroundColor Green
} else {
    Write-Host "COMPLIANCE.md missing or empty" -ForegroundColor Red
}

# --- Findings buckets ---
$findings = @{
    gaps       = @()   # requirement not addressed at all
    risks      = @()   # weak/incomplete tagging or missing evidence
    remediation = @()  # recommended actions
    passed     = 0
}

# Check each canonical requirement against the matrix
$canonical | ForEach-Object {
    $req = $_
    $key = $req.Requirement
    $matched = $false

    if ($matrix) {
        $matched = $matrix | Where-Object {
            $_.Requirement -match [Regex]::Escape($key)
        } | Select-Object -First 1
    }

    if (-not $matched) {
        # Gap: requirement not addressed
        $findings.gaps += [PSCustomObject]@{
            Requirement = $key
            Category    = $req.SubCategory
            Detail      = "Not found in COMPLIANCE.md compliance matrix"
        }
        $findings.remediation += [PSCustomObject]@{
            Requirement = $key
            Action      = "Add '$key' row to COMPLIANCE.md with tag [OWN], [ADOPT], or [N/A] and a brief note."
        }
    } else {
        $tag = $matched.Tag
        if ($tag -match "\[OWN\]") {
            $findings.passed++
        } elseif ($tag -match "\[ADOPT\]") {
            if ([string]::IsNullOrWhiteSpace($matched.Notes)) {
                $findings.risks += [PSCustomObject]@{
                    Requirement = $key
                    Detail      = "Tagged [ADOPT] but no notes documenting which host component provides this capability."
                }
                $findings.remediation += [PSCustomObject]@{
                    Requirement = $key
                    Action      = "Add a note to the compliance matrix identifying the host component and version that fulfils this requirement (see compliance-guidance.md §5)."
                }
            } else {
                $findings.passed++
            }
        } elseif ($tag -match "\[N/A\]") {
            if ([string]::IsNullOrWhiteSpace($matched.Notes)) {
                $findings.risks += [PSCustomObject]@{
                    Requirement = $key
                    Detail      = "Tagged [N/A] but no reason given. Risk: requirement may actually apply."
                }
                $findings.remediation += [PSCustomObject]@{
                    Requirement = $key
                    Action      = "Add a note to COMPLIANCE.md explaining why this requirement does not apply."
                }
            } else {
                $findings.passed++
            }
        } else {
            $findings.risks += [PSCustomObject]@{
                Requirement = $key
                Detail      = "Unknown tag '$tag'. Must be [OWN], [ADOPT], or [N/A]."
            }
        }
    }
}

# --- Additional checks ---
if ($ctx -eq "Not declared") {
    $findings.gaps += [PSCustomObject]@{
        Requirement = "Compliance Context Declaration"
        Category    = "Governance"
        Detail      = "No 'Compliance Context:' line found in README.md."
    }
    $findings.remediation += [PSCustomObject]@{
        Requirement = "Compliance Context Declaration"
        Action      = "Add 'Compliance Context: Plugin for <Host> v<N> | Standalone | Hybrid' to README.md."
    }
}

if (-not (Test-Path $compliance)) {
    $findings.gaps += [PSCustomObject]@{
        Requirement = "Compliance Matrix (COMPLIANCE.md)"
        Category    = "Governance"
        Detail      = "COMPLIANCE.md does not exist."
    }
    $findings.remediation += [PSCustomObject]@{
        Requirement = "Compliance Matrix"
        Action      = "Create COMPLIANCE.md with a table mapping every requirement in regulations-standards.md to [OWN], [ADOPT], or [N/A]. See compliance-guidance.md §2 for the template."
    }
}

# ----------------------------------------------------------------------
# Generate report
# ----------------------------------------------------------------------
$reportLines = @(
    "# Pre-Release Compliance Audit Report",
    "",
    "**Project** : $(Split-Path $ProjectPath -Leaf)",
    "**Date**    : $(Get-Date -Format 'yyyy-MM-dd HH:mm')",
    "**Context** : $ctx",
    "**Audit Tool** : audit-project-compliance.ps1",
    "",
    "---",
    "",
    "## Summary",
    "",
    "| Metric | Value |",
    "|--------|-------|",
    "| Requirements checked | $($canonical.Count) |",
    "| Passed | $($findings.passed) |",
    "| Gaps | $($findings.gaps.Count) |",
    "| Risks | $($findings.risks.Count) |",
    "| Remediation items | $($findings.remediation.Count) |",
    "",
    "**Result**: " + (
        if ($findings.gaps.Count -gt 0) { "FAIL — Gaps found; review and fix before release." }
        elseif ($findings.risks.Count -gt 0) { "WARN — Risks found; address before release if possible." }
        else { "PASS — All requirements addressed." }
    ),
    ""
)

# --- Gaps ---
$reportLines += "## Gaps"
$reportLines += ""
if ($findings.gaps.Count -eq 0) {
    $reportLines += "_No gaps found._"
} else {
    $reportLines += "| # | Category | Requirement | Detail |"
    $reportLines += "|---|----------|-------------|--------|"
    $i = 1
    foreach ($g in $findings.gaps) {
        $reportLines += "| $i | $($g.Category) | $($g.Requirement) | $($g.Detail) |"
        $i++
    }
}
$reportLines += ""

# --- Risks ---
$reportLines += "## Risks"
$reportLines += ""
if ($findings.risks.Count -eq 0) {
    $reportLines += "_No risks identified._"
} else {
    $reportLines += "| # | Requirement | Detail |"
    $reportLines += "|---|-------------|--------|"
    $i = 1
    foreach ($r in $findings.risks) {
        $reportLines += "| $i | $($r.Requirement) | $($r.Detail) |"
        $i++
    }
}
$reportLines += ""

# --- Remediation ---
$reportLines += "## Remediation Plan"
$reportLines += ""
if ($findings.remediation.Count -eq 0) {
    $reportLines += "_No remediation required._"
} else {
    $reportLines += "| # | Requirement | Recommended Action |"
    $reportLines += "|---|-------------|--------------------|"
    $i = 1
    foreach ($m in $findings.remediation) {
        $reportLines += "| $i | $($m.Requirement) | $($m.Action) |"
        $i++
    }
}
$reportLines += ""
$reportLines += "---"
$reportLines += ""
$reportLines += "_Generated by audit-project-compliance.ps1 | See [regulations-standards.md](regulations-standards.md) and [compliance-guidance.md](compliance-guidance.md)._"

$reportContent = $reportLines -join "`r`n"

# --- Write & display ---
$reportContent | Out-File -FilePath $ReportPath -Encoding utf8
Write-Host ""
Write-Host "Report written to: $ReportPath" -ForegroundColor Green
Write-Host ""

# Console summary
if ($findings.gaps.Count -gt 0) {
    Write-Host "GAPS: $($findings.gaps.Count)" -ForegroundColor Red
    foreach ($g in $findings.gaps) {
        Write-Host "  [$($g.Category)] $($g.Requirement) — $($g.Detail)" -ForegroundColor Red
    }
}
if ($findings.risks.Count -gt 0) {
    Write-Host "RISKS: $($findings.risks.Count)" -ForegroundColor Yellow
    foreach ($r in $findings.risks) {
        Write-Host "  $($r.Requirement) — $($r.Detail)" -ForegroundColor Yellow
    }
}

exit $(if ($findings.gaps.Count -gt 0) { 1 } elseif ($findings.risks.Count -gt 0) { 1 } else { 0 })
