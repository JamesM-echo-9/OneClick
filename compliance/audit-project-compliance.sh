#!/usr/bin/env bash
#
# Pre-release compliance audit
# Checks a project against regulations-standards.md and compliance-guidance.md
#
# Usage: ./audit-project-compliance.sh <project-path> [output-path]
#
# Exit codes: 0 = pass, 1 = gaps/risks found, 2 = configuration error
#
set -euo pipefail

if [[ $# -lt 1 ]]; then
    echo "Usage: $0 <project-path> [output-path]" >&2
    exit 2
fi

PROJECT_PATH="$1"
REPORT_PATH="${2:-${PROJECT_PATH}/audit-report.md}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
STANDARDS="${SCRIPT_DIR}/regulations-standards.md"
GUIDANCE="${SCRIPT_DIR}/compliance-guidance.md"
README="${PROJECT_PATH}/README.md"
COMPLIANCE="${PROJECT_PATH}/COMPLIANCE.md"

# ------------------------------------------------------------------
# Validate prerequisites
# ------------------------------------------------------------------
if [[ ! -f "$STANDARDS" ]]; then
    echo "ERROR: regulations-standards.md not found alongside this script." >&2
    exit 2
fi
if [[ ! -d "$PROJECT_PATH" ]]; then
    echo "ERROR: project path '$PROJECT_PATH' does not exist." >&2
    exit 2
fi

# ------------------------------------------------------------------
# Parse canonical requirements from regulations-standards.md
# Format: category|subcategory|requirement|description
# ------------------------------------------------------------------
parse_requirements() {
    local file="$1"
    local cat="" subcat=""

    while IFS= read -r line; do
        if [[ "$line" =~ ^##\ (.+) ]]; then
            cat="${BASH_REMATCH[1]}"
            subcat=""
        elif [[ "$line" =~ ^###\ (.+) ]]; then
            subcat="${BASH_REMATCH[1]}"
        elif [[ "$line" =~ ^\s*-\s+\*\*(.+?)\*\* ]]; then
            local req="${BASH_REMATCH[1]}"
            local desc="${line#*— }"
            [[ "$desc" == "$line" ]] && desc="$req"
            echo "${cat}|${subcat}|${req}|${desc}"
        fi
    done < "$file"
}

# ------------------------------------------------------------------
# Build an associative array from the project's COMPLIANCE.md table
# Keys = requirement name (lowercased), values = "tag||notes"
# ------------------------------------------------------------------
parse_compliance_matrix() {
    local file="$1"
    if [[ ! -f "$file" ]]; then
        return
    fi

    local in_table=false
    while IFS= read -r line; do
        # Detect table rows: | ... | ... | ... |
        if [[ "$line" =~ ^\|.*\|.*\| ]]; then
            # Skip header / separator rows
            if [[ "$line" =~ ^\|[\ :-]+\| ]] || [[ "$line" =~ ^\|\s*(Requirement|Tag|Notes?)\s*\| ]]; then
                continue
            fi
            in_table=true
            # Strip leading/trailing pipe, split on |
            local raw="${line#|}"
            raw="${raw%|}"
            IFS='|' read -ra parts <<< "$raw"
            # Trim whitespace
            local req="${parts[0]}" tag="${parts[1]}" notes="${parts[2]:-}"
            req="${req#"${req%%[![:space:]]*}"}"; req="${req%"${req##*[![:space:]]}"}"
            tag="${tag#"${tag%%[![:space:]]*}"}"; tag="${tag%"${tag##*[![:space:]]}"}"
            notes="${notes#"${notes%%[![:space:]]*}"}"; notes="${notes%"${notes##*[![:space:]]}"}"
            # Lowercase key for matching
            local key
            key=$(echo "$req" | tr '[:upper:]' '[:lower:]')
            echo "${key}|${tag}|${notes}"
        else
            # Only process the first table
            if [[ "$in_table" == true ]]; then
                break
            fi
        fi
    done < "$file"
}

# ------------------------------------------------------------------
# Get context from README.md
# ------------------------------------------------------------------
get_context() {
    local file="$1"
    if [[ ! -f "$file" ]]; then
        echo "Not declared"
        return
    fi
    local ctx
    ctx=$(grep -i "Compliance Context:" "$file" 2>/dev/null | head -1 | sed 's/.*Compliance Context:\s*//i')
    echo "${ctx:-Not declared}"
}

# ------------------------------------------------------------------
# Main
# ------------------------------------------------------------------
echo "== Pre-Release Compliance Audit =="
echo "Project : ${PROJECT_PATH}"
echo ""

# Load canonical requirements
mapfile -t canonical < <(parse_requirements "$STANDARDS" || true)
echo "Found ${#canonical[@]} requirements in regulations-standards.md"

# Load project artifacts
CONTEXT=$(get_context "$README")
echo "Context : ${CONTEXT}"

declare -A matrix_tags
declare -A matrix_notes
if [[ -f "$COMPLIANCE" ]]; then
    while IFS='|' read -r key tag notes; do
        matrix_tags["$key"]="$tag"
        matrix_notes["$key"]="$notes"
    done < <(parse_compliance_matrix "$COMPLIANCE" || true)
    echo "COMPLIANCE.md found with ${#matrix_tags[@]} entries"
else
    echo "COMPLIANCE.md missing or empty"
fi

# ------------------------------------------------------------------
# Audit
# ------------------------------------------------------------------
gaps=()
risks=()
remediation=()
passed=0

for entry in "${canonical[@]}"; do
    IFS='|' read -r cat subcat req desc <<< "$entry"
    req_key=$(echo "$req" | tr '[:upper:]' '[:lower:]')

    # Search for a fuzzy match in matrix keys
    matched_key=""
    matched_tag=""
    matched_notes=""
    for mk in "${!matrix_tags[@]}"; do
        if [[ "$mk" == *"$req_key"* ]] || [[ "$req_key" == *"$mk"* ]]; then
            matched_key="$mk"
            matched_tag="${matrix_tags[$mk]}"
            matched_notes="${matrix_notes[$mk]:-}"
            break
        fi
    done

    if [[ -z "$matched_key" ]]; then
        # Gap: requirement not in matrix
        gaps+=("${subcat}|${req}|Not found in COMPLIANCE.md compliance matrix")
        remediation+=("${req}|Add '${req}' row to COMPLIANCE.md with tag [OWN], [ADOPT], or [N/A] and a brief note.")
    else
        case "$matched_tag" in
            *"[OWN]"*)
                ((passed++)) || true
                ;;
            *"[ADOPT]"*)
                if [[ -z "$matched_notes" || "$matched_notes" =~ ^[[:space:]]*$ ]]; then
                    risks+=("${req}|Tagged [ADOPT] but no notes documenting which host component provides this capability.")
                    remediation+=("${req}|Add a note to the compliance matrix identifying the host component and version that fulfils this requirement (see compliance-guidance.md §5).")
                else
                    ((passed++)) || true
                fi
                ;;
            *"[N/A]"*)
                if [[ -z "$matched_notes" || "$matched_notes" =~ ^[[:space:]]*$ ]]; then
                    risks+=("${req}|Tagged [N/A] but no reason given. Risk: requirement may actually apply.")
                    remediation+=("${req}|Add a note to COMPLIANCE.md explaining why this requirement does not apply.")
                else
                    ((passed++)) || true
                fi
                ;;
            *)
                risks+=("${req}|Unknown tag '${matched_tag}'. Must be [OWN], [ADOPT], or [N/A].")
                ;;
        esac
    fi
done

# Additional governance checks
if [[ "$CONTEXT" == "Not declared" ]]; then
    gaps+=("Governance|Compliance Context Declaration|No 'Compliance Context:' line found in README.md.")
    remediation+=("Compliance Context Declaration|Add 'Compliance Context: Plugin for <Host> v<N> | Standalone | Hybrid' to README.md.")
fi

if [[ ! -f "$COMPLIANCE" ]]; then
    gaps+=("Governance|Compliance Matrix (COMPLIANCE.md)|COMPLIANCE.md does not exist.")
    remediation+=("Compliance Matrix|Create COMPLIANCE.md with a table mapping every requirement in regulations-standards.md to [OWN], [ADOPT], or [N/A]. See compliance-guidance.md §2 for the template.")
fi

# ------------------------------------------------------------------
# Generate markdown report
# ------------------------------------------------------------------
PROJECT_NAME=$(basename "$PROJECT_PATH")
REPORT_DATE=$(date '+%Y-%m-%d %H:%M')
TOTAL=${#canonical[@]}

{
    echo "# Pre-Release Compliance Audit Report"
    echo ""
    echo "**Project** : ${PROJECT_NAME}"
    echo "**Date**    : ${REPORT_DATE}"
    echo "**Context** : ${CONTEXT}"
    echo "**Audit Tool** : audit-project-compliance.sh"
    echo ""
    echo "---"
    echo ""
    echo "## Summary"
    echo ""
    echo "| Metric | Value |"
    echo "|--------|-------|"
    echo "| Requirements checked | ${TOTAL} |"
    echo "| Passed | ${passed} |"
    echo "| Gaps | ${#gaps[@]} |"
    echo "| Risks | ${#risks[@]} |"
    echo "| Remediation items | ${#remediation[@]} |"
    echo ""

    if [[ ${#gaps[@]} -gt 0 ]]; then
        echo "**Result**: FAIL — Gaps found; review and fix before release."
    elif [[ ${#risks[@]} -gt 0 ]]; then
        echo "**Result**: WARN — Risks found; address before release if possible."
    else
        echo "**Result**: PASS — All requirements addressed."
    fi
    echo ""

    # Gaps
    echo "## Gaps"
    echo ""
    if [[ ${#gaps[@]} -eq 0 ]]; then
        echo "_No gaps found._"
    else
        echo "| # | Category | Requirement | Detail |"
        echo "|---|----------|-------------|--------|"
        i=1
        for g in "${gaps[@]}"; do
            IFS='|' read -r gcat greq gdet <<< "$g"
            echo "| ${i} | ${gcat} | ${greq} | ${gdet} |"
            ((i++)) || true
        done
    fi
    echo ""

    # Risks
    echo "## Risks"
    echo ""
    if [[ ${#risks[@]} -eq 0 ]]; then
        echo "_No risks identified._"
    else
        echo "| # | Requirement | Detail |"
        echo "|---|-------------|--------|"
        i=1
        for r in "${risks[@]}"; do
            IFS='|' read -r rreq rdet <<< "$r"
            echo "| ${i} | ${rreq} | ${rdet} |"
            ((i++)) || true
        done
    fi
    echo ""

    # Remediation
    echo "## Remediation Plan"
    echo ""
    if [[ ${#remediation[@]} -eq 0 ]]; then
        echo "_No remediation required._"
    else
        echo "| # | Requirement | Recommended Action |"
        echo "|---|-------------|--------------------|"
        i=1
        for m in "${remediation[@]}"; do
            IFS='|' read -r mreq mact <<< "$m"
            echo "| ${i} | ${mreq} | ${mact} |"
            ((i++)) || true
        done
    fi
    echo ""
    echo "---"
    echo ""
    echo "_Generated by audit-project-compliance.sh | See [regulations-standards.md](regulations-standards.md) and [compliance-guidance.md](compliance-guidance.md)._"
} > "$REPORT_PATH"

echo ""
echo "Report written to: ${REPORT_PATH}"

# Console summary
if [[ ${#gaps[@]} -gt 0 ]]; then
    echo "GAPS: ${#gaps[@]}"
    for g in "${gaps[@]}"; do
        IFS='|' read -r gcat greq gdet <<< "$g"
        echo "  [${gcat}] ${greq} — ${gdet}"
    done
fi
if [[ ${#risks[@]} -gt 0 ]]; then
    echo "RISKS: ${#risks[@]}"
    for r in "${risks[@]}"; do
        IFS='|' read -r rreq rdet <<< "$r"
        echo "  ${rreq} — ${rdet}"
    done
fi

if [[ ${#gaps[@]} -gt 0 ]] || [[ ${#risks[@]} -gt 0 ]]; then
    exit 1
fi
exit 0
