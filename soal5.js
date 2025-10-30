// Waktu pengerjaan: 15 menit

const Soal5 = () => {
  const data = [
    [9, 5, 2],
    [1, 3, 8],
    [10, 15, 12],
    [4, 7, 6],
    [13, 11, 14]
  ];
  const dataterurut = data.map((d) => {
    return d.sort()
  })
  console.log('Data terurut:', dataterurut);

  const jumlahelemenganjil = data.map((d) => {
    return [d.filter((i) => i % 2 == 1).length]
  })
  console.log('Jumlah elemen ganjil:', jumlahelemenganjil);

  const nilaiterbesar = data.map((d) => {
    return [d.reduce((a, b) => a > b ? a : b)]
  })
  console.log('Nilai terbesar:', nilaiterbesar);
}

Soal5();
module.exports = Soal5;