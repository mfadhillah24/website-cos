// ============================================================
//  Virtual Filesystem — Struktur Hierarki Linux + Website COS
// ============================================================

export const HOME_PATH = '/home/cos';

export const VirtualFileSystem = {
    type: 'dir',
    perms: 'drwxr-xr-x',
    children: {
        'bin': {
            type: 'dir',
            perms: 'drwxr-xr-x',
            children: {
                'bash': { type: 'file', perms: '-rwxr-xr-x', content: '#!/bin/bash — GNU bash, version 5.1.16 (COS WebTerm)' },
                'cat': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: cat' },
                'cp': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: cp' },
                'echo': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: echo' },
                'grep': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: grep' },
                'ls': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: ls' },
                'mkdir': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: mkdir' },
                'mv': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: mv' },
                'pwd': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: pwd' },
                'rm': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: rm' },
                'touch': { type: 'file', perms: '-rwxr-xr-x', content: 'ELF binary: touch' },
            }
        },
        'etc': {
            type: 'dir',
            perms: 'drwxr-xr-x',
            children: {
                'hostname': { type: 'file', perms: '-rw-r--r--', content: 'unitama' },
                'os-release': {
                    type: 'file',
                    perms: '-rw-r--r--',
                    content: 'NAME="CyberOS Linux"\nVERSION="1.0 (COS UNITAMA)"\nID=cyberos\nID_LIKE=ubuntu debian\nPRETTY_NAME="CyberOS Linux x86_64"\nHOME_URL="https://cyberopensource.unitama.ac.id"'
                },
                'passwd': {
                    type: 'file',
                    perms: '-rw-r--r--',
                    content: 'root:x:0:0:root:/root:/bin/bash\nwww-data:x:33:33:www-data:/var/www:/usr/sbin/nologin\ncos:x:1000:1000:Cyber Open Source:/home/cos:/bin/bash'
                },
                'motd': {
                    type: 'file',
                    perms: '-rw-r--r--',
                    content: 'Selamat datang di CyberOS Linux — Terminal Interaktif UKM-IT COS UNITAMA.'
                }
            }
        },
        'var': {
            type: 'dir',
            perms: 'drwxr-xr-x',
            children: {
                'log': {
                    type: 'dir',
                    perms: 'drwxr-xr-x',
                    children: {
                        'cos.log': {
                            type: 'file',
                            perms: '-rw-r--r--',
                            content: '[INFO] CyberOS Kernel 5.15.0-cos booted\n[INFO] Host: unitama (UKM-IT COS)\n[INFO] WebTerm ready on tty1'
                        }
                    }
                }
            }
        },
        'tmp': {
            type: 'dir',
            perms: 'drwxrwxrwt',
            children: {}
        },
        'home': {
            type: 'dir',
            perms: 'drwxr-xr-x',
            children: {
                'cos': {
                    type: 'dir',
                    perms: 'drwxr-xr-x',
                    children: {
                        'tentang': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Tentang UKM-IT COS\nUKM-IT Cyber Open Source adalah unit kegiatan mahasiswa Universitas Teknologi Akba Makassar (UNITAMA).' }
                            }
                        },
                        'organisasi': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Struktur Organisasi\nInformasi kepengurusan aktif UKM-IT Cyber Open Source.' }
                            }
                        },
                        'divisi': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'programming': {
                                    type: 'dir',
                                    perms: 'drwxr-xr-x',
                                    children: {
                                        'laravel': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'aventra': {
                                                    type: 'dir',
                                                    perms: 'drwxr-xr-x',
                                                    children: {
                                                        'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Aventra\nProyek web oleh COS Unitama.' }
                                                    }
                                                },
                                                'website-cos': {
                                                    type: 'dir',
                                                    perms: 'drwxr-xr-x',
                                                    children: {
                                                        'README.md': { type: 'file', perms: '-rw-r--r--', content: '# website-cos\nWebsite resmi UKM-IT Cyber Open Source UNITAMA.' },
                                                        'composer.json': { type: 'file', perms: '-rw-r--r--', content: '{\n  "name": "cos-unitama/website-cos",\n  "require": { "php": "^8.3", "laravel/framework": "^13.0" }\n}' }
                                                    }
                                                }
                                            }
                                        },
                                        'php': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# PHP\nDivisi PHP — backend, scripting, dan OOP.' }
                                            }
                                        },
                                        'javascript': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# JavaScript\nFrontend, Node.js, dan framework modern.' }
                                            }
                                        },
                                        'python': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Python\nData science, scripting, dan otomasi.' }
                                            }
                                        },
                                        'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Divisi Programming\nDivisi yang berfokus pada pengembangan perangkat lunak (Web, Mobile, Backend, API).' }
                                    }
                                },
                                'networking': {
                                    type: 'dir',
                                    perms: 'drwxr-xr-x',
                                    children: {
                                        'linux': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Linux\nAdministrasi sistem dan server Linux.' }
                                            }
                                        },
                                        'cisco': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Cisco\nKonfigurasi router dan switch Cisco.' }
                                            }
                                        },
                                        'mikrotik': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Mikrotik\nManajemen jaringan dengan RouterOS Mikrotik.' }
                                            }
                                        },
                                        'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Divisi Networking\nDivisi yang berfokus pada jaringan komputer, Linux server, dan keamanan infrastruktur.' }
                                    }
                                },
                                'dkv': {
                                    type: 'dir',
                                    perms: 'drwxr-xr-x',
                                    children: {
                                        'ui-ux': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# UI-UX\nDesain antarmuka dan pengalaman pengguna.' }
                                            }
                                        },
                                        'design': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Design\nDesain grafis dan visual kreatif.' }
                                            }
                                        },
                                        'multimedia': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Multimedia\nVideo, animasi, dan konten digital.' }
                                            }
                                        },
                                        'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Divisi DKV\nDesain Komunikasi Visual — UI/UX, desain grafis, dan multimedia kreatif.' }
                                    }
                                },
                                'open-source': {
                                    type: 'dir',
                                    perms: 'drwxr-xr-x',
                                    children: {
                                        'linux': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Linux\nDistribusi Linux dan kontribusi open source.' }
                                            }
                                        },
                                        'git': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Git\nVersion control dan kolaborasi kode.' }
                                            }
                                        },
                                        'community': {
                                            type: 'dir',
                                            perms: 'drwxr-xr-x',
                                            children: {
                                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Community\nKomunitas open source yang terbuka untuk semua.' }
                                            }
                                        },
                                        'README.md': { type: 'file', perms: '-rw-r--r--', content: '# OpenSource\nDivisi open source — berbagi, belajar, dan berkolaborasi.' }
                                    }
                                },
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Daftar Divisi COS\n- programming (/home/cos/divisi/programming)\n- networking  (/home/cos/divisi/networking)\n- dkv         (/home/cos/divisi/dkv)\n- open-source (/home/cos/divisi/open-source)' }
                            }
                        },
                        'kegiatan': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Kegiatan UKM-IT COS\nKetik "cos kegiatan" untuk melihat daftar kegiatan mendatang.' }
                            }
                        },
                        'berita': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Berita & Artikel COS\nKumpulan publikasi dan artikel terbaru dari UKM-IT COS.' }
                            }
                        },
                        'galeri': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Galeri Dokumentasi\nDokumentasi kegiatan dan aktivitas anggota UKM-IT COS.' }
                            }
                        },
                        'proyek': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Proyek Showcase\nKarya perangkat lunak dan inovasi digital anggota UKM-IT COS.' }
                            }
                        },
                        'kontak': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Hubungi Kami\nKetik "cos kontak" untuk melihat informasi kontak resmi.' }
                            }
                        },
                        'register': {
                            type: 'dir',
                            perms: 'drwxr-xr-x',
                            children: {
                                'README.md': { type: 'file', perms: '-rw-r--r--', content: '# Pendaftaran Anggota Baru\nFormulir resmi pendaftaran anggota UKM-IT Cyber Open Source.' }
                            }
                        },
                        'start-cos.sh': {
                            type: 'file',
                            perms: '-rwxr-xr-x',
                            content: '#!/bin/bash\necho "Open Your Mind for The Future With Open Source"'
                        },
                        'README.md': {
                            type: 'file',
                            perms: '-rw-r--r--',
                            content: `# Selamat Datang di Cyber Open Source!

Kami adalah komunitas mahasiswa yang bersemangat belajar teknologi.

Direktori Utama:
  divisi/       — programming, networking, dkv, open-source
  kegiatan/     — Agenda & kegiatan UKM-IT COS
  berita/       — Artikel & publikasi terbaru
  proyek/       — Proyek showcase anggota
  tentang/      — Profil & sejarah COS

Motto: "Open Your Mind For The Future With Open Source"

Gunakan perintah 'help' untuk daftar perintah.`
                        },
                        '.profile': {
                            type: 'file',
                            perms: '-rw-r--r--',
                            content: 'export PATH=$HOME/.local/bin:/usr/local/bin:/usr/bin:/bin\nexport EDITOR=vim\n# COS Terminal Profile'
                        },
                        '.bashrc': {
                            type: 'file',
                            perms: '-rw-r--r--',
                            content: '# ~/.bashrc — COS Terminal\nalias ll="ls -la"\nalias cls="clear"\necho "Welcome back, cos!"'
                        }
                    }
                }
            }
        }
    }
};

// ============================================================
//  Mapping URL Website <-> Path Linux Virtual
// ============================================================
export const ROUTE_TO_VIRTUAL_PATH = {
    '/': '/home/cos',
    '/tentang': '/home/cos/tentang',
    '/organisasi': '/home/cos/organisasi',
    '/divisi': '/home/cos/divisi',
    '/divisi/programming': '/home/cos/divisi/programming',
    '/divisi/networking': '/home/cos/divisi/networking',
    '/divisi/dkv': '/home/cos/divisi/dkv',
    '/divisi/open-source': '/home/cos/divisi/open-source',
    '/divisi/opensource': '/home/cos/divisi/open-source',
    '/kegiatan': '/home/cos/kegiatan',
    '/berita': '/home/cos/berita',
    '/galeri': '/home/cos/galeri',
    '/proyek': '/home/cos/proyek',
    '/kontak': '/home/cos/kontak',
    '/register': '/home/cos/register',
};

export function getVirtualPathForUrl(pathname) {
    const clean = (pathname || '/').replace(/\/+$/, '') || '/';

    if (ROUTE_TO_VIRTUAL_PATH[clean]) {
        return ROUTE_TO_VIRTUAL_PATH[clean];
    }

    if (clean.startsWith('/divisi/')) {
        const slug = clean.substring('/divisi/'.length).split('/')[0];
        if (slug) {
            const lower = slug.toLowerCase();
            if (lower === 'opensource') return '/home/cos/divisi/open-source';

            const divisiNode = getNodeAtPath('/home/cos/divisi');
            if (divisiNode && divisiNode.type === 'dir') {
                if (!divisiNode.children[lower]) {
                    divisiNode.children[lower] = {
                        type: 'dir',
                        perms: 'drwxr-xr-x',
                        children: {
                            'README.md': {
                                type: 'file',
                                perms: '-rw-r--r--',
                                content: `# Divisi ${slug}\nHalaman resmi divisi ${slug} UKM-IT COS.`
                            }
                        }
                    };
                }
                return `/home/cos/divisi/${lower}`;
            }
        }
        return '/home/cos/divisi';
    }

    if (clean.startsWith('/organisasi/')) return '/home/cos/organisasi';
    if (clean.startsWith('/kegiatan/')) return '/home/cos/kegiatan';
    if (clean.startsWith('/berita/')) return '/home/cos/berita';
    if (clean.startsWith('/proyek/')) return '/home/cos/proyek';

    return HOME_PATH;
}

// ============================================================
//  Resolve path (absolut, relatif, atau ~)
// ============================================================
export function resolvePath(currentPath, targetPath) {
    if (!targetPath) return currentPath;

    let parts = [];

    if (targetPath === '~') {
        return HOME_PATH;
    } else if (targetPath.startsWith('~/')) {
        parts = ['home', 'cos', ...targetPath.substring(2).split('/').filter(p => p)];
    } else if (targetPath.startsWith('/')) {
        parts = targetPath.split('/').filter(p => p);
    } else {
        parts = [...currentPath.split('/').filter(p => p), ...targetPath.split('/').filter(p => p)];
    }

    const resolved = [];
    for (const p of parts) {
        if (p === '.') continue;
        if (p === '..') {
            if (resolved.length > 0) resolved.pop();
        } else {
            resolved.push(p);
        }
    }

    return '/' + resolved.join('/');
}

// ============================================================
//  Ambil node di path tertentu dari VirtualFileSystem
// ============================================================
export function getNodeAtPath(path) {
    if (!path || path === '/') return VirtualFileSystem;

    const parts = path.split('/').filter(p => p);
    let current = VirtualFileSystem;

    for (const p of parts) {
        if (!current || current.type !== 'dir' || !current.children) return null;
        if (!(p in current.children)) return null;
        current = current.children[p];
    }

    return current;
}

export function getParentAndName(fullPath) {
    if (!fullPath || fullPath === '/') return { parent: null, name: '/', parentPath: '/' };
    const parts = fullPath.split('/').filter(p => p);
    const name = parts.pop();
    const parentPath = '/' + parts.join('/');
    const parent = getNodeAtPath(parentPath);
    return { parent, name, parentPath };
}

export function cloneNode(node) {
    if (!node) return null;
    if (node.type === 'file') {
        return { type: 'file', perms: node.perms || '-rw-r--r--', content: node.content || '' };
    }
    const children = {};
    for (const key of Object.keys(node.children || {})) {
        children[key] = cloneNode(node.children[key]);
    }
    return { type: 'dir', perms: node.perms || 'drwxr-xr-x', children };
}

export function matchesGlob(name, pattern) {
    if (!pattern) return true;
    const escaped = pattern.replace(/[.+^${}()|[\]\\]/g, '\\$&')
        .replace(/\*/g, '.*')
        .replace(/\?/g, '.');
    return new RegExp(`^${escaped}$`).test(name);
}
