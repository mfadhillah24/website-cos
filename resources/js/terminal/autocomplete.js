import { resolvePath, getNodeAtPath } from './filesystem.js';

export function getAutocomplete(currentPath, currentInput) {
    if (!currentInput || currentInput.trim() === '') return { matches: [], prefix: '' };

    const parts = currentInput.split(' ');
    const lastPart = parts[parts.length - 1];

    // Command autocomplete
    if (parts.length === 1) {
        const commands = [
            'pwd', 'ls', 'cd', 'open', 'tree', 'cat', 'head', 'tail', 'grep', 'find', 'wc',
            'stat', 'file', 'mkdir', 'touch', 'rm', 'rmdir', 'cp', 'mv', 'chmod',
            'clear', 'history', 'echo', 'env', 'printenv', 'export', 'alias', 'which', 'type',
            'help', 'man', 'whoami', 'id', 'hostname', 'uname', 'date', 'uptime',
            'ps', 'free', 'df', 'neofetch', 'htop', 'sudo', 'git', 'cos'
        ];
        const matches = commands.filter(c => c.startsWith(lastPart));
        return { matches, prefix: lastPart, isCommand: true };
    }

    const cmd = parts[0].toLowerCase();

    // Page navigation aliases for cd / open
    if (cmd === 'cd' || cmd === 'open') {
        const pageAliases = [
            'beranda', 'tentang', 'organisasi', 'divisi', 'kegiatan', 'berita',
            'galeri', 'proyek', 'kontak', 'daftar',
            'programming', 'networking', 'dkv', 'opensource',
            'divisi/programming', 'divisi/networking', 'divisi/dkv',
        ];
        if (!lastPart.includes('/') || lastPart.startsWith('divisi/')) {
            const pageMatches = pageAliases.filter(p => p.startsWith(lastPart));
            if (pageMatches.length > 0 && lastPart.length > 0) {
                return { matches: pageMatches, prefix: lastPart, isPath: false };
            }
        }
    }

    // Filesystem path autocomplete
    if ([
        'cd', 'ls', 'cat', 'file', 'head', 'tail', 'tree', 'stat',
        'grep', 'find', 'wc', 'mkdir', 'touch', 'rm', 'rmdir', 'cp', 'mv', 'chmod'
    ].includes(cmd)) {
        let targetDir = currentPath;
        let filePrefix = lastPart;

        const lastSlashIndex = lastPart.lastIndexOf('/');
        if (lastSlashIndex !== -1) {
            const dirPart = lastPart.substring(0, lastSlashIndex) || '/';
            filePrefix = lastPart.substring(lastSlashIndex + 1);
            targetDir = resolvePath(currentPath, dirPart);
        } else if (lastPart === '~') {
            return { matches: ['~/'], prefix: '~', isPath: true };
        }

        const node = getNodeAtPath(targetDir);
        if (node && node.type === 'dir' && node.children) {
            const showHidden = filePrefix.startsWith('.');
            const matches = Object.keys(node.children)
                .filter(name => (showHidden || !name.startsWith('.')) && name.startsWith(filePrefix))
                .sort()
                .map(name => {
                    const isDir = node.children[name].type === 'dir';
                    return isDir ? name + '/' : name;
                });
            return { matches, prefix: filePrefix, isPath: true };
        }
    }

    // Autocomplete for cos commands
    if (cmd === 'cos' && parts.length === 2) {
        const subCommands = ['about', 'divisi', 'kegiatan', 'kontak', 'motto', 'versi'];
        const matches = subCommands.filter(c => c.startsWith(lastPart));
        return { matches, prefix: lastPart, isSubCommand: true };
    }

    return { matches: [], prefix: '' };
}
