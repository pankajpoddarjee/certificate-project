// fix-build.js - RUNS AFTER BUILD
const fs = require('fs');
const path = require('path');

console.log('🔧 FIXING BUILD STRUCTURE\n');

// Find build directory
let buildDir = null;
const possibleDirs = [
  'dist/win-unpacked',
  'build/win-unpacked', 
  'dist',
  'build'
];

for (const dir of possibleDirs) {
  if (fs.existsSync(dir)) {
    buildDir = dir;
    break;
  }
}

if (!buildDir) {
  console.error('❌ Build directory not found!');
  console.log('Run: npm run build');
  process.exit(1);
}

console.log(`📁 Build directory: ${buildDir}`);

// Get the EXE file
const exeFiles = fs.readdirSync(buildDir).filter(f => f.endsWith('.exe'));
if (exeFiles.length === 0) {
  console.error('❌ No EXE file found!');
  process.exit(1);
}

const mainExe = exeFiles[0];
console.log(`📄 Main executable: ${mainExe}`);

// Check and fix structure
console.log('\n📦 Checking build structure...');

const checks = [
  { name: 'PHP Folder', path: path.join(buildDir, 'php'), isDir: true, required: true },
  { name: 'PHP-App Folder', path: path.join(buildDir, 'php-app'), isDir: true, required: true },
  { name: 'Config File', path: path.join(buildDir, 'config.json'), isDir: false, required: true },
  { name: 'PHP Executable', path: path.join(buildDir, 'php', 'php.exe'), isDir: false, required: true }
];

let allGood = true;

checks.forEach(check => {
  const exists = fs.existsSync(check.path);
  const isCorrectType = exists && (check.isDir ? 
    fs.statSync(check.path).isDirectory() : 
    fs.statSync(check.path).isFile());
  
  if (exists && isCorrectType) {
    console.log(`✅ ${check.name}: OK`);
  } else {
    console.log(`❌ ${check.name}: MISSING`);
    
    if (check.required) {
      allGood = false;
      
      // Try to fix
      console.log(`   Trying to fix ${check.name}...`);
      
      if (check.name === 'PHP Folder' || check.name === 'PHP Executable') {
        const sourcePhp = 'php';
        const targetPhp = path.join(buildDir, 'php');
        
        if (fs.existsSync(sourcePhp)) {
          copyFolderSync(sourcePhp, targetPhp);
          console.log(`   ✓ Copied php/ folder`);
        }
      }
      
      if (check.name === 'PHP-App Folder') {
        const sourceApp = 'php-app';
        const targetApp = path.join(buildDir, 'php-app');
        
        if (fs.existsSync(sourceApp)) {
          copyFolderSync(sourceApp, targetApp);
          console.log(`   ✓ Copied php-app/ folder`);
        }
      }
      
      if (check.name === 'Config File') {
        const sourceConfig = 'config.json';
        const targetConfig = path.join(buildDir, 'config.json');
        
        if (fs.existsSync(sourceConfig)) {
          fs.copyFileSync(sourceConfig, targetConfig);
          console.log(`   ✓ Copied config.json`);
        }
      }
    }
  }
});

// Final check
console.log('\n' + '='.repeat(60));

if (allGood) {
  console.log('✅ BUILD IS READY!');
} else {
  console.log('⚠️  Some issues were fixed manually');
}

console.log(`\n📁 Final structure of ${buildDir}:`);
listDir(buildDir, '');

console.log('\n🚀 HOW TO USE:');
console.log(`1. Go to: ${path.resolve(buildDir)}`);
console.log(`2. Double-click: ${mainExe}`);
console.log(`3. Or run: ${mainExe}`);

console.log('\n⚠️  IMPORTANT:');
console.log('- Make sure php/ folder contains php.exe');
console.log('- Make sure config.json has correct DB settings');

// Helper functions
function copyFolderSync(source, target) {
  if (!fs.existsSync(target)) {
    fs.mkdirSync(target, { recursive: true });
  }
  
  const items = fs.readdirSync(source);
  items.forEach(item => {
    const src = path.join(source, item);
    const dst = path.join(target, item);
    
    if (fs.statSync(src).isDirectory()) {
      copyFolderSync(src, dst);
    } else {
      fs.copyFileSync(src, dst);
    }
  });
}

function listDir(dir, prefix) {
  const items = fs.readdirSync(dir);
  
  items.forEach((item, index) => {
    if (item === 'node_modules') return;
    
    const fullPath = path.join(dir, item);
    const isLast = index === items.length - 1;
    const stats = fs.statSync(fullPath);
    
    console.log(prefix + (isLast ? '└── ' : '├── ') + item + 
                (stats.isDirectory() ? '/' : ''));
    
    if (stats.isDirectory() && item !== 'node_modules') {
      listDir(fullPath, prefix + (isLast ? '    ' : '│   '));
    }
  });
}