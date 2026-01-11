const fs = require('fs');
const path = require('path');
const glob = require('glob');
const ts = require('typescript');

const colors = {
    success: ['\x1b[92m', '\x1b[0m'],
    info: ['\x1b[96m', '\x1b[0m']
};

function l(mess, colorKey = 'success', data = null) {
    const color = colors[colorKey] || colors.success;
    const prefix = colorKey === 'success' ? '✓ ' : '';
    console.log(`${color[0]}${prefix}${mess}${color[1]}`);

    if (data) {
        data.forEach(item => {
            console.log(`${colors.info[0]} - ${item}${colors.info[1]}`);
        });
    }
}

const COMPONENTS_GLOB = path.join(__dirname, '../../../../../../../modules/**/src/resources/js/components/**/*.tsx');
const OUTPUT_FILE = path.join(__dirname, '../types/virtual-module-types.d.ts');
const OUTPUT_FILE_PATH = path.join(__dirname, '../virtualModule.ts');
const ALIAS = 'Props';

const files = glob.sync(COMPONENTS_GLOB);

let declarations = '';

const importsMap = new Map();
const modulePathList = []
const modulePathAliases = []
let aliasCounter = 1;

files.forEach(file => {
    const source = fs.readFileSync(file, 'utf-8');

    // Проверяем JSDoc в самом верху файла
    const hasTopExportTag = checkTopExportTag(source);
    if (!hasTopExportTag) {
        return; // нет @export-component → пропускаем файл
    }

    const sourceFile = ts.createSourceFile(
        file,
        source,
        ts.ScriptTarget.Latest,
        true,
        ts.ScriptKind.TSX
    );

    let propsAlias = null;
    const [modulePathAlias, modulePath] = getModulePath(file);

    // Собираем экспортированные типы Props
    const exportedTypes = new Set();
    sourceFile.statements.forEach(stmt => {
        if (
            (ts.isTypeAliasDeclaration(stmt) || ts.isInterfaceDeclaration(stmt)) &&
            stmt.modifiers?.some(m => m.kind === ts.SyntaxKind.ExportKeyword)
        ) {
            exportedTypes.add(stmt.name.text);
        }
    });

    // Ищем объявление компонента
    sourceFile.statements.forEach(stmt => {

        // CASE A — const Comp: React.FC<Props>
        if (ts.isVariableStatement(stmt)) {
            stmt.declarationList.declarations.forEach(decl => {
                if (
                    decl.type &&
                    ts.isTypeReferenceNode(decl.type) &&
                    decl.type.typeArguments?.length
                ) {
                    const typeName = decl.type.typeArguments[0].getText(sourceFile);

                    if (exportedTypes.has(typeName)) {
                        const alias = `${ALIAS}${aliasCounter++}`;
                        importsMap.set(alias, { modulePathAlias, typeName });
                        propsAlias = alias;
                    }
                }
            });
        }

        // CASE B — function Comp(props: Props)
        if (ts.isFunctionDeclaration(stmt)) {
            if (stmt.parameters.length > 0) {
                const param = stmt.parameters[0];

                if (param.type) {
                    const typeName = param.type.getText(sourceFile);

                    if (exportedTypes.has(typeName)) {
                        const alias = `${ALIAS}${aliasCounter++}`;
                        importsMap.set(alias, { modulePathAlias, typeName });
                        propsAlias = alias;
                    }
                }
            }
        }
    });

    if (!propsAlias) {
        declarations += `    "${modulePathAlias}": React.ComponentType<any>;\n`;
    } else {
        declarations += `    "${modulePathAlias}": React.ComponentType<${propsAlias}>;\n`;
    }

    modulePathList.push(`  "${modulePath}"`)
    modulePathAliases.push(modulePathAlias)
});

// Создаём папку для output
const outputDir = path.dirname(OUTPUT_FILE);
if (!fs.existsSync(outputDir)) {
    fs.mkdirSync(outputDir, { recursive: true });
}

// Импорты
let importLines = '';
importsMap.forEach(({ modulePathAlias, typeName }, alias) => {
    importLines += `import { ${typeName} as ${alias} } from '${modulePathAlias}';\n`;
});

const finalContent =
`/* AUTO-GENERATED */
${importLines}
declare module "virtual:module-types" {
  export const components: {
${declarations}  };
}
`;

fs.writeFileSync(OUTPUT_FILE, finalContent, 'utf-8');

const finalContentPath =
`/* AUTO-GENERATED */
export const allModuleComponents = import.meta.glob([
${modulePathList.join(",\n")}
])`;

fs.writeFileSync(OUTPUT_FILE_PATH, finalContentPath, 'utf-8');

const modulePathAliasesWithProps = modulePathAliases.map(path => {
    const hasProps = Array.from(importsMap.values()).some(
        ({ modulePathAlias }) => modulePathAlias === path
    );
    return `${path} (props: ${hasProps ? 'yes' : "\x1b[90mno\x1b[0m"})`;
});

l(`Generated module components`);
l(`Module list:`, 'info', modulePathAliasesWithProps);

// ---------- Utils ----------

// Ищем @export-component в первом JSDoc-блоке над импортаvи
function checkTopExportTag(source) {
    const match = source.match(/\/\*\*([\s\S]*?)\*\//);

    if (!match) return false;

    const block = match[1];
    return block.includes('@export-component');
}

function getModulePath(file) {
    const parts = file.split(path.sep);
    const idx = parts.indexOf('modules');
    const vendor = parts[idx + 1];
    const moduleName = parts[idx + 2];
    const componentName = path.basename(file, '.tsx');

    return [
        `@${vendor}/${moduleName}/components/${componentName}`,
        `/modules/${vendor}/${moduleName}/src/resources/js/components/${componentName}.tsx`
    ];
}

