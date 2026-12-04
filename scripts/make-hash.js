/**
 * Membuat hash password bcrypt kompatibel PHP (prefix $2y$).
 * Pemakaian: node scripts/make-hash.js "PasswordAnda"
 */
const bcrypt = require('bcryptjs');

const password = process.argv[2] || 'Admin#2025';
const raw = bcrypt.hashSync(password, 10);

// PHP password_verify() memakai format $2y$; bcryptjs menghasilkan $2b$.
const phpHash = '$2y$' + raw.substring(4);

console.log('Password :', password);
console.log('Hash PHP :', phpHash);
console.log('Panjang  :', phpHash.length);
