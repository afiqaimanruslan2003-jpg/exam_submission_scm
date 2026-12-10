
# System Library Architecture

## 1. Introduction

This document describes the System Library Architecture
for the Examination Submission Record System.

The project uses GitHub as its centralized repository
to manage software development, testing and approved
software releases.

## 2. Dynamic Library

Purpose:
To support active software development.

Git Branches:
- feature/*
- bugfix/*
- hotfix/*

Activities:
- Source code modification.
- New feature development.
- Bug fixing.
- Developer testing.

Responsible:
Lead Developer and Development Team.

## 3. Controlled Library

Purpose:
To control and verify software changes before release.

Git Branch:
- develop

Activities:
- Pull Request review.
- Code integration.
- Integration testing.
- Quality Assurance testing.

Responsible:
Configuration Manager and QA Lead.

## 4. Static Library

Purpose:
To store approved and stable software versions.

Git Branch:
- main

Git Tags:
- v1.0.0-req
- v1.0.0-des
- v1.0.0-prod

Activities:
- Approved baseline storage.
- Release management.
- Version preservation.
- Final product verification.

Responsible:
Configuration Manager and Project Manager.

## 5. Library Control Rules

1. Developers must use separate feature branches.
2. Direct commits to main are prohibited.
3. Changes must be submitted through Pull Requests.
4. Code must pass required testing before approval.
5. Official releases must be tagged.
6. All changes must be traceable through Git history.

## 6. Conclusion

The three-library architecture provides a structured
environment for development, testing and release
management.

It improves software stability, accountability and
configuration control throughout the project lifecycle.
