// Waktu pengerjaan: 5 menit

const Soal2 = () => {
  Array(10).fill().forEach((d, index) => {
    const currNumber = index+1;
    console.log(currNumber > 5 ? currNumber + "0".repeat(currNumber) : "0".repeat(currNumber) + currNumber);
  })
}

module.exports = Soal2;