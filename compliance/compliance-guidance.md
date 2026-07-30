# Compliance Application Guidance for AI Development

This document instructs the AI how to apply `regulations-standards.md` depending on the
project's deployment context. Every project must declare its **context** in its own
`README.md` or `COMPLIANCE.md` before applying any rules.

---

## 1. Deployment Contexts

### Context A: Plugin / Extension for a Host Application
The development is a plugin, module, or extension that runs *inside* an existing
application (e.g., GLPI plugin, TopDesk extension, WordPress plugin).

**Principle**: The plugin *adopts by reference* the host application's compliance stance
for requirements the host already fulfils. The plugin is responsible only for the
behaviour and data it introduces.

**Marketplace note**: If the plugin targets a host's marketplace (e.g., GLPI Marketplace,
WordPress Plugin Directory), additional requirements in `regulations-standards.md` §Host
Platform Requirements apply. The AI must check whether a marketplace target is declared
and enforce those requirements as `[OWN]` — they cannot be adopted or waived.

### Context B: Standalone Application
The development is a self-contained application, service, or tool with its own
authentication, data storage, UI, and deployment.

**Principle**: All requirements in `regulations-standards.md` apply directly. The
development takes full ownership of compliance.

### Context C: Hybrid / Microservice
The development is a service or component within a larger system; some compliance
concerns are delegated to shared infrastructure (e.g., an API gateway, identity
provider, central logging platform).

**Principle**: Explicitly document which requirements are delegated and to which
component. The development remains responsible for its own domain logic and data
handling.

---

## 2. How to Apply Each Requirement

For every line item in `regulations-standards.md`, the AI must determine one of three
outcomes and annotate it with the appropriate tag.

| Tag | Meaning |
|-----|---------|
| `[OWN]` | The development implements this requirement itself. Code, tests, or configuration must be present. |
| `[ADOPT]` | The development relies on the host application (or a shared component) to fulfil this requirement. Must document the host component and version. |
| `[N/A]` | The requirement is not applicable to this development (e.g., no AI system, no cookies, no direct marketing). Must state the reason. |

### Example: Plugin for GLPI

```markdown
## Compliance Declaration

**Context**: Plugin for GLPI v10+
**Host**: GLPI (https://glpi-project.org)

| Requirement | Tag | Notes |
|-------------|-----|-------|
| GDPR: Lawful basis | [ADOPT] | GLPI handles user identity and legal basis via its own registration/login. Plugin does not introduce new personal data processing. |
| GDPR: Data minimisation | [OWN] | Plugin collects ticket metadata only. Fields minimised to `ticket_id`, `status`, `timestamp`. |
| GDPR: Storage limitation | [ADOPT] | Plugin stores data in GLPI's database; GLPI's retention schedules cover it. |
| AI Act: Transparency obligations | [N/A] | Plugin does not contain an AI system. |
| Security: Authentication | [ADOPT] | GLPI provides authentication (local LDAP, SSO). Plugin uses GLPI session. |
| Security: Input validation | [OWN] | Plugin accepts user input via custom forms; all inputs validated and sanitised in plugin code. |
| Accessibility: WCAG 2.2 AA | [ADOPT] | Plugin renders within GLPI's UI chrome and inherits its accessibility layer. New custom UI components must be WCAG-compliant. |
| Code Quality: Testing | [OWN] | Plugin includes unit tests for all business logic. |
```

---

## 3. Default Adoption Table (Plugin Context)

When the development is a plugin for a mature host application (GLPI, TopDesk, etc.),
the following requirements are typically **adopted by default** unless the plugin
explicitly overrides or reimplements them:

| Category | Typically Adopted from Host |
|----------|---------------------------|
| **GDPR** | Lawful basis, consent collection, DPO appointment, breach notification procedure, data processing agreement (DPA), records of processing (RoPA) |
| **Security** | Authentication, session management, HTTPS/TLS, CSP headers, rate limiting at perimeter |
| **Accessibility** | Base UI chrome, navigation patterns, colour contrast, focus management (host's theme/skin) |
| **DevOps** | CI/CD pipeline, container security, observability infrastructure, secrets management |
| **Privacy Engineering** | Encryption at rest (host's database), encryption in transit (host's web server) |

The plugin must **own** these categories when it creates them independently:

| Category | Always Owned by Plugin |
|----------|----------------------|
| **GDPR** | Data minimisation (plugin's own data fields), purpose limitation, storage limitation for new data entities |
| **Security** | Input validation on plugin-specific inputs, authorisation checks for plugin features |
| **Code Quality** | Linting, type safety, testing, documentation, static analysis — all plugin code |
| **AI Act** | Full ownership if the plugin itself embeds or calls an AI system |
| **Accessibility** | Any custom UI components the plugin introduces beyond the host's templates |

---

## 4. Standalone Application — Full Ownership

When the development is **standalone**, every `[OWN]` tag is implied. The AI must:

- Implement or configure each requirement.
- If a requirement is intentionally **not** implemented, mark it `[N/A]` with a written
  justification (e.g., "This application does not store personal data.").
- Never leave a line unaddressed.

---

## 5. Required Artifacts

Every project must produce, at a minimum:

1. **Context declaration** — One line at the top of `README.md`:
   ```
   Compliance Context: Plugin for GLPI v10+ | Standalone | Hybrid
   ```
2. **Compliance matrix** — A table (in `COMPLIANCE.md` or the project's wiki) mapping
   every requirement in `regulations-standards.md` to `[OWN]`, `[ADOPT]`, or `[N/A]`
   with a brief note.
3. **ADOPT evidence** — For any `[ADOPT]` tag, reference the host component and version
   that provides the capability (e.g., "GLPI v10.0.8 handles authentication via its
   `login.php` endpoint; plugin uses GLPI session cookie.").

---

## 6. AI Decision Flow

When the AI encounters a code change or new feature, it must follow this process:

```
1. What is the deployment context? (read README or prompt)
   ├── Plugin → check if requirement is in the default adoption table
   │            ├── In adoption table → [ADOPT] (document host component)
   │            └── Not in adoption table → [OWN] (implement in plugin code)
   ├── Standalone → [OWN] (implement directly)
   └── Hybrid → check if a shared component covers it
                ├── Yes → [ADOPT] (document which component)
                └── No → [OWN] (implement locally)

2. For every [OWN] item:
   └── Does the change affect it?
        ├── Yes → apply the rule from regulations-standards.md
        └── No → leave untouched

3. For every [ADOPT] item:
   └── Does the change assume a capability from the host?
        ├── Yes → verify the host version supports it
        └── No → no action needed
```

---

## 7. Common Host References

| Host | Version Check | Authentication | Session | Database | UI Framework | Accessibility | Marketplace |
|------|---------------|----------------|---------|----------|--------------|---------------|-------------|
| GLPI | v10+ | Built-in / LDAP / SSO | PHP sessions / API tokens | MariaDB/MySQL | Twig (required) | WCAG 2.1 AA target | [GLPI Marketplace](https://plugins.glpi-project.org) — extra requirements apply (see regulations-standards.md §GLPI Marketplace) |
| TopDesk | SaaS / On-prem | TopDesk login | JWT / SSO | Proprietary | TopDesk UI toolkit | WCAG 2.1 AA target | Vendor-specific; check TopDesk extension guidelines |
| WordPress | 6.x+ | wp_authenticate | WP cookies / nonces | MySQL | WP admin theme + Block Editor | WP admin targets WCAG 2.0 AA | [WordPress Plugin Directory](https://wordpress.org/plugins) — WordPress-specific requirements apply |

When a plugin targets a host's **marketplace**, the marketplace requirements supersede or augment the general `[ADOPT]` defaults. Always consult `regulations-standards.md` §Host Platform Requirements for the target marketplace.

---

*This document is a companion to `regulations-standards.md`. When regulations or host
application versions change, update both documents together.*
