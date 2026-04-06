// titik tiga (...) di depan 'angka' itu spread operator
// dia nangkep semua argumen yang dikirim dan dijadiin array 
const kalkulator = (operator, ...angka) => {
    // ngecek kalo array angka kosong
    if (angka.length === 0) return "masukin angkanya dulu ya.";

    // .reduce() bakal ngeloop dan ngakumulasiin nilai dari kiri ke kanan
    return angka.reduce((hasil, angka_sekarang) => {
        // pake switch case buat milih operator [cite: 1469]
        switch (operator) {
            case '+': return hasil + angka_sekarang;
            case '-': return hasil - angka_sekarang;
            case '*': return hasil * angka_sekarang;
            case '/':
                if (angka_sekarang === 0) return "error: gabisa dibagi nol!";
                return hasil / angka_sekarang;
            case '%': return hasil % angka_sekarang;
            default: return "error: operator ga valid";
        }
    });
};

// proses ngambil elemen dari html
const btn_hitung = document.getElementById('btn_hitung');
const input_angka = document.getElementById('input_angka');
const pilih_operator = document.getElementById('pilih_operator');
const tempat_hasil_kalkulator = document.getElementById('tempat_hasil_kalkulator');

btn_hitung.addEventListener('click', () => {
    // kita ambil apa yang diketik inputannya, misal "10, 5, 2"
    const teks_input = input_angka.value;

    // inilah dia sob yang bedain, kita pecah inputnya berdasarkan koma pake split(',')
    // terus pake map() buat ngerubah tiap potongan string jadi tipe number
    const array_angka = teks_input.split(',').map(item => Number(item.trim()));

    // validasi: cek kalo ada user yang masukin huruf malah jadinya nan (not a number)
    if (array_angka.some(isNaN)) {
        tempat_hasil_kalkulator.innerText = "error: pastikan inputannya cuma angka dan koma ya!";
        return; // stop eksekusi kalo ada error
    }

    // pas manggil fungsi kalkulatornya, kita pake titik tiga (...) lagi di depan array_angka.
    // ini juga yang namanya spread operator, tapi fungsinya kebalikan dari yang di parameter atas.
    // di sini dia ngebongkar array jadi nilai terpisah-pisah buat dikirim ke fungsi.
    const hasil = kalkulator(pilih_operator.value, ...array_angka);

    // kirim hasilnya balik ke layar html
    tempat_hasil_kalkulator.innerText = hasil;
});