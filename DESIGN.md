# StudiiAI Design Direction

## Identity
StudiiAI is a quiet academic workspace: focused, capable, and reassuring. The design should feel like a modern study desk, not a marketing site or generic AI dashboard.

## Palette
- Base: near-black `#000000` for the canvas.
- Surfaces: `#08080a`, `#0c0c0f`, `#121217` for clear depth without heavy elevation.
- Text: white primary, `#a1a1aa` secondary, `#71717a` muted.
- Accent: emerald `#10b981` only for active or successful states.
- Keep neutral controls dominant; avoid purple, blue, gradients, glow, and decorative color.

## Typography
- System stack: `-apple-system`, `Segoe UI`, `Roboto`, `Helvetica Neue`, Arial.
- H1 uses a compact responsive scale and tight negative tracking.
- Section titles use 24–28px and remain visually secondary to the hero.
- Body and form text stay 14–16px with a 1.5–1.65 line height.
- Labels use 13px, semibold, and natural capitalization.

## Spacing
- Page shell: 1320px desktop, 24px horizontal gutter.
- Section rhythm: 72–96px desktop, 40–48px mobile.
- Card padding: 32px desktop, 20px mobile.
- Component gaps: 8 / 12 / 16 / 24 / 32px scale.
- Prefer whitespace and typography over nested borders and repeated card boxes.

## Shape and Depth
- Small radius for inputs and result surfaces: 6–10px.
- Medium radius for main workspace cards: 16px.
- Pills are reserved for navigation and primary actions.
- Shadows are subtle and limited to the primary elevated surfaces.
- Borders use low-opacity white and should distinguish structure, not compete with content.

## Component Language
- Topbar: compact, sticky, transparent dark, with direct section navigation.
- Hero: restrained introduction with real study-tool value props, not feature-card marketing.
- Workspace: one clear form and one clear output area per tool.
- Buttons: white for primary action, neutral dark for secondary; all states have visible hover/focus feedback.
- Results: flat reading surfaces, strong section labels, consistent spacing, and a visible empty/loading/error state.
- Chat: compact slide-out drawer, readable message bubbles, 44px minimum controls, and no emoji as decoration.

## Responsive Behavior
- Desktop: wide two-column tool layouts with focused form and output panes.
- Tablet: collapse split tool areas before content becomes cramped.
- Mobile: single-column content, reduced padding, full-width actions, and a full-width bottom chat drawer.
- No horizontal page overflow, clipped text, or hover-only interactions.

## Accessibility
- Normal text: minimum 4.5:1 contrast.
- Component boundaries and focus indicators: minimum 3:1 contrast.
- Every control has a visible focus state and accessible name.
- Loading, success, error, and empty states use text, not color alone.
