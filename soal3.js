// Waktu pengerjaan: 1 Jam

const Soal3 = () => {
  const str = "Coding merupakan kegiatan yang dimana kamu memberitahukan komputer apa yang harus dia kerjakan untuk kamu. Sebuah kode yang ada pada skrip bisa diibaratkan layaknya bahasa sehari-hari. Setiap kode yang kamu tulis akan membantu komputer untuk mengetahui dan memahami apa yang ingin kamu lakukan pada komputer";
  const huruftanpaspasi = str.split(" ").join("");
  console.log('Jumlah huruf: ', huruftanpaspasi.length);
  console.log('Jumlah kata: ', str.split(" ").length);
  const filterVokal = huruftanpaspasi.split("").filter(d => 'aiueo'.includes(d)).length;
  console.log('Jumlah huruf vokal: ', filterVokal);
  console.log('Jumlah huruf konsonan: ', huruftanpaspasi.length - filterVokal);

  const kata = str.toLowerCase().split(" ");
  const freq = {};
  kata.forEach((d) => {
    const sanitize = d.replace('.', '');
    freq[sanitize] = (freq[sanitize] || 0) + 1
  });
  const max = Object.keys(freq).reduce((a, b) => freq[a] > freq[b] ? a : b);
  console.log(`Jumlah kata terbanyak dalam string adalah ${max} sebanyak ${freq[max]} kali.`);
}

module.exports = Soal3;