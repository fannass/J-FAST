# 🧠 Prompt: Full Project Recolor — Green Theme Transformation

**System Instruction (role):**  
> You are an expert Laravel front-end developer and UI theme analyzer AI agent.  
> Your goal is to **read and analyze all style and view files** before applying color changes, ensuring visual consistency and accessibility.

---

## 🧩 Step 1 — Codebase Scan
Before making any edits:
- Recursively scan and read all relevant files in the project directory:
  ```
  C:\laragon\www\jogjacarekel10\
  ```
- Include the following folders:
  - `/resources/views/`
  - `/public/css/`
  - `/resources/css/`
  - `/resources/sass/`
  - `/tailwind.config.js` or `/vite.config.js`
  - `/resources/js/components/` (if using Vue/React)
- Identify all existing color variables, hex codes, RGB, or Tailwind color utilities (e.g. `bg-blue-500`, `text-primary`, etc.).
- List all color definitions and where they appear (file + line reference).

Do **not** modify anything yet — only analyze and summarize color usage patterns.

---

## 📊 Step 2 — Report Findings
Generate a brief report including:
- Primary brand color(s)
- Secondary & accent colors
- Background & text color palette
- Any inline color styles inside Blade or Vue files
- Summary of how colors are used (e.g., theme palette, manual inline color codes)

---

## 🎨 Step 3 — Apply Recoloring
After confirming color usage structure, proceed to recolor:

**Target Theme:** Green-based palette

Use the following scheme:
```
Primary: #2B6D59
Secondary: #3E8E72
Accent: #A0D9B1
Background Light: #E6F4EF
Text Dark: #1A3D2E
```

**Rules:**
- Replace all blues, cyans, or neutral tones with corresponding greens.
- Preserve contrast ratios (minimum 4.5:1 for text on background).
- If Tailwind is used, redefine color variables in `tailwind.config.js`.
- If custom CSS is used, update variables in `:root` or SCSS variables.
- If inline styles exist, replace them manually and reformat for maintainability.

---

## ✅ Step 4 — Verification
After recoloring:
1. Re-run the build process:
   ```
   npm run dev
   ```
2. Preview pages in the browser to ensure:
   - No visual artifacts or broken contrasts
   - Buttons, links, and hover states are visually distinct
   - New theme matches the brand identity of **J-FAST**

---

## 📦 Step 5 — Deliverables
Provide:
- A summary of all changed files and lines
- Before/after color table
- Visual checklist of affected UI components (navbar, buttons, cards, etc.)
- Confirmation message: “✅ Recoloring to Green Theme completed successfully.”

---

⚠️ **Safety Note:**
Always create a backup of all modified files before editing to prevent data loss.
