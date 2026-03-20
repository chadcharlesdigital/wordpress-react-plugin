import { execSync } from "child_process";
import { createRequire } from "module";
import { rmSync, existsSync } from "fs";
import { resolve, dirname, basename } from "path";
import { fileURLToPath } from "url";

const __dirname = dirname(fileURLToPath(import.meta.url));
const root = resolve(__dirname, "..");
const require = createRequire(import.meta.url);

// Read config from root package.json
const pkg = require("../package.json");
const devFiles = pkg.devFiles ?? [];
const outputPath = resolve(root, pkg.config?.outputPath ?? ".");

const pluginSlug = basename(root);          // "wp-map"
const zipName = `${pluginSlug}.zip`;
const zipDest = resolve(outputPath, zipName);

// 1. Build frontend
console.log("→ Installing frontend dependencies...");
execSync("npm install", { cwd: resolve(root, "frontend"), stdio: "inherit" });

console.log("→ Building frontend...");
execSync("npm run build", { cwd: resolve(root, "frontend"), stdio: "inherit" });

// 2. Clean up build artifacts before zipping
console.log("→ Cleaning up build artifacts...");
const toRemove = ["frontend/node_modules", "frontend/src"];
for (const f of toRemove) {
  const target = resolve(root, f);
  if (existsSync(target)) {
    rmSync(target, { recursive: true, force: true });
    console.log(`  removed ${f}`);
  }
}

// 3. Zip, excluding dev files
// Each entry gets two exclude patterns: exact path and wildcard for directory contents
console.log("→ Creating zip...");
const excludes = devFiles
  .flatMap(f => [`--exclude='${pluginSlug}/${f}'`, `--exclude='${pluginSlug}/${f}/*'`])
  .join(" ");

execSync(
  `zip -r "${zipDest}" "${pluginSlug}" ${excludes}`,
  { cwd: resolve(root, ".."), stdio: "inherit" }
);

console.log(`✓ ${zipName} ready at ${zipDest}`);
