# Design System Specification (`design.md`)

> Generated directly from measured visual/DOM evidence (`antislop-pixel`). Unmeasured values are omitted rather than guessed.

## 1. Source & Canvas
- **Mode:** Link capture
- **Source:** `https://velascarves.com/`
- **Viewport:** 1520x848 CSS px @ dsf 1.25 (full 1520x6437 CSS px)

## 2. CSS Tokens (`:root`)
Ready-to-use custom properties derived strictly from the measured evidence below (unmeasured categories are omitted):

```css
:root {
  --color-bg: #fcfbf9;
  --color-surface-1: rgba(0, 0, 0, 0.9);
  --color-surface-2: rgba(255, 255, 255, 0);
  --color-surface-3: #01603a;
  --color-surface-4: #000000;
  --color-surface-5: rgba(0, 0, 0, 0.4);
  --color-text: #212121;
  --color-text-2: #ffffff;
  --color-text-3: #000000;
  --color-text-4: #018b53;
  --color-border: #d1cdc4;
  --color-border-2: #000000;
  --color-border-3: #01603a;
  --color-accent: #018b53;
  --font-body: manropelight, sans-serif;
  --font-display: clash_displaymedium, serif;
  --text-h2: 40px;
  --text-h3: 14px;
  --text-body: 16px;
  --radius-base: 2px;
  --space-gap-1: 8px;
  --space-gap-2: 10px;
  --space-gap-3: 12px;
  --space-gap-4: 15px;
  --space-gap-5: 32px;
  --shadow-1: rgba(0, 0, 0, 0.04) 0px 2px 6px 0px, rgba(0, 0, 0, 0.02) 0px 2px 2px 0px;
  --shadow-2: rgba(0, 0, 0, 0.1) 0px 5px 10px 0px;
  --shadow-3: rgba(0, 0, 0, 0.06) 0px 2px 8px 0px, rgba(0, 0, 0, 0.02) 0px 3px 12px 0px;
}
```

## 3. Color Palette (Measured)
| Token / Hex | Role / Occurrence | Value |
|---|---|---|
| Surface / Fill | observed (37) | `#fcfbf9` |
| Surface / Fill | observed (12) | `rgba(0, 0, 0, 0.9)` |
| Surface / Fill | observed (8) | `rgba(255, 255, 255, 0)` |
| Surface / Fill | observed (6) | `#01603a` |
| Surface / Fill | observed (6) | `#000000` |
| Surface / Fill | observed (3) | `rgba(0, 0, 0, 0.4)` |
| Surface / Fill | observed (3) | `#ffffff` |
| Surface / Fill | observed (1) | `#f8d7da` |
| Surface / Fill | observed (1) | `rgba(1, 139, 83, 0.05)` |
| Surface / Fill | observed (1) | `#afbcc8` |
| Surface / Fill | observed (1) | `#d1cdc4` |
| Ink / Text | observed (231) | `#ffffff` |
| Ink / Text | observed (123) | `#212121` |
| Ink / Text | observed (16) | `#000000` |
| Ink / Text | observed (3) | `#018b53` |
| Ink / Text | observed (2) | `#282c2e` |
| Ink / Text | observed (1) | `#d02e2e` |
| Ink / Text | observed (1) | `#721c24` |
| Border | observed (8) | `#d1cdc4` |
| Border | observed (5) | `#000000` |
| Border | observed (4) | `#ffffff` |
| Border | observed (2) | `#01603a` |
| Border | observed (2) | `#018b53` |
| Border | observed (1) | `#f5c6cb` |

## 4. Typography
**Loaded / Detected Fonts:** `minimal-fa (normal normal)`, `clash_displaymedium (400 normal)`, `clash_displayregular (400 normal)`, `manropemedium (400 normal)`, `manroperegular (400 normal)`, `manropelight (400 normal)`

| Element | Font Size | Weight | Line Height | Letter Spacing | Count |
|---|---|---|---|---|---|
| `<span>` | `12px` | `400` | `normal` | `normal` | 185 |
| `<span>` | `16px` | `400` | `normal` | `normal` | 53 |
| `<span>` | `14px` | `400` | `16.8px` | `normal` | 35 |
| `<span>` | `16px` | `400` | `16px` | `normal` | 18 |
| `<a>` | `12px` | `400` | `normal` | `normal` | 18 |
| `<span>` | `16px` | `400` | `22.14px` | `2.5px` | 9 |
| `<h2>` | `40px` | `400` | `48px` | `normal` | 7 |
| `<span>` | `12px` | `400` | `16.5px` | `1.5px` | 6 |
| `<p>` | `12px` | `400` | `16.5px` | `1px` | 4 |
| `<p>` | `16px` | `400` | `normal` | `1px` | 4 |
| `<p>` | `16px` | `400` | `24px` | `1px` | 4 |
| `<span>` | `16px` | `400` | `19.2px` | `normal` | 3 |
| `<span>` | `14px` | `400` | `18.2px` | `normal` | 3 |
| `<h4>` | `26px` | `400` | `31.2px` | `normal` | 3 |

## 5. Layout, Radii, Elevation & Rhythm
- **Border Radii:** `0px` (edge-to-edge photography & product frames), `2px` (sharp buttons, badges & inputs)
- **Flex/Grid Gaps:** `15px` (2x), `12px` (2x), `10px` (1x), `8px` (1x), `32px` (1x)
- **Box Shadows:**
  - (2x) `rgba(0, 0, 0, 0.04) 0px 2px 6px 0px, rgba(0, 0, 0, 0.02) 0px 2px 2px 0px`
  - (1x) `rgba(0, 0, 0, 0.1) 0px 5px 10px 0px`
  - (1x) `rgba(0, 0, 0, 0.06) 0px 2px 8px 0px, rgba(0, 0, 0, 0.02) 0px 3px 12px 0px`
  - (1x) `rgba(0, 0, 0, 0.2) 0px 0px 10px 0px`

## 6. Observed VELA Structural Patterns (from `before.png`)
- **Top Announcement Bar:** Full-width Forest Emerald (`#01603A`) bar with centered uppercase white `Manrope` (`11px`, wide tracking).
- **Single-Row Header (`#FCFBF9`):** Brand logo on the left, horizontal uppercase `Manrope` (`12px`, `0.12em`) nav links centered, thin-stroke utility icons (Account, Search, Wishlist, Bag) on the right.
- **Full-Bleed Campaign Hero:** Edge-to-edge wide hijab photography with crisp editorial overlay and sharp `#000000` `SHOP NOW` button.
- **Dual 50/50 Split Showcase:** Two side-by-side large square/portrait campaign cards (`0px` corners) with a bottom-right `#000000` `SHOP NOW` badge.
- **Slate-Frame Editorial Split (`#AFBCC8`):** 50/50 split with cool slate `#AFBCC8` left panel framing a centered white card (photo + uppercase `Clash Display` title + black `SHOP NOW` CTA), paired with a full-bleed fabric close-up on the right.
- **Editorial Story Split:** Left `#FCFBF9` column with small uppercase eyebrow, bold `Clash Display` `40px` uppercase heading, light `Manrope` copy, and underlined `#01603A` CTA link beside a full-bleed right portrait.
- **Forest Emerald Footer (`#01603A`):** Rich emerald background with crisp white typography, 4-column asymmetric layout (Mission + Socials, Shop, Account/Resources, Search/Action with thin bottom-bordered input and solid `#FFFFFF` CTA button), and bottom copyright hairline.

## 7. Verified WCAG AA Contrast & Dial
- `#212121` on `#FCFBF9`: `15.57:1` (PASS)
- `#595754` on `#FCFBF9`: `6.96:1` (PASS)
- `#FFFFFF` on `#01603A`: `7.68:1` (PASS)
- `#01603A` on `#FCFBF9`: `7.42:1` (PASS; preferred over `#018B53` `4.21:1` for normal text!)
- `#FFFFFF` on `#000000`: `21.00:1` (PASS)
- `#8A857C` input border on `#FCFBF9`: `3.55:1` (PASS >= 3:1)
- **Dial:** `ENERGY 2 / RHYTHM 3 / MOTION 2` (varied editorial split compositions, crisp high-contrast fashion voice, smooth hover/scroll-reveal & wishlist heart motion, zero wave animations).
