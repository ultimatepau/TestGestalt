// Waktu pengerjaan: 10 Menit

class Hewan {
  constructor(name) {
    this.name = name;
  }
  bersuara() {
    return "Aku adalah hewan";
  }
}

class Kucing extends Hewan {
  constructor() {
    super("Kucing");
  }
  bersuara() {
    return this.name + " bersuara \"Meow\"";
  }
}

class Anjing extends Hewan {
  constructor() {
    super("Anjing");
  }
  bersuara() {
    return this.name + " bersuara \"Woof\"";
  }
}

const Soal4 = () => {
  const kucing = new Kucing();
  console.log(kucing.bersuara());

  const anjing = new Anjing();
  console.log(anjing.bersuara());
}

module.exports = Soal4;