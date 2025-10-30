const readline = require('readline');
const Soal1 = require("./soal1");
const Soal2 = require("./soal2");
const Soal3 = require('./soal3');
const Soal4 = require('./soal4');

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

rl.question("Mau jalankan soal nomor berapa? (1-5) ", (answer) => {
  console.log("\n");
  const which = parseInt(answer);
  
  if (which === 1) {
    Soal1();
  } else if (which === 2) {
    Soal2();
  } else if (which === 3) {
    Soal3();
  } else if (which === 4) {
    Soal4();
  } else if (which === 5) {
    console.log("anjay 5");
  } else {
    console.log("Soal tidak ditemukan");
  }
  console.log("\n");
  rl.close();
});