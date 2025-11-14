Format PHP files

This folder contains a safe PowerShell script to format PHP files in-place.

What it does:
- Finds all .php files under the target root (default is project root)
- Runs `php -l` syntax check and skips files with syntax errors
- Replaces short open tags `<?` (not `<?=` or `<?php`) with `<?php `
- Removes trailing whitespace on each line
- Removes closing `?>` at EOF for pure-PHP files (heuristic)
- Ensures a single newline at EOF
- Writes a report to `tools/format-report.txt`

Usage (PowerShell):

powershell -ExecutionPolicy Bypass -File tools\format-php.ps1 -Root "c:\xampp\htdocs\test"

Notes and precautions:
- Back up your project or use git before running.
- The script is conservative: it skips files that fail `php -l`.
- The closing-tag removal is heuristic and only triggers when `?>` appears only at the end.
- Large projects (e.g., WordPress core) may contain many files; consider limiting the Root or excluding folders like `blog/wp-includes` if you only want to format your app code.

If you'd like, I can run the script now and fix any files that fail linting (up to 3 quick iterations).