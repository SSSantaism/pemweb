const cetak_fibonacci = (n) => {
    if (n <= 0) return [];
    if (n === 1) return [0];

    let deret = [0, 1];
    for (let i = 2; i < n; i++) {
        deret.push(deret[i - 1] + deret[i - 2]);
    }
    return deret;
};

// nah, di sini kita mulai nyambungin html sama js pake dom
// kita ambil elemen html berdasarkan id-nya
const btn_cetak = document.getElementById('btn_cetak');
const input_n = document.getElementById('input_n');
const tempat_hasil = document.getElementById('tempat_hasil');

// pas tombol diklik, kita jalanin aksi di dalem blok ini
btn_cetak.addEventListener('click', () => {
    // kita ambil nilai dari inputan html, terus ubah tipe datanya jadi number
    const n = Number(input_n.value);

    // panggil fungsi fibonacci, terus hasilnya kita gabungin pake koma
    const hasil = cetak_fibonacci(n).join(', ');

    // masukin hasil perhitungannya ke tag span di html biar keliatan
    tempat_hasil.innerText = hasil;
});
