# CLAUDE.md — Aperio (grownomics-app/aperio)

This file provides guidance for AI assistants (Claude Code and others) working in this repository.

---

## Repository Status

This repository is currently **empty** — no source code, dependencies, or configuration files exist yet. It has been initialized with Git and is ready for project setup.

- **Organization**: grownomics-app
- **Repository**: aperio
- **Remote**: `http://local_proxy@127.0.0.1:51521/git/grownomics-app/aperio`
- **Git signing**: SSH key at `/home/claude/.ssh/commit_signing_key.pub`

---

## Git Conventions

### Branch Naming
- Claude session branches follow the pattern: `claude/<task-id>-<session-id>`
- Feature branches: `feature/<description>`
- Bug fixes: `fix/<description>`
- Chores/tooling: `chore/<description>`

### Commit Messages
- Use the imperative mood ("Add feature" not "Added feature")
- Keep the subject line under 72 characters
- Reference issue numbers when applicable: `Fix login timeout (#42)`

### Push Protocol
- Always push with: `git push -u origin <branch-name>`
- Claude session branches must start with `claude/` and end with the matching session ID
- On network failure, retry up to 4 times with exponential backoff (2s, 4s, 8s, 16s)

---

## Development Setup (To Be Defined)

Once the project stack is chosen, document the following here:

### Prerequisites
```
# e.g., Node.js version, Python version, Go version, etc.
```

### Installation
```bash
# e.g., npm install / pip install -r requirements.txt / go mod download
```

### Running Locally
```bash
# e.g., npm run dev / python manage.py runserver / go run ./cmd/...
```

### Running Tests
```bash
# e.g., npm test / pytest / go test ./...
```

### Linting & Formatting
```bash
# e.g., npm run lint / flake8 . / golangci-lint run
```

---

## Project Architecture (To Be Defined)

Once the codebase is initialized, document:

- **Project type**: (e.g., web app, API service, CLI tool, library)
- **Language/Framework**: (e.g., TypeScript/Next.js, Python/FastAPI, Go/Chi)
- **Directory layout**: (describe top-level folders and their purpose)
- **Database**: (e.g., PostgreSQL, SQLite, MongoDB)
- **External services**: (e.g., Stripe, Auth0, S3)

---

## Key Conventions (To Be Defined)

Once established, document:

- **Code style**: (linter rules, formatter settings, naming conventions)
- **Testing approach**: (unit vs integration vs e2e, coverage requirements)
- **Environment variables**: (list required vars and where `.env.example` lives)
- **API design**: (REST, GraphQL, gRPC; versioning strategy)
- **Error handling**: (patterns to follow)
- **Logging**: (format, levels, libraries)

---

## CI/CD (To Be Defined)

Once configured, document:

- **CI platform**: (GitHub Actions, CircleCI, etc.)
- **Required checks**: (tests, lint, build, type-check)
- **Deployment targets**: (staging, production)
- **Secrets management**: (where secrets live, how to rotate them)

---

## Notes for AI Assistants

- This repository is a blank slate — do not assume any stack or conventions until they are established and documented here.
- Update this file whenever significant architectural decisions are made.
- Keep this file accurate; outdated guidance is worse than no guidance.
- Prefer editing existing files over creating new ones unless absolutely necessary.
- Do not introduce security vulnerabilities (SQL injection, XSS, command injection, etc.).
- Follow the principle of least surprise — match existing patterns when they exist.
