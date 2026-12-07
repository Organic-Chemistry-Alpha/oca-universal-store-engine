"""Rebuild all installable ZIPs, the offline kit and SHA-256 checksums."""
from hashlib import sha256
from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED
import json

ROOT = Path(__file__).resolve().parents[1]
VERSION = '1.1.1'
PROFILE_VERSIONS = {1: '1.0.0', 2: '1.1.0'}
OUT = ROOT / 'dist' / ('v' + VERSION)
OUT.mkdir(parents=True, exist_ok=True)
DATE = (2026, 12, 7, 0, 0, 0)


def files(folder):
    return {f.relative_to(folder).as_posix(): f.read_bytes()
            for f in sorted(folder.rglob('*')) if f.is_file()}


def archive(name, entries):
    with ZipFile(OUT / name, 'w') as archive_file:
        for path, data in sorted(entries.items()):
            info = ZipInfo(path, DATE)
            info.create_system = 3
            info.external_attr = 0o100644 << 16
            archive_file.writestr(info, data, compress_type=ZIP_DEFLATED, compresslevel=9)
    return OUT / name


def plugin(slug, entries):
    entries['LICENSE'] = (ROOT / 'LICENSE').read_bytes()
    entries['NOTICES.md'] = (ROOT / 'NOTICES.md').read_bytes()
    return archive(slug + '.zip', {slug + '/' + p: b for p, b in entries.items()})


def build():
    packages = [plugin('oca-store-engine', files(ROOT / 'engine')),
                plugin('oca-store-theme', files(ROOT / 'theme'))]
    template = (ROOT / 'tools/profile-plugin.php.in').read_text()
    for path in sorted((ROOT / 'profiles').glob('*/profile.json')):
        cfg = json.loads(path.read_text())
        slug = 'oca-profile-' + cfg['id']
        entries = files(path.parent)
        header = template.replace('@LABEL@', cfg['label']).replace('@ID@', cfg['id'])
        version = PROFILE_VERSIONS[cfg['schema']]
        entries[slug + '.php'] = header.replace('@VERSION@', version).encode()
        packages.append(plugin(slug, entries))
    sums = ''.join(sha256(f.read_bytes()).hexdigest() + '  ' + f.name + '\n' for f in packages)
    guides = {name: (ROOT / name).read_bytes() for name in
              ('START-HERE.md', 'INSTALL-PL.md', 'INSTALL-EN.md', 'INSTALL-DE.md', 'INSTALL-UK.md')}
    kit = archive(f'OCA-Store-Kit-{VERSION}.zip', {**{f.name: f.read_bytes() for f in packages},
                  **guides, 'ZACZNIJ-TUTAJ.md': guides['INSTALL-PL.md'],
                  'SHA256SUMS.txt': sums.encode()})
    (OUT / 'SHA256SUMS.txt').write_text(sums + sha256(kit.read_bytes()).hexdigest() + '  ' + kit.name + '\n')


if __name__ == '__main__':
    build()
