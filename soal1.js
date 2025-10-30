// Waktu pengerjaan: 30 Menit

const Soal1 = () => {
  const printCars = (pre, c) => console.log(pre + '. ' + c.join(", "));
  let cars = ["Volvo", "BMW", "Toyota", "Kijang"];
  const alphabet = ['a', 'b', 'c', 'd'];

  cars.forEach((car, index) => {
    let allCars = [...cars];
    if (index == (cars.length - 1)) {
      temp = allCars[index];
      allCars.splice(index, 1);
      allCars = [temp, ...allCars];
    } else if (index > 0) {
      let temp = allCars[0];
      allCars[0] = allCars[index];
      allCars[index] = temp;
    }
    printCars(alphabet[index], allCars);
    cars = allCars;
  })
}

module.exports = Soal1;