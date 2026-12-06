import {
    HOME_PATH,
    resolvePath,
    getNodeAtPath,
    getParentAndName,
    getVirtualPathForUrl,
    cloneNode,
    matchesGlob,
} from './filesystem.js';

// Peta navigasi halaman website: alias -> URL
export const PAGE_NAVIGATION = {
    'tentang': '/tentang',
    'organisasi': '/organisasi',
    'divisi': '/divisi',
    'kegiatan': '/kegiatan',
    'berita': '/berita',
    'galeri': '/galeri',
    'proyek': '/proyek',
    'kontak': '/kontak',
    'daftar': '/register',
    'register': '/register',
    'pendaftaran': '/register',
    'beranda': '/',
    'home': '/',
    // Shortcut langsung ke halaman divisi
    'programming': '/divisi/programming',
    'networking': '/divisi/networking',
    'dkv': '/divisi/dkv',
    'opensource': '/divisi/open-source',
    'open-source': '/divisi/open-source',
    'divisi/programming': '/divisi/programming',
    'divisi/networking': '/divisi/networking',
    'divisi/dkv': '/divisi/dkv',
    'divisi/opensource': '/divisi/open-source',
    'divisi/open-source': '/divisi/open-source',
};

const BUILTIN_COMMANDS = new Set(['cd', 'pwd', 'echo', 'export', 'alias', 'type', 'history', 'clear']);

const MAN_PAGES = {
    cd: 'cd [dir|-|~|halaman] — Berpindah direktori kerja atau membuka halaman website COS.',
    pwd: 'pwd [-L|-P] — Menampilkan direktori kerja (Working Directory) saat ini.',
    ls: 'ls [-a|-l|-la|-lh|-1] [path] — Menampilkan daftar isi direktori.',
    cat: 'cat [-n] <file...> — Menampilkan isi file.',
    head: 'head [-n N] <file> — Menampilkan N baris pertama file (default 10).',
    tail: 'tail [-n N] <file> — Menampilkan N baris terakhir file (default 10).',
    grep: 'grep [-i|-n|-v|-c] <pola> [file] — Mencari teks dalam file atau input pipe.',
    find: 'find [path] [-name pola] [-type f|d] — Mencari file atau direktori secara rekursif.',
    wc: 'wc [-l|-w|-c] [file] — Menghitung jumlah baris, kata, dan byte.',
    mkdir: 'mkdir [-p] <dir...> — Membuat direktori baru.',
    touch: 'touch <file...> — Membuat file kosong baru.',
    rm: 'rm [-r|-rf|-f] <target...> — Menghapus file atau direktori.',
    rmdir: 'rmdir <dir...> — Menghapus direktori kosong.',
    cp: 'cp [-r] <sumber> <tujuan> — Menyalin file atau direktori.',
    mv: 'mv <sumber> <tujuan> — Memindahkan atau mengganti nama file/direktori.',
    stat: 'stat <path> — Menampilkan informasi detail file atau direktori.',
    chmod: 'chmod <mode> <path> — Mengubah izin akses file/direktori.',
    open: 'open <halaman> — Membuka halaman website COS (mis. open programming, open berita).',
    cos: 'cos <about|divisi|kegiatan|kontak|motto|versi> — Informasi resmi UKM-IT COS.',
};

// ─── Tokenisasi & Parser Shell ──────────────────────────────────────────────

function expandVars(str, engine) {
    if (!str) return str;
    return str.replace(/\$([A-Za-z_][A-Za-z0-9_]*)/g, (_, name) => {
        if (name in (engine.env || {})) return engine.env[name];
        return '';
    });
}

function tokenizeCommand(segment, engine) {
    const tokens = [];
    let current = '';
    let inSingle = false;
    let inDouble = false;

    for (let i = 0; i < segment.length; i++) {
        const ch = segment[i];

        if (ch === '\\' && !inSingle && i + 1 < segment.length) {
            current += segment[++i];
            continue;
        }
        if (ch === "'" && !inDouble) {
            inSingle = !inSingle;
            continue;
        }
        if (ch === '"' && !inSingle) {
            inDouble = !inDouble;
            continue;
        }
        if (!inSingle && !inDouble && /\s/.test(ch)) {
            if (current.length > 0) {
                tokens.push(inSingle ? current : expandVars(current, engine));
                current = '';
            }
            continue;
        }
        current += ch;
    }

    if (current.length > 0) {
        tokens.push(inSingle ? current : expandVars(current, engine));
    }

    return tokens;
}

function splitUnquoted(input, delimiters) {
    const parts = [];
    let current = '';
    let inSingle = false;
    let inDouble = false;

    for (let i = 0; i < input.length; i++) {
        const ch = input[i];
        if (ch === '\\' && !inSingle && i + 1 < input.length) {
            current += ch + input[++i];
            continue;
        }
        if (ch === "'" && !inDouble) {
            inSingle = !inSingle;
            current += ch;
            continue;
        }
        if (ch === '"' && !inSingle) {
            inDouble = !inDouble;
            current += ch;
            continue;
        }

        if (!inSingle && !inDouble) {
            const matchedDelim = delimiters.find(d => input.startsWith(d, i));
            if (matchedDelim) {
                parts.push({ segment: current.trim(), delim: matchedDelim });
                current = '';
                i += matchedDelim.length - 1;
                continue;
            }
        }
        current += ch;
    }

    parts.push({ segment: current.trim(), delim: null });
    return parts;
}

function formatSize(bytes, human = false) {
    if (!human) return String(bytes);
    if (bytes < 1024) return `${bytes}B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)}K`;
    return `${(bytes / (1024 * 1024)).toFixed(1)}M`;
}

// ─── Eksekutor Utama (mendukung ; , && , | , > , >>) ────────────────────────

export async function executeCommand(commandStr, _currentPath, engine) {
    const trimmed = (commandStr || '').trim();
    if (!trimmed) return { type: 'empty' };

    const chains = splitUnquoted(trimmed, ['&&', ';']);
    let lastResult = { type: 'empty' };
    const collectedOutputs = [];

    for (let idx = 0; idx < chains.length; idx++) {
        const { segment, delim } = chains[idx];
        if (!segment) continue;

        const result = await executePipeline(segment, engine);
        lastResult = result;

        if (result.type === 'redirect' || result.type === 'clear') {
            return result;
        }

        if (result.type === 'error') {
            collectedOutputs.push(result);
            if (delim === '&&') {
                // Hentikan chain && jika gagal
                break;
            }
            continue;
        }

        if (result.type !== 'empty') {
            collectedOutputs.push(result);
        }
    }

    if (collectedOutputs.length === 0) return { type: 'empty' };
    if (collectedOutputs.length === 1) return collectedOutputs[0];

    // Gabungkan beberapa output jika ada command chaining
    const allText = collectedOutputs
        .map(r => {
            if (r.type === 'ls') return r.items.map(i => i.text).join(r.showDetails ? '\n' : '  ');
            return r.content || '';
        })
        .filter(Boolean)
        .join('\n');

    return { type: lastResult.type === 'error' ? 'error' : 'text', content: allText };
}

async function executePipeline(segment, engine) {
    // Cek output redirection > atau >>
    let redirectMode = null;
    let redirectTarget = null;
    let cmdPart = segment;

    const redirParts = splitUnquoted(segment, ['>>', '>']);
    if (redirParts.length > 1) {
        cmdPart = redirParts[0].segment;
        redirectMode = redirParts[0].delim;
        const targetTokens = tokenizeCommand(redirParts[1].segment, engine);
        redirectTarget = targetTokens[0] || null;
        if (!redirectTarget) {
            return { type: 'error', content: 'bash: syntax error near unexpected token `newline\'' };
        }
    }

    const pipeParts = splitUnquoted(cmdPart, ['|']).map(p => p.segment).filter(Boolean);
    if (pipeParts.length === 0) return { type: 'empty' };

    let stdinText = null;
    let result = { type: 'empty' };

    for (let i = 0; i < pipeParts.length; i++) {
        const args = tokenizeCommand(pipeParts[i], engine);
        if (args.length === 0) continue;

        // Alias expansion pada kata pertama
        if (engine.aliases && engine.aliases[args[0]]) {
            const expanded = tokenizeCommand(engine.aliases[args[0]], engine);
            args.splice(0, 1, ...expanded);
        }

        result = await executeSingleCommand(args, engine.currentPath, engine, stdinText);
        if (result.type === 'error' || result.type === 'redirect' || result.type === 'clear') {
            return result;
        }

        if (i < pipeParts.length - 1) {
            if (result.type === 'ls') {
                stdinText = result.items.map(item => item.text).join('\n');
            } else if (result.type === 'text' || result.type === 'info') {
                stdinText = result.content || '';
            } else if (result.type === 'html') {
                stdinText = result.content.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
            } else {
                stdinText = '';
            }
        }
    }

    // Jika ada redirection > atau >>, tulis output ke file virtual
    if (redirectMode && redirectTarget) {
        const outText = result.type === 'ls'
            ? result.items.map(i => i.text).join('\n')
            : (result.content || '');
        const resolvedDest = resolvePath(engine.currentPath, redirectTarget);
        const { parent, name } = getParentAndName(resolvedDest);

        if (!parent || parent.type !== 'dir') {
            return { type: 'error', content: `bash: ${redirectTarget}: Tidak ada file atau direktori` };
        }
        const existing = parent.children[name];
        if (existing && existing.type === 'dir') {
            return { type: 'error', content: `bash: ${redirectTarget}: Adalah direktori` };
        }

        if (redirectMode === '>>' && existing) {
            existing.content = existing.content ? `${existing.content}\n${outText}` : outText;
        } else {
            parent.children[name] = { type: 'file', perms: '-rw-r--r--', content: outText };
        }
        return { type: 'empty' };
    }

    return result;
}

// ─── Eksekutor Perintah Tunggal ─────────────────────────────────────────────

async function executeSingleCommand(args, currentPath, engine, stdinText = null) {
    const cmd = args[0].toLowerCase();

    switch (cmd) {

        // ─── NAVIGASI ───────────────────────────────────────────────────
        case 'cd': {
            const targetCd = args[1] || '~';

            if (targetCd === '-') {
                const prev = engine.previousPath || HOME_PATH;
                engine.setPath(prev);
                return { type: 'text', content: prev };
            }

            if (targetCd === '~') {
                engine.setPath(HOME_PATH);
                return { type: 'empty' };
            }

            const currentUrl = (window.location.pathname || '/').replace(/\/+$/, '') || '/';
            const normalizedTarget = targetCd.replace(/\/+$/, '').toLowerCase();
            const pageUrl = PAGE_NAVIGATION[normalizedTarget];

            if (pageUrl) {
                const destPath = getVirtualPathForUrl(pageUrl);
                engine.setPath(destPath);
                localStorage.setItem('cos_terminal_last_url', pageUrl);

                // Jika sudah berada di halaman tujuan, cukup ubah direktori tanpa reload paksa
                if (currentUrl === pageUrl) {
                    return { type: 'empty' };
                }

                return {
                    type: 'redirect',
                    url: pageUrl,
                    message: `→ Berpindah ke halaman ${targetCd} (${destPath})...`
                };
            }

            const resolvedCd = resolvePath(currentPath, targetCd);
            const cdNode = getNodeAtPath(resolvedCd);

            if (!cdNode) return { type: 'error', content: `bash: cd: ${targetCd}: Tidak ada file atau direktori` };
            if (cdNode.type !== 'dir') return { type: 'error', content: `bash: cd: ${targetCd}: Bukan direktori` };

            engine.setPath(resolvedCd);
            return { type: 'empty' };
        }

        case 'open': {
            const target = (args[1] || '').toLowerCase();
            if (!target) {
                return { type: 'error', content: 'penggunaan: open <halaman> (mis. open programming, open berita, open beranda)' };
            }
            const url = PAGE_NAVIGATION[target] || (target.startsWith('/') ? target : null);
            if (!url) {
                return { type: 'error', content: `open: halaman '${args[1]}' tidak ditemukan.` };
            }
            const destPath = getVirtualPathForUrl(url);
            engine.setPath(destPath);
            localStorage.setItem('cos_terminal_last_url', url);
            return {
                type: 'redirect',
                url,
                message: `→ Membuka ${url} (${destPath})...`
            };
        }

        // ─── FILESYSTEM ─────────────────────────────────────────────────
        case 'pwd':
            return { type: 'text', content: currentPath };

        case 'ls': {
            let targetArg = null;
            let showHidden = false;
            let showDetails = false;
            let humanReadable = false;
            let onePerLine = false;

            for (let i = 1; i < args.length; i++) {
                const arg = args[i];
                if (arg.startsWith('-') && arg.length > 1) {
                    for (const flag of arg.slice(1)) {
                        if (flag === 'a') showHidden = true;
                        else if (flag === 'l') showDetails = true;
                        else if (flag === 'h') humanReadable = true;
                        else if (flag === '1') onePerLine = true;
                        else return { type: 'error', content: `ls: opsi tidak valid -- '${flag}'` };
                    }
                } else {
                    targetArg = arg;
                }
            }

            const targetPath = targetArg ? resolvePath(currentPath, targetArg) : currentPath;
            const node = getNodeAtPath(targetPath);

            if (!node) {
                return { type: 'error', content: `ls: tidak bisa mengakses '${targetArg || targetPath}': Tidak ada file atau direktori` };
            }
            if (node.type !== 'dir') {
                if (showDetails) {
                    const size = formatSize(node.content ? node.content.length : 0, humanReadable);
                    return {
                        type: 'ls',
                        showDetails: true,
                        items: [{ text: `${node.perms || '-rw-r--r--'} 1 cos cos ${size.padStart(5)} Dec  5 10:00 ${targetArg || targetPath}`, isDir: false }]
                    };
                }
                return { type: 'text', content: targetArg || targetPath };
            }

            const items = Object.keys(node.children).sort();
            const lsOutput = [];

            if (showHidden) {
                if (showDetails) {
                    lsOutput.push({ text: `drwxr-xr-x 2 cos cos ${formatSize(4096, humanReadable).padStart(5)} Dec  5 10:00 .`, isDir: true });
                    lsOutput.push({ text: `drwxr-xr-x 4 cos cos ${formatSize(4096, humanReadable).padStart(5)} Dec  5 10:00 ..`, isDir: true });
                } else {
                    lsOutput.push({ text: '.', isDir: true });
                    lsOutput.push({ text: '..', isDir: true });
                }
            }

            for (const item of items) {
                if (item.startsWith('.') && !showHidden) continue;
                const child = node.children[item];
                if (showDetails) {
                    const prefix = child.perms || (child.type === 'dir' ? 'drwxr-xr-x' : '-rw-r--r--');
                    const rawSize = child.type === 'dir' ? 4096 : (child.content ? child.content.length : 0);
                    const sizeStr = formatSize(rawSize, humanReadable).padStart(5);
                    lsOutput.push({
                        text: `${prefix} 1 cos cos ${sizeStr} Dec  5 10:00 ${item}${child.type === 'dir' ? '/' : ''}`,
                        isDir: child.type === 'dir'
                    });
                } else {
                    lsOutput.push({ text: item + (child.type === 'dir' ? '/' : ''), isDir: child.type === 'dir' });
                }
            }

            return { type: 'ls', items: lsOutput, showDetails: showDetails || onePerLine };
        }

        case 'cat': {
            let lineNumbers = false;
            const files = [];
            for (let i = 1; i < args.length; i++) {
                if (args[i] === '-n') lineNumbers = true;
                else files.push(args[i]);
            }

            let output = '';
            if (files.length === 0) {
                if (stdinText !== null) {
                    output = stdinText;
                } else {
                    return { type: 'error', content: 'cat: kurang operand file' };
                }
            } else {
                const chunks = [];
                for (const f of files) {
                    const catPath = resolvePath(currentPath, f);
                    const catNode = getNodeAtPath(catPath);
                    if (!catNode) return { type: 'error', content: `cat: ${f}: Tidak ada file atau direktori` };
                    if (catNode.type === 'dir') return { type: 'error', content: `cat: ${f}: Adalah direktori` };
                    chunks.push(catNode.content || '');
                }
                output = chunks.join('\n');
            }

            if (lineNumbers) {
                output = output.split('\n').map((line, i) => `${String(i + 1).padStart(4)}  ${line}`).join('\n');
            }
            return { type: 'text', content: output || '(file kosong)' };
        }

        case 'head':
        case 'tail': {
            let count = 10;
            let fileArg = null;
            for (let i = 1; i < args.length; i++) {
                if (args[i] === '-n' && args[i + 1]) {
                    count = Math.max(0, parseInt(args[++i], 10) || 10);
                } else if (/^-\d+$/.test(args[i])) {
                    count = parseInt(args[i].slice(1), 10);
                } else {
                    fileArg = args[i];
                }
            }

            let text = '';
            if (fileArg) {
                const hlPath = resolvePath(currentPath, fileArg);
                const hlNode = getNodeAtPath(hlPath);
                if (!hlNode) return { type: 'error', content: `${cmd}: tidak bisa membuka '${fileArg}': Tidak ada file atau direktori` };
                if (hlNode.type === 'dir') return { type: 'error', content: `${cmd}: kesalahan membaca '${fileArg}': Adalah direktori` };
                text = hlNode.content || '';
            } else if (stdinText !== null) {
                text = stdinText;
            } else {
                return { type: 'error', content: `${cmd}: kurang operand` };
            }

            const lines = text.split('\n');
            const sliced = cmd === 'head' ? lines.slice(0, count) : lines.slice(-count);
            return { type: 'text', content: sliced.join('\n') };
        }

        case 'grep': {
            let ignoreCase = false;
            let lineNumbers = false;
            let invert = false;
            let countOnly = false;
            const positional = [];

            for (let i = 1; i < args.length; i++) {
                const arg = args[i];
                if (arg.startsWith('-') && arg.length > 1) {
                    for (const flag of arg.slice(1)) {
                        if (flag === 'i') ignoreCase = true;
                        else if (flag === 'n') lineNumbers = true;
                        else if (flag === 'v') invert = true;
                        else if (flag === 'c') countOnly = true;
                    }
                } else {
                    positional.push(arg);
                }
            }

            const pattern = positional[0];
            if (!pattern) return { type: 'error', content: 'penggunaan: grep [OPSI]... POLA [FILE]...' };

            let content = '';
            if (positional[1]) {
                const targetPath = resolvePath(currentPath, positional[1]);
                const node = getNodeAtPath(targetPath);
                if (!node) return { type: 'error', content: `grep: ${positional[1]}: Tidak ada file atau direktori` };
                if (node.type === 'dir') return { type: 'error', content: `grep: ${positional[1]}: Adalah direktori` };
                content = node.content || '';
            } else if (stdinText !== null) {
                content = stdinText;
            } else {
                return { type: 'error', content: 'grep: tidak ada file atau input' };
            }

            const regex = new RegExp(pattern.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), ignoreCase ? 'i' : '');
            const matchedLines = [];
            content.split('\n').forEach((line, idx) => {
                const isMatch = regex.test(line);
                if ((isMatch && !invert) || (!isMatch && invert)) {
                    matchedLines.push(lineNumbers ? `${idx + 1}:${line}` : line);
                }
            });

            if (countOnly) return { type: 'text', content: String(matchedLines.length) };
            return { type: 'text', content: matchedLines.join('\n') };
        }

        case 'find': {
            let startPath = currentPath;
            let namePattern = null;
            let typeFilter = null;

            for (let i = 1; i < args.length; i++) {
                if (args[i] === '-name' && args[i + 1]) namePattern = args[++i];
                else if (args[i] === '-type' && args[i + 1]) typeFilter = args[++i];
                else if (!args[i].startsWith('-')) startPath = resolvePath(currentPath, args[i]);
            }

            const root = getNodeAtPath(startPath);
            if (!root) return { type: 'error', content: `find: '${startPath}': Tidak ada file atau direktori` };

            const found = [];
            function walk(node, path) {
                const baseName = path === '/' ? '/' : path.split('/').pop();
                const typeOk = !typeFilter || (typeFilter === 'd' && node.type === 'dir') || (typeFilter === 'f' && node.type === 'file');
                const nameOk = !namePattern || matchesGlob(baseName, namePattern);
                if (typeOk && nameOk) found.push(path);

                if (node.type === 'dir' && node.children) {
                    for (const key of Object.keys(node.children).sort()) {
                        const childPath = path === '/' ? `/${key}` : `${path}/${key}`;
                        walk(node.children[key], childPath);
                    }
                }
            }
            walk(root, startPath);
            return { type: 'text', content: found.join('\n') };
        }

        case 'wc': {
            let onlyLines = false;
            let onlyWords = false;
            let onlyBytes = false;
            let fileArg = null;

            for (let i = 1; i < args.length; i++) {
                if (args[i] === '-l') onlyLines = true;
                else if (args[i] === '-w') onlyWords = true;
                else if (args[i] === '-c') onlyBytes = true;
                else fileArg = args[i];
            }

            let text = '';
            if (fileArg) {
                const wcPath = resolvePath(currentPath, fileArg);
                const wcNode = getNodeAtPath(wcPath);
                if (!wcNode) return { type: 'error', content: `wc: ${fileArg}: Tidak ada file atau direktori` };
                if (wcNode.type === 'dir') return { type: 'error', content: `wc: ${fileArg}: Adalah direktori` };
                text = wcNode.content || '';
            } else if (stdinText !== null) {
                text = stdinText;
            } else {
                return { type: 'error', content: 'wc: kurang operand' };
            }

            const lineCount = text === '' ? 0 : text.split('\n').length;
            const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
            const byteCount = new Blob([text]).size;

            if (onlyLines) return { type: 'text', content: String(lineCount) };
            if (onlyWords) return { type: 'text', content: String(wordCount) };
            if (onlyBytes) return { type: 'text', content: String(byteCount) };
            return { type: 'text', content: `  ${lineCount}  ${wordCount}  ${byteCount}${fileArg ? ' ' + fileArg : ''}` };
        }

        case 'stat': {
            if (!args[1]) return { type: 'error', content: 'stat: kurang operand' };
            const sPath = resolvePath(currentPath, args[1]);
            const sNode = getNodeAtPath(sPath);
            if (!sNode) return { type: 'error', content: `stat: tidak bisa stat '${args[1]}': Tidak ada file atau direktori` };
            const size = sNode.type === 'dir' ? 4096 : (sNode.content ? sNode.content.length : 0);
            const perms = sNode.perms || (sNode.type === 'dir' ? 'drwxr-xr-x' : '-rw-r--r--');
            return {
                type: 'text',
                content: `  File: ${sPath}\n  Size: ${size}\t\tType: ${sNode.type === 'dir' ? 'directory' : 'regular file'}\nAccess: (${perms})\tUid: ( 1000/     cos)\tGid: ( 1000/     cos)`
            };
        }

        case 'file': {
            if (!args[1]) return { type: 'error', content: 'file: kurang operand' };
            const filePath = resolvePath(currentPath, args[1]);
            const fileNode = getNodeAtPath(filePath);
            if (!fileNode) return { type: 'error', content: `${args[1]}: tidak dapat dibuka (tidak ada file)` };
            if (fileNode.type === 'dir') return { type: 'text', content: `${args[1]}: directory` };
            if (args[1].endsWith('.md')) return { type: 'text', content: `${args[1]}: Markdown text, UTF-8` };
            if (args[1].endsWith('.sh')) return { type: 'text', content: `${args[1]}: Bourne-Again shell script, ASCII text executable` };
            if (args[1].endsWith('.json')) return { type: 'text', content: `${args[1]}: JSON text data` };
            return { type: 'text', content: `${args[1]}: ASCII text` };
        }

        case 'tree': {
            let target = currentPath;
            let showHidden = false;
            for (let i = 1; i < args.length; i++) {
                if (args[i] === '-a') showHidden = true;
                else target = resolvePath(currentPath, args[i]);
            }

            const treeRoot = getNodeAtPath(target);
            if (!treeRoot || treeRoot.type !== 'dir') {
                return { type: 'error', content: `tree: '${target}': gagal membaca direktori` };
            }
            let treeStr = target + '\n';

            function buildTree(node, prefix = '') {
                const keys = Object.keys(node.children || {})
                    .filter(k => showHidden || !k.startsWith('.'))
                    .sort();
                for (let i = 0; i < keys.length; i++) {
                    const key = keys[i];
                    const isLast = i === keys.length - 1;
                    treeStr += prefix + (isLast ? '└── ' : '├── ') + key + '\n';
                    if (node.children[key].type === 'dir') {
                        buildTree(node.children[key], prefix + (isLast ? '    ' : '│   '));
                    }
                }
            }
            buildTree(treeRoot);
            return { type: 'text', content: treeStr.trimEnd() };
        }

        // ─── MANIPULASI FILESYSTEM VIRTUAL ──────────────────────────────
        case 'mkdir': {
            let recursive = false;
            const targets = [];
            for (let i = 1; i < args.length; i++) {
                if (args[i] === '-p') recursive = true;
                else targets.push(args[i]);
            }
            if (targets.length === 0) return { type: 'error', content: 'mkdir: kurang operand' };

            for (const t of targets) {
                const fullPath = resolvePath(currentPath, t);
                if (recursive) {
                    const parts = fullPath.split('/').filter(Boolean);
                    let cur = getNodeAtPath('/');
                    for (const p of parts) {
                        if (!cur.children[p]) {
                            cur.children[p] = { type: 'dir', perms: 'drwxr-xr-x', children: {} };
                        } else if (cur.children[p].type !== 'dir') {
                            return { type: 'error', content: `mkdir: tidak bisa membuat direktori '${t}': File sudah ada` };
                        }
                        cur = cur.children[p];
                    }
                } else {
                    const { parent, name } = getParentAndName(fullPath);
                    if (!parent || parent.type !== 'dir') {
                        return { type: 'error', content: `mkdir: tidak bisa membuat direktori '${t}': Tidak ada file atau direktori` };
                    }
                    if (parent.children[name]) {
                        return { type: 'error', content: `mkdir: tidak bisa membuat direktori '${t}': File sudah ada` };
                    }
                    parent.children[name] = { type: 'dir', perms: 'drwxr-xr-x', children: {} };
                }
            }
            return { type: 'empty' };
        }

        case 'touch': {
            if (args.length < 2) return { type: 'error', content: 'touch: kurang operand file' };
            for (let i = 1; i < args.length; i++) {
                const fullPath = resolvePath(currentPath, args[i]);
                const { parent, name } = getParentAndName(fullPath);
                if (!parent || parent.type !== 'dir') {
                    return { type: 'error', content: `touch: tidak bisa touch '${args[i]}': Tidak ada file atau direktori` };
                }
                if (!parent.children[name]) {
                    parent.children[name] = { type: 'file', perms: '-rw-r--r--', content: '' };
                }
            }
            return { type: 'empty' };
        }

        case 'rm': {
            let recursive = false;
            let force = false;
            const targets = [];
            for (let i = 1; i < args.length; i++) {
                if (args[i].startsWith('-')) {
                    if (args[i].includes('r') || args[i].includes('R')) recursive = true;
                    if (args[i].includes('f')) force = true;
                } else {
                    targets.push(args[i]);
                }
            }
            if (targets.length === 0) return { type: 'error', content: 'rm: kurang operand' };

            for (const t of targets) {
                const fullPath = resolvePath(currentPath, t);
                if (fullPath === '/' || fullPath === '/home' || fullPath === HOME_PATH) {
                    return { type: 'error', content: `rm: dilarang menghapus direktori sistem '${fullPath}'` };
                }
                const { parent, name } = getParentAndName(fullPath);
                if (!parent || !parent.children[name]) {
                    if (!force) return { type: 'error', content: `rm: tidak bisa menghapus '${t}': Tidak ada file atau direktori` };
                    continue;
                }
                const targetNode = parent.children[name];
                if (targetNode.type === 'dir' && !recursive) {
                    return { type: 'error', content: `rm: tidak bisa menghapus '${t}': Adalah direktori (gunakan -r)` };
                }
                delete parent.children[name];
            }
            return { type: 'empty' };
        }

        case 'rmdir': {
            if (args.length < 2) return { type: 'error', content: 'rmdir: kurang operand' };
            for (let i = 1; i < args.length; i++) {
                const fullPath = resolvePath(currentPath, args[i]);
                const { parent, name } = getParentAndName(fullPath);
                if (!parent || !parent.children[name]) {
                    return { type: 'error', content: `rmdir: gagal menghapus '${args[i]}': Tidak ada file atau direktori` };
                }
                const target = parent.children[name];
                if (target.type !== 'dir') {
                    return { type: 'error', content: `rmdir: gagal menghapus '${args[i]}': Bukan direktori` };
                }
                if (Object.keys(target.children).length > 0) {
                    return { type: 'error', content: `rmdir: gagal menghapus '${args[i]}': Direktori tidak kosong` };
                }
                delete parent.children[name];
            }
            return { type: 'empty' };
        }

        case 'cp': {
            let recursive = false;
            const positional = [];
            for (let i = 1; i < args.length; i++) {
                if (args[i] === '-r' || args[i] === '-R' || args[i] === '-a') recursive = true;
                else positional.push(args[i]);
            }
            if (positional.length < 2) return { type: 'error', content: 'cp: kurang operand tujuan' };

            const srcPath = resolvePath(currentPath, positional[0]);
            const dstPath = resolvePath(currentPath, positional[1]);
            const srcNode = getNodeAtPath(srcPath);
            if (!srcNode) return { type: 'error', content: `cp: tidak bisa stat '${positional[0]}': Tidak ada file atau direktori` };
            if (srcNode.type === 'dir' && !recursive) {
                return { type: 'error', content: `cp: -r tidak ditentukan; melewati direktori '${positional[0]}'` };
            }

            const existingDst = getNodeAtPath(dstPath);
            if (existingDst && existingDst.type === 'dir') {
                const srcName = srcPath.split('/').pop();
                existingDst.children[srcName] = cloneNode(srcNode);
            } else {
                const { parent, name } = getParentAndName(dstPath);
                if (!parent || parent.type !== 'dir') {
                    return { type: 'error', content: `cp: tidak bisa membuat '${positional[1]}': Tidak ada direktori` };
                }
                parent.children[name] = cloneNode(srcNode);
            }
            return { type: 'empty' };
        }

        case 'mv': {
            if (args.length < 3) return { type: 'error', content: 'mv: kurang operand tujuan' };
            const srcPath = resolvePath(currentPath, args[1]);
            const dstPath = resolvePath(currentPath, args[2]);
            if (srcPath === '/' || srcPath === HOME_PATH) {
                return { type: 'error', content: `mv: tidak bisa memindahkan '${srcPath}'` };
            }

            const { parent: srcParent, name: srcName } = getParentAndName(srcPath);
            if (!srcParent || !srcParent.children[srcName]) {
                return { type: 'error', content: `mv: tidak bisa stat '${args[1]}': Tidak ada file atau direktori` };
            }
            const srcNode = srcParent.children[srcName];

            const existingDst = getNodeAtPath(dstPath);
            if (existingDst && existingDst.type === 'dir') {
                existingDst.children[srcName] = srcNode;
            } else {
                const { parent: dstParent, name: dstName } = getParentAndName(dstPath);
                if (!dstParent || dstParent.type !== 'dir') {
                    return { type: 'error', content: `mv: tidak bisa memindahkan ke '${args[2]}': Tidak ada direktori` };
                }
                dstParent.children[dstName] = srcNode;
            }
            delete srcParent.children[srcName];
            return { type: 'empty' };
        }

        case 'chmod': {
            if (args.length < 3) return { type: 'error', content: 'chmod: kurang operand' };
            const mode = args[1];
            const targetPath = resolvePath(currentPath, args[2]);
            const node = getNodeAtPath(targetPath);
            if (!node) return { type: 'error', content: `chmod: tidak bisa mengakses '${args[2]}': Tidak ada file atau direktori` };
            if (mode === '+x') {
                node.perms = (node.type === 'dir' ? 'd' : '-') + 'rwxr-xr-x';
            } else if (mode === '-x') {
                node.perms = (node.type === 'dir' ? 'd' : '-') + 'rw-r--r--';
            }
            return { type: 'empty' };
        }

        // ─── UTILITAS & SHELL ───────────────────────────────────────────
        case 'clear':
        case 'cls':
            return { type: 'clear' };

        case 'history': {
            if (args[1] === '-c') {
                engine.history.commands = [];
                engine.history.save();
                engine.historyIndex = 0;
                return { type: 'text', content: 'Riwayat perintah dibersihkan.' };
            }
            const history = engine.history.getAll();
            if (history.length === 0) return { type: 'text', content: '(riwayat kosong)' };
            const histOutput = history.map((h, i) => `  ${String(i + 1).padStart(3)}  ${h}`).join('\n');
            return { type: 'text', content: histOutput };
        }

        case 'echo':
            return { type: 'text', content: args.slice(1).join(' ') };

        case 'env':
        case 'printenv': {
            const envObj = engine.env || {};
            return {
                type: 'text',
                content: Object.entries(envObj).map(([k, v]) => `${k}=${v}`).join('\n')
            };
        }

        case 'export': {
            if (!args[1]) return { type: 'text', content: Object.entries(engine.env || {}).map(([k, v]) => `declare -x ${k}="${v}"`).join('\n') };
            for (const pair of args.slice(1)) {
                const eqIdx = pair.indexOf('=');
                if (eqIdx > 0) {
                    const key = pair.slice(0, eqIdx);
                    const val = pair.slice(eqIdx + 1);
                    engine.env[key] = val;
                }
            }
            return { type: 'empty' };
        }

        case 'alias': {
            const aliases = engine.aliases || {};
            if (!args[1]) {
                return { type: 'text', content: Object.entries(aliases).map(([k, v]) => `alias ${k}='${v}'`).join('\n') };
            }
            const eqIdx = args[1].indexOf('=');
            if (eqIdx > 0) {
                const k = args[1].slice(0, eqIdx);
                const v = args.slice(1).join(' ').slice(eqIdx + 1).replace(/^['"]|['"]$/g, '');
                engine.aliases[k] = v;
                return { type: 'empty' };
            }
            return { type: 'text', content: aliases[args[1]] ? `alias ${args[1]}='${aliases[args[1]]}'` : `bash: alias: ${args[1]}: tidak ditemukan` };
        }

        case 'which':
        case 'type': {
            if (!args[1]) return { type: 'error', content: `${cmd}: kurang operand` };
            const target = args[1];
            if (BUILTIN_COMMANDS.has(target)) {
                return { type: 'text', content: cmd === 'type' ? `${target} is a shell builtin` : `/usr/bin/${target}` };
            }
            if (getNodeAtPath(`/bin/${target}`)) {
                return { type: 'text', content: cmd === 'type' ? `${target} is /bin/${target}` : `/bin/${target}` };
            }
            return { type: 'error', content: `${target} not found` };
        }

        case 'sudo':
            return { type: 'error', content: '[sudo] password for cos: cos is not in the sudoers file. This incident will be reported.' };

        // ─── SISTEM ─────────────────────────────────────────────────────
        case 'whoami':
            return { type: 'text', content: 'cos' };

        case 'id':
            return { type: 'text', content: 'uid=1000(cos) gid=1000(cos) groups=1000(cos),27(sudo),33(www-data)' };

        case 'hostname':
            return { type: 'text', content: 'unitama' };

        case 'uname': {
            const flag = args[1] || '-s';
            if (flag === '-a') return { type: 'text', content: 'Linux unitama 5.15.0-82-generic #91-Ubuntu SMP x86_64 x86_64 x86_64 GNU/Linux' };
            if (flag === '-r') return { type: 'text', content: '5.15.0-82-generic' };
            if (flag === '-n') return { type: 'text', content: 'unitama' };
            if (flag === '-m') return { type: 'text', content: 'x86_64' };
            return { type: 'text', content: 'Linux' };
        }

        case 'date':
            return { type: 'text', content: new Date().toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'long' }) };

        case 'uptime':
            return { type: 'text', content: 'up 3 hari, 4:20, 1 pengguna, rata beban: 0.05, 0.03, 0.00' };

        case 'ps':
            return {
                type: 'text',
                content: '  PID TTY          TIME CMD\n    1 ?        00:00:01 systemd\n  102 ?        00:00:00 nginx\n  108 ?        00:00:02 php-fpm8.4\n  420 pts/0    00:00:00 bash\n  421 pts/0    00:00:00 ps'
            };

        case 'free':
            if (args[1] === '-h') {
                return { type: 'text', content: '              total       terpakai      bebas\nMemori:         8.0G        2.0G        4.0G\nSwap:           2.0G        0.0G        2.0G' };
            }
            return { type: 'text', content: '              total        used        free      shared  buff/cache   available\nMem:        8192000     2048000     4096000           0     2048000     5000000' };

        case 'df':
            if (args[1] === '-h') {
                return { type: 'text', content: 'Filesystem      Ukuran Terpakai Tersisa Guna% Dipasang di\n/dev/sda1          50G      1.0G    49G    2% /' };
            }
            return { type: 'text', content: 'Filesystem     1K-blocks    Used Available Use% Mounted on\n/dev/sda1       50000000 1000000  49000000   2% /' };

        case 'neofetch':
            return {
                type: 'html',
                content: `<div style="display:flex;gap:24px;align-items:flex-start;font-family:monospace;font-size:12px;">
                        <div style="color:#38bdf8;font-size:36px;font-weight:900;letter-spacing:-2px;line-height:1;">COS</div>
                        <div style="color:#94a3b8;line-height:1.8;">
                            <span style="color:#38bdf8;font-weight:bold;">cos</span><span style="color:#e2e8f0;">@</span><span style="color:#38bdf8;font-weight:bold;">unitama</span><br>
                            <span style="color:#475569;">─────────────────────</span><br>
                            <span style="color:#38bdf8;">OS:</span> CyberOS Linux x86_64<br>
                            <span style="color:#38bdf8;">Host:</span> Unitama Web Environment<br>
                            <span style="color:#38bdf8;">Kernel:</span> 5.15.0-cos<br>
                            <span style="color:#38bdf8;">Uptime:</span> Aktif 24/7<br>
                            <span style="color:#38bdf8;">Shell:</span> bash 5.1.16<br>
                            <span style="color:#38bdf8;">PWD:</span> ${currentPath}<br>
                            <span style="color:#38bdf8;">Terminal:</span> COS WebTerm v1.1<br>
                            <span style="color:#38bdf8;">Misi:</span> Open Your Mind 🔓
                        </div>
                    </div>`
            };

        case 'htop':
            return { type: 'text', content: 'htop: tampilan interaktif tidak tersedia di terminal web. Gunakan "ps" untuk melihat proses.' };

        case 'git':
            if (args[1] === '--version') return { type: 'text', content: 'git versi 2.34.1' };
            if (args[1] === 'status') return { type: 'text', content: 'Pada cabang main\nCabang Anda sudah terkini dengan \'origin/main\'.\n\ntidak ada yang di-commit, direktori kerja bersih' };
            if (args[1] === 'log') return { type: 'text', content: 'commit 1a2b3c4d5e6f (HEAD -> main, origin/main)\nPenulis: COS <admin@cos.org>\nTanggal:   Hari ini\n\n    Commit pertama' };
            if (args[1] === 'branch') return { type: 'text', content: '* main\n  development' };
            return { type: 'text', content: 'penggunaan: git [--version] [--help] <perintah> [<argumen>]' };

        // ─── BANTUAN ────────────────────────────────────────────────────
        case 'man':
            if (args[1]) {
                const entry = MAN_PAGES[args[1].toLowerCase()];
                if (entry) return { type: 'text', content: entry };
                return { type: 'error', content: `Tidak ada entri manual untuk ${args[1]}` };
            }
        // fallthrough ke help jika man tanpa argumen
        case 'help':
            return {
                type: 'html',
                content: `
                    < style >.help - wrapper { font - family: monospace; font - size: 12px; color: #94a3b8; } .help - section { margin: 0 0 14px; } .help - title { color: #38bdf8; font - weight: bold; margin - bottom: 10px; line - height: 1.4; } .help - list { display: flex; flex - direction: column; gap: 6px; } .help - item { display: grid; grid - template - columns: 140px auto 1fr; column - gap: 10px; align - items: baseline; line - height: 1.5; } .help - item.no - arrow { grid - template - columns: 1fr; } .help - command { color: #e2e8f0; white - space: nowrap; } .help - arrow { opacity: 0.7; } .help - description { min - width: 0; } .help - footer { color: #475569; font - size: 11px; margin - top: 14px; }</style > <div class="help-wrapper"><div class="help-section"><div class="help-title">── Navigasi Halaman Website (cd / open) ──</div><div class="help-list"><div class="help-item"><span class="help-command">cd beranda</span><span class="help-arrow">→</span><span class="help-description">Halaman Utama (/)</span></div><div class="help-item"><span class="help-command">cd kegiatan</span><span class="help-arrow">→</span><span class="help-description">Halaman Kegiatan</span></div><div class="help-item"><span class="help-command">cd berita</span><span class="help-arrow">→</span><span class="help-description">Halaman Berita</span></div><div class="help-item"><span class="help-command">cd proyek</span><span class="help-arrow">→</span><span class="help-description">Halaman Proyek Showcase</span></div><div class="help-item"><span class="help-command">cd tentang</span><span class="help-arrow">→</span><span class="help-description">Halaman Tentang COS</span></div><div class="help-item"><span class="help-command">cd organisasi</span><span class="help-arrow">→</span><span class="help-description">Halaman Organisasi</span></div><div class="help-item"><span class="help-command">cd divisi</span><span class="help-arrow">→</span><span class="help-description">Halaman Daftar Divisi</span></div><div class="help-item"><span class="help-command">cd galeri</span><span class="help-arrow">→</span><span class="help-description">Halaman Galeri</span></div><div class="help-item"><span class="help-command">cd kontak</span><span class="help-arrow">→</span><span class="help-description">Halaman Kontak</span></div></div></div><div class="help-section"><div class="help-title">── Shortcut Divisi ──</div><div class="help-list"><div class="help-item"><span class="help-command">cd programming</span><span class="help-arrow">→</span><span class="help-description">Divisi Programming (/home/cos/divisi/programming)</span></div><div class="help-item"><span class="help-command">cd networking</span><span class="help-arrow">→</span><span class="help-description">Divisi Networking (/home/cos/divisi/networking)</span></div><div class="help-item"><span class="help-command">cd dkv</span><span class="help-arrow">→</span><span class="help-description">Divisi DKV (/home/cos/divisi/dkv)</span></div></div></div><div class="help-section"><div class="help-title">── Perintah Linux ──</div><div class="help-list"><div class="help-item no-arrow"><span class="help-command">Navigasi : ls [-la], pwd, cd [dir|-|~], tree, find</span></div><div class="help-item no-arrow"><span class="help-command">File     : cat [-n], head, tail, grep, wc, stat, file</span></div><div class="help-item no-arrow"><span class="help-command">Kelola   : mkdir [-p], touch, rm [-r], rmdir, cp, mv, chmod</span></div><div class="help-item no-arrow"><span class="help-command">Shell    : echo, env, export, alias, which, type, history</span></div><div class="help-item no-arrow"><span class="help-command">Sistem   : whoami, id, hostname, uname, date, ps, free, df, neofetch</span></div><div class="help-item no-arrow"><span class="help-command">Operator : pipe (|), redirect (> / >>), chain (&& / ;)</span></div></div></div><div class="help-section"><div class="help-title">── Perintah COS ──</div><div class="help-list"><div class="help-item no-arrow"><span class="help-command">cos about, cos divisi, cos kegiatan, cos kontak, cos motto, cos versi</span></div></div></div><div class="help-footer">Tab = autocomplete │ ↑↓ = riwayat │ Ctrl+L = clear │ Ctrl+C = batal</div></div>`
            };

        // ─── PERINTAH COS ──────────────────────────────────────────────
        case 'cos':
            if (!args[1]) {
                return {
                    type: 'html',
                    content: `< div style = "font-family:monospace;font-size:12px;color:#94a3b8;line-height:1.8;" >
                <span style="color:#38bdf8;font-weight:bold;">Penggunaan:</span> cos & lt; perintah & gt; <br>
                    <span style="color:#38bdf8;">kegiatan</span>  – Daftar kegiatan mendatang<br>
                        <span style="color:#38bdf8;">divisi</span>    – Daftar divisi COS<br>
                            <span style="color:#38bdf8;">about</span>     – Tentang COS<br>
                                <span style="color:#38bdf8;">motto</span>     – Motto COS<br>
                                    <span style="color:#38bdf8;">kontak</span>    – Informasi kontak<br>
                                        <span style="color:#38bdf8;">versi</span>     – Versi terminal
                                    </div>`
                };
            }

                                    switch (args[1].toLowerCase()) {
                case 'about':
                                    engine.setProcessing(true);
                                    try {
                        const resAbout = await fetch('/api/terminal/about', {
                                        headers: {'Accept': 'application/json' }
                        });
                                    if (!resAbout.ok) throw new Error(`HTTP ${resAbout.status}`);
                                    const dataAbout = await resAbout.json();
                                    engine.setProcessing(false);

                                    if (dataAbout.success) {
                            return {type: 'text', content: dataAbout.data };
                        }
                                    return {type: 'text', content: 'Gagal memuat informasi about.' };
                    } catch (e) {
                                        engine.setProcessing(false);
                                    console.error('Fetch about error:', e);
                                    return {type: 'error', content: `Koneksi gagal: ${e.message}.` };
                    }

                                    case 'divisi':
                                    case 'divisions':
                                    return {
                                        type: 'html',
                                    content: `<div style="font-family:monospace;font-size:12px;color:#94a3b8;line-height:2;">
                                        <span style="color:#38bdf8;font-weight:bold;">Divisi COS:</span><br>
                                            💻 <span style="color:#e2e8f0;">Programming</span>  – Web, Laravel, PHP, Python, JS<br>
                                                <span style="color:#475569;font-size:11px;">  → ketik: <span style="color:#4ade80;">cd programming</span></span><br>
                                                    📡 <span style="color:#e2e8f0;">Networking</span>   – Linux, Cisco, Mikrotik<br>
                                                        <span style="color:#475569;font-size:11px;">  → ketik: <span style="color:#4ade80;">cd networking</span></span><br>
                                                            🎨 <span style="color:#e2e8f0;">DKV</span>          – UI/UX, Desain, Multimedia<br>
                                                                <span style="color:#475569;font-size:11px;">  → ketik: <span style="color:#4ade80;">cd dkv</span></span>
                                                            </div>`
                    };

                                                            case 'motto':
                                                            return {type: 'text', content: '"Open Your Mind For The Future With Open Source"' };

                                                            case 'versi':
                                                            case 'version':
                                                            return {type: 'text', content: 'COS WebTerm v1.1.0 — Cyber Open Source © 2026' };

                                                            case 'kontak':
                                                            case 'contact':
                                                            engine.setProcessing(true);
                                                            try {
                        const resKontak = await fetch('/api/terminal/kontak', {
                                                                headers: {'Accept': 'application/json' }
                        });
                                                            if (!resKontak.ok) throw new Error(`HTTP ${resKontak.status}`);
                                                            const dataKontak = await resKontak.json();
                                                            engine.setProcessing(false);

                                                            if (dataKontak.success) {
                            const k = dataKontak.data;
                                                            let kontakText = `Instagram : ${k.instagram}`;
                                                            if (k.email && k.email !== '-') kontakText += `\nEmail     : ${k.email}`;
                                                            if (k.whatsapp && k.whatsapp !== '-') kontakText += `\nWhatsApp  : ${k.whatsapp}`;
                                                            if (k.address && k.address !== '-') kontakText += `\nAlamat    : ${k.address}`;
                                                            return {type: 'text', content: kontakText };
                        }
                                                            return {type: 'text', content: 'Gagal memuat data kontak.' };
                    } catch (e) {
                                                                engine.setProcessing(false);
                                                            console.error('Fetch kontak error:', e);
                                                            return {type: 'error', content: `Koneksi gagal: ${e.message}.` };
                    }

                                                            case 'kegiatan':
                                                            case 'activities':
                                                            engine.setProcessing(true);
                                                            try {
                        const response = await fetch('/api/terminal/activities');
                                                            const data = await response.json();
                                                            engine.setProcessing(false);

                        if (data.success && data.data.length > 0) {
                                                                let actHtml = `<div style="font-family:monospace;font-size:12px;">
                                                                <div style="color:#38bdf8;font-weight:bold;margin-bottom:10px;">── Kegiatan Mendatang ──</div>`;
                            data.data.forEach((act, idx) => {
                                                                    actHtml += `<div style="margin-bottom:8px;">
                                        <span style="color:#e2e8f0;">[${idx + 1}] ${act.title}</span><br>
                                        <span style="color:#64748b;padding-left:20px;">📅 ${act.date} &nbsp; 📍 ${act.location}</span>
                                    </div>`;
                            });
                                                                actHtml += `</div>`;
                                                            return {type: 'html', content: actHtml };
                        } else {
                            return {type: 'text', content: 'Tidak ada kegiatan mendatang yang ditemukan.' };
                        }
                    } catch (e) {
                                                                engine.setProcessing(false);
                                                            return {type: 'error', content: 'Gagal mengambil data kegiatan: ' + e.message };
                    }

                                                            default:
                                                            return {type: 'error', content: `cos: perintah tidak dikenal '${args[1]}'. Ketik 'cos' untuk bantuan.` };
            }

                                                            // ─── TIDAK DIKENAL ──────────────────────────────────────────────
                                                            default:
                                                            return {type: 'error', content: `bash: ${cmd}: perintah tidak ditemukan. Ketik 'help' untuk bantuan.` };
    }
}
