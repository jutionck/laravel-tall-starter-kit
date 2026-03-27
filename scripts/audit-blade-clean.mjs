import fs from "node:fs";
import path from "node:path";

const viewsRoot = path.resolve("resources/views");

const checks = [
    { name: "Inline style attribute", regex: /(?<!x-bind:|:)style\s*=/g },
    { name: "Style tag in Blade", regex: /<style|<\/style>/g },
    { name: "Inline onclick handler", regex: /onclick\s*=/g },
    {
        name: "Tailwind forced override utility",
        regex: /!py-|!pl-|!pr-|!mt-|!mb-/g,
    },
];

const ignoredFilePatterns = [
    /\/pdf\.blade\.php$/i,
];

function walk(dir, result = []) {
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const fullPath = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            walk(fullPath, result);
        } else if (entry.isFile() && fullPath.endsWith(".blade.php")) {
            result.push(fullPath);
        }
    }
    return result;
}

function lineNumberAt(content, index) {
    return content.slice(0, index).split("\n").length;
}

const files = walk(viewsRoot);
const findings = [];

for (const filePath of files) {
    const relativePath = path.relative(process.cwd(), filePath);
    if (ignoredFilePatterns.some((pattern) => pattern.test(relativePath))) {
        continue;
    }

    const content = fs.readFileSync(filePath, "utf8");

    for (const check of checks) {
        check.regex.lastIndex = 0;
        let match;
        while ((match = check.regex.exec(content)) !== null) {
            findings.push({
                filePath: relativePath,
                line: lineNumberAt(content, match.index),
                check: check.name,
                snippet: match[0],
            });
        }
    }
}

if (findings.length === 0) {
    console.log("✅ Blade clean audit passed. No violations found.");
    process.exit(0);
}

console.log(`❌ Blade clean audit found ${findings.length} issue(s):`);
for (const item of findings) {
    console.log(
        `- ${item.filePath}:${item.line} [${item.check}] -> ${item.snippet}`,
    );
}
process.exit(1);
