const fs = require('fs');
const path = require('path');
const archiver = require('archiver');

// Name of the output zip file
const pluginSlug = 'sidocode-availability-indicators-for-woocommerce';
const outputZip = `${pluginSlug}.zip`;

// Create a file to stream archive data to
const output = fs.createWriteStream(path.join(__dirname, outputZip));
const archive = archiver('zip', {
  zlib: { level: 9 } // Sets the compression level
});

// Listen for all archive data to be written
output.on('close', function() {
  console.log(`Archive created: ${outputZip} (${archive.pointer()} total bytes)`);
});

archive.on('error', function(err) {
  throw err;
});

// Pipe archive data to the file
archive.pipe(output);

// Files and directories to exclude
const exclusions = [
  'node_modules',
  'vendor',
  '.git',
  'composer.json',
  'composer.lock',
  'package.json',
  'package-lock.json',
  'phpcs.xml.dist',
  '.gitignore',
  '.eslintignore',
  '.editorconfig',
  'README.md',
  'zip.js',
  outputZip // Don't include the zip itself
];

// Read the current directory
const files = fs.readdirSync(__dirname);

files.forEach(file => {
  // Check if the file/directory is in the exclusions list
  if (exclusions.some(exclude => file === exclude || file.startsWith(exclude + path.sep))) {
    return;
  }

  const fullPath = path.join(__dirname, file);
  const isDirectory = fs.lstatSync(fullPath).isDirectory();

  if (isDirectory) {
    // Add directory to the archive, but strip the root path so it's nested correctly
    archive.directory(file, path.join(pluginSlug, file));
  } else {
    // Add individual file to the archive, nested under the plugin slug
    archive.file(file, { name: path.join(pluginSlug, file) });
  }
});

// Finalize the archive
archive.finalize();
