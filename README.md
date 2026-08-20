# Parallax for TYPO3

TYPO3 13 and 14 content element: a nearly full-viewport image that shifts slower than the page while scrolling.

Use a **large, tall photo** (about 2500×2000 px or more). Landscape banners are cropped; portrait or square images work better.

## Install

Composer package: `mindbuilding/parallaxtypo3`

```bash
composer require mindbuilding/parallaxtypo3
```

In the site configuration, add the site set **Parallax** (`mindbuilding/parallaxtypo3`).

Alternatively include the static TypoScript **Parallax**.

## Use

Backend: **New content element → Parallax**. Add one image, optional header and text. Put it in a normal content column, not in a slider.

Requires TYPO3 13.4 LTS or 14.3 LTS.
