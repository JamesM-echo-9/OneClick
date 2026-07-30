# Regulations & Standards Compliance Requirements

## EU Regulations

### GDPR (General Data Protection Regulation)
- **Lawful basis** — Identify and document a lawful basis (consent, contract, legal obligation, vital interests, public task, legitimate interest) before processing personal data.
- **Consent** — Consent must be freely given, specific, informed, and unambiguous; withdrawable at any time; collected via opt-in (no pre-ticked boxes).
- **Data minimisation** — Collect only personal data that is adequate, relevant, and limited to what is necessary for the purpose.
- **Purpose limitation** — Data must be collected for specified, explicit, and legitimate purposes; not further processed in a manner incompatible with those purposes.
- **Storage limitation** — Keep personal data no longer than necessary; implement data retention and deletion schedules.
- **Access & portability** — Data subjects can request access to their data (SAR) and receive it in a machine-readable format (Article 20).
- **Right to erasure (right to be forgotten)** — Delete personal data on request unless a legal exemption applies (Article 17).
- **Right to rectification** — Data subjects can request correction of inaccurate data without undue delay (Article 16).
- **Right to restrict processing** — Data subjects can request restriction of processing in certain circumstances (Article 18).
- **Data Protection Impact Assessment (DPIA)** — Conduct a DPIA for processing that is likely to result in high risk to individuals.
- **Data breach notification** — Notify the supervisory authority within 72 hours (Article 33); notify affected data subjects without undue delay (Article 34).
- **Data Protection Officer (DPO)** — Appoint a DPO if processing is大规模, involves special category data, or involves systematic monitoring.
- **Privacy by Design & Default** — Embed data protection into every stage of development; default settings must be the most privacy-friendly.
- **International transfers** — Personal data transferred outside the EEA must be protected by adequacy decisions, SCCs, BCRs, or another approved mechanism (Chapter V).
- **Records of processing activities** — Maintain a register of all processing activities (Article 30).
- **Data processing agreement (DPA)** — Conclude a DPA with all processors that sets out the subject-matter, duration, nature, purpose, type of data, categories of data subjects, and obligations/rights of the controller (Article 28).

### EU AI Act
- **Risk classification** — Classify the AI system as prohibited, high-risk, limited-risk, or minimal-risk.
- **High-risk systems** — Must implement risk management, data governance, technical documentation, record-keeping, transparency, human oversight, and accuracy/robustness/cybersecurity measures.
- **Prohibited practices** — No AI systems that deploy subliminal techniques, exploit vulnerabilities, evaluate/classify people based on social behaviour (social scoring), or use real-time remote biometric identification in publicly accessible spaces for law enforcement (with narrow exceptions).
- **Transparency obligations** — Users must be informed they are interacting with an AI system; deep fakes and AI-generated content must be disclosed as such.
- **Human oversight** — High-risk systems must allow natural persons to override or stop the system; users must be able to interpret the system's output.
- **Technical documentation** — Maintain detailed documentation describing the system's design, development methodology, training data, performance, and intended purpose.
- **Record-keeping & logging** — Automatically log events during operation (including frequency of use, input/output data, and human intervention).
- **Accuracy, robustness & cybersecurity** — Systems must achieve appropriate levels of accuracy, robustness, and resilience against errors and adversarial attacks.
- **Conformity assessment** — High-risk systems must undergo a conformity assessment before being placed on the market.
- **EU database registration** — High-risk systems must be registered in an EU database before deployment.
- **Fundamental rights impact assessment** — Required for high-risk systems (similar to DPIA).

### ePrivacy Directive (ePrivacy Regulation pending)
- **Cookies & tracking** — Obtain informed consent before storing or accessing information on a user's device (unless strictly necessary for the service).
- **Direct marketing** — Electronic direct marketing requires prior consent (opt-in), except for existing customer "soft opt-in" (must offer opt-out).
- **Communications confidentiality** — Interception or surveillance of electronic communications is prohibited without consent or legal authorisation.

### Digital Services Act (DSA)
- **Transparency reporting** — Platforms must publish reports on content moderation decisions.
- **Notice and action mechanism** — Provide a mechanism for users to flag illegal content; act expeditiously on notices.
- **Terms of service** — Clear, plain-language ToS; explain algorithmic recommendation systems.
- **User redress** — Internal complaint-handling system and out-of-court dispute resolution.
- **Risk assessment** — Very large platforms (VLOPs) must assess and mitigate systemic risks.

### Accessibility (EN 301 549 / WCAG)
- **Perceivable** — Provide text alternatives for non-text content; captions and audio descriptions for multimedia; content must be adaptable and distinguishable.
- **Operable** — All functionality must be available via keyboard; provide users enough time; avoid seizure-inducing content; provide navigation mechanisms.
- **Understandable** — Text must be readable and predictable; input assistance must be provided.
- **Robust** — Content must be compatible with current and future user agents (including assistive technologies).
- **WCAG 2.2 Level AA** — Minimum target for web content and applications (including Focus Not Obscured, Dragging Movements, Target Size, Accessible Authentication).
- **European Accessibility Act** — Products and services (including e-commerce, e-books, banking, telecoms) must be accessible by June 2025.
- **Accessibility statement** — Publish an accessibility statement and provide a feedback mechanism.
- **Audit & testing** — Regular accessibility audits using automated tools and manual testing with assistive technologies.

## Coding Standards & Best Practices

### Security
- **OWASP Top 10** — Mitigate injection, broken authentication, sensitive data exposure, XXE, broken access control, security misconfiguration, XSS, insecure deserialisation, insufficient logging/monitoring, SSRF.
- **Input validation** — Validate, sanitise, and encode all user inputs; use parameterised queries for databases.
- **Authentication & authorisation** — Implement MFA where feasible; use strong password policies (bcrypt/Argon2 for storage); enforce least-privilege access control.
- **Secrets management** — Never hardcode secrets, API keys, or credentials in source code; use environment variables or a vault service.
- **Dependency scanning** — Regularly scan dependencies for known vulnerabilities (Dependabot, Snyk, Trivy, etc.).
- **HTTPS/TLS** — Enforce HTTPS in transit; use TLS 1.2+; disable deprecated protocols and ciphers.
- **Content Security Policy (CSP)** — Implement CSP headers to prevent XSS and data injection attacks.
- **Rate limiting** — Protect APIs and login endpoints against brute force and DoS.
- **Session management** — Use secure, HTTP-only cookies; implement session expiry and rotation.

### Code Quality
- **Linting & formatting** — Use consistent linters (ESLint, Ruff, golangci-lint) and formatters (Prettier, Black, gofmt). All code must pass linting before merge.
- **Type safety** — Use static typing where language supports it (TypeScript, mypy, Pydantic, etc.).
- **Testing** — Minimum of unit tests on all business logic; integration tests on APIs; aim for 80%+ coverage on critical paths.
- **Static analysis** — Run SAST tools (SonarQube, CodeQL, Bandit) on every PR.
- **Documentation** — Document public APIs, architecture decisions (ADRs), and setup/contribution guides.
- **Code review** — Every change must be reviewed by at least one other developer before merging.
- **Semantic versioning** — Use semver for releases; maintain a CHANGELOG.

### DevOps & CI/CD
- **CI pipeline** — Lint, type-check, test, build, and scan dependencies on every commit/PR.
- **CD pipeline** — Automate deployments; use infrastructure as code (Terraform, Pulumi, Ansible).
- **Container security** — Scan container images for vulnerabilities; run containers as non-root; use minimal base images.
- **Observability** — Structured logging; metrics collection (prometheus, OpenTelemetry); distributed tracing; alerting on SLO breaches.
- **Immutable infrastructure** — No hotfixes to production; rebuild and redeploy from versioned artifacts.

### Privacy Engineering
- **Anonymisation & pseudonymisation** — Where possible, anonymise or pseudonymise personal data.
- **Encryption at rest** — Encrypt databases, backups, and file storage (AES-256 or equivalent).
- **Encryption in transit** — Use TLS 1.2+ for all network communication; enforce mTLS for service-to-service.
- **Logging & monitoring** — Anonymise logs containing personal data; avoid logging sensitive fields; monitor for anomalous access patterns.
- **Data classification** — Tag data by sensitivity level (public, internal, confidential, restricted).
- **Consent management platform (CMP)** — Implement a CMP for cookie and tracking consent.

### Environmental Sustainability
- **Green coding** — Optimise for energy efficiency: efficient algorithms, reduced payload sizes, lazy loading, caching strategies.
- **Sustainable hosting** — Use data centres powered by renewable energy where practical.

### Version Control
- **Git conventions** — Conventional Commits format; squash-merge PRs; branch naming convention (feature/, fix/, chore/).
- **Branch protection** — Require PRs to pass CI, require approvals, require up-to-date branches.
- **No secrets in git** — Scan for secrets pre-commit (pre-commit hooks, git-secrets, truffleHog); rotate any leaked credentials immediately.

### Open Source / Licensing
- **License compliance** — Identify and comply with all third-party licenses; use only permissively-licensed (MIT, Apache 2.0, BSD) or LGPL dependencies for proprietary projects.
- **Export controls** — Ensure cryptography code complies with EU and national export regulations.

---

## Host Platform Requirements

Requirements that apply when the project targets a specific host platform's marketplace or extension ecosystem.

### GLPI Marketplace

These requirements apply **in addition to** the above when the plugin is submitted to the
[GLPI Marketplace](https://plugins.glpi-project.org).

#### Coding Standards
- **PHP-FIG PSR-12** — All PHP code must conform to PSR-12 coding style.
- **GLPI coding standards** — Adhere to GLPI-specific conventions beyond PSR-12.
- **phpcs validation** — Run `phpcs` on the entire codebase before submission; zero linting errors required.

#### Database & Querying
- **No raw SQL** — Raw SQL queries are strictly prohibited.
- **GLPI ORM only** — Use `DBmysqlIterator`, `CommonDBTM` operations, and other GLPI framework ORM methods.
- **GLPI 11+ restriction** — Starting with GLPI 11, bypassing the framework for raw queries is forbidden.

#### Templating
- **Twig required** — All UI rendering must use Twig templates. Inline HTML mixed into PHP files is not permitted.

#### Access & Permission Controls
- **Session checks** — Every file handling requests under `front/` and `ajax/` must explicitly enforce user session checks.
- **Rights validation** — Use `Session::checkRight()` or equivalent to validate permissions on every entry point.

#### Naming Conventions
- **Directory name** — Lowercase, no spaces or special characters (e.g., `myplugin`).
- **DB table prefix** — `glpi_plugin_myplugin_*`.
- **Foreign key fields** — `plugin_myplugin_*_id`.

#### Plugin Structure
- **setup.php** — Must contain `plugin_version_myplugin()` (defining plugin attributes, author, version, GLPI version constraints) and `plugin_init_myplugin()` (registering hooks and classes).
- **hook.php** — Must implement hooks, installation (`plugin_myplugin_install`), and uninstallation (`plugin_myplugin_uninstall`) logic.
- **myplugin.xml** — XML metadata file with plugin descriptions, authors, tags, and release/version specs.
- **Clean uninstall** — Uninstallation must cleanly drop custom plugin tables and remove configuration artifacts; no orphaned data.

#### Release Infrastructure
- **Public archive** — Releases must be accessible via direct HTTP/HTTPS download links (GitHub Releases `.tar.gz` or `.zip`).
- **XML descriptor** — Maintain a publicly accessible `myplugin.xml` file online.
- **Version constraints** — Define GLPI version compatibility in the XML using Composer-style syntax (e.g., `<compatibility>~10.0.0</compatibility>` or `^11.0`).

---

*This document is a living reference. Review and update quarterly or when regulations change.*
