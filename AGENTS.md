# Project Rules: Malanusa (Ongoing Codebase)

## 1. Tech Stack & Architecture

- **Backend:** Laravel (PHP)
- **Admin Panel:** Filament
- **Frontend:** Blade Templates, Custom HTML, Vanilla CSS, Vanilla JavaScript
- **Status:** Active, ongoing project. Stability and backward compatibility of existing features are top priorities.

## 2. Core Rule: Surgical Edits Only (Anti-Breakage)

- **Do NOT rewrite entire files** when only a specific function, method, or UI section needs changes.
- **Do NOT refactor working code** that is unrelated to the current prompt (no unsolicited variable renaming, file moving, or formatting changes across untouched lines).
- **Preserve existing business logic and UI behavior.** If an improvement requires changing existing behavior or signatures, ask for confirmation in the Implementation Plan first.
- Read the target file and its immediate dependencies completely before proposing or writing any edits.

## 3. Laravel & Database Guardrails

- **NEVER run destructive database commands:** `php artisan migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, or `db:seed` on the main database are strictly forbidden.
- **NEVER edit existing migration files.** Always create a new migration file (`php artisan make:migration ...`) for any schema modification.
- Follow existing Eloquent relationships, naming conventions, and folder structures already established in `app/`.

## 4. Filament Conventions

- Prioritize native Filament components (Form fields, Table columns, Actions, Infolists) over custom Blade views or manual JavaScript hacks inside the admin panel.
- When modifying a Filament Resource, keep existing form schemas, table filters, and authorization policies intact unless explicitly asked to change them.

## 5. Frontend Constraints (HTML / CSS / JS)

- **Do NOT introduce external frontend libraries or frameworks** (e.g., Bootstrap, jQuery, Tailwind, Alpine plugins, GSAP) unless they are already installed in `package.json` or loaded in the layout.
- Respect existing CSS custom properties (variables), class naming patterns, responsive breakpoints, and z-index hierarchies.
- Keep JavaScript modular and non-blocking; do not break existing DOM selectors or event listeners used by sliders, dropdowns, or navigation components.

## 6. Execution & Verification Workflow

- Always generate an **Implementation Plan** listing exact files to be modified/created and a brief summary of changes before editing code.
- If a task affects more than 3 files, pause and wait for user approval on the plan before applying edits.
