# Theme & accessibility checklist (Wave E3–E4)

Manual verification on a GLPI 11 host after deploying OneClick 1.1.x.

## Accessibility (operator dashboard)

- [ ] Dashboard table has a visible heading / caption describing the list
- [ ] Column headers use `scope="col"` (or equivalent)
- [ ] Each **Create Ticket** control is keyboard-reachable (Tab) and activatable (Enter/Space)
- [ ] Focus outline is visible on the create button (theme default — no plugin CSS removing outline)
- [ ] Button label is clear (`Create Ticket`); includes accessible name referencing the template where practical
- [ ] Empty states (“no group” / “no templates”) are readable text, not colour-only

## Theme inheritance (dual theme)

Check **Assistance → OneClick Dashboard** and **Administration → OneClick Admin** under:

1. Default / light GLPI theme  
2. A dark or alternate branded theme  

Confirm:

- [ ] No hard-coded white/grey card panels on the dashboard
- [ ] Table, buttons, and links follow theme colours
- [ ] Template **Preview** modal uses theme modal chrome (not a hard-coded white box)
- [ ] Simple/Complex toggles and form fields match surrounding GLPI forms

## Sign-off

| Check | Tester | Date | Result |
|-------|--------|------|--------|
| A11y spot-check | | | |
| Dual-theme regression | | | |
