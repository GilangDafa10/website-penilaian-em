# E-Mailkomp

<!-- impeccable:product-schema 1 -->

## Platform
web

## Users and purpose
Eksekutif Mahasiswa Ilmu Komputer members evaluate eligible colleagues. Kahim, Wakahim, Kabid, Kadiv, and Staff use the member workspace. Admin manages accounts and reads aggregate results. Authentication uses NIM and password.

## Confirmed visual authority
The user reviewed the interactive Sites prototype in prototypes/emailkomp-campus and explicitly requested applying that design to the real application. Reuse its navy/orange palette, self-hosted typography, sidebar, roster progress, score choices, review flow, and data tables.

The login page is an explicit exception: preserve the original centered card, logo, system font, and orange-to-navy radial background. The user prefers that original appearance.

The sidebar keeps all workspace links visible without an internal menu scroll. Do not add the former guidance card or bottom account identity; the topbar owns account information. Collapsing and expanding navigation should transition smoothly and respect reduced motion.

## Capabilities and constraints
Laravel 12, Inertia 2, Vue 3, Tailwind 4. All production metrics, names, criteria, assignments, and rater counts come from the database. No fake roster, prototype role switch, demo labels, or fabricated notifications in the real app. Existing target eligibility, Admin-only results, atomic submission, unique constraints, and one-submission rule remain authoritative. Explicit score selection replaces default scores; review occurs before the existing real POST endpoint.

## Open decisions
Scoring weights, evaluation periods, deadlines, and a rubric administration workflow remain unspecified. Preserve the existing unweighted average and current criteria. No schema change or seed data is required for this visual implementation.

## Accessibility
Responsive desktop/mobile, visible keyboard focus, labeled controls, keyboard-accessible dialogs and navigation, reduced-motion support, and real error/loading/empty/success states.
