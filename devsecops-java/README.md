# DevSecOps Pipeline for a Java Spring Boot Application

Hands-on lab (ENSET Mohammedia, *Application Security* module): build a **secure CI pipeline** with GitHub Actions that detects vulnerabilities automatically and **blocks a merge** when a security check fails.

## 🎯 Goal

Take a Spring Boot REST API with a hidden access control flaw, detect it with automated tests, fix it, then add dependency scanning, secret scanning and static analysis. Finally, prove that the pipeline blocks any attempt to reintroduce the flaw.

## 🏗 Architecture

```mermaid
flowchart LR
    A[Commit / Push / Pull Request] --> B[GitHub Actions]
    B --> C[JUnit + MockMvc<br/>Security tests]
    B --> D[Trivy<br/>SCA + secret scan]
    B --> E[CodeQL<br/>SAST]
    C --> F{Security gates}
    D --> F
    E --> F
    F -->|All pass| G[Merge allowed]
    F -->|Any fails| H[Merge blocked]
```

## 🧰 Tech stack

| Area | Tools |
|---|---|
| Application | Java 21, Spring Boot 3.5, Spring Security, Maven |
| Security tests | JUnit, MockMvc, `@WithMockUser` |
| SCA and secret scanning | Trivy |
| SAST | CodeQL (`security-extended` queries) |
| CI/CD | GitHub Actions, branch protection / security gates |

## 🔐 Expected access policy

| Endpoint | Anonymous | USER | ADMIN |
|---|---|---|---|
| `/api/public` | 200 | 200 | 200 |
| `/api/admin/report` | 401 | 403 | 200 |

## 🐞 What I found and fixed

### 1. Broken access control (security testing)
- **Problem:** the admin route only required authentication (`.authenticated()`), so any logged-in `USER` could read the admin report (HTTP 200 instead of 403).
- **Detection:** the JUnit test `userCannotAccessAdmin` failed locally and in the pipeline.
- **OWASP category:** A01:2021 Broken Access Control.
- **Fix:** restrict the route with `.hasRole("ADMIN")`.
- **Result:** 4 tests run, 0 failures after the fix.

### 2. Vulnerable dependency (SCA)
- **Problem:** the lab added `commons-text 1.9`, which is affected by **CVE-2022-42889** (arbitrary code execution, known as "Text4Shell").
- **Detection:** the Trivy job failed on HIGH/CRITICAL findings.
- **Fix:** I removed the vulnerable dependency from `pom.xml`. The application only needs Spring Boot Web and Security, so the library was not required.
- **Result:** the Trivy alert disappeared and the pipeline went green again.

### 3. Secret scanning
Trivy also looks for secrets in the repository. `.gitignore` excludes sensitive files, and no real keys were used during the lab.

### 4. Static analysis (SAST)
CodeQL runs on every push and pull request with the `security-extended` query suite. Result: `[number of alerts, or "no alerts"]`.

### 5. Security gates
The `main` branch is protected: a pull request is required, and the `ci-tests`, `security-scan` and CodeQL checks must pass before merging.

### 6. Regression test
I reintroduced the flaw on a `test/security-regression` branch and opened a pull request. The `ci-tests` job failed and the merge was blocked, which confirms the gates work. That branch was never merged.

## 📸 Pipeline evidence

| Step | Screenshot |
|---|---|
| Failing test before the fix | `docs/screenshots/01-tests-failing.png` |
| Passing tests after the fix | `docs/screenshots/02-tests-passing.png` |
| Trivy report with CVE-2022-42889 | `docs/screenshots/03-trivy-before.png` |
| Trivy report after the fix | `docs/screenshots/04-trivy-after.png` |
| CodeQL results | `docs/screenshots/05-codeql.png` |
| Blocked pull request (regression) | `docs/screenshots/06-blocked-pr.png` |

## 📊 Summary

| Control | Tool | Problem detected | Final result |
|---|---|---|---|
| Security testing | JUnit / MockMvc | USER could access admin route | Fixed, 4/4 tests pass |
| SCA | Trivy | commons-text 1.9 (CVE-2022-42889) | Dependency removed |
| Secret scanning | Trivy | `[none]` | No secrets exposed |
| SAST | CodeQL | `[none / list]` | Analysis completed |
| Security gates | Branch protection | Regression PR | Merge blocked |

## ▶️ Run locally

```bash
# Requirements: Java 21, Maven
mvn -B clean verify        # build + security tests
mvn spring-boot:run        # start the API on port 8080

curl -i http://localhost:8080/api/public          # 200
curl -i http://localhost:8080/api/admin/report    # 401 (anonymous)
```

## 💡 What I learned

- A passing pipeline does not prove an app is secure: tests only catch what they cover.
- Security checks are only useful if they are **mandatory** (security gates).
- Never disable a scanner or lower its threshold just to get a green build.

## 📁 Project structure

```
devsecops-java/
├── pom.xml
├── .github/workflows/      # devsecops.yml, codeql.yml
└── src/
    ├── main/java/ma/enset/devsecops/   # API + security configuration
    └── test/java/ma/enset/devsecops/   # security tests
```

> Educational lab project, done at ENSET Mohammedia. Only fictitious test data is used.
