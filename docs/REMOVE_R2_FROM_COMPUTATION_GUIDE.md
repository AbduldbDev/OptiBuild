# Manual Update Required: Computation Guide.md

## Action Needed

The file `docs/Computation Guide.md` contains extensive R² explanations that need to be removed manually.

## Sections to Remove

1. **Lines 94-301**: The entire R² explanation section including:
   - "What is R²?"
   - "How R² Was Calculated"  
   - "R²'s Role in Computation"
   - "How R² Affects Results Display"
   - "Confidence Levels Based on R²"
   - "Practical Implications"
   - "Why Not 100% R²?"
   - "Summary: R²'s Role"

## What to Keep

- Keep the "Understanding Risk Caps" section and all subsequent content
- Keep all the step-by-step calculation examples
- Keep all indicator and category weight explanations

## Quick Fix

Open `docs/Computation Guide.md` and delete everything between:
- START: Line ~97 "#### What is R²?"
- END: Line ~301 (before "### 🎯 Important: Understanding Risk Caps")

This will remove approximately 200 lines of R² explanation while keeping all the actual computation steps intact.
