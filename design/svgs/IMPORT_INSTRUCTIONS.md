# How to import the SVG artboards into Figma

1. Open Figma.
2. File -> Import and select any of the SVG files in design/svgs/desktop or design/svgs/mobile.
3. Each SVG is an artboard (frame) sized for Desktop (1440x900) or Mobile (375x812).
4. After import you can ungroup (right-click -> Ungroup) to edit shapes and text.
5. Organize frames into pages (e.g., "Desktop" and "Mobile").
6. Components: import components/header.svg if you want to create a reusable component; select it and use "Create component".

Notes:
- SVG text elements are editable in Figma but fonts may fallback if not installed. Use system fonts or install the specified font (Inter or Roboto).
- Colors and spacing are intentionally high-fidelity; tweak tokens to match your chosen UI kit (Ant / Bootstrap).
