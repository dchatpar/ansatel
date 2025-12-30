# 🔍 Code Quality & Linting Guide

## Aggressive Linting Strategy

This project enforces **strict code quality standards** with aggressive linting on every build and commit.

---

## 🛠️ Available Commands

### Linting Commands

```bash
# Standard Next.js linting
pnpm lint

# Auto-fix linting issues
pnpm lint:fix

# Strict linting (zero warnings allowed)
pnpm lint:strict

# TypeScript type checking
pnpm type-check

# Format code with Prettier
pnpm format

# Check if code is formatted
pnpm format:check

# Run ALL quality checks (lint + type-check + format)
pnpm quality
```

---

## 🚨 Pre-Commit Hooks

**Husky** automatically runs checks before every commit:

1. **ESLint** - Fixes and checks all staged `.ts` and `.tsx` files
2. **Prettier** - Formats all staged files
3. **TypeScript** - Type checks entire project
4. **Zero Warnings** - Commit fails if any warnings exist

### What Happens on Commit:

```bash
git add .
git commit -m "Add new feature"

# Automatically runs:
# 1. ESLint --fix on staged files
# 2. Prettier --write on staged files
# 3. TypeScript type check
# 4. Blocks commit if errors found
```

---

## ⚙️ ESLint Rules (Aggressive)

### TypeScript Rules

| Rule | Level | Purpose |
|------|-------|---------|
| `no-explicit-any` | ERROR | Prevents `any` type (forces proper typing) |
| `no-unused-vars` | ERROR | No unused variables allowed |
| `explicit-function-return-type` | WARN | Functions must declare return types |
| `no-floating-promises` | ERROR | All promises must be awaited or handled |
| `await-thenable` | ERROR | Only await actual promises |
| `no-misused-promises` | ERROR | Promises used correctly |
| `require-await` | WARN | Async functions must use await |

### Code Quality Rules

| Rule | Level | Purpose |
|------|-------|---------|
| `no-console` | WARN | Prevents console.log (use console.error/warn) |
| `no-debugger` | ERROR | No debugger statements |
| `no-alert` | ERROR | No alert() calls |
| `no-var` | ERROR | Use const/let only |
| `prefer-const` | ERROR | Use const when possible |
| `eqeqeq` | ERROR | Use === instead of == |
| `curly` | ERROR | Always use curly braces |

### Accessibility Rules

| Rule | Level | Purpose |
|------|-------|---------|
| `jsx-a11y/alt-text` | ERROR | All images must have alt text |
| `jsx-a11y/anchor-is-valid` | ERROR | Links must be valid |
| `jsx-a11y/aria-props` | ERROR | ARIA props must be valid |
| `jsx-a11y/role-has-required-aria-props` | ERROR | Roles must have required ARIA |

### Tailwind Rules

| Rule | Level | Purpose |
|------|-------|---------|
| `tailwindcss/classnames-order` | WARN | Classes in consistent order |
| `tailwindcss/no-contradicting-classname` | ERROR | No conflicting classes |

---

## 📝 Prettier Configuration

### Auto-Formatting Rules

```json
{
  "semi": false,              // No semicolons
  "singleQuote": true,        // Single quotes
  "tabWidth": 2,              // 2 spaces
  "trailingComma": "es5",     // Trailing commas
  "printWidth": 100,          // Max line width
  "arrowParens": "always",    // Always use parens
  "plugins": ["prettier-plugin-tailwindcss"]  // Auto-sort Tailwind classes
}
```

### What Gets Formatted:

- `.ts` and `.tsx` files
- `.json` files
- `.md` files
- Tailwind classes automatically sorted

---

## 🎯 Quality Checklist

Before committing code, ensure:

### TypeScript
- [ ] No `any` types used
- [ ] All functions have return types
- [ ] No unused variables
- [ ] All promises are awaited
- [ ] No type assertions without reason

### Code Quality
- [ ] No `console.log()` (use `console.error()` or remove)
- [ ] No `debugger` statements
- [ ] No `alert()` calls
- [ ] Use `const` instead of `let` when possible
- [ ] Use `===` instead of `==`
- [ ] All if/for/while have curly braces

### Accessibility
- [ ] All images have `alt` text
- [ ] All links are valid
- [ ] ARIA attributes are correct
- [ ] Keyboard navigation works
- [ ] Color contrast is sufficient

### Styling
- [ ] Use CVA variants (not hardcoded colors)
- [ ] Tailwind classes in correct order
- [ ] No contradicting Tailwind classes
- [ ] Responsive design implemented

---

## 🔧 Fixing Common Issues

### Issue: "no-explicit-any" Error

```typescript
// ❌ BAD
function getData(params: any) {
  return params
}

// ✅ GOOD
function getData(params: { id: string; name: string }) {
  return params
}
```

### Issue: "no-unused-vars" Error

```typescript
// ❌ BAD
import { useState } from 'react'
const [count, setCount] = useState(0)
// count is never used

// ✅ GOOD - Remove unused variable
const [, setCount] = useState(0)

// ✅ GOOD - Or prefix with underscore
const [_count, setCount] = useState(0)
```

### Issue: "no-floating-promises" Error

```typescript
// ❌ BAD
async function fetchData() {
  fetch('/api/data') // Promise not awaited
}

// ✅ GOOD
async function fetchData() {
  await fetch('/api/data')
}

// ✅ GOOD - Or handle with .then()
function fetchData() {
  fetch('/api/data').then(handleData).catch(handleError)
}
```

### Issue: "jsx-a11y/alt-text" Error

```typescript
// ❌ BAD
<img src="/logo.png" />

// ✅ GOOD
<img src="/logo.png" alt="Ansatel Communications Logo" />

// ✅ GOOD - Using Next.js Image
<Image src="/logo.png" alt="Ansatel Communications Logo" width={200} height={100} />
```

### Issue: "no-console" Warning

```typescript
// ❌ BAD
console.log('Debug info')

// ✅ GOOD - Remove in production
// (or use console.error for errors)
console.error('Error occurred:', error)

// ✅ GOOD - Use proper logging in production
import { logger } from '@/lib/logger'
logger.info('Debug info')
```

---

## 🚀 CI/CD Integration

### GitHub Actions (Future)

```yaml
name: Quality Check
on: [push, pull_request]
jobs:
  quality:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - uses: actions/setup-node@v3
      - run: pnpm install
      - run: pnpm quality  # Runs lint + type-check + format
      - run: pnpm build    # Ensures build succeeds
```

---

## 📊 Quality Metrics

### Target Standards

| Metric | Target | Current |
|--------|--------|---------|
| ESLint Errors | 0 | 0 ✅ |
| ESLint Warnings | 0 | 0 ✅ |
| TypeScript Errors | 0 | 0 ✅ |
| Prettier Issues | 0 | 0 ✅ |
| Accessibility Violations | 0 | TBD |
| Lighthouse Performance | 90+ | TBD |
| Lighthouse Accessibility | 95+ | TBD |

---

## 🎓 Best Practices

### 1. Run Quality Check Before Push

```bash
# Before pushing to remote
pnpm quality

# If all checks pass, then push
git push
```

### 2. Fix Issues Immediately

Don't accumulate linting errors. Fix them as you code.

### 3. Use IDE Integration

**VS Code Extensions:**
- ESLint
- Prettier
- Tailwind CSS IntelliSense
- Error Lens

**Settings:**
```json
{
  "editor.formatOnSave": true,
  "editor.codeActionsOnSave": {
    "source.fixAll.eslint": true
  },
  "eslint.validate": ["typescript", "typescriptreact"]
}
```

### 4. Understand the Rules

Don't just disable rules. Understand why they exist and write better code.

---

## 🔒 Enforced Standards

### What You CANNOT Do:

❌ Use `any` type  
❌ Leave unused variables  
❌ Use `console.log()`  
❌ Use `var`  
❌ Use `==` instead of `===`  
❌ Forget `alt` text on images  
❌ Use hardcoded colors (use CVA variants)  
❌ Commit with linting errors  
❌ Commit with TypeScript errors  
❌ Commit with formatting issues  

### What You MUST Do:

✅ Use proper TypeScript types  
✅ Handle all promises  
✅ Add accessibility attributes  
✅ Use CVA variants for styling  
✅ Format code with Prettier  
✅ Pass all linting checks  
✅ Pass type checking  
✅ Write clean, maintainable code  

---

## 📞 Getting Help

### If Linting Fails:

1. Read the error message carefully
2. Check this guide for common fixes
3. Run `pnpm lint:fix` to auto-fix
4. Run `pnpm format` to format code
5. If still stuck, check ESLint docs

### Disabling Rules (Last Resort)

Only disable rules if absolutely necessary:

```typescript
// Disable for one line
// eslint-disable-next-line @typescript-eslint/no-explicit-any
const data: any = legacyFunction()

// Disable for entire file (avoid!)
/* eslint-disable @typescript-eslint/no-explicit-any */
```

**Note:** Disabled rules will be reviewed in code review.

---

## ✨ Benefits of Aggressive Linting

1. **Catch Bugs Early** - Many bugs caught before runtime
2. **Consistent Code** - All code follows same standards
3. **Better Accessibility** - WCAG compliance enforced
4. **Type Safety** - TypeScript errors caught immediately
5. **Maintainability** - Clean code is easier to maintain
6. **Team Collaboration** - Everyone follows same rules
7. **Production Quality** - Code is production-ready

---

**Remember:** Aggressive linting is your friend, not your enemy. It helps you write better code! 🚀

---

**Last Updated:** December 28, 2025  
**Status:** Aggressive Linting Enabled  
**Zero Tolerance:** No errors, no warnings allowed
