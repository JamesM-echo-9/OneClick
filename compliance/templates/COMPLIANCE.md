# Compliance Declaration

**Context**: <!-- Plugin for <Host> v<N> | Standalone | Hybrid -->
**Host**: <!-- e.g. GLPI v10+, TopDesk, WordPress 6.x — omit if Standalone -->

---

## EU Regulations

### GDPR (General Data Protection Regulation)

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Lawful basis | `[ ]` | |
| Consent | `[ ]` | |
| Data minimisation | `[ ]` | |
| Purpose limitation | `[ ]` | |
| Storage limitation | `[ ]` | |
| Access & portability | `[ ]` | |
| Right to erasure | `[ ]` | |
| Right to rectification | `[ ]` | |
| Right to restrict processing | `[ ]` | |
| Data Protection Impact Assessment (DPIA) | `[ ]` | |
| Data breach notification | `[ ]` | |
| Data Protection Officer (DPO) | `[ ]` | |
| Privacy by Design & Default | `[ ]` | |
| International transfers | `[ ]` | |
| Records of processing activities | `[ ]` | |
| Data processing agreement (DPA) | `[ ]` | |

### EU AI Act

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Risk classification | `[ ]` | |
| High-risk systems | `[ ]` | |
| Prohibited practices | `[ ]` | |
| Transparency obligations | `[ ]` | |
| Human oversight | `[ ]` | |
| Technical documentation | `[ ]` | |
| Record-keeping & logging | `[ ]` | |
| Accuracy, robustness & cybersecurity | `[ ]` | |
| Conformity assessment | `[ ]` | |
| EU database registration | `[ ]` | |
| Fundamental rights impact assessment | `[ ]` | |

### ePrivacy Directive

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Cookies & tracking | `[ ]` | |
| Direct marketing | `[ ]` | |
| Communications confidentiality | `[ ]` | |

### Digital Services Act (DSA)

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Transparency reporting | `[ ]` | |
| Notice and action mechanism | `[ ]` | |
| Terms of service | `[ ]` | |
| User redress | `[ ]` | |
| Risk assessment | `[ ]` | |

### Accessibility (EN 301 549 / WCAG)

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Perceivable | `[ ]` | |
| Operable | `[ ]` | |
| Understandable | `[ ]` | |
| Robust | `[ ]` | |
| WCAG 2.2 Level AA | `[ ]` | |
| European Accessibility Act | `[ ]` | |
| Accessibility statement | `[ ]` | |
| Audit & testing | `[ ]` | |

---

## Coding Standards & Best Practices

### Security

| Requirement | Tag | Notes |
|-------------|-----|-------|
| OWASP Top 10 | `[ ]` | |
| Input validation | `[ ]` | |
| Authentication & authorisation | `[ ]` | |
| Secrets management | `[ ]` | |
| Dependency scanning | `[ ]` | |
| HTTPS/TLS | `[ ]` | |
| Content Security Policy (CSP) | `[ ]` | |
| Rate limiting | `[ ]` | |
| Session management | `[ ]` | |

### Code Quality

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Linting & formatting | `[ ]` | |
| Type safety | `[ ]` | |
| Testing | `[ ]` | |
| Static analysis | `[ ]` | |
| Documentation | `[ ]` | |
| Code review | `[ ]` | |
| Semantic versioning | `[ ]` | |

### DevOps & CI/CD

| Requirement | Tag | Notes |
|-------------|-----|-------|
| CI pipeline | `[ ]` | |
| CD pipeline | `[ ]` | |
| Container security | `[ ]` | |
| Observability | `[ ]` | |
| Immutable infrastructure | `[ ]` | |

### Privacy Engineering

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Anonymisation & pseudonymisation | `[ ]` | |
| Encryption at rest | `[ ]` | |
| Encryption in transit | `[ ]` | |
| Logging & monitoring | `[ ]` | |
| Data classification | `[ ]` | |
| Consent management platform (CMP) | `[ ]` | |

### Environmental Sustainability

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Green coding | `[ ]` | |
| Sustainable hosting | `[ ]` | |

### Version Control

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Git conventions | `[ ]` | |
| Branch protection | `[ ]` | |
| No secrets in git | `[ ]` | |

### Open Source / Licensing

| Requirement | Tag | Notes |
|-------------|-----|-------|
| License compliance | `[ ]` | |
| Export controls | `[ ]` | |

---

---

## Host Platform Requirements

### GLPI Marketplace

Add this section if the plugin targets the GLPI Marketplace. See `regulations-standards.md`
§GLPI Marketplace for details.

| Requirement | Tag | Notes |
|-------------|-----|-------|
| PHP-FIG PSR-12 coding standards | `[ ]` | |
| GLPI coding standards | `[ ]` | |
| phpcs zero linting errors | `[ ]` | |
| No raw SQL (ORM only) | `[ ]` | |
| Twig templating | `[ ]` | |
| Session checks on front/ajax | `[ ]` | |
| Rights validation on all entry points | `[ ]` | |
| setup.php (plugin_version + plugin_init) | `[ ]` | |
| hook.php (install/uninstall) | `[ ]` | |
| myplugin.xml metadata file | `[ ]` | |
| Clean uninstall (no orphaned data) | `[ ]` | |
| Naming conventions (dir, tables, FKs) | `[ ]` | |
| Public release archive | `[ ]` | |
| Public XML descriptor | `[ ]` | |
| Version constraints in XML | `[ ]` | |

---

*Populate each Tag with `[OWN]`, `[ADOPT]`, or `[N/A]` and add a brief note in the Notes column. See `compliance-guidance.md` for tag definitions.*
