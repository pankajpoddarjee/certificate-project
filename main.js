const { app, BrowserWindow, dialog } = require('electron');
const path = require('path');
const fs = require('fs');
const child_process = require('child_process');

let phpProcess = null;
let mainWindow = null;

// Development mode check
function isDev() {
  return process.env.NODE_ENV === 'development' || !app.isPackaged;
}

// GET PHP PATH - YEH FUNCTION FIX KARO
function getPHPExePath() {
  console.log('\n=== FINDING PHP.EXE ===');
  
  // Packaged app ke liye paths
  if (app.isPackaged) {
    console.log('📦 Packaged mode detected');
    
    // OPTION 1: resources/php/php.exe (extraResources se)
    const resPath1 = path.join(process.resourcesPath, 'php', 'php.exe');
    console.log(`1. Checking: ${resPath1}`);
    if (fs.existsSync(resPath1)) {
      console.log('✅ Found in resources/php/');
      return resPath1;
    }
    
    // OPTION 2: Same folder as EXE/php/php.exe
    const exeDir = path.dirname(app.getPath('exe'));
    const exePath = path.join(exeDir, 'php', 'php.exe');
    console.log(`2. Checking: ${exePath}`);
    if (fs.existsSync(exePath)) {
      console.log('✅ Found next to EXE');
      return exePath;
    }
    
    // OPTION 3: Direct in resources folder
    const resPath2 = path.join(process.resourcesPath, 'php.exe');
    console.log(`3. Checking: ${resPath2}`);
    if (fs.existsSync(resPath2)) {
      console.log('✅ Found in resources/');
      return resPath2;
    }
    
    // List what's actually in resources
    console.log('\n📁 Contents of resources folder:');
    try {
      const files = fs.readdirSync(process.resourcesPath);
      files.forEach(file => {
        const fullPath = path.join(process.resourcesPath, file);
        const isDir = fs.statSync(fullPath).isDirectory();
        console.log(`   ${isDir ? '📁' : '📄'} ${file}`);
      });
    } catch (e) {
      console.log('   Cannot list resources:', e.message);
    }
    
    return null;
  }
  
  // Development mode
  console.log('💻 Development mode detected');
  const devPath = path.join(__dirname, 'php', 'php.exe');
  console.log(`Checking: ${devPath}`);
  
  if (fs.existsSync(devPath)) {
    console.log('✅ Found in dev folder');
    return devPath;
  }
  
  console.log('❌ PHP not found');
  return null;
}

// GET DOCROOT PATH
function getDocRoot() {
  console.log('\n=== FINDING DOCUMENT ROOT ===');
  
  if (app.isPackaged) {
    // Packaged app paths
    const paths = [
      path.join(process.resourcesPath, 'php-app', 'public'),
      path.join(process.resourcesPath, 'public'),
      path.join(path.dirname(app.getPath('exe')), 'php-app', 'public'),
      path.join(path.dirname(app.getPath('exe')), 'public')
    ];
    
    for (const p of paths) {
      console.log(`Checking: ${p}`);
      if (fs.existsSync(p)) {
        console.log('✅ Found document root');
        return p;
      }
    }
  } else {
    // Dev mode
    const devPath = path.join(__dirname, 'php-app', 'public');
    console.log(`Checking: ${devPath}`);
    if (fs.existsSync(devPath)) {
      console.log('✅ Found document root');
      return devPath;
    }
  }
  
  console.log('❌ Document root not found');
  return null;
}

// READ CONFIG
function readConfig() {
  console.log('\n=== FINDING CONFIG ===');
  
  const paths = [
    // Packaged app
    path.join(process.resourcesPath, 'config.json'),
    path.join(path.dirname(app.getPath('exe')), 'config.json'),
    
    // Dev mode
    path.join(__dirname, 'config.json')
  ];
  
  for (const configPath of paths) {
    console.log(`Checking: ${configPath}`);
    if (fs.existsSync(configPath)) {
      console.log('✅ Found config');
      try {
        const config = JSON.parse(fs.readFileSync(configPath, 'utf-8'));
        return config;
      } catch (err) {
        dialog.showErrorBox('Config Error', `Failed to parse:\n${err.message}`);
        return null;
      }
    }
  }
  
  dialog.showErrorBox('Config Missing', 'config.json not found!');
  return null;
}

// START PHP SERVER
function startPHPServer(cfg) {
  return new Promise((resolve, reject) => {
    const phpExe = getPHPExePath();
    if (!phpExe) {
      const errorMsg = 
        'PHP.EXE NOT FOUND!\n\n' +
        'Possible reasons:\n' +
        '1. php/ folder not included in build\n' +
        '2. Check package.json extraResources\n' +
        '3. Build failed to copy php folder\n\n' +
        'Quick fix after build:\n' +
        'Copy php/ folder to same folder as CertificateApp.exe';
      
      reject(new Error(errorMsg));
      return;
    }
    
    const docroot = getDocRoot();
    if (!docroot) {
      reject(new Error('Document root (php-app/public) not found!'));
      return;
    }
    
    const port = cfg.php.port || 8000;
    
    console.log('\n=== STARTING PHP SERVER ===');
    console.log(`PHP: ${phpExe}`);
    console.log(`Docroot: ${docroot}`);
    console.log(`Port: ${port}`);
    
    // PHP arguments
    const args = ['-S', `127.0.0.1:${port}`, '-t', docroot];
    
    // Start PHP process
    phpProcess = child_process.spawn(phpExe, args, {
      windowsHide: true,
      stdio: ['pipe', 'pipe', 'pipe'],
      cwd: path.dirname(phpExe)
    });
    
    // Log output
    phpProcess.stdout.on('data', (data) => {
      const output = data.toString().trim();
      if (output) console.log(`PHP: ${output}`);
    });
    
    phpProcess.stderr.on('data', (data) => {
      const error = data.toString().trim();
      if (error && !error.includes('Development Server')) {
        console.log(`PHP: ${error}`);
      }
    });
    
    phpProcess.on('error', (err) => {
      console.error('PHP process error:', err);
      reject(err);
    });
    
    // Wait for server to start
    setTimeout(() => {
      console.log(`\n✅ SERVER READY: http://127.0.0.1:${port}`);
      resolve(`http://127.0.0.1:${port}`);
    }, 1500);
  });
}

// CREATE WINDOW
function createWindow(url) {
  mainWindow = new BrowserWindow({
    width: 1200,
    height: 850,
    icon: path.join(__dirname, 'icon.ico'),
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      nodeIntegration: false,
      contextIsolation: true
    }
  });
  
  mainWindow.loadURL(url);
  
  if (isDev()) {
    mainWindow.webContents.openDevTools();
  }
  
  mainWindow.on('closed', () => {
    mainWindow = null;
  });
}

// APP READY
app.whenReady().then(async () => {
  console.log('='.repeat(60));
  console.log('CERTIFICATE APP STARTING');
  console.log('='.repeat(60));
  console.log(`Mode: ${isDev() ? 'Development' : 'Production'}`);
  console.log(`Packaged: ${app.isPackaged}`);
  
  const cfg = readConfig();
  if (!cfg) {
    app.quit();
    return;
  }
  
  try {
    const url = await startPHPServer(cfg);
    createWindow(url);
  } catch (err) {
    dialog.showErrorBox('Startup Failed', err.message);
    app.quit();
  }
});

// CLEANUP
app.on('before-quit', () => {
  if (phpProcess) {
    console.log('\n🛑 Stopping PHP server...');
    phpProcess.kill();
  }
});

app.on('window-all-closed', () => {
  if (process.platform !== 'darwin') {
    app.quit();
  }
});