# CertificateApp Desktop (Electron + PHP + SQL Server)

## Setup

1. Edit `config.json`:
   - php.path: path to php.exe
   - MSSQL credentials
   - php.docroot (should point to php-app/public)

2. Copy your PHP project files to `php-app/`:
   - index.php
   - generate-certificate.php
   - certificate.php
   - uploads/
   - vendor/

3. Install Node dependencies:
   npm install

4. Run development mode:
   npm run dev

5. Build EXE installer:
   npm run build

6. Output EXE will be in build/ folder
