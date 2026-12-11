const rp = n => 'Rp ' + n.toLocaleString('id-ID');
const harga = s => Number(s.selectedOptions[0].dataset.harga || 0);

function hitung() {
  let total = harga(document.getElementById('dokter'));
  document.querySelectorAll('.item').forEach(b => {
    const j = harga(b.querySelector('select')) * Number(b.querySelector('[type=number]').value);
    b.querySelector('.jumlah').value = rp(j);
    total += j;
  });
  document.getElementById('total').textContent = rp(total);
}

function tambah() {
  const baru = document.querySelector('.item').cloneNode(true);
  baru.querySelector('select').value = '';
  baru.querySelector('[type=number]').value = 1;
  document.getElementById('daftar').appendChild(baru);
  hitung();
}

if (document.getElementById('dokter')) hitung();