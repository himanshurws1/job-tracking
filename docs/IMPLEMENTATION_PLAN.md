# AI Job Matching Platform MVP Plan

## Phase 1

- Bootstrap Laravel + Breeze auth so users can register, log in, and access protected flows.
- Build a candidate profile flow with manual fields, resume upload, and basic text-driven parsing.
- Create admin-seeded job listings and a reusable match scoring service.
- Add an apply flow that generates editable resume and cover-letter drafts.
- Launch a preparation hub with tracks, MCQ tests, scoring, and progress history.

## Current Slice

- Authentication scaffolded with Laravel Breeze.
- Domain schema added for candidate profiles, job listings, applications, preparation tracks, tests, questions, and attempts.
- Dashboard shows recommendations, profile completion, applications, and preparation performance.
- Job pages show match percentages and a one-click draft application flow.
- Preparation pages show company/exam tracks with test attempts and scoring.

## Next Slices

- Admin CRUD for jobs, tests, and questions.
- Real resume parsing via PDF/DOC extraction package.
- OpenAI integration for resume optimization, cover letters, and skill-gap suggestions.
- Notifications, saved jobs, and recruiter workflows.
