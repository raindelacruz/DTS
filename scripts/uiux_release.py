"""Build a committed DTS upgrade package or test it on a disposable MariaDB instance.

Python standard library only. Never reads application credentials or connects to the DTS database.
"""
import argparse
import hashlib
import io
import json
import os
from pathlib import Path, PurePosixPath
import re
import shutil
import socket
import subprocess
import tempfile
import time
import zipfile

REPO = Path(__file__).resolve().parents[1]
NO_WINDOW = getattr(subprocess, 'CREATE_NO_WINDOW', 0)
RUNTIME = ['app', 'helpers', 'public', 'composer.json', 'composer.lock', 'package.json', 'package-lock.json', '.htaccess']
DB_NAME = 'dts_security_test_phase5'


def run(args, **kwargs):
    return subprocess.run([str(a) for a in args], check=True, creationflags=NO_WINDOW, **kwargs)


def git(*args):
    return subprocess.check_output(['git', '-C', str(REPO), *args], creationflags=NO_WINDOW)


def resolve(ref):
    return git('rev-parse', '--verify', ref + '^{commit}').decode().strip()


def allowed(name):
    path = PurePosixPath(name)
    denied = {'node_modules', '.git', 'uploads', 'logs', 'backups', 'maintenance'}
    return (not any(part.lower() in denied or part.lower().startswith('.env') for part in path.parts)
            and path.name.lower() not in {'auth.json', 'id_rsa', 'id_ed25519'}
            and not path.name.lower().endswith(('.sql.gz', '.sql.bz2'))
            and path.suffix.lower() not in {'.sql', '.env', '.log', '.pem', '.key', '.p12', '.pfx', '.zip'})


def committed_files(ref, paths):
    archive = git('archive', '--format=zip', ref, *paths)
    with zipfile.ZipFile(io.BytesIO(archive)) as source:
        return {entry.filename: source.read(entry) for entry in source.infolist() if not entry.is_dir() and allowed(entry.filename)}


def vendor_files(vendor, lock):
    vendor = Path(vendor).resolve()
    installed = json.loads((vendor / 'composer/installed.json').read_text(encoding='utf-8'))
    installed = installed['packages'] if isinstance(installed, dict) else installed
    versions = {p['name']: p['version'].lstrip('v') for p in installed}
    expected = {p['name']: p['version'].lstrip('v') for p in json.loads(lock)['packages']}
    if versions != expected:
        raise RuntimeError('Installed vendor versions do not match the committed production lock file.')
    files = {}
    for path in vendor.rglob('*'):
        if path.is_symlink():
            raise RuntimeError('Vendor symlinks are refused.')
        if path.is_file():
            name = 'vendor/' + path.relative_to(vendor).as_posix()
            if allowed(name):
                files[name] = path.read_bytes()
    return files, versions


def write_zip(path, files):
    with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as archive:
        for name, body in sorted(files.items()):
            entry = zipfile.ZipInfo(name, (2026, 11, 25, 0, 0, 0))
            entry.compress_type = zipfile.ZIP_DEFLATED
            entry.external_attr = 0o100644 << 16
            archive.writestr(entry, body)
    with zipfile.ZipFile(path) as archive:
        if archive.testzip() is not None:
            raise RuntimeError('ZIP integrity check failed.')
    checksum = hashlib.sha256(path.read_bytes()).hexdigest()
    path.with_suffix(path.suffix + '.sha256').write_text(checksum + '  ' + path.name + '\n', encoding='utf-8')
    return checksum


def package(args, ref, output):
    files = committed_files(ref, RUNTIME)
    dependencies, versions = vendor_files(args.vendor, files['composer.lock'])
    files.update(dependencies)
    hashes = {name: hashlib.sha256(body).hexdigest() for name, body in sorted(files.items())}
    review_ref = resolve(args.review_source)
    review_paths = ['docs/uiux/DTS-PHASE6-RESULTS.md', 'docs/uiux/DTS-RELEASE-CHECKLIST.md', 'docs/uiux/DTS-ROLLBACK-GUIDE.md', 'docs/uiux/evidence/phase6', 'docs/uiux/screenshots/phase6']
    review = committed_files(review_ref, review_paths)
    review = {'review/' + name.removeprefix('docs/uiux/'): body for name, body in review.items()}
    files.update(review)
    frontend_lock = json.loads(files['package-lock.json'])
    frontend = {name: frontend_lock['packages']['node_modules/' + name]['version'] for name in ['pdfjs-dist', 'qrcode-generator']}
    manifest = {'source_commit': ref, 'baseline_commit': resolve(args.baseline), 'kind': 'existing-installation upgrade candidate', 'dependencies': versions, 'files': hashes,
                'frontend_dependencies': frontend, 'review_commit': review_ref, 'review_files': {name: hashlib.sha256(body).hexdigest() for name, body in sorted(review.items())},
                'excluded': ['uncommitted changes', 'SQL dumps', 'environment secrets', 'uploads', 'logs', 'backups', 'node_modules'],
                'deployment': 'Not deployed. Requires staging sign-off, backup/restore proof and explicit deployment approval.'}
    files['MANIFEST.json'] = json.dumps(manifest, indent=2).encode()
    notes = ('DTS UI/UX upgrade candidate\n\nSource: ' + ref + '\nBaseline: ' + manifest['baseline_commit'] +
             '\n\nFor an existing installation with a separately validated schema. No SQL dump is included and no database migration is introduced by the UI commits.\n'
             'Keep service credentials and APP_KEY in the approved server environment. Preserve live uploads/logs outside this package. Set DocumentRoot to public.\n'
             'Create or connect the approved writable storage/logs, storage/uploads and storage/maintenance locations before staging.\n'
             'QA evidence and release gates are in review/DTS-PHASE6-RESULTS.md and review/DTS-RELEASE-CHECKLIST.md.\n'
             'Install as a new release directory, verify MANIFEST.json hashes, run staging checks in the accompanying QA report, and switch releases only after explicit approval.\n'
             'Do not overwrite a live installation or execute the repository SQL dumps. Keep the previous complete release and restore-tested backup for rollback.\n')
    files['RELEASE-NOTES.txt'] = notes.encode()
    name = output / ('dts-uiux-' + ref[:7] + '-candidate.zip')
    checksum = write_zip(name, files)
    baseline = committed_files(manifest['baseline_commit'], RUNTIME)
    changes = git('diff', '--name-only', manifest['baseline_commit'], ref, '--', *RUNTIME).decode().splitlines()
    rollback = {path: baseline[path] for path in changes if path in baseline}
    remove = [path for path in changes if path not in baseline and allowed(path)]
    rollback['ROLLBACK.json'] = json.dumps({'from': ref, 'to': manifest['baseline_commit'], 'restore': {name: hashlib.sha256(body).hexdigest() for name, body in rollback.items()}, 'remove_only_if_owned_by_this_release': remove,
                                          'instructions': 'Prefer switching to the previous complete release directory. Review later work and preserve unrelated changes. No database rollback or bulk deletion.'}, indent=2).encode()
    rollback_name = output / ('dts-uiux-' + ref[:7] + '-rollback-to-' + manifest['baseline_commit'][:7] + '.zip')
    rollback_checksum = write_zip(rollback_name, rollback)
    # Verify actual archived runtime bytes against their committed/vendor manifests.
    with zipfile.ZipFile(name) as archive:
        for path, expected in hashes.items():
            if hashlib.sha256(archive.read(path)).hexdigest() != expected:
                raise RuntimeError('Archive hash mismatch: ' + path)
        for path, expected in manifest['review_files'].items():
            if hashlib.sha256(archive.read(path)).hexdigest() != expected:
                raise RuntimeError('Review evidence hash mismatch: ' + path)
        if any(not allowed(path) for path in archive.namelist()):
            raise RuntimeError('Excluded content appeared in archive.')
    result = {'source_commit': ref, 'review_commit': review_ref, 'candidate': str(name), 'candidate_sha256': checksum, 'runtime_files': len(hashes), 'dependencies': versions, 'frontend_dependencies': frontend, 'review_files': len(review),
              'rollback': str(rollback_name), 'rollback_sha256': rollback_checksum, 'restored_files': len(rollback) - 1, 'added_paths_to_review': len(remove), 'verified': True}
    (output / 'package-result.json').write_text(json.dumps(result, indent=2), encoding='utf-8')
    print(json.dumps(result), flush=True)


def free_port(port):
    with socket.socket() as check:
        check.bind(('127.0.0.1', port))


def prepare_web(args, ref, output):
    web = output / 'web'
    if not (web / 'assets/dts-tokens.css').is_file():
        raise RuntimeError('Run qa first to generate committed browser fixtures.')
    evidence = json.loads((output / 'security-result.json').read_text(encoding='utf-8'))
    if evidence['source_commit'] != ref:
        raise RuntimeError('Browser fixtures belong to a different source commit.')
    source = git('show', ref + ':public/index.php').decode()
    policy = re.search(r'header\("Content-Security-Policy: ([^"]+)"\)', source).group(1)
    router = '''<?php
header_remove('X-Powered-By');
header('Content-Security-Policy: '.POLICY);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
if($_SERVER['REQUEST_METHOD']==='POST'){header('Content-Type: application/json');echo json_encode(['fields'=>array_keys($_POST)]);return true;}
$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH));
if($path==='/favicon.ico'){http_response_code(204);return true;}
$root=realpath(__DIR__);$file=realpath($root.$path);
$types=['html'=>'text/html; charset=utf-8','css'=>'text/css','js'=>'application/javascript','mjs'=>'application/javascript','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif','svg'=>'image/svg+xml','woff'=>'font/woff','woff2'=>'font/woff2','ttf'=>'font/ttf','pdf'=>'application/pdf'];
$extension=$file?strtolower(pathinfo($file,PATHINFO_EXTENSION)):'';
if(!$file||!str_starts_with($file,$root.DIRECTORY_SEPARATOR)||!is_file($file)||!isset($types[$extension])){http_response_code(404);return true;}
header('Content-Type: '.$types[$extension]);readfile($file);return true;
'''.replace('POLICY', json.dumps(policy))
    (web / 'router.php').write_text(router, encoding='utf-8')
    tokens = dict(re.findall(r'(--dts-[\w-]+)\s*:\s*(#[0-9a-fA-F]{3,8})', (web / 'assets/dts-tokens.css').read_text(encoding='utf-8')))
    def luminance(color):
        value = color.lstrip('#')
        if len(value) == 3:
            value = ''.join(c * 2 for c in value)
        channels = [int(value[i:i+2], 16) / 255 for i in [0, 2, 4]]
        channels = [c / 12.92 if c <= .04045 else ((c + .055) / 1.055) ** 2.4 for c in channels]
        return sum(c * weight for c, weight in zip(channels, [.2126, .7152, .0722]))
    pairs = [('ink','surface'),('muted','surface'),('surface','brand'),('success','success-bg'),('warning','warning-bg'),('danger','danger-bg'),('info','info-bg'),('neutral','neutral-bg')]
    ratios = []
    for foreground, background in pairs:
        first, second = tokens['--dts-' + foreground], tokens['--dts-' + background]
        levels = sorted([luminance(first), luminance(second)])
        ratio = (levels[1] + .05) / (levels[0] + .05)
        ratios.append({'foreground': first, 'background': second, 'token': foreground + '/' + background, 'ratio': ratio, 'normal_text_minimum': ratio >= 4.5})
    result = {'source_commit': ref, 'policy_sha256': hashlib.sha256(policy.encode()).hexdigest(), 'text_pairs': ratios, 'reference': 'https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html', 'scope': 'Eight shared text token pairs only; not a complete accessibility certification.'}
    (output / 'contrast-result.json').write_text(json.dumps(result, indent=2), encoding='utf-8')
    if not all(pair['normal_text_minimum'] for pair in ratios):
        raise RuntimeError('A shared text token pair is below 4.5:1.')
    print(json.dumps({'web': str(web), 'text_pairs_passed': len(ratios), 'minimum_ratio': min(pair['ratio'] for pair in ratios)}), flush=True)


def qa(args, ref, output):
    for port in [args.port, 3318]:
        free_port(port)
    files = committed_files(ref, RUNTIME + ['tests', 'database'])
    deps, _ = vendor_files(args.vendor, files['composer.lock'])
    work = Path(tempfile.mkdtemp(prefix='qa-disposable-', dir=output)).resolve()
    if work.parent != output or not work.name.startswith('qa-disposable-'):
        raise RuntimeError('Temporary directory safety check failed.')
    database = work / 'database'
    tree = work / 'source'
    tree.mkdir()
    for name, body in files.items():
        path = tree / name
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_bytes(body)
    for name, body in deps.items():
        path = tree / name
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_bytes(body)
    for directory in ['storage/logs', 'storage/uploads', 'storage/maintenance']:
        (tree / directory).mkdir(parents=True, exist_ok=True)
    mysql = Path(args.mysql_bin).resolve()
    server = None
    log = (output / 'database-server.log').open('wb')
    result = {'source_commit': ref, 'isolated_server': True, 'bind': '127.0.0.1', 'port': args.port, 'schema': DB_NAME}
    try:
        print('Initializing a new disposable database; no DTS database credentials are used.', flush=True)
        with (output / 'database-init.log').open('wb') as install_log:
            run([mysql / 'mysql_install_db.exe', '--datadir=' + str(database), '--port=' + str(args.port)], stdout=install_log, stderr=subprocess.STDOUT, timeout=60)
        server = subprocess.Popen([str(mysql / 'mysqld.exe'), '--no-defaults', '--basedir=' + str(mysql.parent), '--datadir=' + str(database), '--port=' + str(args.port), '--bind-address=127.0.0.1', '--skip-name-resolve', '--innodb-buffer-pool-size=32M'], stdout=log, stderr=subprocess.STDOUT, creationflags=NO_WINDOW)
        connection = ['--protocol=TCP', '--host=127.0.0.1', '--port=' + str(args.port), '--user=root']
        for _ in range(100):
            if server.poll() is not None:
                raise RuntimeError('Disposable database exited; inspect database-server.log.')
            probe = subprocess.run([str(mysql / 'mysqladmin.exe'), *connection, 'ping'], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, creationflags=NO_WINDOW)
            if probe.returncode == 0:
                break
            time.sleep(.1)
        else:
            raise RuntimeError('Disposable database did not become ready.')
        run([mysql / 'mysql.exe', *connection], input=('CREATE DATABASE ' + DB_NAME + ' CHARACTER SET utf8mb4;').encode(), stdout=subprocess.DEVNULL)
        environment = os.environ.copy()
        environment.pop('RUN_DB_TESTS', None)
        environment.update({'RUN_SECURITY_DB_TESTS': '1', 'SECURITY_TEST_DB_HOST': '127.0.0.1', 'SECURITY_TEST_DB_PORT': str(args.port), 'SECURITY_TEST_DB_NAME': DB_NAME, 'SECURITY_TEST_DB_USER': 'root', 'SECURITY_TEST_DB_PASS': '',
                            'APP_ENV': 'development', 'DB_HOST': '127.0.0.1;port=' + str(args.port), 'DB_NAME': DB_NAME, 'DB_USER': 'root', 'DB_PASS': '', 'APP_KEY': 'synthetic-uiux-qa-key-never-for-production', 'SMTP_HOST': '', 'SMTP_USER': '', 'SMTP_PASS': ''})
        print('Running the full suite from the clean committed source, including isolated security tests.', flush=True)
        with (output / 'security-suite.log').open('wb') as test_log:
            test = subprocess.run([args.php, str(tree / 'tests/run.php')], cwd=tree, env=environment, stdout=test_log, stderr=subprocess.STDOUT, creationflags=NO_WINDOW, timeout=180)
        result['exit_code'] = test.returncode
        result['summary'] = (output / 'security-suite.log').read_text(encoding='utf-8', errors='replace').strip().splitlines()[-1]
        print(result['summary'], flush=True)
        # Generate read-only browser fixtures from this committed tree; Git is read only here.
        web = output / 'web'
        web.mkdir(exist_ok=True)
        environment['GIT_DIR'] = git('rev-parse', '--absolute-git-dir').decode().strip()
        environment['GIT_WORK_TREE'] = str(tree)
        for group, script in [('documents', 'document_ui_fixture.php'), ('action-slips', 'action_slip_ui_fixture.php'), ('admin', 'admin_ui_fixture.php'), ('session', 'session_ui_fixture.php')]:
            run([args.php, tree / 'tests/support' / script, web / group], cwd=tree, env=environment, stdout=subprocess.DEVNULL)
        shutil.copytree(tree / 'public/assets', web / 'assets', dirs_exist_ok=True)
        for page in web.rglob('*.html'):
            page.write_text(page.read_text(encoding='utf-8').replace('http://localhost/DTS/public/assets/', '/assets/'), encoding='utf-8')
        result['web_fixtures'] = str(web)
    finally:
        if server is not None and server.poll() is None:
            subprocess.run([str(mysql / 'mysqladmin.exe'), '--protocol=TCP', '--host=127.0.0.1', '--port=' + str(args.port), '--user=root', 'shutdown'], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, creationflags=NO_WINDOW, timeout=15)
            try:
                server.wait(timeout=15)
            except subprocess.TimeoutExpired:
                server.terminate()
                server.wait(timeout=10)
        log.close()
        # The resolved target was created by this invocation inside the explicit output directory.
        if work.parent != output or not work.name.startswith('qa-disposable-'):
            raise RuntimeError('Cleanup target safety check failed.')
        shutil.rmtree(work)
        result['temporary_instance_removed'] = not work.exists()
        (output / 'security-result.json').write_text(json.dumps(result, indent=2), encoding='utf-8')
    if result.get('exit_code') != 0:
        raise RuntimeError('Security suite failed; inspect security-suite.log.')


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('action', choices=['qa', 'web', 'package'])
    parser.add_argument('--source', default='HEAD')
    parser.add_argument('--baseline', default='f2c6cf9')
    parser.add_argument('--review-source', default='HEAD')
    parser.add_argument('--output', required=True)
    parser.add_argument('--vendor', default=str(REPO / 'vendor'))
    parser.add_argument('--php', default='C:/xampp/php/php.exe')
    parser.add_argument('--mysql-bin', default='C:/xampp/mysql/bin')
    parser.add_argument('--port', type=int, default=23318)
    options = parser.parse_args()
    destination = Path(options.output).resolve()
    destination.mkdir(parents=True, exist_ok=True)
    if not destination.is_dir() or destination == REPO or REPO in destination.parents:
        raise RuntimeError('Use an artifact directory outside the repository.')
    source = resolve(options.source)
    {'qa': qa, 'web': prepare_web, 'package': package}[options.action](options, source, destination)
