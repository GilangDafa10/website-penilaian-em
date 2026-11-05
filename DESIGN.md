---
name: E-Mailkomp
description: A focused EM workspace for thoughtful member evaluation.
colors:
  navy: "#011b54"
  navy-soft: "#193b75"
  orange: "#f47b20"
  canvas: "#f4f7fc"
  ink: "#1e293b"
  muted: "#637189"
  line: "#e5eaf1"
  green: "#087f5b"
  white: "#fff"
  cta-ink: "#102744"
typography:
  display:
    fontFamily: "Jakarta, sans-serif"
    fontSize: "35px"
    fontWeight: 700
    lineHeight: 1.32
    letterSpacing: "-0.5px"
  headline:
    fontFamily: "Jakarta, sans-serif"
    fontSize: "27px"
    fontWeight: 750
    lineHeight: 1.3
    letterSpacing: "-0.8px"
  title:
    fontFamily: "Jakarta, sans-serif"
    fontSize: "19px"
    fontWeight: 700
    lineHeight: 1.45
    letterSpacing: "-0.5px"
  body:
    fontFamily: "Source, sans-serif"
    fontSize: "16px"
  label:
    fontFamily: "Jakarta, sans-serif"
    fontSize: "13px"
    fontWeight: 650
  navigation:
    fontFamily: "Jakarta, sans-serif"
    fontSize: "13px"
    fontWeight: 550
rounded:
  chip: "5px"
  control: "8px"
  navigation: "9px"
  panel: "12px"
  review: "14px"
  dialog: "16px"
  welcome: "17px"
spacing:
  tight: "8px"
  compact: "12px"
  standard: "16px"
  roomy: "24px"
  desktop-gutter: "40px"
components:
  button-primary:
    backgroundColor: "{colors.navy}"
    textColor: "{colors.white}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    padding: "13px 18px"
  button-orange:
    backgroundColor: "{colors.orange}"
    textColor: "{colors.cta-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    padding: "13px 18px"
  button-secondary:
    backgroundColor: "{colors.white}"
    rounded: "{rounded.control}"
    typography: "{typography.label}"
    padding: "13px 18px"
  button-ghost:
    backgroundColor: "transparent"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    padding: "13px 8px"
  button-danger:
    backgroundColor: "#b42332"
    textColor: "{colors.white}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    padding: "13px 18px"
  field:
    backgroundColor: "{colors.white}"
    rounded: "{rounded.control}"
    padding: "11px 13px"
    width: "100%"
  navigation:
    backgroundColor: "{colors.navy}"
    typography: "{typography.navigation}"
    padding: "13px 15px"
    rounded: "{rounded.navigation}"
  chip:
    backgroundColor: "#edf2f9"
    textColor: "#4b658a"
    rounded: "{rounded.chip}"
    padding: "4px 8px"
  panel:
    backgroundColor: "{colors.white}"
    rounded: "{rounded.panel}"
  rating-choice:
    backgroundColor: "{colors.white}"
    rounded: "{rounded.control}"
    padding: "9px 4px"
---

# Design System: E-Mailkomp

## Overview

**Creative North Star: "Ruang untuk bertumbuh"**

Operate mode: make the next evaluation the focal action. The approved campus prototype establishes the visual direction; the implemented application is the authority for exact values and behavior. Midnight navy anchors a calm workspace, cool paper separates the working area, and focused orange identifies the member's next step.

The character is disciplined, approachable, and task focused. Open welcome compositions lead into practical member lists, guidance, forms, and tables. Typography and restrained tonal layering carry the identity without decorative imagery.

**Key Characteristics:**

- Fixed navy navigation and a quiet contextual top bar.
- White working panels on a cool canvas.
- Dark text on orange member actions; white text on navy actions.
- Rounded controls, thin separators, and limited shadows.
- Real member progress, explicit score choices, and a review step.

Extracted from `resources/css/app.css`, `LayoutDashboard.vue`, the Dashboard, Penilaian and HasilNilai pages, and their shared components. Frontmatter records the implemented primitives; the sidecar extends them with states, motion, breakpoints, and previews.

## Colors

The palette pairs institutional midnight navy with warm, focused orange and cool neutral surfaces.

### Primary

- **Midnight Navy** (`navy`): sidebar, primary actions, progress totals, and aggregate emphasis.
- **Supporting Navy** (`navy-soft`): supporting blue hierarchy and selected contexts.
- **Focused Orange** (`orange`): the member welcome action and small attention indicators. Its filled action uses **CTA Ink** (`cta-ink`).

### Secondary

- **Completion Green** (`green`): completed member status. Green status chips and high-score cells use their own pale green fills and darker text, as captured in component previews.

### Neutral

- **Cool Paper** (`canvas`): authenticated application canvas.

The login page retains its original centered form, system font, pale gray card, and orange-to-navy radial background, as requested by the user. Its scoped styles are separate from the authenticated workspace.

Login responsive layout uses Tailwind utilities: dynamic viewport minimum height, a column flex container, auto card margins, base mobile gutters (16px), and larger gutters/padding from the small breakpoint. Auto margins center the card when space permits and yield to vertical scrolling on short screens. The card remains capped at (448px); mobile type/logo sizes grow at the small breakpoint. Local CSS preserves the original gradient, font, and focus treatment.
- **White Surface** (`white`): panels, controls, and the primary text on navy.
- **Slate Ink** (`ink`): main UI copy.
- **Quiet Slate** (`muted`): supporting copy and labels.
- **Fine Separator** (`line`): panel edges, table divisions, and structural rules.

**The Legible Accent Rule.** Use dark ink on orange fills. Do not use orange for small text on white.

## Typography

**Display Font:** self-hosted Plus Jakarta Sans, registered as `Jakarta`, with sans-serif fallback.  
**Body Font:** self-hosted Source Sans 3, registered as `Source`, with sans-serif fallback.

Jakarta supplies compact, confident headings, navigation, buttons, and member names. Source keeps descriptions, metadata, forms, and tables readable. Preserve these local font aliases when using the normative typography tokens.

- **Display:** member welcome headline; grows to (41px) from a wide viewport (1600px), and becomes (30px) at mobile widths.
- **Headline:** page title; becomes (24px) at mobile widths. Review headings share the page-title scale.
- **Title:** section headings; smaller guide and summary headings use (14–15px).
- **Body:** default browser-scale copy, with paragraphs at line height (1.6). Page descriptions use (15px), form controls use (16px), and table copy uses (13px).
- **Label:** desktop actions; mobile buttons use (11px). Navigation uses the separate navigation token. Utilities range from (11–14px).
- **Numeric emphasis:** progress totals use Jakarta (45px), with a tight negative tracking; score cells use tabular numerals.

## Layout

The desktop shell uses a fixed sidebar (238px), a sticky top bar (78px), and a centered main region capped at (1430px). Main padding is (33px 40px 28px). Desktop navigation can collapse to (76px).

The welcome composition pairs an open message area with a tonal progress area. Member work lists sit beside guidance (290px); assessment forms sit beside a sticky answer summary (285px, top offset 102px). Typical column gaps are (26–27px). Admin summaries are horizontal factual groups above a full-width report, rather than interchangeable metric cards.

Responsive behavior follows the implemented viewport thresholds:

- At (1190px), the sidebar narrows to (212px), content gutters reduce, and secondary columns tighten.
- At (1000px), navigation becomes an icon rail (76px).
- At (800px), work and assessment columns stack; the assessment summary becomes static and compact.
- At (600px), navigation becomes a modal drawer (258px), the top bar becomes (68px), and main gutters become (18px). Welcome panels stack, forms use one column, and header search is hidden.
- At (1600px), the welcome composition gains padding and headline size.

Keep long names wrapping within their cells. Data tables scroll within a keyboard-focusable region instead of widening the page. Preserve the real mobile drawer's focus containment, Escape dismissal, background inertness, and focus restoration.

## Elevation & Depth

Depth is primarily tonal: white panels, cool canvas, pale blue progress areas, and fine borders. Use shadows sparingly for the welcome composition, orange action, selected filter, popover, and modal. Ordinary list and table panels remain flat.

### Shadow Vocabulary

- **Welcome ambient:** `0 6px 22px #193b7503`; almost imperceptible lift under the welcome composition.
- **Orange action:** `0 4px 10px #ce6a1410`; restrained action emphasis.
- **Selected filter:** `0 2px 5px #011b5408`; small lift within the filter rail.
- **Popover:** `0 12px 35px #011b541a`; account and evaluation information above the shell.
- **Modal:** `0 20px 80px #001c5440`; destructive confirmation over a dimmed backdrop.

## Shapes

Use gently rounded rectangles: chips are compact, controls are softly curved, panels are broader, and review/dialog surfaces have the largest recurring corners. Member avatars are rounded squares rather than photographs. Progress segments are short rectangular marks with softly rounded ends (3px); step numbers and success seals are circular.

Thin (1px) borders define most containers and controls. Selected rating choices increase to a (2px) blue border while compensating padding to keep their geometry stable.

## Components

### Buttons

Confident and compact. Standard actions have a minimum height (44px); table actions use the implemented smaller (36px) variant. Navy is the general primary fill. Orange marks the next member action. Secondary actions are white with a thin border; ghost actions are transparent. Destructive confirmation uses red.

Hover lifts standard buttons (1px) and changes their fill over (150ms). Global keyboard focus is a (3px) warm outline with an offset (4px). Disabled actions reduce opacity to (0.45) and block activation. Reduced-motion preferences remove transitions and animation.

### Chips

Quiet, informational labels with compact corners. Neutral, green, and orange variants use pale backgrounds and dark text. They communicate role, progress, or status; do not imply an action unless the control actually performs one.

### Cards / Containers

White, flat panels use fine separators and clipped rounded corners. List rows use modest tonal hover feedback and generous vertical spacing. Forms, guidance, and answer summaries share this panel language while retaining their own observed padding.

### Inputs / Fields

Full-width fields have visible labels, a thin cool border, and a minimum height (46px). Search fields are smaller and integrate an inline search icon. Keep visible keyboard focus, associated error text, and the red invalid border. Error summaries receive focus; form failures remain visible beside the relevant action.

### Toast Notifications

Successful account creation, editing, deletion, and password changes use a white notification with a fine green border, green outline icon, title, and wrapping body text. The close button is always visible. Place the stack at the top right on desktop (24px inset) and top center on mobile (16px side insets, 14px top inset), respecting safe areas.

Show at most three notifications and queue the remainder. Success lasts five visible seconds; hover, keyboard focus, and hidden browser tabs pause expiry. Reduced motion disables transitions. Status announcements never move focus automatically; closing a focused toast restores focus to the next visible toast or the main content. Error support stays until dismissed; ordinary form errors are not converted to toasts. Assessment submission retains its dedicated confirmation.

Authentication is the user-approved exception: all login/logout feedback uses toast, including login field validation and rate limiting. Invalid fields retain their state without duplicate inline messages. Retrying replaces the prior login error. Closing a focused toast on the login screen returns focus to NIM. Preserve the original login card and background.

### Navigation

Jakarta labels and outline icons sit on navy. Default text is pale blue; hover uses a lighter navy surface; the active item uses a distinct blue fill, white text, and a warm icon. Mark the current page with `aria-current`. The account's real role controls available links. The remaining-count badge and information indicator reflect actual evaluation state.

Workspace links remain in a nonshrinking menu with visible overflow; there is no internal menu scrollbar. Keep the sidebar free of the former guidance card and bottom account block. Account identity and actions belong in the topbar.

Desktop collapse reveals the navy surface through a (300ms) clip transition and carries the content, logo, and icons between positions with transform animations. Labels fade out promptly and reappear after the rail starts opening. Rapid reversal cancels previous movement, window resizing clears temporary animation, and reduced motion changes state immediately. Mobile retains the slide-in drawer and keyboard focus handling.

### Roster Progress

The member dashboard links each progress segment to a real target and aligns its initials underneath. The implemented track shows up to (12) eligible members, with a caption when more exist; it is not a fixed eight-person decoration. Completed segments are blue, pending segments are pale blue, and a numeric total remains readable independently of color.

### Score Choices and Review

Five explicit radio choices pair a large number with meaningful text. No score is selected initially. Hover has a subtle lift; selection uses a pale blue fill, dark blue text, and thicker border; keyboard focus outlines the visible choice. Show completion beside the form and enable review only when every criterion is answered.

Review presents the real target and every selected answer before the existing submission action. Loading, failure, and success states must reflect the actual request. Keep the one-submission warning visible.

### Results

Tables use a pale header, fine horizontal rules, name/placement stacks, compact role chips, and tabular score badges. High scores use pale green; missing scores use a neutral dash treatment. Keep rater counts and the explanation of unweighted averages alongside the results. Filters, sorting, and CSV export operate on the visible real dataset.

## Do's and Don'ts

### Do:

- **Do** lead member screens toward the next eligible evaluation.
- **Do** preserve the navy shell, cool canvas, white panels, and restrained orange action.
- **Do** use the self-hosted Jakarta and Source families in their established roles.
- **Do** keep names, counts, criteria, progress, and role navigation tied to real application data.
- **Do** preserve visible focus, labeled controls, responsive navigation, and reduced-motion support.
- **Do** distinguish pending, selected, completed, disabled, empty, error, loading, and success states.

### Don't:

- **Don't** use orange small text on white or white text on orange actions.
- **Don't** copy the prototype's demo role switch, fabricated roster, or decorative notification state into production.
- **Don't** replace the member task composition with a row of interchangeable metric cards.
- **Don't** default scores, skip review, or imply a submission succeeded before the server confirms it.
- **Don't** force wide tables or long member names to overflow the page.

